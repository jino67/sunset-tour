@extends('layouts.app')

@section('title', 'Présentation | Sunset Tour')

@section('content')

    <section class="gradient-lagoon relative overflow-hidden pb-12 pt-28 text-sand-50">
        @if ($hero->image)
            <img src="{{ asset('media/images/'.$hero->image) }}" alt="" class="absolute inset-0 h-full w-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-lagoon-950 via-lagoon-950/70 to-lagoon-950/40"></div>
        @endif
        <div class="relative z-10 mx-auto max-w-7xl px-6 lg:px-8">
            @if ($hero->eyebrow)<p class="text-sm font-medium uppercase tracking-[0.2em] text-sunset-amber">{{ $hero->eyebrow }}</p>@endif
            <h1 class="mt-3 font-serif text-4xl lg:text-5xl">{{ $hero->titre ?? 'Notre' }} @if ($hero->titre_accent)<span class="font-script text-[1.3em] leading-none text-sunset-amber">{{ $hero->titre_accent }}</span>@endif</h1>
            @if ($hero->sous_titre)<p class="mt-4 max-w-2xl text-sand-50/70">{{ $hero->sous_titre }}</p>@endif
        </div>
    </section>

    <section class="gradient-sand relative overflow-hidden py-20">
        <div class="mx-auto grid max-w-7xl gap-12 px-6 lg:grid-cols-2 lg:px-8">
            <div class="relative">
                <div class="relative aspect-[4/3] w-full overflow-hidden rounded-xl" data-parallax-wrap data-reveal data-reveal-mask="diagonal">
                    <img src="{{ asset('media/images/croisieres/image00030.webp') }}" alt="Sunset Tour sur la lagune Ébrié" class="absolute inset-x-0 -top-[12%] h-[124%] w-full object-cover" data-parallax="0.14">
                </div>
                <div class="absolute -bottom-5 -right-5 z-20 flex flex-col items-center justify-center rounded-xl border-4 border-sand-50 bg-lagoon-950 px-6 py-4 text-center shadow-xl">
                    <p class="font-serif text-2xl text-sunset-amber">2023</p>
                    <p class="text-[8px] uppercase tracking-widest text-sand-50/60">Depuis</p>
                </div>
            </div>
            <div class="relative flex flex-col justify-center" data-reveal>

                <span
                    class="absolute -left-10 top-0 hidden text-[10px] uppercase tracking-[0.4em] text-lagoon-900/30 lg:block"
                    style="writing-mode: vertical-rl;"
                    aria-hidden="true"
                >
                    Notre histoire
                </span>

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

    <section class="gradient-lagoon relative overflow-hidden py-24 text-sand-50">
        <div class="absolute inset-0 bg-gradient-to-b from-lagoon-950/60 via-lagoon-950/30 to-lagoon-950/70"></div>


        <div class="relative mx-auto max-w-3xl px-6 text-center lg:px-8">
            <p class="mt-6 font-serif text-2xl leading-snug lg:text-3xl" data-reveal>
                "Offrir des moments inoubliables tout en valorisant les trésors naturels de notre pays (lagunes, plages, paysages)
                et en faisant rayonner le tourisme local."
            </p>
            <p class="mt-4 text-sm uppercase tracking-[0.2em] text-sand-50/40">Notre ambition</p>
        </div>
    </section>

    <section class="relative overflow-hidden gradient-sand-deep py-20">
        <div class="relative z-10 mx-auto max-w-7xl px-6 lg:px-8">
            <h2 class="text-center font-serif text-2xl text-lagoon-900 lg:text-3xl" data-reveal>Nos zones de croisière</h2>
            <p class="mx-auto mt-3 max-w-lg text-center text-sm text-lagoon-800/60" data-reveal>Trois départs, trois ambiances. Choisissez la vôtre.</p>

            <div class="mt-12 grid gap-6 lg:grid-cols-3">
                @foreach ($zones as $zone)
                    <article class="group overflow-hidden rounded-xl bg-white shadow-card ring-1 ring-lagoon-900/5" data-reveal>
                        <div class="relative aspect-[2/1] overflow-hidden">
                            <img
                                src="{{ asset('media/images/'.$zone['image']) }}"
                                alt="Croisière Sunset Tour au départ de {{ $zone['nom'] }}"
                                class="absolute inset-0 h-full w-full object-cover transition-transform duration-700 group-hover:scale-105"
                                loading="lazy"
                            >
                        </div>

                        <div class="p-6">
                            <h3 class="font-serif text-xl text-lagoon-950">{{ $zone['nom'] }}</h3>
                            <p class="mt-2 text-sm leading-relaxed text-lagoon-800/70">{{ $zone['description'] }}</p>

                            <a
                                href="{{ route('nos-croisieres', ['zone' => $zone['nom']]) }}"
                                class="mt-5 inline-flex items-center gap-2 border-b border-sunset-deep/30 pb-1 text-sm font-medium text-sunset-deep transition-colors hover:border-sunset-deep"
                            >
                                Voir les croisières
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <x-cta-banner
        eyebrow="Envie d'embarquer ?"
        title="Rejoignez la"
        accent="prochaine sortie"
        text="Découvrez le calendrier des croisières à venir sur vos zones préférées, d'Abidjan à Assinie."
        :href="route('nos-croisieres')"
        label="Voir les croisières"
        tone="dark"
        class="gradient-sand-deep pb-24 pt-4"
    />

@endsection
