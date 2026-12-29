@extends('layouts.espace')

@section('title', 'Conversation '.$conversation->titre())

@section('content')

    <a href="{{ route('espace.conversations.index') }}" class="text-sm text-lagoon-800/60 hover:underline">← Toutes les conversations</a>

    <h1 class="mt-4 font-serif text-3xl text-lagoon-950">{{ $conversation->titre() }}</h1>

    @include('conversations._fil', ['prefixe' => 'espace.conversations', 'erreursIci' => true])

@endsection
