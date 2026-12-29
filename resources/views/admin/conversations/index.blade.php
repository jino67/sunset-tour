@extends('layouts.admin')

@section('title', 'Conversations')
@section('heading', "Échanges de l'assistant")

@section('content')

    <p class="max-w-2xl text-sm text-lagoon-800/60">
        Tout ce que l'assistant a répondu aux visiteurs, sur le webchat du site comme sur WhatsApp.
        Chaque nouvelle conversation, et chaque demande de conseiller, est signalée par e-mail.
        Ouvrez un fil et prenez la main : l'assistant se tait et vous répondez vous-même.
    </p>

    @include('conversations._liste', ['prefixe' => 'admin.conversations'])

@endsection
