@extends('layouts.admin')

@section('title', 'Offres')
@section('heading', 'Offres')

@section('content')

    <div class="flex justify-end">
        <a href="{{ route('admin.offres.create') }}" class="gradient-sunset rounded-full px-5 py-2.5 text-sm font-medium text-lagoon-950">
            + Nouvelle offre
        </a>
    </div>

    <div class="mt-6 overflow-x-auto rounded-2xl bg-white shadow-sm ring-1 ring-lagoon-900/5">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-lagoon-900/5 text-xs uppercase tracking-wide text-lagoon-800/50">
                <tr>
                    <th class="px-6 py-4">Offre</th>
                    <th class="px-6 py-4">Prix</th>
                    <th class="px-6 py-4">Ordre</th>
                    <th class="px-6 py-4">Statut</th>
                    <th class="px-6 py-4"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-lagoon-900/5">
                @forelse ($offres as $offre)
                    <tr>
                        <td class="px-6 py-4">
                            <p class="font-medium text-lagoon-900">{{ $offre->titre }}</p>
                            <p class="text-lagoon-800/50">{{ $offre->accroche }}</p>
                        </td>
                        <td class="px-6 py-4 text-lagoon-800/70">{{ number_format($offre->prix_a_partir_de, 0, ',', ' ') }} FCFA</td>
                        <td class="px-6 py-4 text-lagoon-800/70">{{ $offre->ordre }}</td>
                        <td class="px-6 py-4">
                            <span class="rounded-full px-2.5 py-1 text-xs {{ $offre->actif ? 'bg-lagoongreen-600/10 text-lagoongreen-700' : 'bg-lagoon-900/5 text-lagoon-800/60' }}">
                                {{ $offre->actif ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('admin.offres.edit', $offre) }}" class="text-sunset-coral hover:underline">Modifier</a>
                            <form method="POST" action="{{ route('admin.offres.destroy', $offre) }}" class="inline"
                                onsubmit="return confirm('Supprimer cette offre ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="ml-4 text-red-500 hover:underline">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-lagoon-800/50">Aucune offre pour le moment.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

@endsection
