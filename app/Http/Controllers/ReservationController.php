<?php

namespace App\Http\Controllers;

use App\Models\Croisiere;
use App\Models\Offre;
use App\Models\Reservation;
use App\Services\NotificationReservation;
use App\Services\PaymentGatewayService;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function __construct(
        private PaymentGatewayService $gateway,
        private NotificationReservation $notifier,
    ) {}

    /**
     * Enregistre la demande de réservation.
     *
     * Si le gateway Ray Plus Money est configuré ET qu'un montant est calculable,
     * crée la facture et retourne {ok, payment_url, reference} → le wizard JS redirige.
     *
     * Sinon, retourne {ok, whatsapp_url, reference} → relais humain WhatsApp (comportement actuel).
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'croisiere_id'     => ['nullable', 'integer', 'exists:croisieres,id'],
            'croisiere_libelle' => ['nullable', 'string', 'max:255'],
            'offre_id'         => ['nullable', 'integer', 'exists:offres,id'],
            'nom'              => ['required', 'string', 'max:120'],
            'telephone'        => ['required', 'string', 'max:40'],
            'email'            => ['nullable', 'email', 'max:150'],
            'nombre_personnes' => ['required', 'integer', 'min:1', 'max:200'],
            'moyen_paiement'   => ['nullable', 'string', 'max:60'],
        ]);

        $croisiere = ! empty($data['croisiere_id']) ? Croisiere::find($data['croisiere_id']) : null;
        $offre     = ! empty($data['offre_id'])     ? Offre::find($data['offre_id'])         : null;

        $libelle = $data['croisiere_libelle']
            ?? ($croisiere ? $croisiere->titre.' · '.$croisiere->date_heure->translatedFormat('d F Y, H\hi') : null);

        // Calculer le montant si on a un pass
        $montant = null;
        if ($offre && $offre->prix_a_partir_de) {
            $montant = (int) $offre->prix_a_partir_de * (int) ($data['nombre_personnes'] ?? 1);
        }

        $reservation = Reservation::create([
            'reference'         => Reservation::genererReference(),
            'croisiere_id'      => $croisiere?->id,
            'croisiere_libelle' => $libelle,
            'nom'               => $data['nom'],
            'telephone'         => $data['telephone'],
            'email'             => $data['email'] ?? null,
            'nombre_personnes'  => $data['nombre_personnes'],
            'moyen_paiement'    => $data['moyen_paiement'] ?? null,
            'montant'           => $montant,
            'statut'            => 'en_attente',
            'source'            => 'site',
        ]);

        // Récapitulatif au client (avec son QR code) et copie interne. L'envoi
        // est volontairement placé avant la redirection de paiement : le client
        // qui abandonne au moment de payer a quand même la trace de sa demande.
        $this->notifier->envoyer($reservation);

        // Tenter le paiement en ligne si le gateway est actif ET qu'on a un montant
        if ($montant && $montant > 0 && $this->gateway->estConfigure()) {
            $paymentUrl = $this->gateway->creerFacture($reservation);
            if ($paymentUrl) {
                return response()->json([
                    'ok'          => true,
                    'reference'   => $reservation->reference,
                    'payment_url' => $paymentUrl,
                ]);
            }
            // Échec de la création de facture → fallback WhatsApp silencieux
        }

        // Fallback : relais humain WhatsApp
        $numero = config('services.whatsapp.number');
        $lignes = [
            'Bonjour, je viens de faire une demande de réservation sur le site Sunset Tour.',
            'Référence : '.$reservation->reference,
            'Croisière : '.($libelle ?? 'à préciser'),
            'Nom : '.$reservation->nom,
            'Téléphone : '.$reservation->telephone,
            'Nombre de personnes : '.$reservation->nombre_personnes,
            'Moyen de paiement souhaité : '.($reservation->moyen_paiement ?? 'à préciser'),
        ];

        $whatsappUrl = $numero
            ? 'https://wa.me/'.$numero.'?text='.rawurlencode(implode("\n", $lignes))
            : null;

        return response()->json([
            'ok'           => true,
            'reference'    => $reservation->reference,
            'whatsapp_url' => $whatsappUrl,
        ]);
    }
}
