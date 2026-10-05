@extends('layouts.admin')

@section('title', 'Galeries')
@section('heading', 'Galeries photos')

@section('content')

    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="inline-flex rounded-full bg-lagoon-900/5 p-1 text-sm">
            <a href="{{ route('admin.photos.index') }}"
                class="rounded-full px-4 py-1.5 font-medium transition {{ $galerieActive === null ? 'bg-white text-lagoon-900 shadow-sm' : 'text-lagoon-800/60 hover:text-lagoon-900' }}">
                Toutes
            </a>
            @foreach ($galeries as $slug => $label)
                <a href="{{ route('admin.photos.index', ['galerie' => $slug]) }}"
                    class="rounded-full px-4 py-1.5 font-medium transition {{ $galerieActive === $slug ? 'bg-white text-lagoon-900 shadow-sm' : 'text-lagoon-800/60 hover:text-lagoon-900' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>
        <a href="{{ route('admin.photos.create') }}" class="gradient-sunset rounded-full px-5 py-2.5 text-sm font-medium text-lagoon-950">
            + Ajouter une photo
        </a>
    </div>

    @if ($photos->isEmpty())
        <p class="mt-10 text-center text-sm text-lagoon-800/50">Aucune photo dans cette galerie. Ajoutez-en une.</p>
    @else
        <div class="mt-6 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
            @foreach ($photos as $photo)
                <div class="group overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-lagoon-900/5">
                    <div class="relative {{ $photo->format === 'portrait' ? 'aspect-[2/3]' : 'aspect-[3/2]' }} overflow-hidden">
                        <img src="{{ asset('media/images/'.$photo->image) }}" alt="" class="h-full w-full object-cover">
                        @unless ($photo->actif)
                            <span class="absolute left-2 top-2 rounded-full bg-lagoon-950/80 px-2 py-0.5 text-[10px] font-medium text-sand-50">Masquée</span>
                        @endunless
                    </div>
                    <div class="flex items-center justify-between gap-2 px-3 py-2.5 text-xs">
                        <div class="min-w-0">
                            <p class="truncate font-medium text-lagoon-900">{{ $galeries[$photo->galerie] ?? $photo->galerie }}</p>
                            <p class="truncate text-lagoon-800/50">{{ $photo->legende ?: ucfirst($photo->format) }} · #{{ $photo->ordre }}</p>
                        </div>
                        <div class="flex shrink-0 items-center gap-2">
                            <a href="{{ route('admin.photos.edit', $photo) }}" class="text-sunset-coral hover:underline">Éditer</a>
                            <form method="POST" action="{{ route('admin.photos.destroy', $photo) }}"
                                onsubmit="return confirm('Supprimer cette photo ?');">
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
