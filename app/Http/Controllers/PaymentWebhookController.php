<?php

namespace App\Http\Controllers;

use App\Services\PaymentGatewayService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PaymentWebhookController extends Controller
{
    private PaymentGatewayService $gateway;

    public function __construct(PaymentGatewayService $gateway)
    {
        $this->gateway = $gateway;
    }

    /**
     * Webhook du gateway (callback asynchrone après paiement).
     * Route: POST /webhooks/payment (exempt CSRF dans bootstrap/app.php).
     */
    public function webhook(Request $request): Response
    {
        // Aucune signature n'est fournie par Ray Plus Money à ce jour : l'authenticité
        // du message n'est donc jamais présumée. Le payload ne sert qu'à désigner la
        // réservation ; le statut réel est toujours relu côté serveur via l'API de
        // confirmation (voir PaymentGatewayService::traiterWebhook).
        $success = $this->gateway->traiterWebhook($request->all());

        return response('OK', $success ? 200 : 422);
    }

    /**
     * Retour du visiteur après paiement.
     *
     * En paiement direct le client ne quitte normalement pas le site : cette
     * route reste nécessaire pour les opérateurs qui ouvrent leur application
     * (Wave) et renvoient ensuite vers le site, et parce que l'URL de retour
     * fait partie du contrat de la passerelle.
     *
     * Route: GET /reservation/payment-return?invoiceToken=...
     */
    public function paymentReturn(Request $request)
    {
        $invoiceToken = $request->query('invoiceToken');
        if (! $invoiceToken) {
            return redirect()->route('reservation')->with('error', 'Token manquant.');
        }

        // Le jeton désigne la réservation ; l'état réel est relu auprès de l'API.
        $isPaid = $this->gateway->confirmerParJeton($invoiceToken);

        // Retour d'un paiement lancé depuis « Solder mon paiement » : on y
        // revient, c'est là que s'affichent le récapitulatif et la confirmation.
        if ($request->session()->has(SoldeController::CLE_SESSION)) {
            return redirect()->route('solder')->with($isPaid ? 'solde_succes' : 'solde_erreur', $isPaid
                ? 'Félicitations ! Votre paiement est soldé.'
                : "Le paiement n'a pas abouti. Vous pouvez réessayer.");
        }

        if ($isPaid) {
            return redirect()->route('reservation')->with('success', 'Paiement confirmé ! Votre réservation est en cours de traitement. Un conseiller Sunset Tour vous recontactera très prochainement.');
        } else {
            return redirect()->route('reservation')->with('error', 'Paiement non confirmé. Veuillez réessayer ou nous contacter.');
        }
    }

    /**
     * Callback d'annulation du paiement (visiteur a cliqué "annuler" sur la page de paiement).
     * Route: GET /reservation/payment-cancel
     */
    public function paymentCancel(Request $request)
    {
        if ($request->session()->has(SoldeController::CLE_SESSION)) {
            return redirect()->route('solder')->with('solde_erreur', "Le paiement n'a pas abouti. Vous pouvez réessayer.");
        }

        return redirect()->route('reservation')->with('info', 'Vous avez annulé le paiement. Vous pouvez recommencer quand vous le souhaitez.');
    }
}
