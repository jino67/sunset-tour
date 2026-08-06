@extends('layouts.app')

@section('title', 'Sunset Tour | La lagune, autrement')

@section('content')

    {{-- Hero --}}
    <section class="relative flex h-[100svh] min-h-[560px] items-end overflow-hidden bg-lagoon-950">
        <video
            class="absolute inset-0 h-full w-full object-cover"
            src="{{ asset('media/video/sunset-tour-hero.mp4') }}"
            poster="{{ asset('media/video/sunset-tour-poster.jpg') }}"
            autoplay
            muted
            loop
            playsinline
        ></video>
        <div class="absolute inset-0 bg-gradient-to-t from-lagoon-950 via-lagoon-950/40 to-lagoon-950/10"></div>

        <div class="relative z-10 mx-auto w-full max-w-7xl px-6 pb-20 pt-40 lg:px-8 lg:pb-28">
            <p class="text-sm font-medium uppercase tracking-[0.2em] text-sunset-amber" data-reveal>Lagune Ébrié · Abidjan · Assinie · Jacqueville</p>
            <h1 class="mt-4 max-w-2xl font-serif text-5xl leading-[1.05] text-sand-50 sm:text-6xl lg:text-7xl" data-reveal>
                La lagune ne se regarde pas.<br class="hidden sm:block"> Elle se vit.
            </h1>
            <p class="mt-6 max-w-lg text-base text-sand-50/80 lg:text-lg" data-reveal>
                Croisières lagunaires festives et exclusives depuis 2023. Sunset Tour vous emmène là où le coucher de soleil devient une expérience.
            </p>
            <div class="mt-8 flex flex-wrap gap-4" data-reveal>
                <a href="{{ route('reservation') }}" class="gradient-sunset rounded-full px-7 py-3 text-sm font-medium text-lagoon-950">
                    Réserver ma croisière
                </a>
                <a href="{{ route('nos-croisieres') }}" class="rounded-full border border-sand-50/30 px-7 py-3 text-sm font-medium text-sand-50 hover:bg-sand-50/10">
                    Voir les prochaines croisières
                </a>
            </div>
        </div>
    </section>

    <x-recherche-croisieres :zones="$zones" :themes="$themes" floating />

    {{-- Prochaine croisière --}}
    @if ($prochaineCroisiere)
        <section class="bg-lagoon-950 pb-16 pt-24 text-sand-50">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <div class="grid items-center gap-10 overflow-hidden rounded-[2rem] bg-gradient-to-br from-lagoon-900 to-lagoon-800 ring-1 ring-sand-50/10 lg:grid-cols-[1.1fr_1fr]">
                    <div class="p-8 lg:p-12" data-reveal>
                        <p class="text-xs font-medium uppercase tracking-[0.25em] text-sunset-amber">Avant-première</p>
                        <h2 class="mt-3 font-serif text-3xl leading-tight lg:text-4xl">{{ $prochaineCroisiere->titre }}</h2>
                        @if ($prochaineCroisiere->theme)
                            <p class="mt-2 text-sand-50/60">{{ $prochaineCroisiere->theme }}</p>
                        @endif

                        <div class="mt-6 flex flex-wrap gap-6 text-sm">
                            <div>
                                <p class="text-sand-50/40">Départ</p>
                                <p class="mt-1 font-medium">{{ $prochaineCroisiere->date_heure->translatedFormat('l d F, H\hi') }}</p>
                            </div>
                            @if ($prochaineCroisiere->lieu_depart)
                                <div>
                                    <p class="text-sand-50/40">Lieu</p>
                                    <p class="mt-1 font-medium">{{ $prochaineCroisiere->lieu_depart }}</p>
                                </div>
                            @endif
                            @if ($prochaineCroisiere->affichage_places_restantes)
                                <div>
                                    <p class="text-sand-50/40">Places restantes</p>
                                    <p class="mt-1 font-medium text-sunset-amber">{{ $prochaineCroisiere->placesRestantes() }} / {{ $prochaineCroisiere->capacite_totale }}</p>
                                </div>
                            @endif
                        </div>

                        <a href="{{ route('nos-croisieres') }}" class="gradient-sunset mt-8 inline-block rounded-full px-7 py-3 text-sm font-medium text-lagoon-950">
                            Voir toutes les croisières
                        </a>
                    </div>
                    <div class="relative h-64 lg:h-full">
                        <img
                            src="{{ asset('media/images/'.$prochaineCroisiere->image) }}"
                            alt="{{ $prochaineCroisiere->titre }}"
                            class="absolute inset-0 h-full w-full object-cover"
                            loading="lazy"
                        >
                        <div class="absolute inset-0 bg-gradient-to-r from-lagoon-900/40 to-transparent lg:bg-gradient-to-l"></div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <x-wave-divider />

    {{-- Récit en 3 temps --}}
    <section class="bg-sand-50 py-24">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <div class="grid gap-16 lg:grid-cols-3">
                <div data-reveal>
                    <div class="relative aspect-[3/2] w-full overflow-hidden rounded-2xl" data-water-card data-parallax-wrap>
                        <img src="{{ asset('media/images/croisieres/image00003.webp') }}" alt="La lagune Ébrié au coucher du soleil" class="absolute inset-x-0 -top-[12%] h-[124%] w-full object-cover" data-parallax="0.10" loading="lazy">
                        <x-water-shine />
                    </div>
                    <h3 class="mt-6 font-serif text-2xl">La lagune</h3>
                    <p class="mt-2 text-sm text-lagoon-800/70">Un terrain de jeu unique entre Abidjan, Assinie et Jacqueville, à l'heure où la lumière devient dorée.</p>
                </div>
                <div data-reveal>
                    <div class="relative aspect-[3/2] w-full overflow-hidden rounded-2xl" data-water-card data-parallax-wrap>
                        <img src="{{ asset('media/images/flotte/983A2394.webp') }}" alt="Embarcation Sunset Tour" class="absolute inset-x-0 -top-[12%] h-[124%] w-full object-cover" data-parallax="0.16" loading="lazy">
                        <x-water-shine />
                    </div>
                    <h3 class="mt-6 font-serif text-2xl">L'embarcation</h3>
                    <p class="mt-2 text-sm text-lagoon-800/70">Une flotte pensée pour la fête comme pour l'intimité, à choisir selon votre groupe et votre envie.</p>
                </div>
                <div data-reveal>
                    <div class="relative aspect-[3/2] w-full overflow-hidden rounded-2xl" data-water-card data-parallax-wrap>
                        <img src="{{ asset('media/images/privatisation/983A1765.webp') }}" alt="Ambiance à bord Sunset Tour" class="absolute inset-x-0 -top-[12%] h-[124%] w-full object-cover" data-parallax="0.22" loading="lazy">
                        <x-water-shine />
                    </div>
                    <h3 class="mt-6 font-serif text-2xl">L'exclusivité</h3>
                    <p class="mt-2 text-sm text-lagoon-800/70">Croisières de groupe ou privatisation sur-mesure : l'expérience s'adapte à votre événement.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Compteurs en direct --}}
    <section class="bg-sand-100 py-20">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <p class="text-center text-sm font-medium uppercase tracking-[0.2em] text-lagoon-800/40" data-reveal>En ce moment sur Sunset Tour</p>
            <div class="mt-10 grid grid-cols-2 gap-8 text-center lg:grid-cols-4">
                @foreach ([
                    ['value' => $stats['croisieres_programmees'], 'label' => 'Croisières programmées'],
                    ['value' => $stats['places_reservees_mois'], 'label' => 'Places réservées ce mois'],
                    ['value' => $stats['places_disponibles'], 'label' => 'Places disponibles à venir'],
                    ['value' => $stats['offres_actives'], 'label' => 'Formules actives'],
                ] as $stat)
                    <div data-reveal>
                        <p class="font-serif text-5xl text-lagoon-950 lg:text-6xl">
                            <span data-counter="{{ $stat['value'] }}">0</span>
                        </p>
                        <p class="mt-2 text-sm text-lagoon-800/60">{{ $stat['label'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <x-wave-divider color="fill-lagoon-950" />

    {{-- CTA final --}}
    <section class="bg-lagoon-950 py-24 text-center text-sand-50">
        <div class="mx-auto max-w-2xl px-6">
            <h2 class="font-serif text-4xl" data-reveal>Prêt à embarquer ?</h2>
            <p class="mt-4 text-sand-50/70" data-reveal>Réservez votre place ou composez une privatisation sur-mesure pour votre prochain événement.</p>
            <div class="mt-8 flex flex-wrap justify-center gap-4" data-reveal>
                <a href="{{ route('reservation') }}" class="gradient-sunset rounded-full px-7 py-3 text-sm font-medium text-lagoon-950">Réserver</a>
                <a href="{{ route('privatisation') }}" class="rounded-full border border-sand-50/30 px-7 py-3 text-sm font-medium hover:bg-sand-50/10">Privatiser une croisière</a>
            </div>
        </div>
    </section>

@endsection
