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

    <section class="gradient-sand relative overflow-hidden py-24">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <div class="grid gap-x-8 gap-y-24 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($offres as $offre)
                    <article
                        class="group relative flex flex-col {{ $loop->iteration % 3 === 2 ? 'md:mt-16' : '' }} {{ $loop->first ? 'md:col-span-2 lg:col-span-1' : '' }}"
                        data-reveal
                        data-card-float
                    >
                        <span class="pointer-events-none absolute -top-10 left-0 font-serif text-7xl text-lagoon-900/5 lg:text-8xl" aria-hidden="true">
                            {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                        </span>

                        <div class="relative aspect-[3/2] w-full overflow-hidden rounded-xl" data-reveal-mask="up">
                            <img
                                src="{{ asset('media/images/'.$offre->image) }}"
                                alt="{{ $offre->titre }}"
                                class="h-full w-full object-cover transition duration-700 group-hover:scale-105"

                            >
                            <div class="absolute inset-0 bg-gradient-to-t from-lagoon-950/80 via-lagoon-950/10 to-transparent"></div>
                            <div class="absolute inset-0 bg-lagoon-950/0 transition-colors duration-500 group-hover:bg-lagoon-950/25"></div>

                            <div class="absolute inset-x-5 bottom-5 z-20 flex items-end justify-between gap-3">
                                <div class="text-sand-50">
                                    <p class="font-serif text-2xl leading-none transition-transform duration-500 group-hover:-translate-y-1">{{ $offre->titre }}</p>
                                    @if ($offre->accroche)
                                        <p class="mt-1.5 text-xs text-sand-50/70 opacity-70 transition-opacity duration-500 group-hover:opacity-100">{{ $offre->accroche }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="relative z-10 -mt-8 ml-5 w-fit rounded-xl bg-white px-5 py-3 shadow-lg shadow-lagoon-950/10 ring-1 ring-lagoon-900/5">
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

                            <a href="{{ route('reservation') }}" class="mt-6 inline-flex w-fit items-center gap-2 border-b border-lagoon-900/20 pb-1 text-sm font-medium text-lagoon-900 transition group-hover:border-sunset-coral group-hover:text-sunset-deep">
                                Choisir cette offre
                                <span aria-hidden="true">→</span>
                            </a>
                        </div>
                    </article>
                @endforeach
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
                <a href="{{ route('privatisation') }}" class="group inline-flex items-center gap-2.5 rounded-lg border border-sand-50/20 bg-sand-50/5 py-2.5 pl-6 pr-2.5 text-sm font-medium text-sand-50 transition-colors hover:border-sunset-amber/50 hover:bg-sand-50/10">
                    Organiser un événement d'entreprise
                    <span class="grid h-8 w-8 place-items-center rounded-full bg-sunset-amber text-lagoon-950 transition-transform duration-500 group-hover:rotate-45">
                        <span aria-hidden="true">→</span>
                    </span>
                </a>
            </div>
        </div>
    </section>
    @endif

    <x-cta-banner
        eyebrow="Envie de personnaliser ?"
        title="Composons votre"
        accent="sortie idéale"
        text="Chaque formule s'adapte à votre groupe, votre thème et votre budget. Dites-nous votre projet, on s'occupe du reste."
        :href="route('reservation')"
        label="Réserver ma croisière"
        tone="dark"
        class="gradient-sand pb-24 pt-4"
    />

@endsection
