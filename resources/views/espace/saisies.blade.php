@extends('layouts.espace')

@section('title', 'Mes saisies')

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-4">
        <h1 class="font-serif text-3xl text-lagoon-950">Mes saisies</h1>
        @if ($formulaireChoisi)
            <a href="{{ route('espace.creer', $formulaireChoisi) }}" class="gradient-sunset rounded-lg px-4 py-2.5 text-sm font-semibold text-lagoon-950">Nouvelle saisie</a>
        @endif
    </div>

    <form method="GET" class="mt-5 flex flex-wrap gap-2">
        <select name="formulaire" onchange="this.form.submit()" class="rounded-lg border border-lagoon-900/10 bg-white px-3 py-2 text-sm">
            <option value="">Tous les documents</option>
            @foreach ($formulaires as $f)
                <option value="{{ $f->cle }}" @selected($formulaireChoisi?->is($f))>{{ $f->titre }}</option>
            @endforeach
        </select>
        <select name="statut" onchange="this.form.submit()" class="rounded-lg border border-lagoon-900/10 bg-white px-3 py-2 text-sm">
            <option value="">Brouillons et envoyées</option>
            @foreach (\App\Models\Saisie::STATUTS as $cle => $libelle)
                <option value="{{ $cle }}" @selected($statut === $cle)>{{ $libelle }}s</option>
            @endforeach
        </select>
        <noscript><button type="submit" class="rounded-lg bg-lagoon-950 px-4 py-2 text-sm text-sand-50">Filtrer</button></noscript>
    </form>

    @if ($saisies->isEmpty())
        <p class="mt-8 rounded-xl bg-white p-8 text-center text-sm text-lagoon-800/60 shadow-sm ring-1 ring-lagoon-900/5">Aucune saisie pour ce filtre.</p>
    @else
        @include('espace._liste', ['saisies' => $saisies])
        <div class="mt-6">{{ $saisies->links() }}</div>
    @endif
@endsection
