@extends('layouts.app')

@section('title', 'Présentation | Sunset Tour')

@section('content')

    <section class="bg-lagoon-900 pb-16 pt-36 text-sand-50">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <p class="text-sm font-medium uppercase tracking-[0.2em] text-sunset-amber">Depuis 2023</p>
            <h1 class="mt-3 font-serif text-4xl lg:text-5xl">Notre histoire</h1>
        </div>
    </section>

    <section class="bg-sand-50 py-20">
        <div class="mx-auto grid max-w-7xl gap-12 px-6 lg:grid-cols-2 lg:px-8">
            <div class="relative aspect-[4/5] w-full overflow-hidden rounded-2xl" data-water-card data-parallax-wrap data-reveal>
                <img src="{{ asset('media/images/croisieres/image00030.webp') }}" alt="Sunset Tour sur la lagune Ébrié" class="absolute inset-x-0 -top-[12%] h-[124%] w-full object-cover" data-parallax="0.14">
                <x-water-shine />
            </div>
            <div class="flex flex-col justify-center" data-reveal>
                <p class="font-serif text-2xl leading-snug text-lagoon-900 lg:text-3xl">
                    "Sunset Tour est né d'une conviction simple : la lagune Ébrié mérite d'être vécue, pas seulement traversée."
                </p>
                <p class="mt-6 text-sm leading-relaxed text-lagoon-800/70">
                    Lancée en 2023 par <strong class="font-medium text-lagoon-900">GOOD FOR YOU</strong>, structure spécialisée dans l'événementiel et le
                    divertissement, Sunset Tour s'est imposée comme une référence dans l'organisation de croisières lagunaires thématiques, d'événements
                    sur-mesure et d'expériences immersives en Côte d'Ivoire. Nous proposons une nouvelle manière de découvrir Abidjan, Assinie ou
                    Jacqueville, à travers des activités nautiques, festives et culturelles.
                </p>
            </div>
        </div>
    </section>

    <section class="relative overflow-hidden bg-lagoon-950 py-24 text-sand-50">
        <canvas data-water-shader class="absolute inset-0 h-full w-full opacity-60" aria-hidden="true"></canvas>
        <div class="absolute inset-0 bg-gradient-to-b from-lagoon-950/60 via-lagoon-950/30 to-lagoon-950/70"></div>

        <div class="relative mx-auto max-w-3xl px-6 text-center lg:px-8">
            <x-nav-icon name="compass" class="mx-auto h-8 w-8 text-sunset-amber" />
            <p class="mt-6 font-serif text-2xl leading-snug lg:text-3xl" data-reveal>
                "Offrir des moments inoubliables tout en valorisant les trésors naturels de notre pays (lagunes, plages, paysages)
                et en faisant rayonner le tourisme local."
            </p>
            <p class="mt-4 text-sm uppercase tracking-[0.2em] text-sand-50/40">Notre ambition</p>
        </div>
    </section>

    <section class="bg-sand-100 py-20">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <h2 class="text-center font-serif text-2xl text-lagoon-900 lg:text-3xl" data-reveal>Nos zones de croisière</h2>
            <p class="mx-auto mt-3 max-w-lg text-center text-sm text-lagoon-800/60" data-reveal>Cliquez sur un point pour découvrir la zone.</p>
            <div class="mt-12">
                <x-carte-zones :zones="$zones" />
            </div>
        </div>
    </section>

@endsection
