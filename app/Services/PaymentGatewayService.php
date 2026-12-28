<?php

namespace App\Services;

use App\Models\Paiement;
use App\Models\Reservation;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Integration Ray Plus Money en Payin SANS redirection (« straight »).
 *
 * Base URL : https://app.rayplusmoney.com (sans /pay/v01, que les chemins
 * ci-dessous portent deja).
 *
 * Endpoints utilises :
 *  - POST /pay/v01/straight/checkout-invoice/create
 *  - GET  /pay/v01/redirect/checkout-invoice/confirm?invoiceToken=TOKEN
 *
 * Le second n'a pas d'equivalent « straight » : la documentation ne publie
 * qu'une seule route de verification de statut, sous le chemin `redirect`,
 * et elle vaut pour les deux modes de collecte.
 *
 * Le visiteur ne quitte jamais le site : il choisit son operateur et saisit
 * son numero dans notre formulaire, la passerelle pousse l'invite de paiement
 * sur son telephone, et il valide avec son code. Nous suivons l'issue par le
 * callback et par interrogation du statut.
 *
 * ⚠ Incoherence de nommage dans la documentation Ray Plus Money : le corps
 * d'exemple du PDF ecrit `externalid`, `returnurl` et `callbackurl__method`,
 * tandis que le tableau des champs du meme PDF et la collection Postman
 * ecrivent `external_id`, `return_url` et `callback_url_method`. Les deux
 * orthographes sont envoyees, la version soulignee etant la principale. Si la
 * passerelle renvoyait un jour `Code08` (Data Input error), ce sont ces
 * doublons qu'il faut retirer en premier.
 */
class PaymentGatewayService
{
    private string $baseUrl;

    private string $apiKey;

    private string $apiToken;

    /**
     * Identifiants de reseau Mobile Money.
     *
     * La documentation publique ne publie pas la table complete (son exemple
     * montre seulement `network: 16` pour Orange Money). Ces valeurs sont donc
     * surchargeables depuis le `.env` sans redeploiement, au cas ou Ray Plus
     * Money en corrigerait une.
     */
    private array $reseaux;

    /**
     * Operateurs exigeant un code a usage unique saisi par le client.
     *
     * Chez Orange Cote d'Ivoire le client genere lui-meme ce code sur son
     * telephone ; les autres operateurs valident par invite directe.
     */
    public const RESEAUX_AVEC_OTP = ['orange'];

    public function __construct()
    {
        $this->baseUrl = rtrim(config('services.payment.base_url', 'https://app.rayplusmoney.com'), '/');
        $this->apiKey = (string) config('services.payment.api_key', '');
        $this->apiToken = (string) config('services.payment.api_token', '');
        $this->reseaux = config('services.payment.networks', []);
    }

    /**
     * Le gateway est operationnel si les deux cles sont renseignees.
     */
    public function estConfigure(): bool
    {
        return ! empty($this->apiKey) && ! empty($this->apiToken);
    }

    /** Operateurs proposes au visiteur, dans l'ordre d'affichage. */
    public function operateurs(): array
    {
        return collect($this->reseaux)
            ->filter(fn ($config) => ! empty($config['id']))
            ->map(fn ($config, $cle) => [
                'cle' => $cle,
                'libelle' => $config['libelle'] ?? ucfirst($cle),
                'otp' => in_array($cle, self::RESEAUX_AVEC_OTP, true),
            ])
            ->values()
            ->all();
    }

    public function exigeOtp(string $reseau): bool
    {
        return in_array($reseau, self::RESEAUX_AVEC_OTP, true);
    }

