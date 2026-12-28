<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Suivi des echanges entre l'assistant et les visiteurs.
 *
 * En lecture seule, volontairement : repondre depuis le back-office
 * demanderait de renvoyer un message sortant, ce qui n'est possible que sur
 * WhatsApp et couterait un message a chaque fois. Le bouton WhatsApp de la
 * fiche ouvre la vraie conversation, la ou l'equipe sait deja travailler.
 */
class ConversationController extends Controller
{
    public function index(Request $request): View
    {
        $canal = $request->input('canal');

        return view('admin.conversations.index', [
            'conversations' => Conversation::parCanal($canal)->recentes()->paginate(20)->withQueryString(),
            'canal' => $canal,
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

    public function destroy(Conversation $conversation): RedirectResponse
    {
        // Les messages suivent par la contrainte de cle etrangere.
        $conversation->delete();

        return redirect()->route('admin.conversations.index')->with('status', 'Conversation supprimee.');
    }
}
