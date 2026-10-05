@extends('layouts.admin')

@section('title', 'Bannières')
@section('heading', 'Bannières (hero)')

@section('content')

    <p class="text-sm text-lagoon-800/60">Le grand visuel + les textes en haut des pages <span class="font-medium text-lagoon-900">Accueil</span>, <span class="font-medium text-lagoon-900">Présentation</span> et <span class="font-medium text-lagoon-900">Privatisation</span>.</p>

    <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($heros as $hero)
            <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-lagoon-900/5">
                <div class="relative flex aspect-[16/9] items-end overflow-hidden bg-lagoon-950">
                    @if ($hero->image)
                        <img src="{{ asset('media/images/'.$hero->image) }}" alt="" class="absolute inset-0 h-full w-full object-cover opacity-80">
                    @else
                        <div class="absolute inset-0 gradient-lagoon"></div>
                    @endif
                    <div class="absolute inset-0 bg-gradient-to-t from-lagoon-950/80 to-transparent"></div>
                    <div class="relative z-10 p-4 text-sand-50">
                        @if ($hero->eyebrow)<p class="text-[10px] uppercase tracking-[0.18em] text-sunset-amber">{{ Str::limit($hero->eyebrow, 40) }}</p>@endif
                        <p class="font-serif text-lg leading-tight">{{ $hero->titre }} <span class="font-script text-sunset-amber">{{ $hero->titre_accent }}</span></p>
                    </div>
                </div>
                <div class="flex items-center justify-between gap-2 px-4 py-3">
                    <div>
                        <p class="text-sm font-medium text-lagoon-900">{{ $labels[$hero->page] ?? $hero->page }}</p>
                        <p class="text-xs text-lagoon-800/50">{{ $hero->page === 'accueil' ? 'Vidéo + poster' : ($hero->image ? 'Image de fond' : 'Fond dégradé') }}</p>
                    </div>
                    <a href="{{ route('admin.heros.edit', $hero) }}" class="gradient-sunset rounded-full px-4 py-2 text-xs font-medium text-lagoon-950">Modifier</a>
                </div>
            </div>
        @endforeach
    </div>

@endsection