    /**
     * Lance un encaissement Mobile Money sans redirection.
     *
     * Retour :
     *  - ['ok' => true,  'mode' => 'invite',   'message' => ...]  invite poussee
     *    sur le telephone du client, on attend sa validation ;
     *  - ['ok' => true,  'mode' => 'lien',     'url' => ...]      la passerelle
     *    renvoie une URL (cas Wave, qui ouvre son application) ;
     *  - ['ok' => false, 'erreur' => ...,      'rejouable' => bool].
     *
     * `rejouable` dit si le client peut utilement reessayer tout de suite (code
     * errone, solde insuffisant) ou si la cause est de notre cote.
     */
    public function creerPaiement(
        Reservation $reservation,
        string $reseau,
        string $telephone,
        ?string $otp = null,
        ?int $montantDemande = null,
        string $typeVersement = 'total'
    ): array {
        if (! $this->estConfigure()) {
            return $this->echec('Le paiement en ligne n\'est pas encore actif.', false, 'gateway non configure');
        }

        $idReseau = $this->reseaux[$reseau]['id'] ?? null;
        if (! $idReseau) {
            return $this->echec('Cet operateur n\'est pas disponible pour le moment.', false, 'reseau inconnu : '.$reseau);
        }

        // Un acompte encaisse moins que le total. Le montant demande est
        // borne au reste a payer : on ne peut ni encaisser plus que du, ni
        // relancer un paiement sur une reservation deja soldee.
        $montant = (int) ($montantDemande ?? $reservation->resteAPayer());
        $montant = min($montant, $reservation->resteAPayer());

        if ($montant <= 0) {
            return $this->echec('Cette reservation est deja reglee.', false, 'rien a encaisser');
        }

        $customer = $this->normaliserTelephone($telephone);

        try {
            $payload = $this->payload($reservation, $montant, (int) $idReseau, $customer, $otp);

            $response = Http::withHeaders([
                'Authorization' => 'Bearer '.$this->apiToken,
                'Apikey' => $this->apiKey,
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ])->timeout(30)->post($this->baseUrl.'/pay/v01/straight/checkout-invoice/create', $payload);

            $data = $response->json();

            Log::info('Ray Plus Money: creation paiement direct', [
                'reference' => $reservation->reference,
                'reseau' => $reseau,
                'http' => $response->status(),
                'response_code' => $data['response_code'] ?? null,
            ]);

            if (($data['response_code'] ?? null) !== '00') {
                return $this->interpreterRejet($data, $response->body(), $reservation);
            }

            $jeton = $data['token'] ?? null;
            if (blank($jeton)) {
                return $this->echec(
                    'La passerelle de paiement n\'a pas repondu correctement. Reessayez dans un instant.',
                    true,
                    'response_code 00 sans token'
                );
            }

            // Le jeton est la seule preuve que CE paiement appartient a CETTE
            // reservation : il est stocke des maintenant, et c'est lui, jamais
            // un jeton recu plus tard, qui servira a verifier l'encaissement.
            $reservation->update([
                'paiement_reference' => $jeton,
                'paiement_statut' => 'en_cours',
                'paiement_reseau' => $reseau,
                'paiement_telephone' => $customer,
                'moyen_paiement' => $this->reseaux[$reseau]['libelle'] ?? $reseau,
            ]);

            // Le versement est trace des maintenant, en attente. C'est lui que
            // la passerelle confirmera, par son jeton : sans cette ligne, un
            // second paiement sur la meme reservation serait impossible a
            // rapprocher.
            Paiement::create([
                'reservation_id' => $reservation->id,
                'type' => $typeVersement,
                'montant' => $montant,
                'moyen' => $reseau,
                'statut' => 'en_attente',
                'reference' => $jeton,
            ]);

            $texte = (string) ($data['response_text'] ?? '');

            // La documentation est explicite : il faut regarder si
            // `response_text` contient une URL. Si oui on y envoie le client
            // (Wave ouvre son application), sinon on attend le callback.
            if (filter_var($texte, FILTER_VALIDATE_URL)) {
                // Trace du mode retenu : sans elle, un paiement qui reste en
                // attente ne dit pas si l'invite est partie sur le telephone ou
                // si un lien attendait d'etre ouvert.
                Log::info('Ray Plus Money: paiement a ouvrir par lien', [
                    'reference' => $reservation->reference,
                    'reseau' => $reseau,
                ]);

                return ['ok' => true, 'mode' => 'lien', 'url' => $texte];
            }

            Log::info('Ray Plus Money: invite poussee sur le telephone', [
                'reference' => $reservation->reference,
                'reseau' => $reseau,
            ]);

            return [
                'ok' => true,
                'mode' => 'invite',
                'message' => $texte !== ''
                    ? $texte
                    : 'Une demande de paiement vient d\'etre envoyee sur votre telephone.',
            ];
        } catch (\Throwable $e) {
            Log::error('Ray Plus Money: exception a la creation du paiement', [
                'reference' => $reservation->reference,
                'message' => $e->getMessage(),
            ]);

            return $this->echec('Le service de paiement est momentanement injoignable.', true, $e->getMessage());
        }
    }

