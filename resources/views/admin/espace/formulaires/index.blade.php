@extends('layouts.admin')

@section('title', 'Formulaires')
@section('heading', 'Espace commercial')

@section('content')

    @include('admin.espace._onglets')

    <p class="mt-6 max-w-3xl text-sm text-lagoon-800/60">
        Les documents que remplissent les commerciaux. Chaque champ se modifie ici : ajouter une question,
        changer une liste de choix ou l'ordre des champs ne demande aucun développement.
    </p>

    <div class="mt-6 grid gap-4 md:grid-cols-2">
        @foreach ($formulaires as $fo)
            <a href="{{ route('admin.espace.formulaires.edit', $fo) }}" class="block rounded-xl border border-sand-100 bg-white p-5 shadow-card transition hover:border-lagoon-900/20">
                <div class="flex items-baseline justify-between gap-3">
                    <p class="font-serif text-lg text-lagoon-950">{{ $fo->titre }}</p>
                    <span class="rounded-lg px-2.5 py-1 text-xs {{ $fo->actif ? 'bg-lagoongreen-600/10 text-lagoongreen-700' : 'bg-lagoon-900/5 text-lagoon-800/60' }}">{{ $fo->actif ? 'Proposé' : 'Masqué' }}</span>
                </div>
                <p class="mt-1 text-xs text-lagoon-800/55">{{ $fo->champs_count }} champs · {{ $fo->saisies_count }} saisies</p>
            </a>
        @endforeach
    </div>

    <form method="POST" action="{{ route('admin.espace.formulaires.store') }}" class="mt-8 flex max-w-xl flex-wrap gap-2">
        @csrf
        <input type="text" name="titre" required maxlength="120" placeholder="Titre d'un nouveau document" class="min-w-0 flex-1 rounded-lg border border-lagoon-900/10 px-4 py-2 text-sm">
        <button type="submit" class="rounded-lg bg-lagoon-950 px-4 py-2 text-sm font-medium text-sand-50">Créer un document</button>
    </form>

@endsection
