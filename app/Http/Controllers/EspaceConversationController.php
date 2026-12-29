<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\GereConversations;
use App\Models\Conversation;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Conversations du webchat et de WhatsApp dans l'espace commercial (demande
 * du client, 2026-12-29) : une boîte partagée avec le back-office. Le
 * commercial lit, prend la main, répond et rend la main ; ses réponses sont
 * signées de son nom. La suppression reste au back-office.
 */
class EspaceConversationController extends Controller
{
    use GereConversations;

    public function index(Request $request): View
    {
        return view('espace.conversations.index', $this->donneesListe($request));
    }

    public function show(Conversation $conversation): View
    {
        return view('espace.conversations.show', ['conversation' => $this->marquerLue($conversation)]);
    }

    protected function prefixe(): string
    {
        return 'espace.conversations';
    }

    protected function auteur(Request $request): string
    {
        return (string) $request->attributes->get('commercial')->nom;
    }

    protected function cleStatut(): string
    {
        return 'espace_succes';
    }
}
