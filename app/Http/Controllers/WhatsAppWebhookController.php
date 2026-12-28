<?php

namespace App\Http\Controllers;

use App\Models\ChatbotMessage;
use App\Services\ChatbotService;
use App\Services\WhatsAppService;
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
        $token = (string) config('services.twilio.token');

        if ($token === '') {
            Log::warning('WhatsApp webhook: TWILIO_AUTH_TOKEN absent, signature invérifiable');
            abort(403);
        }

        $signature = (string) $request->header('X-Twilio-Signature', '');
        $validator = new RequestValidator($token);

        // Sur l'hébergement LiteSpeed, la réécriture PATH_INFO fait apparaître
        // « /index.php » dans l'URL vue par Laravel, alors que Twilio a signé
        // l'URL publique. La signature est un HMAC de cette URL : on teste donc
        // les deux formes plutôt que de rejeter un appel légitime.
        $urlsCandidates = array_unique([
            $request->fullUrl(),
            str_replace('/index.php', '', $request->fullUrl()),
        ]);

        $signatureValide = false;
        foreach ($urlsCandidates as $url) {
            if ($validator->validate($signature, $url, $request->all())) {
                $signatureValide = true;
                break;
            }
        }

        if (! $signatureValide) {
            Log::warning('WhatsApp webhook: signature Twilio invalide', [
                'url'            => $request->fullUrl(),
                'signature_recue' => $signature !== '',
            ]);
            abort(403);
        }

        $from = $request->string('From')->toString();
        $to   = $request->string('To')->toString();
        $body = trim($request->string('Body')->toString());

        if ($from === '' || $body === '') {
            return response('', 204);
        }

        $cleHistorique = 'whatsapp-historique:'.$from;
        $historique = Cache::get($cleHistorique, []);

        try {
            $reponse = $chatbot->repondre($body, $historique, ChatbotService::CANAL_WHATSAPP);
        } catch (\Throwable $e) {
            Log::error('Erreur chatbot WhatsApp', ['exception' => $e]);
            $reponse = 'Merci pour votre message ! Un conseiller Sunset Tour va vous répondre très prochainement.';
        }

        ChatbotMessage::journaliser(ChatbotService::CANAL_WHATSAPP);

        // Le marqueur de menu ne doit jamais atteindre le visiteur, ni polluer
        // l'historique envoyé au modèle au tour suivant.
        [$texte, $menu] = ChatbotService::extraireMenu($reponse);

        $historique[] = ['role' => 'user', 'content' => $body];
        $historique[] = ['role' => 'assistant', 'content' => $texte];
        Cache::put($cleHistorique, array_slice($historique, -10), now()->addMinutes(30));

        // Journal consultable en back-office. Pose APRES l'extraction du
        // marqueur de menu : l'equipe doit lire ce que le visiteur a lu, pas
        // la consigne technique qui l'accompagnait.
        app(\App\Services\JournalConversation::class)->enregistrer(
            'whatsapp',
            preg_replace('/^whatsapp:/', '', $from),
            $body,
            $texte,
            $request->string('ProfileName')->toString() ?: null
        );

        if ($menu && $this->envoyerMenu($from, $menu, $texte)) {
            // Le message est déjà parti par l'API REST : un TwiML vide évite le doublon.
            return response('<Response></Response>', 200)->header('Content-Type', 'text/xml');
        }

        $twiml = new MessagingResponse;
        $message = $twiml->message($texte);

        // Quand un Messaging Service route l'entrant, Twilio ne déduit pas toujours
        // l'expéditeur de la réponse TwiML et rejette l'envoi en erreur 21212.
        // On le pose explicitement : on répond depuis le numéro qui a reçu.
        if ($to !== '') {
            $message->setFrom($to);
            $message->setTo($from);
        }

        return response((string) $twiml, 200)->header('Content-Type', 'text/xml');
    }

    /**
     * Envoie la réponse en deux messages : le texte du bot, puis le menu à boutons.
     *
     * Les deux partent par l'API REST et non en TwiML, pour garantir l'ordre : le
     * TwiML n'est traité qu'après notre réponse HTTP, le menu arriverait donc avant
     * le texte. Les modèles ne portent aucune variable, Meta refusant un corps qui
     * commence ou finit par un paramètre.
     *
     * Retourne false quand l'appelant doit prendre le relais en TwiML : menu non
     * configuré, ou texte non parti. Un échec du seul menu laisse la réponse
     * délivrée, le visiteur perd les boutons mais jamais le contenu.
     */
    private function envoyerMenu(string $destinataire, string $menu, string $texte): bool
    {
        $contentSid = config('services.whatsapp.menus.'.$menu);

        if (! $contentSid) {
            return false;
        }

        $whatsapp = app(WhatsAppService::class);

        try {
            $whatsapp->envoyer($destinataire, $texte);
        } catch (\Throwable $e) {
            Log::warning('Envoi REST du texte impossible, repli sur le TwiML', [
                'message' => $e->getMessage(),
            ]);

            return false;
        }

        try {
            $whatsapp->envoyerContenu($destinataire, $contentSid);
        } catch (\Throwable $e) {
            Log::warning('Menu interactif WhatsApp non envoyé, le texte est parti sans boutons', [
                'menu' => $menu,
                'message' => $e->getMessage(),
            ]);
        }

        return true;
    }
}
