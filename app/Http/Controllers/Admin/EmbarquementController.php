<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Contrôle des billets à l'embarquement.
 *
 * Trois façons d'arriver sur un billet, pour que le poste de contrôle ne soit
 * jamais bloqué : scanner le QR (la caméra ouvre directement la page du
 * billet), scanner depuis cette page, ou saisir la référence à la main quand
 * le téléphone du client est déchargé.
 */
class EmbarquementController extends Controller
{
    public function index(): View
    {
        return view('admin.embarquement.index', [
            'embarquesDuJour' => Reservation::whereDate('embarque_le', today())
                ->orderByDesc('embarque_le')
                ->take(25)
                ->get(),
            'attendus' => Reservation::where('statut', 'confirmee')
                ->whereNull('embarque_le')
                ->orderByDesc('created_at')
                ->take(10)
                ->get(),
        ]);
    }

    /**
     * Retrouve un billet depuis une saisie libre.
     *
     * L'agent peut coller l'URL complète lue par un lecteur de QR, taper la
     * référence avec ou sans son préfixe, en minuscules ou non. Tout ramène au
     * même billet : à quai, personne n'a le temps de respecter un format.
     */
    public function rechercher(Request $request): RedirectResponse
    {
        $saisie = trim((string) $request->input('recherche'));

        if ($saisie === '') {
            return back()->withErrors(['recherche' => 'Saisissez une référence ou scannez un billet.']);
        }

        // URL de billet collée telle quelle.
        if (preg_match('#/billet/([0-9a-f]{40})#i', $saisie, $m)) {
            $reservation = Reservation::where('qr_token', strtolower($m[1]))->first();
        } else {
            $jeton = strtolower($saisie);
            $reference = strtoupper($saisie);

            // Référence tapée sans son préfixe ("8F3K2" pour "ST-8F3K2").
            if (! str_starts_with($reference, 'ST-')) {
                $reference = 'ST-'.$reference;
            }

            $reservation = Reservation::where('qr_token', $jeton)
                ->orWhere('reference', $reference)
                ->first();
        }

        if (! $reservation) {
            return back()
                ->withInput()
                ->withErrors(['recherche' => 'Aucun billet ne correspond à « '.$saisie.' ».']);
        }

        return redirect()->route('billet', $reservation->qrToken());
    }

    public function valider(Reservation $reservation): RedirectResponse
    {
        if ($reservation->statut !== 'confirmee') {
            return back()->withErrors([
                'embarquement' => 'Cette réservation est '.mb_strtolower($reservation->statutLibelle())
                    .'. Confirmez-la avant de valider l\'embarquement.',
            ]);
        }

        $premier = $reservation->marquerEmbarque(Auth::user()?->name);

        return back()->with('success', $premier
            ? 'Embarquement validé pour '.$reservation->nom.'.'
            : 'Ce billet avait déjà été validé le '.$reservation->embarque_le->translatedFormat('d/m/Y à H\hi').'.');
    }

    public function annuler(Reservation $reservation): RedirectResponse
    {
        $reservation->annulerEmbarquement();

        return back()->with('success', 'Embarquement annulé : le billet redevient valable.');
    }
}
