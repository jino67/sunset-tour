<?php

namespace App\Http\Controllers;

use App\Models\ChatbotMessage;
use App\Models\Conversation;
use App\Services\ChatbotService;
use App\Services\JournalConversation;
use App\Services\RelaisHumain;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Twilio\Security\RequestValidator;
use Twilio\TwiML\MessagingResponse;

class WhatsAppWebhookController extends Controller
{
    /**
     * Menu posé d'office sous la première réponse d'une conversation : un
     * modèle déjà approuvé, dont les boutons sont « Réserver en ligne » et
     * « Parler à un conseiller ». Le visiteur sait dès le départ qu'un humain
     * peut prendre la main.
     */
    public const MENU_PREMIER_ECHANGE = 'reserver';

    /**
     * Repli quand ce menu ne peut pas partir (modèle non configuré, envoi
     * refusé) : le mot seul suffit, RelaisHumain::estDemandeDirecte le
     * reconnaît.
     */
    public const INDICATION_CONSEILLER = 'Pour parler à un conseiller, répondez « conseiller ».';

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

        $numero = (string) preg_replace('/^whatsapp:/', '', $from);
        $nom = $request->string('ProfileName')->toString() ?: null;
        $journal = app(JournalConversation::class);
        $relais = app(RelaisHumain::class);

        // 1. Un conseiller a la main : l'assistant se tait. Le message est gardé
        //    au fil et l'équipe est relancée (sans être inondée).
        $conversation = Conversation::where('canal', 'whatsapp')->where('identifiant', $numero)->first();
        // Lu AVANT d'enregistrer ce message : c'est lui qui dit si la
        // conversation commence.
        $nouveauContact = RelaisHumain::estNouveauContact($conversation);
        if ($conversation?->botEnPause()) {
            if ($fil = $journal->enregistrer('whatsapp', $numero, $body, null, $nom)) {
                $relais->signalerMessage($fil);
            }

            return response('<Response></Response>', 200)->header('Content-Type', 'text/xml');
        }

        // 2. Bouton « Parler à un conseiller », ou demande d'un mot : inutile
        //    d'interroger le modèle de langage pour y répondre.
        if (RelaisHumain::estDemandeDirecte($body)) {
            $texte = RelaisHumain::MESSAGE_PRISE_EN_CHARGE;
            if ($fil = $journal->enregistrer('whatsapp', $numero, $body, $texte, $nom)) {
                $relais->demarrer($fil, 'bouton');
            }

            return $this->twiml($texte, $from, $to);
        }

        // 3. L'assistant répond.
        $cleHistorique = 'whatsapp-historique:'.$from;
        $historique = Cache::get($cleHistorique, []);
        // Rien dans la mémoire courte (30 min) : la conversation commence.
        $premierEchange = $historique === [];
        $enPanne = false;

        try {
            $reponse = $chatbot->repondre($body, $historique, ChatbotService::CANAL_WHATSAPP);
        } catch (\Throwable $e) {
            Log::error('Erreur chatbot WhatsApp', ['exception' => $e]);
            // Cette promesse est tenue : le relais ci-dessous prévient l'équipe.
            $reponse = 'Merci pour votre message ! Un conseiller Sunset Tour va vous répondre très prochainement.';
            $enPanne = true;
        }

        ChatbotMessage::journaliser(ChatbotService::CANAL_WHATSAPP);

        // Les marqueurs ne doivent jamais atteindre le visiteur, ni polluer
        // l'historique envoyé au modèle au tour suivant.
        [$texte, $menu] = ChatbotService::extraireMenu($reponse);
        [$texte, $relaisDemande] = ChatbotService::extraireRelais($texte);

        $historique[] = ['role' => 'user', 'content' => $body];
        $historique[] = ['role' => 'assistant', 'content' => $texte];
        Cache::put($cleHistorique, array_slice($historique, -10), now()->addMinutes(30));

        // Journal consultable en back-office. Pose APRES l'extraction des
        // marqueurs : l'equipe doit lire ce que le visiteur a lu, pas la
        // consigne technique qui l'accompagnait.
        $fil = $journal->enregistrer('whatsapp', $numero, $body, $texte, $nom);

        // Première réponse : le bouton « Parler à un conseiller » d'office,
        // à la place du menu éventuellement choisi par l'assistant (un seul
        // menu par message).
        if ($premierEchange) {
            $menu = self::MENU_PREMIER_ECHANGE;
        }

        if ($relaisDemande || $enPanne) {
            if ($fil) {
                $relais->demarrer($fil, $enPanne ? 'panne' : 'bot');
            }
            // Pas de menu à boutons au moment où l'on passe la main.
            $menu = null;
        } elseif ($fil && $nouveauContact) {
            // L'équipe est prévenue et peut prendre la main sans attendre
            // que le visiteur la réclame. (Un relais a déjà son e-mail.)
            $relais->signalerNouveauContact($fil);
        }

        $repli = $premierEchange && $menu ? self::INDICATION_CONSEILLER : null;

        if ($menu && $this->envoyerMenu($from, $menu, $texte, $repli)) {
            // Le message est déjà parti par l'API REST : un TwiML vide évite le doublon.
            return response('<Response></Response>', 200)->header('Content-Type', 'text/xml');
        }

        return $this->twiml($repli ? $texte."\n\n".$repli : $texte, $from, $to);
    }

    private function twiml(string $texte, string $from, string $to): Response
    {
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
     * délivrée, le visiteur perd les boutons mais jamais le contenu ; $repli,
     * s'il est donné, part alors en texte à la place des boutons.
     */
    private function envoyerMenu(string $destinataire, string $menu, string $texte, ?string $repli = null): bool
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

            if ($repli) {
                try {
                    $whatsapp->envoyer($destinataire, $repli);
                } catch (\Throwable) {
                    // Le texte principal est parti : rien de plus à tenter.
                }
            }
        }

        return true;
    }
}
