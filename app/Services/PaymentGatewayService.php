<?php

namespace App\Services;

use App\Models\Reservation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Intégration Ray Plus Money (RAYPLUSMONEY).
 * Base URL : https://app.rayplusmoney.com
 *
 * Endpoints Payin (Redirect) :
 * - POST /pay/v01/redirect/checkout-invoice/create → response_text = URL paiement, token = JWT
 * - GET  /pay/v01/redirect/checkout-invoice/confirm?invoiceToken=TOKEN → status: pending|completed|notcompleted
 *
 * Réponse standard :
 *  { response_code: "00"|"01", token: "JWT", response_text: "URL ou message", description: "...", customdata: {...} }
 *
 * Réseaux Mobile Money CI :
 *  Orange Money = 16 (OTP requis), MTN MoMo = 13, Wave = 39, Moov = 14
 */
class PaymentGatewayService
{
    private string $baseUrl;
    private string $apiKey;
    private string $apiToken;

    // Mapping des libellés vers les network_id Ray Plus Money
    private const NETWORK_MAP = [
        'Orange Money' => 16,
        'MTN Money'    => 13,
        'Wave'         => 39,
        'Moov Money'   => 14,
    ];

    public function __construct()
    {
        $this->baseUrl = rtrim(config('services.payment.base_url', 'https://app.rayplusmoney.com'), '/');
        $this->apiKey  = config('services.payment.api_key', '');
        $this->apiToken = config('services.payment.api_token', '');
    }

