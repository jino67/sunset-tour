@extends('layouts.app')

@section('title', 'Nos Offres | Sunset Tour')

@section('content')

    <section class="bg-lagoon-900 pb-16 pt-36 text-sand-50">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <p class="text-sm font-medium uppercase tracking-[0.2em] text-sunset-amber">Formules</p>
            <h1 class="mt-3 font-serif text-4xl lg:text-5xl">Nos Offres</h1>
            <p class="mt-4 max-w-xl text-sand-50/70">Des expériences pensées pour chaque occasion, d'une sortie entre amis à un événement privatisé.</p>
        </div>
    </section>

    <section class="bg-sand-50 py-24">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <div class="grid gap-x-8 gap-y-24 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($offres as $offre)
                    <article
                        class="group relative flex flex-col {{ $loop->iteration % 3 === 2 ? 'md:mt-16' : '' }} {{ $loop->first ? 'md:col-span-2 lg:col-span-1' : '' }}"
                        data-reveal
                    >
                        <span class="pointer-events-none absolute -top-10 left-0 font-serif text-7xl text-lagoon-900/5 lg:text-8xl" aria-hidden="true">
                            {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                        </span>

                        <div class="relative aspect-[3/2] w-full overflow-hidden rounded-[1.75rem]" data-water-card>
                            <img
                                src="{{ asset('media/images/'.$offre->image) }}"
                                alt="{{ $offre->titre }}"
                                class="h-full w-full object-cover transition duration-700 group-hover:scale-105"
                                loading="lazy"
                            >
                            <x-water-shine />
                            <div class="absolute inset-0 bg-gradient-to-t from-lagoon-950/80 via-lagoon-950/10 to-transparent"></div>

                            <div class="absolute inset-x-5 bottom-5 z-20 flex items-end justify-between gap-3">
                                <div class="text-sand-50">
                                    <p class="font-serif text-2xl leading-none">{{ $offre->titre }}</p>
                                    @if ($offre->accroche)
                                        <p class="mt-1.5 text-xs text-sand-50/70">{{ $offre->accroche }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="relative z-10 -mt-8 ml-5 w-fit rounded-2xl bg-white px-5 py-3 shadow-lg shadow-lagoon-950/10 ring-1 ring-lagoon-900/5">
                            <p class="text-[10px] uppercase tracking-wide text-lagoon-800/40">À partir de</p>
                            <p class="font-serif text-xl text-lagoon-950">{{ number_format($offre->prix_a_partir_de, 0, ',', ' ') }} <span class="text-sm">FCFA</span></p>
                        </div>

                        <div class="mt-6 flex flex-1 flex-col px-1">
                            @if ($offre->description)
                                <p class="text-sm leading-relaxed text-lagoon-800/70">{{ $offre->description }}</p>
                            @endif

                            @if ($offre->inclus)
                                <ul class="mt-4 space-y-1.5 text-sm text-lagoon-800/70">
                                    @foreach ($offre->inclus as $item)
                                        <li class="flex items-start gap-2">
                                            <span class="mt-1.5 h-1 w-1 shrink-0 rounded-full bg-sunset-coral"></span>
                                            {{ $item }}
                                        </li>
                                    @endforeach
                                </ul>
                            @endif

                            <a href="{{ route('reservation') }}" class="mt-6 inline-flex w-fit items-center gap-2 border-b border-lagoon-900/20 pb-1 text-sm font-medium text-lagoon-900 transition group-hover:border-sunset-coral group-hover:text-sunset-coral">
                                Choisir cette offre
                                <span aria-hidden="true">→</span>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

@endsection
