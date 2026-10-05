@extends('layouts.app')

@section('title', 'Privatisation | Sunset Tour')

@section('content')

    <section class="relative flex h-[70svh] min-h-[420px] items-end overflow-hidden bg-sand-50">

        <div class="shape-wave-bottom absolute inset-0">
            <img
                src="{{ asset('media/images/'.($hero->image ?? 'flotte/pont-superieur.webp')) }}"
                alt="Événement privatisé Sunset Tour"
                class="absolute inset-0 h-full w-full object-cover"
            >
            <div class="absolute inset-0 bg-gradient-to-t from-lagoon-950 via-lagoon-950/50 to-lagoon-950/10"></div>
        </div>

        <div class="relative z-10 mx-auto w-full max-w-7xl px-6 pb-28 lg:px-8">
            @if ($hero->eyebrow)<p class="text-sm font-medium uppercase tracking-[0.2em] text-sunset-amber">{{ $hero->eyebrow }}</p>@endif
            <h1 class="mt-3 max-w-xl font-serif text-4xl text-sand-50 lg:text-5xl">{{ $hero->titre ?? 'Composez votre' }} @if ($hero->titre_accent)<span class="font-script text-[1.3em] leading-none text-sunset-amber">{{ $hero->titre_accent }}</span>@endif</h1>
            @if ($hero->sous_titre)<p class="mt-4 max-w-xl text-sand-50/75">{{ $hero->sous_titre }}</p>@endif
        </div>
    </section>

    <section class="gradient-sand relative overflow-hidden py-20">
        <div class="mx-auto max-w-5xl px-6 text-center lg:px-8">
            <p class="text-sm font-medium uppercase tracking-[0.2em] text-sunset-coral" data-reveal>Une parenthèse rien qu'à vous</p>
            <p class="mx-auto mt-5 max-w-3xl text-lg leading-relaxed text-lagoon-800/80 lg:text-xl" data-reveal>
                Anniversaire, mariage, événement d'entreprise ou simplement une envie d'exclusivité : privatisez une embarcation Sunset Tour et
                laissez-nous composer une expérience entièrement à votre image, de la décoration à la restauration.
            </p>

            @if ($chiffres->isNotEmpty())
                <div class="mt-14 grid gap-5 sm:grid-cols-3">
                    @foreach ($chiffres as $chiffre)
                        <div class="rounded-[1.75rem] border border-sand-100 bg-white p-8 shadow-card" data-reveal data-card-float>
                            <p class="font-serif text-4xl text-lagoon-950 lg:text-5xl">{{ $chiffre->titre }}</p>
                            <p class="mt-2 text-sm font-medium uppercase tracking-wide text-lagoon-800/50">{{ $chiffre->texte }}</p>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    @if ($prestations->isNotEmpty() || $occasions->isNotEmpty())
    <section class="gradient-lagoon relative overflow-hidden py-24 text-sand-50">
        <div class="relative z-10 mx-auto max-w-7xl px-6 lg:px-8">
            <div class="max-w-2xl" data-reveal>
                <p class="text-sm font-medium uppercase tracking-[0.2em] text-sunset-amber">Sur-mesure</p>
                <h2 class="mt-3 font-serif text-3xl lg:text-4xl">Ce que nous <span class="font-script text-[1.2em] leading-none text-sunset-amber">composons</span> pour vous</h2>
                <p class="mt-4 text-sand-50/70">Dites-nous votre projet ; nous orchestrons chaque détail pour que vous n'ayez qu'à embarquer et profiter.</p>
            </div>

            @if ($prestations->isNotEmpty())
                <div class="mt-14 grid gap-x-8 gap-y-12 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($prestations as $presta)
                        <div data-reveal>
                            <span class="font-serif text-4xl text-sand-50/15">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <h3 class="mt-4 font-serif text-xl leading-tight text-sand-50">{{ $presta->titre }}</h3>
                            @if ($presta->texte)<p class="mt-2 text-sm leading-relaxed text-sand-50/60">{{ $presta->texte }}</p>@endif
                        </div>
                    @endforeach
                </div>
            @endif

            @if ($occasions->isNotEmpty())
                <div class="mt-16 border-t border-sand-50/10 pt-10" data-reveal>
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-sand-50/40">Idéal pour</p>
                    <div class="mt-4 flex flex-wrap gap-2.5">
                        @foreach ($occasions as $occasion)
                            <span class="rounded-full border border-sand-50/10 bg-sand-50/5 px-4 py-2 text-sm text-sand-50/75 backdrop-blur-sm transition-colors hover:border-sunset-amber/40 hover:text-sand-50">{{ $occasion->titre }}</span>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
    @endif

    @if ($galerie->isNotEmpty())
        <section class="gradient-sand relative overflow-hidden py-24">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <div class="mb-10 flex items-center gap-3" data-reveal>
                    <span class="h-px w-10 bg-sunset-coral/50"></span>
                    <p class="text-xs font-semibold uppercase tracking-[0.25em] text-sunset-coral">Ils ont privatisé · en images</p>
                </div>
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($galerie as $photo)
                        <img
                            src="{{ asset('media/images/'.$photo->image) }}"
                            alt="{{ $photo->legende ?: 'Événement privatisé' }}"
                            class="{{ $photo->format === 'portrait' ? 'aspect-[2/3]' : 'aspect-[3/2]' }} w-full rounded-2xl object-cover shadow-card"
                            data-reveal-mask="{{ $loop->index % 2 === 0 ? 'up' : 'diagonal' }}"

                            data-reveal
                        >
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <x-cta-banner
        eyebrow="Sur-mesure"
        title="Parlons de votre"
        accent="événement"
        text="Décrivez-nous votre projet · anniversaire, mariage, entreprise · et nous revenons avec une proposition entièrement à votre image."
        :href="route('contact')"
        label="Faire une demande"
        tone="dark"
        class="gradient-sand pb-24 pt-8"
    />

@endsection