    /**
     * Etat du paiement EN COURS d'une reservation, celui que suit le
     * navigateur. Appele par le suivi du navigateur.
     *
     * Valeurs rendues : `payee`, `en_attente`, `echec`, `inconnu`.
     *
     * « payee » veut dire : le versement en cours est encaisse. Une reservation
     * reglee par acompte est donc « payee » pour le navigateur, et le reste a
     * payer s'affiche ailleurs. Ce n'est PAS le statut de la reservation qui
     * en decide : apres un acompte, un second paiement (le solde) serait sinon
     * annonce comme reussi avant meme que le client ne l'ait valide.
     */
    public function statutPaiement(Reservation $reservation): string
    {
        $jeton = $reservation->paiement_reference;

        if (blank($jeton)) {
            return 'inconnu';
        }

        $versement = Paiement::where('reference', $jeton)->first();

        if (! $versement) {
            // Reservation anterieure aux versements, reglee par l'ancien flux.
            return $reservation->paiement_statut === 'payee' ? 'payee' : 'inconnu';
        }

        return $this->verifierVersement($versement);
    }

    /**
     * Etat d'un versement en ligne, relu aupres de l'API, et encaissement si
     * elle le confirme.
     *
     * Le jeton interroge est celui que NOUS avons stocke a la creation du
     * versement : c'est lui qui lie le paiement a sa reservation. Rien de ce
     * que dit un webhook ou un navigateur n'entre dans la decision.
     */
    public function verifierVersement(Paiement $versement): string
    {
        if ($versement->statut === 'reussi') {
            return 'payee';
        }

        if ($versement->statut === 'echoue') {
            return 'echec';
        }

        $reservation = $versement->reservation;

        if (! $reservation || blank($versement->reference) || ! $this->estConfigure()) {
            return 'inconnu';
        }

        $data = $this->confirmerPaiementApi($versement->reference);
        $statut = $data['status'] ?? null;

        if ($statut === 'completed') {
            if (! $this->paiementValide($data, $reservation, $versement)) {
                return 'echec';
            }

            $this->marquerPayee($reservation, $versement->reference);

            return 'payee';
        }

        if ($statut === 'notcompleted') {
            $versement->update(['statut' => 'echoue']);

            // L'echec n'est fige que sur le paiement en cours, et seulement si
            // rien n'a ete encaisse entre-temps.
            $reservation->refresh();
            if ($reservation->paiement_reference === $versement->reference
                && ! in_array($reservation->paiement_statut, ['payee', 'acompte'], true)) {
                $reservation->update(['paiement_statut' => 'echec']);
            }

            return 'echec';
        }

        return $statut === 'pending' ? 'en_attente' : 'inconnu';
    }

    /**
     * Relit tous les versements en ligne restes en attente depuis plus de
     * quelques minutes. Rattrape les paiements dont ni la notification ni le
     * retour du client ne sont parvenus au site.
     *
     * @return array<string, int> bilan par etat
     */
    public function rattraperVersementsEnAttente(int $joursMax = 7): array
    {
        $bilan = ['payee' => 0, 'echec' => 0, 'en_attente' => 0, 'inconnu' => 0];

        if (! $this->estConfigure()) {
            return $bilan;
        }

        Paiement::where('statut', 'en_attente')
            ->whereNotNull('reference')
            ->where('created_at', '<=', now()->subMinutes(3))
            ->where('created_at', '>=', now()->subDays($joursMax))
            ->with('reservation')
            ->orderBy('id')
            ->get()
            ->each(function (Paiement $versement) use (&$bilan) {
                $bilan[$this->verifierVersement($versement)]++;
            });

        return $bilan;
    }

