@extends('layouts.app')

@section('title', 'Vie à bord | Sunset Tour')

@section('content')

    @php
        $galerie = [
            ['src' => 'croisieres/image00002.webp', 'ratio' => 'aspect-[3/2]', 'span' => 'lg:col-span-3', 'rotate' => '-rotate-1'],
            ['src' => 'croisieres/image00006.webp', 'ratio' => 'aspect-[2/3]', 'span' => 'lg:col-span-2', 'rotate' => 'rotate-1'],
            ['src' => 'nourriture/983A6911.webp', 'ratio' => 'aspect-[3/2]', 'span' => 'lg:col-span-3', 'rotate' => 'rotate-1'],
            ['src' => 'croisieres/image00009.webp', 'ratio' => 'aspect-[2/3]', 'span' => 'lg:col-span-2', 'rotate' => '-rotate-2'],
            ['src' => 'nourriture/983A6912.webp', 'ratio' => 'aspect-[3/2]', 'span' => 'lg:col-span-2', 'rotate' => 'rotate-2'],
            ['src' => 'croisieres/image00014.webp', 'ratio' => 'aspect-[2/3]', 'span' => 'lg:col-span-2', 'rotate' => '-rotate-1'],
            ['src' => 'croisieres/image00018.webp', 'ratio' => 'aspect-[3/2]', 'span' => 'lg:col-span-3', 'rotate' => 'rotate-1'],
            ['src' => 'nourriture/983A9573.webp', 'ratio' => 'aspect-[3/2]', 'span' => 'lg:col-span-3', 'rotate' => '-rotate-1'],
            ['src' => 'croisieres/image00023.webp', 'ratio' => 'aspect-[2/3]', 'span' => 'lg:col-span-2', 'rotate' => 'rotate-2'],
        ];
    @endphp

    <section class="bg-lagoon-900 pb-16 pt-36 text-sand-50">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <p class="text-sm font-medium uppercase tracking-[0.2em] text-sunset-amber">Ambiance</p>
            <h1 class="mt-3 font-serif text-4xl lg:text-5xl">Vie à bord</h1>
            <p class="mt-4 max-w-xl text-sand-50/70">Musique, saveurs locales, lumière dorée : un aperçu de ce qui vous attend à bord. Cliquez sur une photo pour l'agrandir.</p>
        </div>
    </section>

    <section class="bg-sand-50 py-24">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <div class="grid grid-cols-2 gap-x-6 gap-y-10 lg:grid-cols-6 lg:gap-x-8 lg:gap-y-14">
                @foreach ($galerie as $photo)
                    <button
                        type="button"
                        data-lightbox="{{ asset('media/images/'.$photo['src']) }}"
                        class="group relative block w-full {{ $photo['span'] }} {{ $photo['rotate'] }} rounded-2xl bg-white p-2 pb-6 shadow-[0_18px_35px_-15px_rgba(8,22,32,0.35)] transition duration-500 hover:rotate-0 hover:shadow-[0_24px_45px_-15px_rgba(8,22,32,0.45)] focus:outline-none focus-visible:ring-2 focus-visible:ring-sunset-amber"
                        data-reveal
                    >
                        <div class="relative {{ $photo['ratio'] }} overflow-hidden rounded-lg" data-water-card>
                            <img
                                src="{{ asset('media/images/'.$photo['src']) }}"
                                alt="Ambiance à bord Sunset Tour"
                                class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                loading="lazy"
                            >
                            <x-water-shine />
                            <span class="absolute inset-0 z-20 flex items-center justify-center bg-lagoon-950/0 opacity-0 transition duration-300 group-hover:bg-lagoon-950/30 group-hover:opacity-100">
                                <svg class="h-7 w-7 text-sand-50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 3H5a2 2 0 0 0-2 2v3m18 0V5a2 2 0 0 0-2-2h-3m0 18h3a2 2 0 0 0 2-2v-3M3 16v3a2 2 0 0 0 2 2h3" />
                                </svg>
                            </span>
                        </div>
                    </button>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-lagoon-950 py-20">
        <div class="mx-auto max-w-5xl px-6 lg:px-8">
            <p class="mb-6 text-center text-sm uppercase tracking-[0.2em] text-sunset-amber">En mouvement</p>
            <video
                class="w-full rounded-2xl"
                src="{{ asset('media/video/sunset-spot-full.mp4') }}"
                poster="{{ asset('media/video/sunset-spot-poster.jpg') }}"
                controls
                preload="none"
            ></video>
        </div>
    </section>

@endsection
