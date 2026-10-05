<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Services\QrCodeService;
use Illuminate\View\View;

/**
 * Page publique du billet, cible du QR code.
 *
 * Elle est publique à dessein : c'est l'URL que le client scanne depuis son
 * propre email, et la lui faire passer par un écran de connexion n'aurait pas
 * de sens. Le jeton tient lieu de clé, et la page n'expose que ce que le
 * porteur du billet connaît déjà.
 *
 * Quand un membre de l'équipe est connecté au back-office, la même page affiche
 * en plus le bouton de validation d'embarquement : un seul QR sert donc au
 * client et au contrôle à quai.
 */
class BilletController extends Controller
{
    public function show(string $token, QrCodeService $qr): View
    {
        $reservation = Reservation::where('qr_token', $token)->firstOrFail();

        return view('pages.billet', [
            'reservation' => $reservation,
            'qrDataUri' => $qr->disponible() ? $this->dataUriSilencieux($qr, $reservation) : null,
        ]);
    }

    /** Le billet reste lisible même si la génération d'image échoue. */
    private function dataUriSilencieux(QrCodeService $qr, Reservation $reservation): ?string
    {
        try {
            return $qr->dataUri($reservation->urlBillet(), 460);
        } catch (\Throwable) {
            return null;
        }
    }
}
