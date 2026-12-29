<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\GereConversations;
use App\Http\Controllers\Controller;
use App\Models\Conversation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Suivi des echanges entre l'assistant et les visiteurs, et relais humain :
 * un conseiller prend la main et repond depuis cette page, sur WhatsApp avec
 * le numero officiel, sur le webchat dans la fenetre du visiteur, pendant que
 * l'assistant se tait (voir RelaisHumain). Les commerciaux ont les memes
 * actions dans leur espace (EspaceConversationController), sauf la suppression.
 */
class ConversationController extends Controller
{
    use GereConversations;

    public function index(Request $request): View
    {
        return view('admin.conversations.index', $this->donneesListe($request));
    }

    public function show(Conversation $conversation): View
    {
        return view('admin.conversations.show', ['conversation' => $this->marquerLue($conversation)]);
    }

    public function destroy(Conversation $conversation): RedirectResponse
    {
        // Les messages suivent par la contrainte de cle etrangere.
        $conversation->delete();

        return redirect()->route('admin.conversations.index')->with('status', 'Conversation supprimee.');
    }

    protected function prefixe(): string
    {
        return 'admin.conversations';
    }

    protected function auteur(Request $request): string
    {
        return (string) $request->user()->name;
    }

    protected function cleStatut(): string
    {
        return 'status';
    }
}
