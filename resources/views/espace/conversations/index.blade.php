@extends('layouts.espace')

@section('title', 'Conversations')

@section('content')

    <h1 class="font-serif text-3xl text-lagoon-950">Conversations</h1>
    <p class="mt-2 max-w-2xl text-sm text-lagoon-800/60">
        Les échanges de l'assistant avec les visiteurs, sur le webchat du site comme sur WhatsApp.
        Ouvrez un fil et prenez la main : l'assistant se tait et vous répondez vous-même.
        Vos réponses sont signées de votre nom dans le suivi.
    </p>

    @include('conversations._liste', ['prefixe' => 'espace.conversations'])

@endsection
