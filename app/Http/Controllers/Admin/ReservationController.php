<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Services\NotificationReservation;
use App\Services\QrCodeService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReservationController extends Controller
{
    public function index(Request $request)
    {
        $statut = $request->query('statut');

        $reservations = Reservation::parStatut($statut)
            ->recentes()
            ->paginate(20)
            ->withQueryString();

        $compteurs = [
            'toutes' => Reservation::count(),
            'en_attente' => Reservation::where('statut', 'en_attente')->count(),
            'confirmee' => Reservation::where('statut', 'confirmee')->count(),
            'annulee' => Reservation::where('statut', 'annulee')->count(),
        ];

        return view('admin.reservations.index', compact('reservations', 'compteurs', 'statut'));
    }

    public function show(Reservation $reservation, QrCodeService $qr)
    {
        // Le billet est affiche dans la fiche : l'equipe peut le montrer ou le
        // reimprimer sans passer par la boite mail du client.
        $qrDataUri = null;

        if ($qr->disponible()) {
            try {
                $qrDataUri = $qr->dataUri($reservation->urlBillet(), 400);
            } catch (\Throwable) {
                $qrDataUri = null;
            }
        }

        return view('admin.reservations.show', compact('reservation', 'qrDataUri'));
    }

    public function update(Request $request, Reservation $reservation)
    {
        $data = $request->validate([
            'statut' => ['required', Rule::in(array_keys(Reservation::STATUTS))],
            'montant' => ['nullable', 'integer', 'min:0'],
            'moyen_paiement' => ['nullable', 'string', 'max:60'],
            'paiement_statut' => ['required', Rule::in(['non_paye', 'en_cours', 'paye'])],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $ancienStatut = $reservation->statut;
        $reservation->update($data);
        $this->synchroniserPlaces($reservation, $ancienStatut, $data['statut']);

        $message = 'Réservation mise à jour.';

        // Passage en « confirmée » : le client reçoit son billet définitif.
        // L'envoi ne conditionne pas la mise à jour, déjà enregistrée au-dessus.
        if ($ancienStatut !== 'confirmee' && $data['statut'] === 'confirmee') {
            $rapport = app(NotificationReservation::class)->envoyer($reservation, confirmation: true);
            $message .= $rapport['client']
                ? ' Billet de confirmation envoyé au client.'
                : ' Le billet n\'a pas pu partir : '.($rapport['erreurs'][0] ?? 'raison inconnue');
        }

        return redirect()
            ->route('admin.reservations.show', $reservation)
            ->with('success', $message);
    }

    public function destroy(Reservation $reservation)
    {
        // Si elle était confirmée, on relâche les places avant suppression.
        if ($reservation->statut === 'confirmee' && $reservation->croisiere) {
            $croisiere = $reservation->croisiere;
            $croisiere->places_reservees = max(0, $croisiere->places_reservees - $reservation->nombre_personnes);
            $croisiere->save();
        }

        $reservation->delete();

        return redirect()
            ->route('admin.reservations.index')
            ->with('success', 'Réservation supprimée.');
    }

    /**
     * Facture imprimable (Ctrl+P → PDF). Version « proforma » tant que le paiement
     * n'est pas encaissé ; devient une facture définitive une fois marquée payée.
     */
    public function facture(Reservation $reservation)
    {
        return view('admin.reservations.facture', compact('reservation'));
    }

    /**
     * Renvoie le récapitulatif et le billet, à la demande.
     *
     * Sert quand le client a perdu l'email, s'est trompé d'adresse (corrigée
     * depuis dans la fiche) ou quand l'envoi initial a échoué.
     */
    public function renvoyerRecap(Reservation $reservation, NotificationReservation $notifier)
    {
        $rapport = $notifier->envoyer($reservation, confirmation: $reservation->statut === 'confirmee');

        $parties = [$rapport['client']
            ? 'Récapitulatif envoyé au client.'
            : 'Récapitulatif non envoyé au client.'];

        if ($rapport['interne'] > 0) {
            $parties[] = $rapport['interne'].' copie interne envoyée.';
        }

        foreach ($rapport['erreurs'] as $erreur) {
            $parties[] = $erreur;
        }

        return back()->with($rapport['client'] ? 'success' : 'error', implode(' ', $parties));
    }

    /**
     * Ajuste les places réservées de la croisière liée selon la transition de statut
     * (confirmée = on réserve les places ; retour en arrière = on les relâche).
     */
    protected function synchroniserPlaces(Reservation $reservation, string $avant, string $apres): void
    {
        $croisiere = $reservation->croisiere;
        if (! $croisiere) {
            return;
        }

        $confirmeeAvant = $avant === 'confirmee';
        $confirmeeApres = $apres === 'confirmee';

        if (! $confirmeeAvant && $confirmeeApres) {
            $croisiere->places_reservees = min(
                $croisiere->capacite_totale,
                $croisiere->places_reservees + $reservation->nombre_personnes
            );
            $croisiere->save();
        } elseif ($confirmeeAvant && ! $confirmeeApres) {
            $croisiere->places_reservees = max(0, $croisiere->places_reservees - $reservation->nombre_personnes);
            $croisiere->save();
        }
    }
}
