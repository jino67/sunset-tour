<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Services\RelaisHumain;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

/**
 * Suivi des echanges entre l'assistant et les visiteurs, et relais humain sur
 * WhatsApp : un conseiller peut repondre au client depuis cette page, avec le
 * numero officiel, pendant que l'assistant se tait (voir RelaisHumain).
 *
 * Le webchat reste en lecture seule : aucun canal ne permet d'ecrire au
 * navigateur d'un visiteur apres coup.
 */
class ConversationController extends Controller
{
    public function index(Request $request): View
    {
        $canal = $request->input('canal');
        $aTraiter = $request->input('filtre') === 'a-traiter';

        return view('admin.conversations.index', [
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
        ]);
    }

    public function show(Conversation $conversation): View
    {
        // L'ouverture vaut lecture : la pastille du menu compte les fils que
        // personne n'a encore regardes.
        if (! $conversation->lu) {
            $conversation->update(['lu' => true]);
        }

        return view('admin.conversations.show', [
            'conversation' => $conversation->load('messages'),
        ]);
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
            $relais->repondre($conversation, $texte, $request->user()->name);
        } catch (\Throwable $e) {
            Log::warning('Relais humain : réponse non envoyée', ['conversation' => $conversation->id, 'erreur' => $e->getMessage()]);

            return back()->withInput()->withErrors(['message' => "WhatsApp a refusé l'envoi : ".$e->getMessage()]);
        }

        $ou = $conversation->canal === 'webchat'
            ? " Il s'affiche dans la fenêtre de discussion du visiteur."
            : '';

        return redirect()->route('admin.conversations.show', $conversation)
            ->withFragment('repondre')
            ->with('status', 'Message envoyé.'.$ou." L'assistant reste silencieux sur ce fil pendant 24 heures, ou jusqu'à ce que vous lui rendiez la main.");
    }

    public function prendreLaMain(Request $request, Conversation $conversation, RelaisHumain $relais): RedirectResponse
    {
        $relais->prendreLaMain($conversation, $request->user()->name);

        return back()->with('status', "Vous avez la main : l'assistant ne répond plus à ce client pendant 24 heures.");
    }

    public function rendreLaMain(Conversation $conversation, RelaisHumain $relais): RedirectResponse
    {
        $relais->rendreLaMain($conversation);

        return back()->with('status', "L'assistant reprend la conversation au prochain message du client.");
    }

    public function destroy(Conversation $conversation): RedirectResponse
    {
        // Les messages suivent par la contrainte de cle etrangere.
        $conversation->delete();

        return redirect()->route('admin.conversations.index')->with('status', 'Conversation supprimee.');
    }
}