    /**
     * Crée une facture Payin (Redirect) et retourne l'URL de la page de paiement Ray Plus Money.
     * Null si le gateway n'est pas configuré ou si l'appel échoue.
     */
    public function creerFacture(Reservation $reservation): ?string
    {
        if (! $this->estConfigure()) {
            return null;
        }

        try {
            $returnUrl = route('reservation.payment-return', ['invoiceToken' => '__TOKEN__']);
            // Ray Plus Money injecte le token dans l'URL de retour ; on passe un placeholder
            // que le gateway remplace ou qu'on récupère via le token dans la query string.

            $payload = [
                'commande' => [
                    'invoice' => [
                        'items' => [
                            [
                                'name'        => $this->obtenirLibelle($reservation),
                                'description' => 'Croisière lagunaire Sunset Tour',
                                'quantity'    => 1,
                                'unit_price'  => (int) $reservation->montant,
                                'total_price' => (int) $reservation->montant,
                            ],
                        ],
                        'total_amount'       => (int) $reservation->montant,
                        'devise'             => 'XOF',
                        'description'        => 'Réservation '.$reservation->reference.' · Sunset Tour',
                        'customer'           => $this->extraireTelephone($reservation->telephone ?? ''),
                        'customer_firstname'  => $reservation->nom,
                        'customer_email'     => $reservation->email ?? '',
                        'external_id'        => $reservation->reference,
                        'network'            => $this->reseau($reservation->moyen_paiement ?? ''),
                    ],
                    'store' => [
                        'name'        => 'Sunset Tour',
                        'website_url' => config('app.url'),
                    ],
                    'actions' => [
                        'cancel_url'           => route('reservation.payment-cancel'),
                        // On passe les deux variantes pour compatibilité (PDF vs Postman collection)
                        'return_url'           => route('reservation.payment-return'),
                        'returnurl'            => route('reservation.payment-return'),
                        'callback_url'         => route('webhooks.payment'),
                        'callback_url_method'  => 'post_json',
                        'callbackurl__method'  => 'post_json',
                    ],
                    'custom_data' => [
                        'transaction_id' => $reservation->reference,
                        'ref'            => $reservation->reference,
                    ],
                ],
            ];

            $response = Http::withHeaders([
                'Authorization' => 'Bearer '.$this->apiToken,
                'Apikey'        => $this->apiKey,
                'Accept'        => 'application/json',
                'Content-Type'  => 'application/json',
            ])->timeout(20)->post($this->baseUrl.'/pay/v01/redirect/checkout-invoice/create', $payload);

            $data = $response->json();

            Log::info('Ray Plus Money: create invoice', [
                'status'        => $response->status(),
                'response_code' => $data['response_code'] ?? null,
            ]);

            // response_code "00" = accepté, token = JWT, response_text = URL de la page de paiement
            if (($data['response_code'] ?? null) === '00') {
                $checkoutUrl = $data['response_text'] ?? null;
                $invoiceToken = $data['token'] ?? null;

                // Stocker le token JWT pour le retrouver lors de la confirmation
                if ($invoiceToken) {
                    $reservation->update(['paiement_reference' => $invoiceToken]);
                }

                if ($checkoutUrl && filter_var($checkoutUrl, FILTER_VALIDATE_URL)) {
                    return $checkoutUrl;
                }

                Log::warning('Ray Plus Money: response_text is not a valid URL', ['response_text' => $checkoutUrl]);
                return null;
            }

            // `description` revient souvent vide sur un rejet : le motif réel est
            // dans `response_text`, sinon dans le corps brut.
            Log::error('Ray Plus Money: invoice rejected', [
                'response_code' => $data['response_code'] ?? 'n/a',
                'response_text' => $data['response_text'] ?? 'n/a',
                'description'   => $data['description'] ?? 'n/a',
                'corps'         => mb_substr($response->body(), 0, 1000),
            ]);

            return null;
        } catch (\Throwable $e) {
            Log::error('Ray Plus Money: exception on create', ['message' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * Vérifie le statut d'un paiement via l'invoiceToken (JWT).
     * Met à jour la réservation en base si completed.
     * Appelé depuis le callback de retour visiteur.
     */
    public function confirmerPaiement(string $invoiceToken): bool
    {
        if (! $this->estConfigure()) {
            return false;
        }

        // Le jeton est la clé de recherche : seule une réservation dont nous avons
        // nous-mêmes émis la facture peut être confirmée par cette voie.
        $reservation = Reservation::where('paiement_reference', $invoiceToken)->first();
        if (! $reservation) {
            Log::warning('Ray Plus Money: confirm sur un jeton inconnu');
            return false;
        }

        if (! $this->paiementValide($this->confirmerPaiementApi($invoiceToken), $reservation)) {
            return false;
        }

        $this->marquerPayee($reservation, $invoiceToken);

        return true;
    }

    /**
     * Appel pur à l'API de confirmation : retourne le corps décodé, sans effet de bord
     * sur la base. Sert de source de vérité pour la vérification croisée anti-fraude.
     */
    private function confirmerPaiementApi(string $invoiceToken): ?array
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer '.$this->apiToken,
                'Apikey'        => $this->apiKey,
                'Accept'        => 'application/json',
            ])->timeout(15)->get(
                $this->baseUrl.'/pay/v01/redirect/checkout-invoice/confirm',
                ['invoiceToken' => $invoiceToken]
            );

            $data = $response->json();

            Log::info('Ray Plus Money: API confirm', [
                'token'  => substr($invoiceToken, 0, 12).'…',
                'status' => $data['status'] ?? 'unknown',
            ]);

            return is_array($data) ? $data : null;
        } catch (\Throwable $e) {
            Log::error('Ray Plus Money: exception on API confirm', ['message' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * Un encaissement n'est accepté que si l'API dit "completed" ET que le montant
     * réellement encaissé couvre le montant attendu : le statut seul ne protège pas
     * d'un paiement partiel ou d'un montant altéré sur la page de checkout.
     */
    private function paiementValide(?array $data, Reservation $reservation): bool
    {
        if (($data['status'] ?? '') !== 'completed') {
            return false;
        }

        $attendu = (int) $reservation->montant;
        $paye    = $this->montantPaye($data);

        if ($paye === null) {
            Log::warning('Ray Plus Money: confirm sans montant, contrôle impossible', [
                'reference' => $reservation->reference,
            ]);

            return true;
        }

        if ($attendu > 0 && $paye < $attendu) {
            Log::error('Ray Plus Money: montant encaissé inférieur au montant attendu', [
                'reference' => $reservation->reference,
                'attendu'   => $attendu,
                'paye'      => $paye,
            ]);

            return false;
        }

        return true;
    }

    /** Montant encaissé tel que renvoyé par l'API de confirmation, si elle le fournit. */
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
     * Traite le webhook POST envoyé par Ray Plus Money après paiement.
     *
     * Sécurité anti-fraude : on ne fait jamais confiance au seul payload reçu.
     * Si le payload contient un token, on rappelle l'API de confirmation côté serveur
     * (vérification croisée) avant de valider quoi que ce soit en base.
     */
    public function traiterWebhook(array $data): bool
    {
        try {
            // Le payload complet peut porter des données personnelles : hors debug on
            // ne trace que ce qui sert au diagnostic.
            Log::info('Ray Plus Money webhook', config('app.debug')
                ? ['data' => $data]
                : ['status' => $data['status'] ?? null]);

            // Extraire la référence interne depuis custom_data (plusieurs formes possibles)
            $reference = $data['custom_data']['transaction_id']
                ?? $data['custom_data']['ref']
                ?? $data['customdata']['transaction_id']
                ?? $data['customdata']['ref']
                ?? null;

            if (! $reference) {
                Log::warning('Ray Plus Money webhook: no reference found');
                return false;
            }

            $reservation = Reservation::where('reference', $reference)->first();
            if (! $reservation) {
                Log::warning('Ray Plus Money webhook: reservation not found', ['reference' => $reference]);
                return false;
            }

            $statusPayload = $data['status'] ?? 'pending';

            // Ignorer si le webhook indique que le paiement n'est pas terminé
            if ($statusPayload === 'notcompleted') {
                $reservation->update(['paiement_statut' => 'echec']);
                Log::info('Ray Plus Money: payment notcompleted', ['reference' => $reference]);
                return false;
            }

            if ($statusPayload !== 'completed') {
                // "pending" ou valeur inconnue : on attend le prochain webhook
                return true;
            }

            // Le jeton de vérification est TOUJOURS celui stocké lors de creerFacture(),
            // jamais celui du payload : sinon un tiers détenant le jeton d'un paiement
            // réel qui lui appartient pourrait le rejouer sur la réservation d'un autre
            // et la faire passer en "payée" sans avoir rien versé pour elle.
            $invoiceToken = $reservation->paiement_reference;
            if (! $invoiceToken) {
                Log::warning('Ray Plus Money webhook: aucune facture émise pour cette référence', [
                    'reference' => $reference,
                ]);
                return false;
            }

            if (! empty($data['token']) && ! hash_equals($invoiceToken, (string) $data['token'])) {
                Log::warning('Ray Plus Money webhook: jeton du payload ≠ jeton de la facture', [
                    'reference' => $reference,
                ]);
                return false;
            }

            // Payload dit "completed" : vérification croisée obligatoire côté serveur
            // pour éviter qu'un acteur malveillant ne forge un webhook de succès.
            if (! $this->paiementValide($this->confirmerPaiementApi($invoiceToken), $reservation)) {
                Log::warning('Ray Plus Money: webhook says completed but API confirm says NOT', [
                    'reference' => $reference,
                ]);
                return false;
            }

            $this->marquerPayee($reservation, $invoiceToken);
            return true;
        } catch (\Throwable $e) {
            Log::error('Ray Plus Money webhook: exception', ['message' => $e->getMessage()]);
            return false;
        }
    }

    /**
     * Le gateway est opérationnel si les clés sont renseignées.
     */
    public function estConfigure(): bool
    {
        return ! empty($this->apiKey) && ! empty($this->apiToken);
    }

    // ─── Privé ────────────────────────────────────────────────────────────────

    private function marquerPayee(Reservation $reservation, ?string $token): void
    {
        // Le webhook et le retour visiteur arrivent souvent en même temps : sans verrou
        // les deux passent le test d'idempotence et les places sont décomptées deux fois.
        DB::transaction(function () use ($reservation, $token) {
            $verrouillee = Reservation::whereKey($reservation->getKey())->lockForUpdate()->first();

            if (! $verrouillee || $verrouillee->paiement_statut === 'payee') {
                return;
            }

            $verrouillee->update([
                'paiement_statut'    => 'payee',
                'paiement_reference' => $token ?? $verrouillee->paiement_reference,
                'statut'             => 'confirmee',
            ]);

            if ($verrouillee->croisiere && $verrouillee->nombre_personnes > 0) {
                $verrouillee->croisiere->increment('places_reservees', $verrouillee->nombre_personnes);
            }

            Log::info('Reservation marked as paid', ['reference' => $verrouillee->reference]);
        });

        $reservation->refresh();
    }

    /** Numéro de réseau Ray Plus Money selon le moyen de paiement choisi. */
    private function reseau(string $moyen): ?int
    {
        foreach (self::NETWORK_MAP as $label => $id) {
            if (str_contains($moyen, $label)) {
                return $id;
            }
        }
        return null;
    }

    /** Numéro de téléphone au format international sans "+" ni espaces : "22507XXXXXXXX". */
    private function extraireTelephone(string $input): string
    {
        $clean = ltrim(preg_replace('/[^0-9+]/', '', $input), '+');

        if (str_starts_with($clean, '225')) {
            return $clean;
        }

        // En Côte d'Ivoire le zéro initial fait partie du numéro et se conserve
        // après l'indicatif : +225 07 11 11 16 26 s'écrit 2250711111626. Le
        // retirer, comme le veut l'usage européen, produit un numéro invalide
        // que la passerelle rejette.
        if (preg_match('/^\d{8,10}$/', $clean)) {
            return '225'.$clean;
        }

        return $clean;
    }

    /** Libellé de la facture (≤ 80 car pour l'affichage sur la page Ray Plus Money). */
    private function obtenirLibelle(Reservation $reservation): string
    {
        $titre = $reservation->croisiere?->titre ?? ($reservation->croisiere_libelle ?? 'Croisière');
        return mb_substr('Pass '.$titre.' · '.$reservation->reference, 0, 80);
    }
}
