@extends('layouts.app')

@section('title', 'Notre Flotte | Sunset Tour')

@section('content')

    @php
        $bateaux = ['983A2381', '983A2394', '983A2398', '983A2399', '983A2407', '983A2409', '983A2411', '983A2423'];
        $spans = [
            'lg:col-span-4',
            'lg:col-span-2',
            'lg:col-span-2',
            'lg:col-span-4',
            'lg:col-span-3',
            'lg:col-span-3',
            'lg:col-span-2',
            'lg:col-span-4',
        ];
    @endphp

    <section class="bg-lagoon-900 pb-16 pt-36 text-sand-50">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <p class="text-sm font-medium uppercase tracking-[0.2em] text-sunset-amber">Nos embarcations</p>
            <h1 class="mt-3 font-serif text-4xl lg:text-5xl">La Flotte</h1>
            <p class="mt-4 max-w-2xl text-sand-50/70">
                Des embarcations double-pont pensées pour la fête comme pour l'intimité : un pont supérieur ouvert pour vivre le coucher de soleil à ciel
                ouvert, un salon couvert pour l'ambiance en soirée, adaptées à la taille et à l'énergie de votre groupe.
            </p>
        </div>
    </section>

    <section class="bg-sand-50 py-20">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <div class="grid grid-cols-2 gap-4 lg:grid-cols-6">
                @foreach ($bateaux as $ref)
                    <div class="group relative aspect-[3/2] overflow-hidden rounded-2xl {{ $spans[$loop->index] ?? '' }}" data-reveal data-water-card>
                        <img
                            src="{{ asset('media/images/flotte/'.$ref.'.webp') }}"
                            alt="Embarcation Sunset Tour sur la lagune Ébrié"
                            class="h-full w-full object-cover transition duration-700 group-hover:scale-110"
                            loading="lazy"
                        >
                        <x-water-shine />
                        <div class="absolute inset-0 bg-gradient-to-t from-lagoon-950/60 via-transparent to-transparent opacity-0 transition duration-500 group-hover:opacity-100"></div>
                        <span class="absolute bottom-4 left-4 z-20 translate-y-2 font-serif text-sm text-sand-50 opacity-0 transition duration-500 group-hover:translate-y-0 group-hover:opacity-100">
                            Sunset Tour
                        </span>
                    </div>
                @endforeach
            </div>

            <div class="mt-20 flex flex-col items-center gap-6 text-center">
                <x-nav-icon name="wheel" class="h-10 w-10 text-sunset-coral" />
                <p class="max-w-md text-lagoon-800/60">Une question sur la capacité ou l'équipement d'une embarcation pour votre événement ?</p>
                <a href="{{ route('contact') }}" class="gradient-sunset inline-block rounded-full px-7 py-3 text-sm font-medium text-lagoon-950">
                    Contactez-nous
                </a>
            </div>
        </div>
    </section>

@endsection
