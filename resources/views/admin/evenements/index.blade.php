@extends('layouts.admin')

@section('title', 'Événements')
@section('heading', 'Événements')

@section('content')

    <p class="max-w-3xl text-sm text-lagoon-800/60">
        Chaque sortie a son espace : les personnes enregistrées sur la page Découvrir et celles qui ont
        réservé en ligne s'y regroupent automatiquement. Pour créer un événement, ajoutez une croisière
        et choisissez son type.
    </p>

    <div class="mt-6 flex flex-wrap items-center gap-2">
        @foreach (['a-venir' => 'À venir', 'passes' => 'Passés', 'tous' => 'Tous'] as $cle => $libelle)
            <a href="{{ route('admin.evenements.index', array_filter(['vue' => $cle, 'type' => $type])) }}"
               class="rounded-lg border px-4 py-2 text-sm font-medium transition {{ $vue === $cle ? 'border-transparent bg-lagoon-950 text-sand-50' : 'border-sand-100 bg-white text-lagoon-800/70 hover:border-lagoon-900/20' }}">{{ $libelle }}</a>
        @endforeach

        <form method="GET" class="ml-auto flex items-center gap-2">
            <input type="hidden" name="vue" value="{{ $vue }}">
            <select name="type" onchange="this.form.submit()" class="rounded-lg border border-lagoon-900/10 bg-white px-3 py-2 text-sm">
                <option value="">Tous les types</option>
                @foreach (\App\Models\Croisiere::TYPES as $cle => $libelle)
                    <option value="{{ $cle }}" @selected($type === $cle)>{{ $libelle }}</option>
                @endforeach
            </select>
        </form>

        <a href="{{ route('admin.croisieres.create') }}" class="gradient-sunset rounded-lg px-4 py-2 text-sm font-semibold text-lagoon-950">Créer un événement</a>
    </div>

    <div class="mt-6 overflow-hidden rounded-xl border border-sand-100 bg-white shadow-card">
        @if ($evenements->isEmpty())
            <p class="px-6 py-12 text-center text-sm text-lagoon-800/50">Aucun événement pour ce filtre.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[46rem] text-sm">
                    <thead>
                        <tr class="border-b border-sand-100 text-left text-xs uppercase tracking-wide text-lagoon-800/40">
                            <th class="px-5 py-3 font-medium">Événement</th>
                            <th class="px-5 py-3 font-medium">Départ</th>
                            <th class="px-5 py-3 font-medium">Inscrits</th>
                            <th class="px-5 py-3 font-medium">À bord</th>
                            <th class="px-5 py-3 font-medium">Statut</th>
                            <th class="px-5 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sand-100">
                        @foreach ($evenements as $e)
                            <tr class="transition hover:bg-sand-50/60">
                                <td class="px-5 py-3.5">
                                    <a href="{{ route('admin.evenements.show', $e) }}" class="font-medium text-lagoon-900 hover:underline">{{ $e->titre }}</a>
                                    <span class="block text-xs text-lagoon-800/50">{{ $e->typeLibelle() }}</span>
                                </td>
                                <td class="px-5 py-3.5 text-lagoon-800/70">{{ $e->date_heure?->translatedFormat('D d/m/Y · H\hi') }}</td>
                                <td class="px-5 py-3.5 text-lagoon-900">{{ $e->compteurs['inscrits'] }}</td>
                                <td class="px-5 py-3.5 text-lagoon-900">
                                    {{ $e->compteurs['a_bord'] }} / {{ $e->capacite_totale }}
                                    <span class="block text-xs text-lagoon-800/50">{{ $e->compteurs['places_restantes'] }} place{{ $e->compteurs['places_restantes'] > 1 ? 's' : '' }} restante{{ $e->compteurs['places_restantes'] > 1 ? 's' : '' }}</span>
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="rounded-lg px-2.5 py-1 text-xs {{ $e->statut === 'ouverte' ? 'bg-lagoongreen-600/10 text-lagoongreen-700' : 'bg-lagoon-900/5 text-lagoon-800/60' }}">{{ $e->statutLibelle() }}</span>
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <a href="{{ route('admin.evenements.show', $e) }}" class="text-sm font-medium text-lagoon-800 hover:underline">Ouvrir l'espace →</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <div class="mt-6">{{ $evenements->links() }}</div>

@endsection
