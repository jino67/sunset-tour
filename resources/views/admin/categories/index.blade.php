@extends('layouts.admin')

@section('title', 'Catégories')
@section('heading', 'Catégories du blog')

@section('content')

    <div class="flex flex-wrap items-center justify-between gap-3">
        <p class="max-w-xl text-sm text-lagoon-800/60">Les catégories classent les articles et alimentent les puces de filtrage du blog. La couleur donne l'accent visuel de la catégorie.</p>
        <a href="{{ route('admin.categories.create') }}" class="gradient-sunset shrink-0 rounded-full px-5 py-2.5 text-sm font-medium text-lagoon-950">+ Nouvelle catégorie</a>
    </div>

    @if ($categories->isEmpty())
        <p class="mt-10 text-center text-sm text-lagoon-800/50">Aucune catégorie. Créez la première.</p>
    @else
        <div class="mt-6 overflow-hidden rounded-2xl ring-1 ring-lagoon-900/5">
            <table class="w-full text-sm">
                <thead class="bg-lagoon-900/[0.03] text-left text-xs uppercase tracking-wide text-lagoon-800/50">
                    <tr>
                        <th class="px-4 py-3">Catégorie</th>
                        <th class="px-4 py-3">Articles</th>
                        <th class="px-4 py-3">Ordre</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-lagoon-900/5 bg-white">
                    @foreach ($categories as $cat)
                        <tr>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center gap-2 font-medium text-lagoon-900">
                                    <span class="h-3.5 w-3.5 rounded-full ring-1 ring-black/5" style="background-color: {{ $cat->couleur }}"></span>
                                    {{ $cat->nom }}
                                </span>
                                @if ($cat->description)
                                    <p class="mt-0.5 text-xs text-lagoon-800/45">{{ $cat->description }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-lagoon-800/60">{{ $cat->articles_count }}</td>
                            <td class="px-4 py-3 text-lagoon-800/60">{{ $cat->ordre }}</td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <a href="{{ route('admin.categories.edit', $cat) }}" class="text-sunset-coral hover:underline">Éditer</a>
                                <form method="POST" action="{{ route('admin.categories.destroy', $cat) }}" class="ml-2 inline"
                                    onsubmit="return confirm('Supprimer cette catégorie ? Les articles liés ne seront pas supprimés (juste dissociés).');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:underline">Suppr.</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

@endsection
