@extends('layouts.admin')

@section('title', 'Nouvel album')
@section('heading', 'Nouvel album souvenirs')

@section('content')
    <form method="POST" action="{{ route('admin.albums.store') }}" class="rounded-2xl bg-white p-8 shadow-sm ring-1 ring-lagoon-900/5">
        @csrf
        @include('admin.albums._form')
        <div class="mt-8 flex gap-3">
            <button type="submit" class="gradient-sunset rounded-full px-6 py-2.5 text-sm font-medium text-lagoon-950">Créer l'album</button>
            <a href="{{ route('admin.albums.index') }}" class="rounded-full px-6 py-2.5 text-sm font-medium text-lagoon-800/70 hover:bg-lagoon-900/5">Annuler</a>
        </div>
        <p class="mt-4 text-xs text-lagoon-800/50">Vous ajouterez les photos à l'étape suivante.</p>
    </form>
@endsection
