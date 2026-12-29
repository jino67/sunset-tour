<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Conversation;
use App\Services\RelaisHumain;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * Lecture et relais des conversations, partagés par le back-office et
 * l'espace commercial (demande du client, 2026-12-29) : mêmes actions, seuls
 * le nom des routes, la signature du conseiller et la clé du message de
 * confirmation changent.
 */
trait GereConversations
{
    /** Préfixe des noms de route : « admin.conversations » ou « espace.conversations ». */
    abstract protected function prefixe(): string;

    /** Nom affiché comme auteur des réponses et dans « Un conseiller a la main ». */
    abstract protected function auteur(Request $request): string;

    /** Clé de session du message de confirmation, celle que lit le layout. */
    abstract protected function cleStatut(): string;

    /** @return array<string, mixed> */
    protected function donneesListe(Request $request): array
    {
        $canal = $request->input('canal');
        $aTraiter = $request->input('filtre') === 'a-traiter';

        return [
            'conversations' => Conversation::parCanal($canal)
                ->when($aTraiter, fn ($q) => $q->attendentUnConseiller())
                ->recentes()
                ->paginate(20)
                ->withQueryString(),
            'canal' => $canal,
            'aTraiter' => $aTraiter,
            'enAttente' => Conversation::attendentUnConseiller()->count(),
            'compteurs' => Conversation::selectRaw('canal, count(*) as total')
                ->groupBy('canal')
                ->pluck('total', 'canal')
                ->all(),
            'total' => Conversation::count(),
        ];
    }

    /** L'ouverture vaut lecture : la pastille du menu compte les fils que personne n'a regardés. */
    protected function marquerLue(Conversation $conversation): Conversation
    {
        if (! $conversation->lu) {
            $conversation->update(['lu' => true]);
        }

        return $conversation->load('messages');
    }

    public function repondre(Request $request, Conversation $conversation, RelaisHumain $relais): RedirectResponse
    {
        $texte = trim((string) $request->validate([
            'message' => ['required', 'string', 'max:1600'],
        ], [], ['message' => 'message'])['message']);

        if (! $conversation->peutRecevoirUneReponse()) {
            return back()->withErrors(['message' => "Le dernier message du client date de plus de 24 heures : WhatsApp n'autorise plus de réponse libre. Appelez-le, ou attendez qu'il réécrive."]);
        }

        try {
            $relais->repondre($conversation, $texte, $this->auteur($request));
        } catch (\Throwable $e) {
            Log::warning('Relais humain : réponse non envoyée', ['conversation' => $conversation->id, 'erreur' => $e->getMessage()]);

            return back()->withInput()->withErrors(['message' => "WhatsApp a refusé l'envoi : ".$e->getMessage()]);
        }

        $ou = $conversation->canal === 'webchat'
            ? " Il s'affiche dans la fenêtre de discussion du visiteur."
            : '';

        return redirect()->route($this->prefixe().'.show', $conversation)
            ->withFragment('repondre')
            ->with($this->cleStatut(), 'Message envoyé.'.$ou." L'assistant reste silencieux sur ce fil pendant 24 heures, ou jusqu'à ce que vous lui rendiez la main.");
    }

    public function prendreLaMain(Request $request, Conversation $conversation, RelaisHumain $relais): RedirectResponse
    {
        $relais->prendreLaMain($conversation, $this->auteur($request));

        return back()->with($this->cleStatut(), "Vous avez la main : l'assistant ne répond plus à ce client pendant 24 heures.");
    }

    public function rendreLaMain(Conversation $conversation, RelaisHumain $relais): RedirectResponse
    {
        $relais->rendreLaMain($conversation);

        return back()->with($this->cleStatut(), "L'assistant reprend la conversation au prochain message du client.");
    }
}
