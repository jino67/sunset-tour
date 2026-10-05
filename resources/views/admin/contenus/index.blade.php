@extends('layouts.admin')

@section('title', 'Contenus')
@section('heading', 'Contenus éditoriaux')

@section('content')

    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="inline-flex flex-wrap rounded-full bg-lagoon-900/5 p-1 text-sm">
            <a href="{{ route('admin.contenus.index') }}"
                class="rounded-full px-4 py-1.5 font-medium transition {{ $sectionActive === null ? 'bg-white text-lagoon-900 shadow-sm' : 'text-lagoon-800/60 hover:text-lagoon-900' }}">Tous</a>
            @foreach ($sections as $slug => $label)
                <a href="{{ route('admin.contenus.index', ['section' => $slug]) }}"
                    class="rounded-full px-4 py-1.5 font-medium transition {{ $sectionActive === $slug ? 'bg-white text-lagoon-900 shadow-sm' : 'text-lagoon-800/60 hover:text-lagoon-900' }}">{{ \Illuminate\Support\Str::before($label, ' (') }}</a>
            @endforeach
        </div>
        <a href="{{ route('admin.contenus.create') }}" class="gradient-sunset rounded-full px-5 py-2.5 text-sm font-medium text-lagoon-950">+ Nouveau bloc</a>
    </div>

    <div class="mt-6 overflow-x-auto rounded-2xl bg-white shadow-sm ring-1 ring-lagoon-900/5">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-lagoon-900/5 text-xs uppercase tracking-wide text-lagoon-800/50">
                <tr>
                    <th class="px-6 py-4">Section</th>
                    <th class="px-6 py-4">Titre</th>
                    <th class="px-6 py-4">Texte</th>
                    <th class="px-6 py-4">Ordre</th>
                    <th class="px-6 py-4">Statut</th>
                    <th class="px-6 py-4"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-lagoon-900/5">
                @forelse ($blocs as $bloc)
                    <tr>
                        <td class="px-6 py-4 text-xs font-medium uppercase tracking-wide text-lagoon-800/50">{{ \Illuminate\Support\Str::before($sections[$bloc->section] ?? $bloc->section, ' (') }}</td>
                        <td class="px-6 py-4 font-medium text-lagoon-900">{{ $bloc->titre ?: '·' }}</td>
                        <td class="px-6 py-4 text-lagoon-800/60">{{ \Illuminate\Support\Str::limit($bloc->texte, 50) ?: '·' }}</td>
                        <td class="px-6 py-4 text-lagoon-800/70">{{ $bloc->ordre }}</td>
                        <td class="px-6 py-4">
                            <span class="rounded-full px-2.5 py-1 text-xs {{ $bloc->actif ? 'bg-lagoongreen-600/10 text-lagoongreen-700' : 'bg-lagoon-900/5 text-lagoon-800/60' }}">{{ $bloc->actif ? 'Visible' : 'Masqué' }}</span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('admin.contenus.edit', $bloc) }}" class="text-sunset-coral hover:underline">Modifier</a>
                            <form method="POST" action="{{ route('admin.contenus.destroy', $bloc) }}" class="inline" onsubmit="return confirm('Supprimer ce bloc ?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="ml-4 text-red-500 hover:underline">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-6 py-8 text-center text-lagoon-800/50">Aucun bloc pour cette section.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

@endsection
