@extends('layouts.admin')

@section('title', 'Souvenirs')
@section('heading', 'Albums souvenirs')

@section('content')

    <div class="flex flex-wrap items-center justify-between gap-3">
        <p class="max-w-xl text-sm text-lagoon-800/60">
            Un album par soirée. Ajoutez les photos des participants, puis publiez : chaque album publié apparaît sur la page
            <span class="font-medium text-lagoon-900">Souvenirs</span> du site.
        </p>
        <a href="{{ route('admin.albums.create') }}" class="gradient-sunset shrink-0 rounded-full px-5 py-2.5 text-sm font-medium text-lagoon-950">
            + Nouvel album
        </a>
    </div>

    @if ($albums->isEmpty())
        <p class="mt-10 text-center text-sm text-lagoon-800/50">Aucun album pour l'instant. Créez le premier.</p>
    @else
        <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($albums as $album)
                <div class="group overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-lagoon-900/5">
                    <a href="{{ route('admin.albums.edit', $album) }}" class="relative block aspect-[3/2] overflow-hidden bg-lagoon-900/5">
                        @if ($cover = $album->coverImage())
                            <img src="{{ asset('media/images/'.$cover) }}" alt="" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                        @else
                            <span class="grid h-full w-full place-items-center text-sm text-lagoon-800/40">Pas encore de photo</span>
                        @endif
                        <span class="absolute left-2 top-2 rounded-full px-2 py-0.5 text-[10px] font-medium {{ $album->publie ? 'bg-lagoongreen-600 text-white' : 'bg-lagoon-950/80 text-sand-50' }}">
                            {{ $album->publie ? 'Publié' : 'Brouillon' }}
                        </span>
                    </a>
                    <div class="flex items-center justify-between gap-2 px-4 py-3">
                        <div class="min-w-0">
                            <p class="truncate font-medium text-lagoon-900">{{ $album->titre }}</p>
                            <p class="text-xs text-lagoon-800/50">
                                {{ $album->date_evenement?->translatedFormat('d F Y') ?? 'Sans date' }} · {{ $album->photos_count }} photo{{ $album->photos_count > 1 ? 's' : '' }}
                            </p>
                        </div>
                        <div class="flex shrink-0 items-center gap-2 text-xs">
                            <a href="{{ route('admin.albums.edit', $album) }}" class="text-sunset-coral hover:underline">Gérer</a>
                            <form method="POST" action="{{ route('admin.albums.destroy', $album) }}"
                                onsubmit="return confirm('Supprimer cet album et toutes ses photos ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:underline">Suppr.</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

@endsection
