<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Services\PaymentGatewayService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Page « Solder mon paiement » (cahier des charges du 9 décembre 2026,
 * partie 5.2).
 *
 * Le client saisit le code reçu après son acompte, voit le récapitulatif de
 * sa réservation et règle le reste à payer par Mobile Money, y compris depuis
 * son téléphone à bord.
 *
 * Sécurité :
 *  - un code valide ouvre la réservation dans la SESSION, et les routes de
 *    paiement et de suivi ne visent que la réservation de la session : aucun
 *    identifiant ne voyage dans l'URL ;
 *  - cinq codes faux bloquent l'adresse IP pendant 15 minutes : 32^5 codes
 *    possibles et ce rythme rendent la devinette sans espoir ;
 *  - le montant encaissé est toujours le reste à payer recalculé en base.
 */
class SoldeController extends Controller
{
    public const CLE_SESSION = 'solde_reservation';

    private const ESSAIS = 5;

    private const BLOCAGE_SECONDES = 900;

    public function __construct(private PaymentGatewayService $gateway) {}

    public function show(Request $request): View
    {
        $reservation = $this->reservationDeLaSession($request);

        return view('pages.solder', [
            'reservation' => $reservation,
            'code' => $reservation?->code_paiement ?? Reservation::normaliserCode((string) $request->query('code', '')),
            'saisie' => (string) $request->query('code', ''),
            'paiementActif' => $this->gateway->estConfigure(),
            'operateurs' => $this->gateway->operateurs(),
            'acompte' => $reservation?->paiements()->reussis()->orderBy('created_at')->first(),
        ]);
    }

    public function valider(Request $request): RedirectResponse
    {
        $cle = 'solder:'.$request->ip();

        if (RateLimiter::tooManyAttempts($cle, self::ESSAIS)) {
            $minutes = (int) ceil(RateLimiter::availableIn($cle) / 60);

            return back()->withInput()->withErrors([
                'code' => "Trop d'essais. Pour votre sécurité, réessayez dans {$minutes} minute".($minutes > 1 ? 's' : '').'.',
            ]);
        }

        $request->validate(['code' => ['required', 'string', 'max:20']], ['code.required' => 'Saisissez votre code de paiement.']);

        $reservation = Reservation::where('code_paiement', Reservation::normaliserCode($request->input('code')))
            ->where('statut', '!=', 'annulee')
            ->first();

        if (! $reservation) {
            RateLimiter::hit($cle, self::BLOCAGE_SECONDES);

            return back()->withInput()->withErrors([
                'code' => "Ce code n'existe pas. Vérifiez-le ou contactez-nous.",
            ]);
        }

        $request->session()->put(self::CLE_SESSION, $reservation->id);

        return redirect()->route('solder');
    }

    /** Saisir un autre code. */
    public function quitter(Request $request): RedirectResponse
    {
        $request->session()->forget(self::CLE_SESSION);

        return redirect()->route('solder');
    }

    /** « Solder maintenant » : lance l'encaissement du reste à payer. */
    public function payer(Request $request): JsonResponse
    {
        $reservation = $this->reservationDeLaSession($request);

        if (! $reservation) {
            return response()->json(['ok' => false, 'erreur' => 'Votre session a expiré. Saisissez à nouveau votre code.'], 410);
        }

        if ($reservation->resteAPayer() <= 0) {
            return response()->json(['ok' => true, 'paiement' => ['mode' => 'payee']]);
        }

        $operateurs = array_column($this->gateway->operateurs(), 'cle');
        $donnees = $request->validate([
            'paiement_reseau' => ['required', Rule::in($operateurs)],
            'paiement_telephone' => ['required', 'string', 'max:40'],
            'otp' => ['nullable', 'string', 'max:20'],
        ], [
            'paiement_reseau.required' => 'Choisissez votre opérateur.',
            'paiement_telephone.required' => 'Indiquez le numéro qui va payer.',
        ]);

        if (! \App\Support\Telephone::estIvoirien($donnees['paiement_telephone'])) {
            $message = 'Le paiement Mobile Money se fait avec un numéro de Côte d\'Ivoire.';

            return response()->json([
                'ok' => false,
                'message' => $message,
                'errors' => ['paiement_telephone' => [$message]],
            ], 422);
        }

        if ($this->gateway->exigeOtp($donnees['paiement_reseau']) && blank($donnees['otp'] ?? null)) {
            return response()->json([
                'ok' => false,
                'message' => 'Saisissez le code de validation Orange Money.',
                'errors' => ['otp' => ['Saisissez le code de validation Orange Money.']],
            ], 422);
        }

        $resultat = $this->gateway->creerPaiement(
            $reservation,
            $donnees['paiement_reseau'],
            $donnees['paiement_telephone'],
            $donnees['otp'] ?? null,
            $reservation->resteAPayer(),
            'solde',
        );

        if (! ($resultat['ok'] ?? false)) {
            return response()->json(['ok' => true, 'paiement' => [
                'mode' => 'echec',
                'erreur' => $resultat['erreur'] ?? "Le paiement n'a pas abouti. Vous pouvez réessayer.",
            ]]);
        }

        return response()->json(['ok' => true, 'paiement' => $resultat]);
    }

    /** Suivi du paiement pendant que le client valide sur son téléphone. */
    public function statut(Request $request): JsonResponse
    {
        $reservation = $this->reservationDeLaSession($request);

        if (! $reservation) {
            return response()->json(['ok' => false, 'statut' => 'inconnu'], 410);
        }

        $statut = $this->gateway->statutPaiement($reservation);
        $reservation->refresh();

        return response()->json([
            'ok' => true,
            'statut' => $statut,
            'solde' => $reservation->estSoldee(),
        ]);
    }

    private function reservationDeLaSession(Request $request): ?Reservation
    {
        $id = $request->session()->get(self::CLE_SESSION);

        return $id ? Reservation::with('croisiere')->find($id) : null;
    }
}