    /**
     * Programme le rattrapage pour APRES l'envoi de la page, au plus une fois
     * toutes les dix minutes.
     *
     * L'hebergement mutualise n'offre pas forcement de tache planifiee : c'est
     * donc l'ouverture du back-office qui sert d'horloge. `defer()` laisse la
     * page partir d'abord, l'equipe n'attend jamais la passerelle.
     */
    public function rattraperEnArrierePlan(): void
    {
        if (! $this->estConfigure() || ! Cache::add('paiements-rattrapage', true, now()->addMinutes(10))) {
            return;
        }

        \Illuminate\Support\defer(function () {
            try {
                $this->rattraperVersementsEnAttente();
            } catch (\Throwable $e) {
                Log::warning('Rattrapage des paiements interrompu', ['message' => $e->getMessage()]);
            }
        });
    }

    /**
     * Confirme un paiement a partir du jeton porte par l'URL de retour.
     *
     * Le jeton sert de CLE DE RECHERCHE, jamais d'affirmation de paiement :
     * seule une reservation dont nous avons nous-memes emis la facture porte ce
     * jeton, et l'etat reel est ensuite relu aupres de l'API. Un jeton inconnu
     * ne confirme donc rien.
     */
    public function confirmerParJeton(string $invoiceToken): bool
    {
        $versement = Paiement::where('reference', $invoiceToken)->first();

        if (! $versement) {
            Log::warning('Ray Plus Money: retour sur un jeton inconnu');

            return false;
        }

        return $this->verifierVersement($versement) === 'payee';
    }

    /**
     * Traite le webhook POST envoye par Ray Plus Money.
     *
     * Ray Plus Money ne signe pas ses notifications (ni HMAC, ni plage d'IP
     * documentee) : l'endpoint est donc ouvert par construction, et c'est la
     * verification croisee cote serveur qui protege, pas le contenu recu.
     */
    public function traiterWebhook(array $data): bool
    {
        try {
            // Le payload peut porter des donnees personnelles : hors debug on
            // ne trace que ce qui sert au diagnostic.
            Log::info('Ray Plus Money webhook', config('app.debug')
                ? ['data' => $data]
                : ['status' => $data['status'] ?? null]);

            $reference = $data['custom_data']['transaction_id']
                ?? $data['custom_data']['ref']
                ?? $data['customdata']['transaction_id']
                ?? $data['customdata']['ref']
                ?? null;

            $jetonRecu = isset($data['token']) && is_string($data['token']) ? $data['token'] : null;

            // Constate en production : une partie des notifications arrive
            // sans `custom_data`. Le jeton suffit alors a retrouver le
            // versement, puisque seul un versement que nous avons emis le porte.
            if (! $reference) {
                $versement = $jetonRecu ? Paiement::where('reference', $jetonRecu)->first() : null;

                if (! $versement) {
                    Log::warning('Ray Plus Money webhook: ni reference ni jeton connu dans le payload');

                    return false;
                }

                $statut = $this->verifierVersement($versement);

                return in_array($statut, ['payee', 'en_attente'], true);
            }

            $reservation = Reservation::where('reference', $reference)->first();
            if (! $reservation) {
                Log::warning('Ray Plus Money webhook: reservation introuvable', ['reference' => $reference]);

                return false;
            }

            // Le jeton de verification est TOUJOURS un jeton stocke a la
            // creation, jamais un jeton accepte sur parole : un tiers detenant
            // le jeton d'un vrai paiement qui lui appartient pourrait sinon le
            // rejouer sur la reservation d'un autre et la faire passer en payee
            // sans avoir rien verse pour elle.
            if (blank($reservation->paiement_reference)) {
                Log::warning('Ray Plus Money webhook: aucun paiement emis pour cette reference', [
                    'reference' => $reference,
                ]);

                return false;
            }

            if ($jetonRecu !== null) {
                $versement = Paiement::where('reservation_id', $reservation->id)
                    ->where('reference', $jetonRecu)
                    ->first();

                if (! $versement) {
                    Log::warning('Ray Plus Money webhook: jeton du payload inconnu pour cette reservation', [
                        'reference' => $reference,
                    ]);

                    return false;
                }

                $statut = $this->verifierVersement($versement);

                return in_array($statut, ['payee', 'en_attente'], true);
            }

            // Quoi que dise le payload, l'etat retenu est celui que l'API
            // confirme. Un webhook de succes forge ne suffit donc a rien.
            $statut = $this->statutPaiement($reservation);

            return in_array($statut, ['payee', 'en_attente'], true);
        } catch (\Throwable $e) {
            Log::error('Ray Plus Money webhook: exception', ['message' => $e->getMessage()]);

            return false;
        }
    }

