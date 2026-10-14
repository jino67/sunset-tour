@extends('layouts.app')

@section('title', 'Nos Offres | Sunset Tour')

@section('content')

    <section class="gradient-lagoon relative overflow-hidden pb-12 pt-28 text-sand-50">
        <div class="relative z-10 mx-auto max-w-7xl px-6 lg:px-8">
            <p class="text-sm font-medium uppercase tracking-[0.2em] text-sunset-amber">Formules</p>
            <h1 class="mt-3 font-serif text-4xl lg:text-5xl">Nos <span class="font-script text-[1.25em] leading-none text-sunset-amber">Offres</span></h1>
            <p class="mt-4 max-w-xl text-sand-50/70">Des expériences pensées pour chaque occasion, d'une sortie entre amis à un événement privatisé.</p>
        </div>
    </section>

    <x-sous-onglets-offres />

    {{--
        Deux parcours, et un seul choix à faire en arrivant : prendre sa place
        sur une date programmée, ou faire chiffrer une sortie privée. Les
        tarifs des PASS ont rejoint le calendrier, là où l'on achète.
    --}}
    <section class="gradient-sand relative overflow-hidden py-20">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <div class="max-w-2xl" data-reveal>
                <p class="text-sm font-medium uppercase tracking-[0.2em] text-lagoon-800">Deux façons d'embarquer</p>
                <h2 class="mt-3 font-serif text-3xl text-lagoon-950 lg:text-4xl">
                    Une place, ou le <span class="font-script text-[1.25em] leading-none text-lagoon-800">bateau entier</span>
                </h2>
            </div>

            <div class="mt-12 grid gap-6 lg:grid-cols-2">

                <article class="group relative flex flex-col overflow-hidden rounded-xl bg-white shadow-card ring-1 ring-lagoon-900/5" data-reveal data-card-float>
                    <div class="relative aspect-[3/2] overflow-hidden" data-reveal-mask="up">
                        <img
                            src="{{ asset('media/images/croisieres/image00008.webp') }}"
                            alt="Croisière programmée Sunset Tour"
                            class="h-full w-full object-cover transition duration-700 group-hover:scale-105"
                            loading="lazy"
                        >
                        <div class="absolute inset-0 bg-gradient-to-t from-lagoon-950/75 via-transparent to-transparent"></div>
                        <p class="absolute inset-x-6 bottom-5 z-20 font-serif text-2xl text-sand-50">Nos croisières</p>
                    </div>

                    <div class="flex flex-1 flex-col p-7">
                        <p class="text-sm leading-relaxed text-lagoon-800/70">
                            Vous rejoignez une sortie déjà programmée, avec ses thèmes et son ambiance.
                            Trois pass au choix, buffet à bord, places limitées.
                        </p>

                        @if ($prochaines->isNotEmpty())
                            <ul class="mt-5 space-y-2 border-t border-lagoon-900/5 pt-5 text-sm">
                                @foreach ($prochaines as $prochaine)
                                    <li class="flex items-baseline justify-between gap-4">
                                        <a href="{{ route('reservation', ['croisiere' => $prochaine->id]) }}" class="min-w-0 truncate font-medium text-lagoon-900 hover:underline">
                                            {{ $prochaine->titre }}
                                        </a>
                                        <span class="shrink-0 text-xs text-lagoon-800/50">{{ $prochaine->date_heure->translatedFormat('d M') }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif

                        <div class="mt-auto pt-7">
                            <a href="{{ route('nos-croisieres') }}" class="gradient-sunset inline-flex items-center gap-2 rounded-lg px-6 py-3 text-sm font-semibold text-lagoon-950">
                                Voir le calendrier et les tarifs
                                <span aria-hidden="true">→</span>
                            </a>
                        </div>
                    </div>
                </article>

                <article class="group relative flex flex-col overflow-hidden rounded-xl bg-white shadow-card ring-1 ring-lagoon-900/5" data-reveal data-card-float>
                    <div class="relative aspect-[3/2] overflow-hidden" data-reveal-mask="diagonal">
                        <img
                            src="{{ asset('media/images/flotte/pont-superieur.webp') }}"
                            alt="Événement privatisé Sunset Tour"
                            class="h-full w-full object-cover transition duration-700 group-hover:scale-105"
                            loading="lazy"
                        >
                        <div class="absolute inset-0 bg-gradient-to-t from-lagoon-950/75 via-transparent to-transparent"></div>
                        <p class="absolute inset-x-6 bottom-5 z-20 font-serif text-2xl text-sand-50">Privatisation</p>
                    </div>

                    <div class="flex flex-1 flex-col p-7">
                        <p class="text-sm leading-relaxed text-lagoon-800/70">
                            Vous choisissez la date, le bateau et l'ambiance. Jusqu'à 60 invités,
                            de la décoration à la playlist. Devis sur-mesure.
                        </p>

                        <ul class="mt-5 space-y-2 border-t border-lagoon-900/5 pt-5 text-sm text-lagoon-800/70">
                            <li class="flex items-start gap-2.5"><span class="mt-1.5 h-1 w-1 shrink-0 rounded-full bg-sunset-coral"></span>Anniversaires, mariages, baptêmes</li>
                            <li class="flex items-start gap-2.5"><span class="mt-1.5 h-1 w-1 shrink-0 rounded-full bg-sunset-coral"></span>Soirées et séminaires d'entreprise</li>
                            <li class="flex items-start gap-2.5"><span class="mt-1.5 h-1 w-1 shrink-0 rounded-full bg-sunset-coral"></span>Team building sur l'eau</li>
                        </ul>

                        <div class="mt-auto pt-7">
                            <a href="{{ route('privatisation') }}#demande-proforma" class="group/btn inline-flex items-center gap-2.5 rounded-lg border border-lagoon-900/15 py-2.5 pl-6 pr-2.5 text-sm font-semibold text-lagoon-900 transition-colors hover:border-sunset-coral hover:bg-lagoon-900/5">
                                Demander une proforma
                                <span class="grid h-8 w-8 place-items-center rounded-full bg-sunset-amber text-lagoon-950 transition-transform duration-500 group-hover/btn:rotate-45">
                                    <span aria-hidden="true">→</span>
                                </span>
                            </a>
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </section>

    @if ($services->isNotEmpty())
    <section class="gradient-lagoon relative overflow-hidden py-24 text-sand-50">
        <div class="relative z-10 mx-auto max-w-7xl px-6 lg:px-8">
            <div class="max-w-2xl">
                <p class="text-sm font-medium uppercase tracking-[0.2em] text-sunset-amber">Pour les entreprises</p>
                <h2 class="mt-3 font-serif text-3xl lg:text-4xl">Bien plus que des <span class="font-script text-[1.25em] leading-none text-sunset-amber">croisières</span></h2>
                <p class="mt-4 text-sand-50/70">De la billetterie de groupe au team building sur-mesure, Sunset Tour accompagne vos événements professionnels de bout en bout, sur la lagune Ébrié.</p>
            </div>

            <div class="mt-14 grid gap-x-8 gap-y-12 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($services as $service)
                    <div class="relative" data-reveal>
                        <div class="flex items-center gap-3">
                            <span class="font-serif text-4xl text-sand-50/15">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            @if ($service->icone)
                                <span class="grid h-10 w-10 place-items-center rounded-full bg-sunset-amber/15 text-sunset-amber">
                                    <x-nav-icon :name="$service->icone" class="h-5 w-5" />
                                </span>
                            @endif
                        </div>
                        <h3 class="mt-5 font-serif text-xl leading-tight text-sand-50">{{ $service->titre }}</h3>
                        @if ($service->texte)<p class="mt-2 text-sm leading-relaxed text-sand-50/60">{{ $service->texte }}</p>@endif
                        @if ($service->items)
                            <ul class="mt-4 space-y-2 text-sm text-sand-50/75">
                                @foreach ($service->items as $point)
                                    <li class="flex items-start gap-2.5">
                                        <span class="mt-1.5 h-1 w-1 shrink-0 rounded-full bg-sunset-amber"></span>
                                        {{ $point }}
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                @endforeach
            </div>

            <div class="mt-14">
                <a href="{{ route('privatisation') }}#demande-proforma" class="group inline-flex items-center gap-2.5 rounded-lg border border-sand-50/20 bg-sand-50/5 py-2.5 pl-6 pr-2.5 text-sm font-medium text-sand-50 transition-colors hover:border-sunset-amber/50 hover:bg-sand-50/10">
                    Demander une proforma entreprise
                    <span class="grid h-8 w-8 place-items-center rounded-full bg-sunset-amber text-lagoon-950 transition-transform duration-500 group-hover:rotate-45">
                        <span aria-hidden="true">→</span>
                    </span>
                </a>
            </div>
        </div>
    </section>
    @endif

    <x-cta-banner
        eyebrow="Une date en tête ?"
        title="Réservez votre"
        accent="place à bord"
        text="Le calendrier des prochains départs, les trois pass et leurs tarifs : tout est sur une seule page."
        :href="route('nos-croisieres')"
        label="Voir nos croisières"
        tone="dark"
        class="gradient-sand pb-24 pt-4"
    />

@endsection
