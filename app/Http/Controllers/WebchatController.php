<?php

namespace App\Http\Controllers;

use App\Models\ChatbotMessage;
use App\Models\Conversation;
use App\Models\MessageConversation;
use App\Services\ChatbotService;
use App\Services\JournalConversation;
use App\Services\RelaisHumain;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WebchatController extends Controller
{
    /**
     * Réponse affichée au visiteur quand un conseiller a la main : l'assistant
     * se tait, le message attend le conseiller.
     */
    public const MESSAGE_TRANSMIS = 'Votre message est transmis au conseiller, il vous répond ici même.';

    public function envoyer(Request $request, ChatbotService $chatbot)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:1000'],
            // Historique fourni par le client (localStorage) : c'est lui la source
            // de vérité de la conversation, il survit aux rechargements.
            'history' => ['sometimes', 'array', 'max:20'],
            'history.*.role' => ['required_with:history', 'in:user,assistant'],
            'history.*.content' => ['required_with:history', 'string', 'max:4000'],
            // Identifiant de fil, genere et garde par le navigateur. Il permet
            // de regrouper les echanges d'un meme visiteur d'une visite a
            // l'autre, ce que la session Laravel ne saurait pas faire.
            'conversation_id' => ['sometimes', 'string', 'max:64'],
        ]);

        // Repli sur la session si le navigateur n'a pas fourni d'identifiant :
        // mieux vaut un fil par session que pas de trace du tout.
        $identifiant = $data['conversation_id'] ?? $request->session()->getId();
        $journal = app(JournalConversation::class);
        $relais = app(RelaisHumain::class);

        // Lu AVANT d'enregistrer ce message : un conseiller a-t-il la main, et
        // la conversation commence-t-elle ?
        $conversation = Conversation::where('canal', 'webchat')->where('identifiant', mb_substr($identifiant, 0, 191))->first();
        $nouveauContact = RelaisHumain::estNouveauContact($conversation);

        // Un conseiller a la main : l'assistant se tait, le message attend au
        // fil et l'équipe est relancée (sans être inondée).
        if ($conversation?->botEnPause()) {
            if ($fil = $journal->enregistrer('webchat', $identifiant, $data['message'], null)) {
                $relais->signalerMessage($fil);
            }

            return response()->json(['reply' => self::MESSAGE_TRANSMIS, 'conseiller' => true]);
        }

        // On ne garde que les 10 derniers échanges et on ré-assainit la forme.
        $historique = collect($data['history'] ?? [])
            ->map(fn ($tour) => ['role' => $tour['role'], 'content' => $tour['content']])
            ->slice(-10)
            ->values()
            ->all();

        try {
            $reponse = $chatbot->repondre($data['message'], $historique);
        } catch (\Throwable $e) {
            Log::error('Erreur chatbot webchat', ['exception' => $e]);

            return response()->json([
                'reply' => "Désolé, je rencontre une petite difficulté technique · reformulez votre question ou réessayez dans un instant.",
            ]);
        }

        // Le relais à la demande du visiteur n'existe que sur WhatsApp : si le
        // modèle pose quand même le marqueur ici, il ne doit pas s'afficher.
        [$reponse] = ChatbotService::extraireRelais($reponse);

        ChatbotMessage::journaliser(ChatbotService::CANAL_WEBCHAT);

        $fil = $journal->enregistrer('webchat', $identifiant, $data['message'], $reponse);

        // Nouvelle conversation : l'équipe est prévenue et peut prendre la
        // main sans attendre que le visiteur la réclame.
        if ($fil && $nouveauContact) {
            $relais->signalerNouveauContact($fil);
        }

        return response()->json(['reply' => $reponse]);
    }

    /**
     * Réponses des conseillers, relevées par la fenêtre de discussion du
     * visiteur. Seuls les messages des conseillers sortent d'ici, jamais ceux
     * du visiteur ni de l'assistant : l'identifiant du fil, tiré au hasard par
     * le navigateur, ne donne accès à rien d'autre.
     */
    public function messages(Request $request): JsonResponse
    {
        $data = $request->validate([
            'conversation_id' => ['required', 'string', 'max:64'],
            'apres' => ['nullable', 'integer', 'min:0'],
        ]);

        $conversation = Conversation::where('canal', 'webchat')->where('identifiant', $data['conversation_id'])->first();

        if (! $conversation) {
            return response()->json(['messages' => [], 'conseiller' => false]);
        }

        $messages = $conversation->messages()
            ->where('role', MessageConversation::ROLE_CONSEILLER)
            ->where('id', '>', (int) ($data['apres'] ?? 0))
            ->limit(20)
            ->get(['id', 'contenu'])
            ->map(fn (MessageConversation $m) => ['id' => $m->id, 'contenu' => $m->contenu])
            ->values();

        return response()->json([
            'messages' => $messages,
            'conseiller' => $conversation->botEnPause(),
        ]);
    }
}