    // ─── Prive ────────────────────────────────────────────────────────────────

    private function payload(Reservation $reservation, int $montant, int $idReseau, string $customer, ?string $otp): array
    {
        $libelle = $this->obtenirLibelle($reservation);

        return [
            'commande' => [
                'invoice' => [
                    'items' => [
                        [
                            'name' => $libelle,
                            'description' => 'Croisiere lagunaire Sunset Tour',
                            'quantity' => 1,
                            'unit_price' => $montant,
                            'total_price' => $montant,
                        ],
                    ],
                    'total_amount' => $montant,
                    'devise' => 'XOF',
                    'description' => 'Reservation '.$reservation->reference.' · Sunset Tour',
                    // Obligatoire en mode direct : c'est ce numero qui recoit
                    // l'invite de paiement, puisqu'il n'y a plus de page ou le
                    // saisir.
                    'customer' => $customer,
                    'customer_firstname' => (string) ($reservation->prenom ?? ''),
                    'customer_lastname' => (string) $reservation->nom,
                    'customer_email' => (string) ($reservation->email ?? ''),
                    'external_id' => $reservation->reference,
                    'externalid' => $reservation->reference,
                    'otp' => (string) ($otp ?? ''),
                    'network' => $idReseau,
                ],
                'store' => [
                    'name' => 'Sunset Tour',
                    'website_url' => config('app.url'),
                ],
                'actions' => [
                    'cancel_url' => route('reservation.payment-cancel'),
                    'return_url' => route('reservation.payment-return'),
                    'returnurl' => route('reservation.payment-return'),
                    'callback_url' => route('webhooks.payment'),
                    'callback_url_method' => 'post_json',
                    'callbackurl__method' => 'post_json',
                ],
                'custom_data' => [
                    'transaction_id' => $reservation->reference,
                    'ref' => $reservation->reference,
                ],
            ],
        ];
    }

