<?php

namespace App\Http\Controllers;

use App\Services\ChatbotService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Twilio\Security\RequestValidator;
use Twilio\TwiML\MessagingResponse;

class WhatsAppWebhookController extends Controller
{
    public function handle(Request $request, ChatbotService $chatbot): Response
    {
        $validator = new RequestValidator(config('services.twilio.token'));

        if (! $validator->validate(
            $request->header('X-Twilio-Signature', ''),
            $request->fullUrl(),
            $request->all(),
        )) {
            abort(403);
        }

        $from = $request->string('From')->toString();
        $body = trim($request->string('Body')->toString());

        if ($from === '' || $body === '') {
            return response('', 204);
        }

        $cleHistorique = 'whatsapp-historique:'.$from;
        $historique = Cache::get($cleHistorique, []);

        try {
            $reponse = $chatbot->repondre($body, $historique);
        } catch (\Throwable $e) {
            Log::error('Erreur chatbot WhatsApp', ['exception' => $e]);
            $reponse = 'Merci pour votre message ! Un conseiller Sunset Tour va vous répondre très prochainement.';
        }

        $historique[] = ['role' => 'user', 'content' => $body];
        $historique[] = ['role' => 'assistant', 'content' => $reponse];
        Cache::put($cleHistorique, array_slice($historique, -10), now()->addMinutes(30));

        $twiml = new MessagingResponse;
        $twiml->message($reponse);

        return response((string) $twiml, 200)->header('Content-Type', 'text/xml');
    }
}
