<?php

namespace App\Services;

use App\Mail\RecapitulatifAdmin;
use App\Mail\RecapitulatifClient;
use App\Models\Reglage;
use App\Models\Reservation;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * Envoi des récapitulatifs de réservation.
 *
 * Règle de fond : **aucun échec d'email ne doit faire échouer une réservation**.
 * Le visiteur a rempli le formulaire, sa demande est en base, le reste est du
 * confort. Toutes les erreurs sont donc journalisées et avalées, et la méthode
 * rend un compte-rendu que l'appelant peut afficher en back-office.
 */
class NotificationReservation
{
    public function __construct(private QrCodeService $qr) {}

    /**
     * @return array{client: bool, interne: int, erreurs: list<string>}
     */
    public function envoyer(Reservation $reservation, bool $confirmation = false): array
    {
        $rapport = ['client' => false, 'interne' => 0, 'erreurs' => []];

        $png = $this->qrPng($reservation, $rapport);

        $emailClient = filter_var((string) $reservation->email, FILTER_VALIDATE_EMAIL)
            ? $reservation->email
            : null;

        if ($emailClient) {
            try {
                Mail::to($emailClient)->send(new RecapitulatifClient($reservation, $png, $confirmation));
                $reservation->forceFill(['recap_envoye_le' => now()])->save();
                $rapport['client'] = true;
            } catch (\Throwable $e) {
                $rapport['erreurs'][] = 'Client : '.$e->getMessage();
                Log::warning('Récapitulatif client non envoyé', [
                    'reservation' => $reservation->reference,
                    'erreur' => $e->getMessage(),
                ]);
            }
        } else {
            $rapport['erreurs'][] = 'Le client n\'a pas laissé d\'adresse email.';
        }

        // Un seul message pour toutes les adresses internes, pas un par adresse :
        // l'envoi est synchrone pendant que le visiteur attend la réponse du
        // formulaire, et chaque message en plus, c'est un aller-retour SMTP de
        // plus avant que la page ne réponde.
        $internes = Reglage::emailsNotification();

        if ($internes !== []) {
            try {
                Mail::to($internes)->send(new RecapitulatifAdmin($reservation, $png));
                $rapport['interne'] = count($internes);
            } catch (\Throwable $e) {
                $rapport['erreurs'][] = 'Copie interne : '.$e->getMessage();
                Log::warning('Copie interne non envoyée', [
                    'reservation' => $reservation->reference,
                    'destinataires' => $internes,
                    'erreur' => $e->getMessage(),
                ]);
            }
        }

        return $rapport;
    }

    /**
     * PNG du QR code, ou null si la génération échoue : mieux vaut un email sans
     * image qu'aucun email, la référence écrite en clair restant exploitable à
     * l'embarquement.
     */
    private function qrPng(Reservation $reservation, array &$rapport): ?string
    {
        if (! $this->qr->disponible()) {
            $rapport['erreurs'][] = 'Générateur de QR code indisponible sur ce serveur.';

            return null;
        }

        try {
            return $this->qr->png($reservation->urlBillet(), 520);
        } catch (\Throwable $e) {
            $rapport['erreurs'][] = 'QR code : '.$e->getMessage();
            Log::warning('QR code non généré', [
                'reservation' => $reservation->reference,
                'erreur' => $e->getMessage(),
            ]);

            return null;
        }
    }
}
