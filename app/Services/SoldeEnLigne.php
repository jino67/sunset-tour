<?php

namespace App\Services;

use App\Mail\CodePaiementClient;
use App\Mail\RecuSoldeClient;
use App\Models\Reservation;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * Solde du paiement en ligne grâce à un code (cahier des charges du 9
 * décembre 2026, partie 5).
 *
 * Deux moments comptent :
 *  - l'acompte encaissé : la réservation reçoit son code, et le client le
 *    reçoit par e-mail et par WhatsApp ;
 *  - le solde encaissé : la réservation passe « Soldé » et le client reçoit
 *    son reçu final.
 *
 * Les deux s'appellent après chaque versement, qu'il vienne de la passerelle
 * ou d'un agent au quai : la méthode {@see apresVersement()} décide seule de
 * ce qu'il y a à faire, et ne fait rien deux fois.
 *
 * Aucun envoi ne fait échouer un encaissement : tout est journalisé.
 */
class SoldeEnLigne
{
    /**
     * @param  string|null  $par  qui a encaissé : le nom d'un agent, ou null pour un paiement en ligne
     */
    public function apresVersement(Reservation $reservation, ?string $par = null): void
    {
        $reservation->refresh();

        if ($reservation->estSoldee()) {
            // Reçu final seulement après un acompte : un paiement complet en une
            // fois a déjà reçu son billet, qui vaut récapitulatif.
            if ($reservation->solde_le === null && $reservation->paiements()->reussis()->count() > 1) {
                $reservation->forceFill([
                    'solde_le' => now(),
                    'solde_par' => $par ?? 'En ligne',
                ])->save();
                $this->envoyerRecu($reservation);
            }

            return;
        }

        if ($reservation->montantPaye() > 0 && $reservation->code_paiement === null) {
            $this->attribuerCode($reservation);
            $this->envoyerCode($reservation);
        }
    }

    /** Donne un code à la réservation si elle n'en a pas, et le rend. */
    public function attribuerCode(Reservation $reservation): string
    {
        if ($reservation->code_paiement) {
            return $reservation->code_paiement;
        }

        // L'index unique tranche si deux versements arrivent ensemble : le
        // second échoue à l'écriture et relit le code du premier.
        for ($essai = 0; $essai < 3; $essai++) {
            try {
                $code = Reservation::genererCodePaiement();
                $lignes = Reservation::whereKey($reservation->getKey())
                    ->whereNull('code_paiement')
                    ->update(['code_paiement' => $code]);
                $reservation->refresh();

                if ($lignes === 1 || $reservation->code_paiement) {
                    return (string) $reservation->code_paiement;
                }
            } catch (QueryException) {
                // collision : nouvel essai
            }
        }

        return (string) $reservation->code_paiement;
    }

    /**
     * Envoie le code par e-mail et par WhatsApp. Rend ce qui est parti, pour
     * le message du back-office.
     *
     * @return array{email: bool, whatsapp: bool}
     */
    public function envoyerCode(Reservation $reservation): array
    {
        $rapport = ['email' => false, 'whatsapp' => false];

        if (! $reservation->code_paiement) {
            return $rapport;
        }

        if (filter_var((string) $reservation->email, FILTER_VALIDATE_EMAIL)) {
            try {
                Mail::to($reservation->email)->send(new CodePaiementClient($reservation));
                $rapport['email'] = true;
            } catch (\Throwable $e) {
                Log::warning('Code de paiement non envoyé par e-mail', [
                    'reservation' => $reservation->reference,
                    'erreur' => $e->getMessage(),
                ]);
            }
        }

        $rapport['whatsapp'] = $this->envoyerWhatsApp($reservation);

        if ($rapport['email'] || $rapport['whatsapp']) {
            $reservation->forceFill(['code_envoye_le' => now()])->save();
        }

        return $rapport;
    }

    public function envoyerRecu(Reservation $reservation): bool
    {
        if (! filter_var((string) $reservation->email, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        try {
            Mail::to($reservation->email)->send(new RecuSoldeClient($reservation));

            return true;
        } catch (\Throwable $e) {
            Log::warning('Reçu de solde non envoyé', [
                'reservation' => $reservation->reference,
                'erreur' => $e->getMessage(),
            ]);

            return false;
        }
    }

    /**
     * Message WhatsApp du code. Un message à l'initiative de l'entreprise doit
     * passer par un modèle approuvé par Meta : il est créé par
     * `php artisan whatsapp:modeles --soumettre`, et son identifiant va dans
     * WHATSAPP_MODELE_CODE_PAIEMENT. Tant qu'il manque, seul l'e-mail part.
     */
    private function envoyerWhatsApp(Reservation $reservation): bool
    {
        $modele = (string) config('services.whatsapp.modeles.code_paiement');
        $numero = self::numeroInternational((string) $reservation->telephone);

        if ($modele === '' || $numero === null || blank(config('services.twilio.sid'))) {
            return false;
        }

        try {
            app(WhatsAppService::class)->envoyerContenu($numero, $modele, [
                '1' => trim($reservation->prenom.' '.$reservation->nom) ?: 'cher client',
                '2' => (string) $reservation->code_paiement,
                '3' => number_format($reservation->resteAPayer(), 0, ',', ' ').' FCFA',
            ]);

            return true;
        } catch (\Throwable $e) {
            Log::warning('Code de paiement non envoyé par WhatsApp', [
                'reservation' => $reservation->reference,
                'erreur' => $e->getMessage(),
            ]);

            return false;
        }
    }

    /**
     * Numéro ivoirien au format international sans « + » : 2250711111626. Le
     * zéro initial se conserve après l'indicatif.
     */
    public static function numeroInternational(string $telephone): ?string
    {
        $chiffres = preg_replace('/\D/', '', $telephone) ?? '';

        if (str_starts_with($chiffres, '00')) {
            $chiffres = substr($chiffres, 2);
        }
        if (strlen($chiffres) === 10) {
            $chiffres = '225'.$chiffres;
        }

        return strlen($chiffres) >= 11 ? $chiffres : null;
    }
}
