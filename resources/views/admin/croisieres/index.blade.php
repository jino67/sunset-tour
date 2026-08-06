@extends('layouts.admin')

@section('title', 'Croisières')
@section('heading', 'Croisières')

@section('content')

    <div class="flex justify-end">
        <a href="{{ route('admin.croisieres.create') }}" class="gradient-sunset rounded-full px-5 py-2.5 text-sm font-medium text-lagoon-950">
            + Nouvelle croisière
        </a>
    </div>

    <div class="mt-6 overflow-x-auto rounded-2xl bg-white shadow-sm ring-1 ring-lagoon-900/5">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-lagoon-900/5 text-xs uppercase tracking-wide text-lagoon-800/50">
                <tr>
                    <th class="px-6 py-4">Croisière</th>
                    <th class="px-6 py-4">Date</th>
                    <th class="px-6 py-4">Places</th>
                    <th class="px-6 py-4">Statut</th>
                    <th class="px-6 py-4">Compteur public</th>
                    <th class="px-6 py-4"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-lagoon-900/5">
                @forelse ($croisieres as $croisiere)
                    <tr>
                        <td class="px-6 py-4">
                            <p class="font-medium text-lagoon-900">{{ $croisiere->titre }}</p>
                            <p class="text-lagoon-800/50">{{ $croisiere->theme }}</p>
                        </td>
                        <td class="px-6 py-4 text-lagoon-800/70">{{ $croisiere->date_heure->translatedFormat('d/m/Y H\hi') }}</td>
                        <td class="px-6 py-4 text-lagoon-800/70">{{ $croisiere->places_reservees }} / {{ $croisiere->capacite_totale }}</td>
                        <td class="px-6 py-4">
                            <span class="rounded-full px-2.5 py-1 text-xs {{ $croisiere->statut === 'ouverte' ? 'bg-lagoongreen-600/10 text-lagoongreen-700' : 'bg-lagoon-900/5 text-lagoon-800/60' }}">
                                {{ ucfirst($croisiere->statut) }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <form method="POST" action="{{ route('admin.croisieres.toggle-places', $croisiere) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="text-xs {{ $croisiere->affichage_places_restantes ? 'text-lagoongreen-700' : 'text-lagoon-800/40' }} hover:underline">
                                    {{ $croisiere->affichage_places_restantes ? 'Affiché' : 'Masqué' }}
                                </button>
                            </form>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('admin.croisieres.edit', $croisiere) }}" class="text-sunset-coral hover:underline">Modifier</a>
                            <form method="POST" action="{{ route('admin.croisieres.destroy', $croisiere) }}" class="inline"
                                onsubmit="return confirm('Supprimer cette croisière ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="ml-4 text-red-500 hover:underline">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-lagoon-800/50">Aucune croisière pour le moment.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $croisieres->links() }}
    </div>

@endsection
