@extends('layouts.admin')

@section('title', 'Tableau de bord')
@section('heading', 'Tableau de bord')

@section('content')

    <div class="grid gap-4 sm:grid-cols-3">
        <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-lagoon-900/5">
            <p class="text-sm text-lagoon-800/60">Croisières à venir</p>
            <p class="mt-2 font-serif text-3xl text-lagoon-950">{{ $stats['croisieres_a_venir'] }}</p>
        </div>
        <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-lagoon-900/5">
            <p class="text-sm text-lagoon-800/60">Places réservées ce mois</p>
            <p class="mt-2 font-serif text-3xl text-lagoon-950">{{ $stats['places_reservees_mois'] }}</p>
        </div>
        <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-lagoon-900/5">
            <p class="text-sm text-lagoon-800/60">Offres actives</p>
            <p class="mt-2 font-serif text-3xl text-lagoon-950">{{ $stats['offres_actives'] }}</p>
        </div>
    </div>

    <div class="mt-10 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-lagoon-900/5">
        <div class="flex items-center justify-between">
            <h2 class="font-serif text-lg text-lagoon-950">Prochaines croisières</h2>
            <a href="{{ route('admin.croisieres.index') }}" class="text-sm text-sunset-coral hover:underline">Voir tout →</a>
        </div>

        @if ($prochainesCroisieres->isEmpty())
            <p class="mt-4 text-sm text-lagoon-800/60">Aucune croisière à venir programmée.</p>
        @else
            <ul class="mt-4 divide-y divide-lagoon-900/5">
                @foreach ($prochainesCroisieres as $croisiere)
                    <li class="flex items-center justify-between py-3 text-sm">
                        <div>
                            <p class="font-medium text-lagoon-900">{{ $croisiere->titre }}</p>
                            <p class="text-lagoon-800/60">{{ $croisiere->date_heure->translatedFormat('d F Y, H\hi') }}</p>
                        </div>
                        <span class="text-lagoon-800/60">{{ $croisiere->placesRestantes() }} / {{ $croisiere->capacite_totale }} places</span>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>

@endsection
