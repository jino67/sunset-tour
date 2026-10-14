@extends('layouts.app')

@section('title', 'Notre Flotte | Sunset Tour')

@section('content')

    <section class="gradient-lagoon relative overflow-hidden pb-12 pt-28 text-sand-50">
        <div class="relative z-10 mx-auto max-w-7xl px-6 lg:px-8">
            <p class="text-sm font-medium uppercase tracking-[0.2em] text-sunset-amber">Nos embarcations</p>
            <h1 class="mt-3 font-serif text-4xl lg:text-5xl">La <span class="font-script text-[1.3em] leading-none text-sunset-amber">Flotte</span></h1>
            <p class="mt-4 max-w-2xl text-sand-50/70">
                Des embarcations double-pont pensées pour la fête comme pour l'intimité : un pont supérieur ouvert pour vivre le coucher de soleil à ciel
                ouvert, un salon couvert pour l'ambiance en soirée, adaptées à la taille et à l'énergie de votre groupe.
            </p>
        </div>
    </section>

    <section data-horizontal-gallery class="gradient-lagoon relative text-sand-50">
        <div
            data-horizontal-pin
            class="relative flex h-[100svh] snap-x snap-mandatory items-center overflow-x-auto overflow-y-hidden"
        >
            <div data-horizontal-track class="flex items-center gap-6 px-6 lg:gap-10 lg:pl-[8vw] lg:pr-[20vw]">

                <div class="w-[78vw] shrink-0 snap-center lg:w-[24vw]">
                    <p class="text-xs font-medium uppercase tracking-[0.3em] text-sunset-amber">Galerie</p>
                    <h2 class="mt-4 font-serif text-3xl leading-tight lg:text-4xl">Nos embarcations, une à une</h2>
                    <p class="mt-4 text-sm leading-relaxed text-sand-50/60">
                        Un aperçu, une à une, des embarcations qui vous emmènent sur la lagune.
                    </p>
                    <p class="mt-8 hidden items-center gap-3 text-xs uppercase tracking-[0.2em] text-sand-50/40 lg:flex">
                        <span class="h-px w-10 bg-sunset-amber/50"></span>
                        Continuez à défiler
                    </p>
                </div>

                @foreach ($bateaux as $bateau)
                    <figure
                        class="group relative h-[58vh] w-[78vw] shrink-0 snap-center overflow-hidden rounded-xl shadow-[0_30px_70px_-25px_rgba(0,0,0,0.7)] lg:h-[68vh] lg:w-[40vw]"
                    >

                        <img
                            data-gallery-image
                            src="{{ asset('media/images/'.$bateau->image) }}"
                            alt="{{ $bateau->nom }} · embarcation Sunset Tour sur la lagune Ébrié"

                            class="absolute inset-0 h-full w-[118%] max-w-none object-cover"

                        >
                        <div class="absolute inset-0 bg-gradient-to-t from-lagoon-950/75 via-transparent to-transparent"></div>

                        <figcaption class="absolute inset-x-0 bottom-0 z-20 flex items-end justify-between p-7">
                            <span class="font-serif text-lg text-sand-50">
                                {{ $bateau->nom }}
                                @if ($bateau->capacite)
                                    <span class="mt-1 block font-sans text-[11px] font-normal uppercase tracking-[0.15em] text-sand-50/50">Jusqu'à {{ $bateau->capacite }} invités</span>
                                @endif
                            </span>
                            <span class="font-serif text-4xl text-sand-50/25 lg:text-5xl">
                                {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                            </span>
                        </figcaption>
                    </figure>
                @endforeach

                <div class="flex w-[78vw] shrink-0 snap-center flex-col items-start gap-5 lg:w-[24vw]">
                    <x-nav-icon name="anchor" class="h-8 w-8 text-sunset-amber" />
                    <p class="font-serif text-2xl leading-snug">Une embarcation pour votre événement ?</p>
                    {{--
                        Choisir un bateau, c'est une demande de privatisation, pas
                        une place sur une date programmée : l'appel à l'action mène
                        donc au formulaire de proforma.
                    --}}
                    <a
                        href="{{ route('privatisation') }}#demande-proforma"
                        class="gradient-sunset inline-flex items-center gap-2 rounded-lg px-6 py-3 text-sm font-medium text-lagoon-950"
                    >
                        Demander une proforma
                        <span aria-hidden="true">→</span>
                    </a>
                </div>

            </div>

            <div class="pointer-events-none absolute inset-x-[15vw] bottom-8 z-20 hidden h-px bg-sand-50/15 lg:block">
                <span data-horizontal-progress class="block h-full w-full origin-left scale-x-0 bg-sunset-amber"></span>
            </div>
        </div>
    </section>

    <x-cta-banner
        eyebrow="Une question ?"
        title="Choisissons l'embarcation de"
        accent="votre événement"
        text="Capacité, équipement, pont ouvert ou salon couvert : dites-nous votre groupe, on vous oriente vers le bon bateau."
        :href="route('privatisation').'#demande-proforma'"
        label="Demander une proforma"
        tone="light"
        class="gradient-sand-deep py-20"
    />

@endsection
