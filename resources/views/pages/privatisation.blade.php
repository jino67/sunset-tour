@extends('layouts.app')

@section('title', 'Privatisation | Sunset Tour')

@section('content')

    <section class="relative flex h-[70svh] min-h-[420px] items-end overflow-hidden bg-lagoon-950">
        <img
            src="{{ asset('media/images/privatisation/983A1959.webp') }}"
            alt="Événement privatisé Sunset Tour"
            class="absolute inset-0 h-full w-full object-cover"
        >
        <div class="absolute inset-0 bg-gradient-to-t from-lagoon-950 via-lagoon-950/50 to-lagoon-950/10"></div>
        <div class="relative z-10 mx-auto w-full max-w-7xl px-6 pb-16 lg:px-8">
            <p class="text-sm font-medium uppercase tracking-[0.2em] text-sunset-amber">Sur-mesure</p>
            <h1 class="mt-3 max-w-xl font-serif text-4xl text-sand-50 lg:text-5xl">Composez votre soirée</h1>
        </div>
    </section>

    <section class="bg-sand-50 py-16">
        <div class="mx-auto max-w-3xl px-6 text-center lg:px-8">
            <p class="text-lg leading-relaxed text-lagoon-800/80" data-reveal>
                Anniversaire, mariage, événement d'entreprise ou simplement une envie d'exclusivité : privatisez une embarcation Sunset Tour
                et laissez-nous composer une expérience entièrement à votre image, de la décoration à la restauration.
            </p>
        </div>
    </section>

    <section class="bg-sand-50 pb-16">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach (['983A1684 (2)', '983A2015 (2)', '983A2139', '983A2337 (2)'] as $ref)
                    <img
                        src="{{ asset('media/images/privatisation/'.$ref.'.webp') }}"
                        alt="Événement privatisé"
                        class="aspect-[3/4] w-full rounded-2xl object-cover"
                        loading="lazy"
                        data-reveal
                    >
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-lagoon-900 py-20 text-sand-50">
        <div class="mx-auto max-w-2xl px-6 text-center lg:px-8">
            <h2 class="font-serif text-3xl" data-reveal>Parlons de votre événement</h2>
            <p class="mt-4 text-sand-50/70" data-reveal>Décrivez-nous votre projet, nous revenons vers vous avec une proposition sur-mesure.</p>
            <a href="{{ route('contact') }}" class="gradient-sunset mt-8 inline-block rounded-full px-7 py-3 text-sm font-medium text-lagoon-950">
                Faire une demande
            </a>
        </div>
    </section>

@endsection