    /**
     * Traduit un rejet de la passerelle.
     *
     * Le motif reel est dans `response_text`, sous la forme `Echec (CodeNN)` :
     * `description` revient presque toujours vide. La table des sous-codes est
     * publiee sur https://client.rayplusmoney.com/wiki/createInvoice
     *
     * Les causes imputables au client (code errone, solde insuffisant) lui sont
     * dites en clair, pour qu'il puisse reessayer utilement. Les causes de
     * configuration marchande restent dans les journaux : les exposer
     * renseignerait un tiers sur l'etat de notre compte, et n'aiderait en rien
     * le visiteur.
     */
    private function interpreterRejet(?array $data, string $corps, Reservation $reservation): array
    {
        $texte = (string) ($data['response_text'] ?? '');
        preg_match('/Code(\d{2})/i', $texte, $m);
        $sousCode = $m[1] ?? null;

        // [message visiteur, le client peut-il reessayer, libelle technique]
        $table = [
            '00' => [null, false, 'Authentification failure'],
            '01' => [null, false, 'Merchant Payin not activated'],
            '02' => ['Le montant n\'est pas accepte par l\'operateur.', false, 'Wrong amount (out of range)'],
            '03' => [null, false, 'IP Denied'],
            '04' => [null, true, 'Error while processing request'],
            '05' => [null, true, 'Error while sending request'],
            '06' => [null, true, 'Error while sending request'],
            '07' => [null, false, 'No network access configured'],
            '08' => [null, false, 'Data Input error'],
            '09' => [null, true, 'Api error'],
            '10' => [null, false, 'No hash provided'],
            '11' => [null, false, 'Invalid hash'],
            '12' => [null, false, 'Invalid method'],
            '13' => [null, false, 'Unauthorized method'],
            '14' => [null, false, 'Wrong Wallet Credentials'],
            '15' => ['Le code de validation est incorrect. Generez-en un nouveau et reessayez.', true, 'Wrong OTP'],
            '16' => ['Le code de validation a expire. Generez-en un nouveau et reessayez.', true, 'Expired OTP'],
            '17' => ['Le code de validation ne correspond pas au montant a payer.', true, 'Wrong OTP Amount'],
            '18' => ['Le solde de votre compte Mobile Money est insuffisant.', true, 'Wallet low balance'],
        ];

        [$messageVisiteur, $rejouable, $technique] = $table[$sousCode] ?? [null, true, 'sous-code inconnu'];

        Log::error('Ray Plus Money: paiement refuse', [
            'reference' => $reservation->reference,
            'response_code' => $data['response_code'] ?? 'n/a',
            'response_text' => $texte !== '' ? $texte : 'n/a',
            'sous_code' => $sousCode ?? 'n/a',
            'cause' => $technique,
            'description' => $data['description'] ?? 'n/a',
            'corps' => mb_substr($corps, 0, 1000),
        ]);

        return [
            'ok' => false,
            'erreur' => $messageVisiteur ?? 'Le paiement n\'a pas pu etre lance. Un conseiller peut finaliser avec vous sur WhatsApp.',
            'rejouable' => $rejouable,
        ];
    }

    private function echec(string $message, bool $rejouable, string $journal): array
    {
        Log::warning('Ray Plus Money: paiement non lance', ['cause' => $journal]);

        return ['ok' => false, 'erreur' => $message, 'rejouable' => $rejouable];
    }

