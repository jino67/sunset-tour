@extends('layouts.admin')

@section('title', 'Flotte')
@section('heading', 'Flotte')

@section('content')

    <div class="flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-lagoon-800/60">Les embarcations affichées sur la page <span class="font-medium text-lagoon-900">Flotte</span> du site. Glissez l'ordre via le champ « Ordre ».</p>
        <a href="{{ route('admin.bateaux.create') }}" class="gradient-sunset rounded-full px-5 py-2.5 text-sm font-medium text-lagoon-950">
            + Nouvelle embarcation
        </a>
    </div>

    <div class="mt-6 overflow-x-auto rounded-2xl bg-white shadow-sm ring-1 ring-lagoon-900/5">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-lagoon-900/5 text-xs uppercase tracking-wide text-lagoon-800/50">
                <tr>
                    <th class="px-6 py-4">Photo</th>
                    <th class="px-6 py-4">Nom</th>
                    <th class="px-6 py-4">Capacité</th>
                    <th class="px-6 py-4">Ordre</th>
                    <th class="px-6 py-4">Statut</th>
                    <th class="px-6 py-4"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-lagoon-900/5">
                @forelse ($bateaux as $bateau)
                    <tr>
                        <td class="px-6 py-4">
                            @if ($bateau->image)
                                <img src="{{ asset('media/images/'.$bateau->image) }}" alt="" class="h-14 w-20 rounded-lg object-cover">
                            @else
                                <span class="grid h-14 w-20 place-items-center rounded-lg bg-lagoon-900/5 text-xs text-lagoon-800/40">·</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 font-medium text-lagoon-900">{{ $bateau->nom }}</td>
                        <td class="px-6 py-4 text-lagoon-800/70">{{ $bateau->capacite ? $bateau->capacite.' invités' : '·' }}</td>
                        <td class="px-6 py-4 text-lagoon-800/70">{{ $bateau->ordre }}</td>
                        <td class="px-6 py-4">
                            <span class="rounded-full px-2.5 py-1 text-xs {{ $bateau->actif ? 'bg-lagoongreen-600/10 text-lagoongreen-700' : 'bg-lagoon-900/5 text-lagoon-800/60' }}">
                                {{ $bateau->actif ? 'Visible' : 'Masquée' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('admin.bateaux.edit', $bateau) }}" class="text-sunset-coral hover:underline">Modifier</a>
                            <form method="POST" action="{{ route('admin.bateaux.destroy', $bateau) }}" class="inline"
                                onsubmit="return confirm('Supprimer cette embarcation ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="ml-4 text-red-500 hover:underline">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-lagoon-800/50">Aucune embarcation. Ajoutez-en une pour peupler la page Flotte.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

@endsection
