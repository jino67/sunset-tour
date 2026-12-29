<?php

namespace App\Http\Controllers;

use App\Models\CodePromo;
use App\Models\Croisiere;
use App\Models\Offre;
use App\Models\Reservation;
use App\Services\NotificationReservation;
use App\Services\PaymentGatewayService;
use App\Services\TarificationCroisiere;
use App\Support\Telephone;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ReservationController extends Controller
{
    /**
     * Cle de session portant la reservation en cours de paiement.
     *
     * Le suivi du paiement et la relance s'appuient sur elle plutot que sur un
     * identifiant passe dans l'URL : sans cela, n'importe qui pourrait
     * interroger l'etat de paiement d'une reservation en essayant des
     * references, et chaque appel declencherait en plus une requete vers la
     * passerelle.
     */
    public const CLE_SESSION = 'reservation_en_paiement';

    public function __construct(
        private PaymentGatewayService $gateway,
        private NotificationReservation $notifier,
        private TarificationCroisiere $tarification,
    ) {}

    /**
     * Enregistre la demande de reservation, puis lance l'encaissement Mobile
     * Money sans redirection.
     *
     * Le visiteur reste sur le site : la passerelle pousse l'invite de paiement
     * sur son telephone et le navigateur suit l'issue par `statut()`.
     */
    public function store(Request $request): JsonResponse
    {
        $data = $this->valider($request);

        $croisiere = ! empty($data['croisiere_id']) ? Croisiere::find($data['croisiere_id']) : null;
        $pass = ! empty($data['offre_id']) ? Offre::find($data['offre_id']) : null;

        $this->verifierDisponibilite($croisiere, (int) $data['nombre_adultes'] + (int) $data['nombre_enfants']);

        $libelle = $croisiere
            ? $croisiere->titre.' · '.$croisiere->date_heure->translatedFormat('d F Y, H\hi')
            : ($data['croisiere_libelle'] ?? null);

        // Le code promo est revérifié ici, au moment de payer : un code
        // modifié dans le navigateur, expiré ou épuisé entre-temps ne passe pas.
        $promo = null;
        if (filled($data['code_promo'] ?? null)) {
            [$promo, $refus] = $this->verifierPromo($data['code_promo'], $pass, (int) $data['nombre_adultes'], (int) $data['nombre_enfants']);
            if ($refus) {
                throw ValidationException::withMessages(['code_promo' => $refus]);
            }
        }

        // Le montant ne vient jamais du navigateur : il est recalcule sur les
        // prix en base, a partir de la composition du groupe.
        $tarif = $this->tarification->calculer($pass, (int) $data['nombre_adultes'], (int) $data['nombre_enfants'], $promo);

        $reservation = Reservation::create([
            'reference' => Reservation::genererReference(),
            'croisiere_id' => $croisiere?->id,
            'croisiere_libelle' => $libelle,
            'offre_id' => $pass?->id,
            'pass_libelle' => $pass?->titre,
            'nom' => $data['nom'],
            'prenom' => $data['prenom'],
            'telephone' => $data['telephone'],
            'email' => $data['email'],
            'nombre_personnes' => (int) $data['nombre_adultes'] + (int) $data['nombre_enfants'],
            'nombre_adultes' => (int) $data['nombre_adultes'],
            'nombre_enfants' => (int) $data['nombre_enfants'],
            'commentaire' => $data['commentaire'] ?? null,
            'code_promo_id' => $promo?->id,
            'code_promo' => $promo?->code,
            'promo_beneficiaire' => $promo?->beneficiaire,
            'montant_initial' => $promo ? $tarif['montant_initial'] : null,
            'reduction_promo' => $tarif['reduction'],
            'montant' => $tarif['montant'] ?: null,
            'statut' => 'en_attente',
            'source' => 'site',
        ]);

        // Le recapitulatif part avant le paiement, a dessein : le client qui
        // abandonne au moment de payer garde la trace de sa demande.
        $this->notifier->envoyer($reservation);

        $request->session()->put(self::CLE_SESSION, $reservation->id);

        return response()->json(array_merge([
            'ok' => true,
            'reference' => $reservation->reference,
            'montant' => $reservation->montant,
        ], $this->lancerPaiement($reservation, $data)));
    }

    /**
     * Bouton « Appliquer » du code promo : vérifie le code pour le pass et la
     * composition choisis, et rend le nouveau détail du prix. Le navigateur
     * n'a pas à connaître les règles de réduction : il affiche ce que le
     * serveur calcule, et le serveur recalcule tout à l'enregistrement.
     */
    public function promo(Request $request): JsonResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:40'],
            'offre_id' => ['required', 'integer', 'exists:offres,id'],
            'nombre_adultes' => ['required', 'integer', 'min:1', 'max:200'],
            'nombre_enfants' => ['nullable', 'integer', 'min:0', 'max:200'],
        ], ['code.required' => 'Saisissez votre code promo.']);

        $pass = Offre::find($data['offre_id']);
        $adultes = (int) $data['nombre_adultes'];
        $enfants = (int) ($data['nombre_enfants'] ?? 0);

        [$promo, $refus] = $this->verifierPromo($data['code'], $pass, $adultes, $enfants);

        if ($refus) {
            return response()->json(['ok' => false, 'message' => $refus]);
        }

        $tarif = $this->tarification->calculer($pass, $adultes, $enfants, $promo);

        return response()->json([
            'ok' => true,
            'code' => $promo->code,
            'message' => 'Code '.$promo->code.' appliqué : '.$promo->reductionCourte(),
            'montant_initial' => $tarif['montant_initial'],
            'reduction' => $tarif['reduction'],
            'montant' => $tarif['montant'],
            'lignes' => array_map(fn ($l) => [
                'libelle' => $l['libelle'],
                'quantite' => $l['quantite'],
                'total' => $l['total'],
            ], $tarif['lignes']),
        ]);
    }

    /**
     * @return array{0: ?CodePromo, 1: ?string} le code, et le motif du refus s'il y en a un
     */
    private function verifierPromo(string $saisie, ?Offre $pass, int $adultes, int $enfants): array
    {
        $promo = CodePromo::trouver($saisie);

        if (! $promo) {
            return [null, 'Code inconnu.'];
        }

        if ($refus = $promo->refus()) {
            return [$promo, $refus];
        }

        if ($this->tarification->calculer($pass, $adultes, $enfants, $promo)['places_concernees'] === 0) {
            return [$promo, 'Code non valable pour cette formule.'];
        }

        return [$promo, null];
    }

    /**
     * Relance un paiement sur la reservation deja enregistree.
     *
     * Indispensable : un code de validation errone ou expire est le cas
     * courant, et sans cette route le visiteur reenverrait tout le formulaire,
     * ce qui creerait une seconde reservation pour la meme sortie.
     */
    public function relancerPaiement(Request $request): JsonResponse
    {
        $reservation = $this->reservationDeLaSession($request);

        if (! $reservation) {
            return response()->json([
                'ok' => false,
                'erreur' => 'Votre demande n\'est plus en cours. Reprenez le formulaire depuis le debut.',
            ], 410);
        }

        if ($reservation->paiement_statut === 'payee') {
            return response()->json(['ok' => true, 'paiement' => ['mode' => 'payee']]);
        }

        $data = $request->validate($this->reglesPaiement(), $this->messages());

        return response()->json(array_merge(
            ['ok' => true, 'reference' => $reservation->reference, 'montant' => $reservation->montant],
            $this->lancerPaiement($reservation, $data)
        ));
    }

    /**
     * Etat du paiement de la reservation en session, interroge par le
     * navigateur pendant que le client valide sur son telephone.
     */
    public function statut(Request $request): JsonResponse
    {
        $reservation = $this->reservationDeLaSession($request);

        if (! $reservation) {
            return response()->json(['ok' => false, 'statut' => 'inconnu'], 410);
        }

        $statut = $this->gateway->statutPaiement($reservation);
        $reservation->refresh();

        // Après un acompte, le code du solde s'affiche sur la confirmation
        // (cahier des charges du 9 décembre 2026, partie 5.1).
        $code = $statut === 'payee' && $reservation->resteAPayer() > 0 ? $reservation->code_paiement : null;

        return response()->json([
            'ok' => true,
            'statut' => $statut,
            'reference' => $reservation->reference,
            'billet' => $statut === 'payee' ? $reservation->urlBillet() : null,
            'code_paiement' => $code,
            'reste' => $code ? $reservation->resteAPayer() : null,
            'url_solder' => $code ? route('solder') : null,
        ]);
    }

    // ─── Prive ────────────────────────────────────────────────────────────────

    /**
     * Lance l'encaissement et traduit le resultat pour le navigateur.
     *
     * Un echec de paiement ne remet jamais la reservation en cause : elle est
     * enregistree, le recapitulatif est parti, et le relais WhatsApp reste
     * ouvert. C'est le repli prevu depuis le depart.
     */
    private function lancerPaiement(Reservation $reservation, array $data): array
    {
        $repli = ['whatsapp_url' => $this->lienWhatsApp($reservation)];

        if (! $this->gateway->estConfigure() || ! $reservation->montant || empty($data['paiement_reseau'])) {
            return array_merge($repli, ['paiement' => ['mode' => 'indisponible']]);
        }

        // Mobile Money ivoirien : un numéro étranger ne peut pas payer. Sans
        // numéro de paiement, celui du client sert, s'il est ivoirien.
        $telephonePaiement = ($data['paiement_telephone'] ?? null) ?: $reservation->telephone;
        if (! Telephone::estIvoirien($telephonePaiement)) {
            return array_merge($repli, [
                'paiement' => [
                    'mode' => 'echec',
                    'erreur' => 'Le paiement Mobile Money se fait avec un numéro de Côte d\'Ivoire : indiquez celui qui va payer.',
                    'rejouable' => true,
                ],
            ]);
        }

        [$montant, $type] = $this->montantAEncaisser($reservation, $data);

        $resultat = $this->gateway->creerPaiement(
            $reservation,
            $data['paiement_reseau'],
            $telephonePaiement,
            $data['otp'] ?? null,
            $montant,
            $type
        );

        if (! ($resultat['ok'] ?? false)) {
            return array_merge($repli, [
                'paiement' => [
                    'mode' => 'echec',
                    'erreur' => $resultat['erreur'],
                    'rejouable' => (bool) ($resultat['rejouable'] ?? false),
                ],
            ]);
        }

        return array_merge($repli, ['paiement' => $resultat]);
    }

    /**
     * Ce qui est reellement encaisse maintenant, et sous quel titre.
     *
     * Le montant saisi par le visiteur n'est jamais pris tel quel : il est
     * borne au minimum regle en back-office et au reste a payer. Sans cette
     * borne, un acompte de 500 F bloquerait une place pour rien.
     *
     * @return array{0:int, 1:string}
     */
    private function montantAEncaisser(Reservation $reservation, array $data): array
    {
        $reste = $reservation->resteAPayer();

        if (($data['type_paiement'] ?? 'total') !== 'acompte' || ! \App\Models\Reglage::acompteActif()) {
            return [$reste, $reservation->montantPaye() > 0 ? 'solde' : 'total'];
        }

        $minimum = \App\Models\Reglage::acompteMinimum((int) $reservation->montant, (int) $reservation->nombre_personnes);
        $demande = (int) ($data['montant_acompte'] ?? 0);

        $montant = min($reste, max($minimum, $demande));

        // Un acompte qui couvre tout n'est plus un acompte.
        return [$montant, $montant >= $reste ? 'total' : 'acompte'];
    }

    /**
     * Refuse une date passee, archivee, complete, ou un groupe plus grand que
     * les places restantes.
     *
     * Le formulaire ne propose que des dates a venir, mais l'identifiant
     * voyage dans la requete : une page restee ouverte la veille, ou un lien
     * partage, suffit a viser une sortie qui n'est plus vendable. Les places
     * ne sont retirees qu'au paiement, ce controle evite seulement de faire
     * payer un groupe qui ne pourra pas embarquer.
     */
    private function verifierDisponibilite(?Croisiere $croisiere, int $personnes): void
    {
        if (! $croisiere) {
            return;
        }

        // Une sortie privée (privatisation, team building...) ne se vend pas
        // sur le site : seul son lien Découvrir permet de s'y enregistrer.
        if (! $croisiere->estEnBilletterie() || $croisiere->estArchivee() || $croisiere->estPassee()
            || in_array($croisiere->statut, ['annulee', 'terminee'], true)) {
            throw ValidationException::withMessages([
                'croisiere_id' => 'Cette croisiere n\'est plus ouverte a la reservation. Choisissez une autre date.',
            ]);
        }

        if ($croisiere->estComplete()) {
            throw ValidationException::withMessages([
                'croisiere_id' => 'Cette croisiere est complete. Choisissez une autre date.',
            ]);
        }

        $restantes = $croisiere->placesRestantes();

        if ($personnes > $restantes) {
            throw ValidationException::withMessages([
                'nombre_adultes' => 'Il ne reste que '.$restantes.' place'.($restantes > 1 ? 's' : '').' sur cette croisiere.',
            ]);
        }
    }

    private function reservationDeLaSession(Request $request): ?Reservation
    {
        $id = $request->session()->get(self::CLE_SESSION);

        return $id ? Reservation::find($id) : null;
    }

    private function valider(Request $request): array
    {
        $regles = array_merge([
            'croisiere_id' => ['nullable', 'integer', 'exists:croisieres,id'],
            'croisiere_libelle' => ['nullable', 'string', 'max:255'],

            // Le pass determine le tarif : il est exige des qu'une offre existe.
            'offre_id' => ['required', 'integer', 'exists:offres,id'],

            'nom' => ['required', 'string', 'max:120'],
            'prenom' => ['required', 'string', 'max:120'],
            'telephone' => ['required', 'string', 'max:40'],

            // L'adresse est desormais obligatoire : c'est par elle que partent
            // le recapitulatif et le QR code du billet d'embarquement.
            'email' => ['required', 'email', 'max:150'],

            'nombre_adultes' => ['required', 'integer', 'min:1', 'max:200'],
            'nombre_enfants' => ['required', 'integer', 'min:0', 'max:200'],
            'commentaire' => ['nullable', 'string', 'max:2000'],
            'code_promo' => ['nullable', 'string', 'max:40'],
        ], $this->reglesPaiement());

        $data = $request->validate($regles, $this->messages());

        // Garde-fou : le total annonce doit correspondre a la composition. Le
        // formulaire les garde synchronises, mais le montant se calculant sur
        // la composition, un ecart doit se voir plutot que se deviner.
        $total = (int) $request->input('nombre_personnes', 0);
        $somme = (int) $data['nombre_adultes'] + (int) $data['nombre_enfants'];

        if ($total > 0 && $total !== $somme) {
            throw ValidationException::withMessages([
                'nombre_personnes' => 'Le nombre de participants ne correspond pas a la composition du groupe.',
            ]);
        }

        return $data;
    }

    /** Champs du paiement, partages par la creation et la relance. */
    private function reglesPaiement(): array
    {
        $operateurs = array_column($this->gateway->operateurs(), 'cle');

        return [
            'paiement_reseau' => ['nullable', 'string', Rule::in($operateurs)],
            'paiement_telephone' => ['nullable', 'string', 'max:40'],
            'otp' => ['nullable', 'string', 'max:20'],
            // Acompte : le visiteur regle une partie maintenant et solde le
            // jour du depart. Le montant est reverifie cote serveur, jamais
            // pris tel quel.
            'type_paiement' => ['nullable', Rule::in(['total', 'acompte'])],
            'montant_acompte' => ['nullable', 'integer', 'min:0'],
        ];
    }

    private function messages(): array
    {
        return [
            'offre_id.required' => 'Choisissez un pass.',
            'nom.required' => 'Indiquez votre nom.',
            'prenom.required' => 'Indiquez vos prenoms.',
            'telephone.required' => 'Indiquez un numero de telephone.',
            'email.required' => 'Indiquez votre adresse email : le billet et son QR code y seront envoyes.',
            'email.email' => 'Cette adresse email ne semble pas valide.',
            'nombre_adultes.required' => 'Indiquez le nombre d\'adultes.',
            'nombre_adultes.min' => 'Il faut au moins un adulte dans le groupe.',
            'nombre_enfants.required' => 'Indiquez le nombre d\'enfants, zero si aucun.',
            'paiement_reseau.in' => 'Cet operateur Mobile Money n\'est pas disponible.',
        ];
    }

    /** Repli humain : conversation WhatsApp pre-remplie. */
    private function lienWhatsApp(Reservation $reservation): ?string
    {
        $numero = config('services.whatsapp.number');

        if (! $numero) {
            return null;
        }

        $lignes = array_filter([
            'Bonjour, je viens de faire une demande de reservation sur le site Sunset Tour.',
            'Reference : '.$reservation->reference,
            'Croisiere : '.($reservation->croisiere_libelle ?? 'a preciser'),
            'Nom : '.$reservation->nomComplet(),
            'Telephone : '.$reservation->telephone,
            'Pass : '.($reservation->pass_libelle ?? 'a preciser'),
            'Participants : '.$reservation->nombre_personnes.($reservation->compositionLibelle() ? ' ('.$reservation->compositionLibelle().')' : ''),
            $reservation->montant ? 'Montant : '.number_format($reservation->montant, 0, ',', ' ').' FCFA' : null,
        ]);

        return 'https://wa.me/'.$numero.'?text='.rawurlencode(implode(PHP_EOL, $lignes));
    }
}
