@extends('layouts.admin')

@section('title', 'Conversation '.$conversation->titre())
@section('heading', $conversation->titre())

@section('content')

    <a href="{{ route('admin.conversations.index') }}" class="text-sm text-lagoon-800/60 hover:underline">← Tous les échanges</a>

    @include('conversations._fil', ['prefixe' => 'admin.conversations'])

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
