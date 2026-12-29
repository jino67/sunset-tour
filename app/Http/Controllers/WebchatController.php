<?php

namespace App\Http\Controllers;

use App\Models\ChatbotMessage;
use App\Services\ChatbotService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WebchatController extends Controller
{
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

        // Le relais vers un conseiller n'existe que sur WhatsApp : si le modèle
        // pose quand même le marqueur ici, il ne doit pas s'afficher.
        [$reponse] = ChatbotService::extraireRelais($reponse);

        ChatbotMessage::journaliser(ChatbotService::CANAL_WEBCHAT);

        app(\App\Services\JournalConversation::class)->enregistrer(
            'webchat',
            // Repli sur la session si le navigateur n'a pas fourni d'identifiant :
            // mieux vaut un fil par session que pas de trace du tout.
            $data['conversation_id'] ?? $request->session()->getId(),
            $data['message'],
            $reponse
        );

        return response()->json(['reply' => $reponse]);
    }
}