    /**
     * Appel pur a l'API de confirmation : rend le corps decode, sans effet de
     * bord en base. Sert de source de verite a la verification croisee.
     */
    private function confirmerPaiementApi(string $invoiceToken): ?array
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer '.$this->apiToken,
                'Apikey' => $this->apiKey,
                'Accept' => 'application/json',
            ])->timeout(15)->get(
                $this->baseUrl.'/pay/v01/redirect/checkout-invoice/confirm',
                ['invoiceToken' => $invoiceToken]
            );

            $data = $response->json();

            Log::info('Ray Plus Money: confirmation', [
                'token' => substr($invoiceToken, 0, 12).'…',
                'status' => $data['status'] ?? 'inconnu',
            ]);

            return is_array($data) ? $data : null;
        } catch (\Throwable $e) {
            Log::error('Ray Plus Money: exception a la confirmation', ['message' => $e->getMessage()]);

            return null;
        }
    }

    /**
     * Un encaissement n'est accepte que si l'API dit « completed » ET que le
     * montant encaisse couvre le montant attendu : le statut seul ne protege ni
     * d'un paiement partiel ni d'un montant altere.
     */
    private function paiementValide(?array $data, Reservation $reservation, ?Paiement $versement = null): bool
    {
        if (($data['status'] ?? '') !== 'completed') {
            return false;
        }

        // Le montant attendu est celui du VERSEMENT, pas le total de la
        // reservation : sur un acompte, comparer au total ferait echouer un
        // paiement pourtant correct.
        $attendu = (int) ($versement?->montant ?? $reservation->montant);
        $paye = $this->montantPaye($data);

        if ($paye === null) {
            Log::warning('Ray Plus Money: confirmation sans montant, controle impossible', [
                'reference' => $reservation->reference,
            ]);

            return true;
        }

        if ($attendu > 0 && $paye < $attendu) {
            Log::error('Ray Plus Money: montant encaisse inferieur au montant attendu', [
                'reference' => $reservation->reference,
                'attendu' => $attendu,
                'paye' => $paye,
            ]);

            return false;
        }

        return true;
    }

    /** Montant encaisse tel que l'API le fournit, si elle le fournit. */
    private function montantPaye(array $data): ?int
    {
        foreach (['amount', 'total_amount', 'montant', 'amount_paid'] as $cle) {
            if (isset($data[$cle]) && is_numeric($data[$cle])) {
                return (int) $data[$cle];
            }
        }

        return null;
    }

    /**
     * Encaisse le versement designe par son jeton, puis met la reservation a
     * jour.
     *
     * Le webhook et le suivi du navigateur arrivent souvent dans la meme
     * seconde : sans verrou les deux passeraient, et les places seraient
     * decomptees deux fois. L'idempotence porte maintenant sur deux choses :
     * le versement, qui ne peut passer qu'une fois a « reussi », et le
     * decompte des places, garde par son propre drapeau puisqu'il ne doit
     * avoir lieu qu'au PREMIER versement, acompte compris.
     */
    private function marquerPayee(Reservation $reservation, ?string $token): void
    {
        $premiereConfirmation = false;

        DB::transaction(function () use ($reservation, $token, &$premiereConfirmation) {
            $verrouillee = Reservation::whereKey($reservation->getKey())->lockForUpdate()->first();
            if (! $verrouillee) {
                return;
            }

            if ($token) {
                $lignes = Paiement::where('reference', $token)
                    ->where('statut', '!=', 'reussi')
                    ->update(['statut' => 'reussi', 'encaisse_le' => now(), 'updated_at' => now()]);

                // Deja encaisse par l'autre voie : il n'y a rien a refaire.
                if ($lignes === 0 && Paiement::where('reference', $token)->exists()) {
                    return;
                }
            }

            $verrouillee->refresh();

            $premiereConfirmation = $verrouillee->statut !== 'confirmee';

            $verrouillee->reserverPlaces();
            $verrouillee->paiement_statut = $verrouillee->estSoldee() ? 'payee' : 'acompte';
            $verrouillee->statut = 'confirmee';
            $verrouillee->save();

            Log::info('Versement encaisse', [
                'reference' => $verrouillee->reference,
                'paye' => $verrouillee->montantPaye(),
                'reste' => $verrouillee->resteAPayer(),
            ]);
        });

        $reservation->refresh();

        // Le billet devient valable : le client le recoit, comme pour une
        // confirmation faite a la main. Hors transaction, et sans effet sur
        // l'encaissement si l'envoi echoue.
        if ($premiereConfirmation) {
            app(NotificationReservation::class)->envoyer($reservation, confirmation: true);
        }

        // Après un acompte : code de paiement du solde. Après le solde : reçu final.
        app(SoldeEnLigne::class)->apresVersement($reservation);
    }

    /**
     * Numero au format international sans « + » ni espaces : 2250711111626.
     *
     * En Cote d'Ivoire le zero initial fait partie du numero et se conserve
     * apres l'indicatif. Le retirer, comme le veut l'usage europeen, produit un
     * numero que la passerelle rejette.
     */
    private function normaliserTelephone(string $input): string
    {
        $propre = ltrim(preg_replace('/[^0-9+]/', '', $input), '+');

        if (str_starts_with($propre, '225')) {
            return $propre;
        }

        if (preg_match('/^[0-9]{8,10}$/', $propre)) {
            return '225'.$propre;
        }

        return $propre;
    }

    /** Libelle de la facture, borne pour l'affichage cote operateur. */
    private function obtenirLibelle(Reservation $reservation): string
    {
        $titre = $reservation->croisiere?->titre ?? ($reservation->croisiere_libelle ?? 'Croisiere');

        return mb_substr($titre.' · '.$reservation->reference, 0, 80);
    }
}
