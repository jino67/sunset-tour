@extends('layouts.app')

@section('title', 'Souvenirs | Sunset Tour')

@section('robots')
    <meta name="robots" content="noindex, follow">
@endsection

@section('content')

    <section class="gradient-lagoon relative overflow-hidden pb-16 pt-36 text-sand-50">
        <div class="relative z-10 mx-auto max-w-7xl px-6 lg:px-8">
            <p class="text-sm font-medium uppercase tracking-[0.2em] text-sunset-amber">Nos soirées en images</p>
            <h1 class="mt-3 font-serif text-4xl lg:text-5xl">Vos <span class="font-script text-[1.3em] leading-none text-sunset-amber">souvenirs</span></h1>
            <p class="mt-4 max-w-xl text-sand-50/70">Retrouvez les photos de nos croisières festives et téléchargez les vôtres. Choisissez la soirée à laquelle vous avez participé.</p>
        </div>
    </section>

    <section class="gradient-sand relative overflow-hidden py-24">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            @if ($albums->isEmpty())
                <div class="mx-auto max-w-md rounded-3xl bg-white/60 p-10 text-center shadow-card">
                    <p class="font-serif text-2xl text-lagoon-950">Les premiers albums arrivent bientôt</p>
                    <p class="mt-3 text-sm text-lagoon-800/60">Les photos de nos prochaines soirées seront publiées ici. Revenez après votre croisière !</p>
                    <a href="{{ route('nos-croisieres') }}" class="gradient-sunset mt-6 inline-flex rounded-full px-6 py-3 text-sm font-semibold text-lagoon-950 shadow-glow-amber">Voir les croisières</a>
                </div>
            @else
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($albums as $album)
                        <a href="{{ route('souvenirs.show', $album) }}" data-reveal data-card-float
                            class="group relative block overflow-hidden rounded-3xl bg-lagoon-950 shadow-card">
                            <div class="relative aspect-[4/5] overflow-hidden">
                                @if ($cover = $album->coverImage())
                                    <img src="{{ asset('media/images/'.$cover) }}" alt="{{ $album->titre }}" loading="lazy"
                                        class="h-full w-full object-cover transition duration-700 group-hover:scale-105">
                                @endif
                                <span class="absolute inset-0 bg-gradient-to-t from-lagoon-950 via-lagoon-950/20 to-transparent"></span>
                            </div>
                            <div class="absolute inset-x-0 bottom-0 z-20 p-6">
                                @if ($album->date_evenement)
                                    <p class="inline-flex items-center gap-1.5 text-xs font-semibold uppercase tracking-[0.18em] text-sunset-amber"><x-nav-icon name="calendar" class="h-3.5 w-3.5" />{{ $album->date_evenement->translatedFormat('d F Y') }}</p>
                                @endif
                                <div class="mt-1.5 flex items-end justify-between gap-3">
                                    <div class="min-w-0">
                                        <h2 class="font-serif text-2xl text-sand-50">{{ $album->titre }}</h2>
                                        <p class="mt-2 inline-flex items-center gap-1.5 text-sm text-sand-50/70">
                                            <x-nav-icon name="camera" class="h-4 w-4 text-sunset-amber" />
                                            {{ $album->photos->count() }} photo{{ $album->photos->count() > 1 ? 's' : '' }}
                                        </p>
                                    </div>
                                    <span class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-sand-50/15 text-sand-50 backdrop-blur-sm transition-all duration-300 group-hover:bg-sunset-amber group-hover:text-lagoon-950">
                                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17 17 7M9 7h8v8"/></svg>
                                    </span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

@endsection
