@extends('layouts.admin')

@section('title', 'Message')
@section('heading', 'Message de contact')

@section('content')

    <a href="{{ route('admin.messages.index') }}" class="text-sm text-sunset-coral hover:underline">← Tous les messages</a>

    <div class="mt-6 max-w-3xl rounded-2xl bg-white p-8 shadow-sm ring-1 ring-lagoon-900/5">
        <div class="flex flex-wrap items-start justify-between gap-4 border-b border-sand-100 pb-6">
            <div>
                <p class="font-serif text-2xl text-lagoon-950">{{ $message->nom }}</p>
                <a href="mailto:{{ $message->email }}" class="text-sm text-sunset-coral hover:underline">{{ $message->email }}</a>
            </div>
            <div class="text-right text-sm text-lagoon-800/50">
                <p>{{ $message->created_at->translatedFormat('d F Y') }}</p>
                <p>{{ $message->created_at->translatedFormat('H\hi') }}</p>
            </div>
        </div>

        @if ($message->sujet)
            <p class="mt-6 text-xs font-semibold uppercase tracking-wide text-lagoon-800/40">Sujet</p>
            <p class="mt-1 text-sm font-medium text-lagoon-900">{{ $message->sujet }}</p>
        @endif

        <p class="mt-6 text-xs font-semibold uppercase tracking-wide text-lagoon-800/40">Message</p>
        <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-lagoon-800/80">{{ $message->message }}</p>

        <div class="mt-8 flex flex-wrap gap-3 border-t border-sand-100 pt-6">
            <a href="mailto:{{ $message->email }}?subject={{ rawurlencode('Re : '.($message->sujet ?: 'Votre message · Sunset Tour')) }}"
                class="gradient-sunset rounded-full px-6 py-2.5 text-sm font-medium text-lagoon-950">Répondre par email</a>
            <form method="POST" action="{{ route('admin.messages.destroy', $message) }}"
                onsubmit="return confirm('Supprimer ce message ?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="rounded-full px-6 py-2.5 text-sm font-medium text-red-500 hover:bg-red-50">Supprimer</button>
            </form>
        </div>
    </div>

@endsection
