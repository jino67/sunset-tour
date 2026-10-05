<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MessageContact;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MessageContactController extends Controller
{
    public function index(): View
    {
        // Non lus d'abord, puis les plus récents.
        $messages = MessageContact::orderBy('lu')->orderByDesc('created_at')->paginate(20);

        return view('admin.messages.index', compact('messages'));
    }

    public function show(MessageContact $message): View
    {
        // Consulter un message le marque comme lu.
        if (! $message->lu) {
            $message->update(['lu' => true]);
        }

        return view('admin.messages.show', compact('message'));
    }

    public function destroy(MessageContact $message): RedirectResponse
    {
        $message->delete();

        return redirect()->route('admin.messages.index')->with('status', 'Message supprimé.');
    }
}
