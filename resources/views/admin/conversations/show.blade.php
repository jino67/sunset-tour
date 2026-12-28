@extends('layouts.admin')

@section('title', 'Conversation '.$conversation->titre())
@section('heading', $conversation->titre())

@section('content')

    <a href="{{ route('admin.conversations.index') }}" class="text-sm text-lagoon-800/60 hover:underline">← Tous les échanges</a>

    <div class="mt-6 flex flex-wrap items-center gap-3">
        <span class="rounded-lg px-3 py-1 text-xs font-semibold {{ $conversation->canalBadge() }}">{{ $conversation->canalLibelle() }}</span>
        <span class="text-xs text-lagoon-800/50">
            {{ $conversation->nombre_messages }} messages ·
            dernier le {{ $conversation->dernier_message_le?->translatedFormat('d F Y à H\hi') }}
        </span>

        @if ($lien = $conversation->lienWhatsApp())
            <x-bouton-whatsapp :lien="$lien" libelle="Reprendre sur WhatsApp" class="ml-auto !px-4 !py-2 !text-xs" />
        @endif
    </div>

    {{--
        Le fil se lit comme une messagerie : le visiteur à gauche, l'assistant
        à droite. C'est la disposition que tout le monde connaît, donc celle qui
        demande le moins d'effort pour relire un échange.
    --}}
    <div class="mt-6 space-y-4 rounded-xl border border-sand-100 bg-sand-50 p-5">
        @foreach ($conversation->messages as $message)
            <div class="flex {{ $message->estVisiteur() ? 'justify-start' : 'justify-end' }}">
                <div class="max-w-[80%] rounded-xl px-4 py-3 shadow-sm {{ $message->estVisiteur() ? 'bg-white text-lagoon-900 ring-1 ring-lagoon-900/5' : 'bg-lagoon-950 text-sand-50' }}">
                    <p class="text-[10px] font-semibold uppercase tracking-wider {{ $message->estVisiteur() ? 'text-lagoon-800/40' : 'text-sunset-amber/70' }}">
                        {{ $message->estVisiteur() ? 'Visiteur' : 'Assistant' }}
                    </p>
                    <p class="mt-1.5 whitespace-pre-line text-sm leading-relaxed">{{ $message->contenu }}</p>
                    <p class="mt-2 text-[10px] {{ $message->estVisiteur() ? 'text-lagoon-800/35' : 'text-sand-50/40' }}">
                        {{ $message->created_at->translatedFormat('d/m/Y H\hi') }}
                    </p>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-8 rounded-xl border border-red-200 bg-white p-5">
        <p class="text-sm font-medium text-lagoon-900">Supprimer cette conversation</p>
        <p class="mt-1.5 max-w-xl text-xs text-lagoon-800/55">
            Définitif. À faire si un visiteur demande l'effacement de ses messages, ou pour
            nettoyer un échange sans intérêt.
        </p>
        <form method="POST" action="{{ route('admin.conversations.destroy', $conversation) }}" class="mt-4"
            onsubmit="return confirm('Supprimer définitivement cette conversation ?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="text-sm font-medium text-red-600 hover:underline">Supprimer</button>
        </form>
    </div>

@endsection
