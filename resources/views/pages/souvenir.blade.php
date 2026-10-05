@extends('layouts.app')

@section('title', $album->titre.' | Souvenirs Sunset Tour')

@section('robots')
    <meta name="robots" content="noindex, follow">
@endsection

@section('content')

    <section class="gradient-lagoon relative overflow-hidden pb-16 pt-36 text-sand-50">
        <div class="relative z-10 mx-auto max-w-7xl px-6 lg:px-8">
            @php $viaLien = $viaLien ?? false; $zipUrl = $zipUrl ?? null; @endphp
            @unless ($viaLien)
                <a href="{{ route('souvenirs') }}" class="inline-flex items-center gap-2 text-sm text-sand-50/60 transition hover:text-sunset-amber">← Tous les albums</a>
            @endunless
            @if ($album->date_evenement)
                <p class="mt-6 inline-flex items-center gap-2 text-sm font-medium uppercase tracking-[0.2em] text-sunset-amber"><x-nav-icon name="calendar" class="h-4 w-4" />{{ $album->date_evenement->translatedFormat('l d F Y') }}</p>
            @endif
            <h1 class="mt-2 font-serif text-4xl lg:text-5xl">{{ $album->titre }}</h1>
            @if ($album->description)
                <p class="mt-4 max-w-2xl text-sand-50/70">{{ $album->description }}</p>
            @endif
            <div class="mt-6 flex flex-wrap items-center gap-4">
                <p class="text-sm text-sand-50/55">{{ $album->photos->count() }} photo{{ $album->photos->count() > 1 ? 's' : '' }} · touchez pour agrandir, téléchargez d'un clic.</p>
                @if ($zipUrl && $album->photos->isNotEmpty())
                    <a href="{{ $zipUrl }}" class="inline-flex items-center gap-2.5 rounded-full bg-sand-50 py-2 pl-5 pr-2 text-sm font-semibold text-lagoon-950 shadow-card transition-colors hover:bg-sunset-amber">
                        Télécharger tout (ZIP)
                        <span class="grid h-8 w-8 place-items-center rounded-full bg-lagoon-950/10">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v12m0 0 4-4m-4 4-4-4M4 21h16"/></svg>
                        </span>
                    </a>
                @endif
            </div>
        </div>
    </section>

    <section class="gradient-sand relative overflow-hidden py-20">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            @if ($album->photos->isEmpty())
                <p class="text-center text-lagoon-800/50">Les photos de cette soirée arrivent bientôt.</p>
            @else
                <div class="columns-2 gap-4 sm:columns-3 lg:columns-4">
                    @foreach ($album->photos as $photo)
                        @php
                            $full = asset('media/images/'.$photo->image);
                            $thumb = asset('media/images/'.$photo->vignette());
                        @endphp
                        <div class="group relative mb-4 break-inside-avoid overflow-hidden rounded-2xl bg-white shadow-card">
                            <button type="button" data-lightbox="{{ $full }}" class="block w-full focus:outline-none focus-visible:ring-2 focus-visible:ring-sunset-amber">
                                <img src="{{ $thumb }}" alt="Photo de la soirée {{ $album->titre }}" loading="lazy" class="w-full transition duration-500 group-hover:brightness-95">
                            </button>
                            <a href="{{ $full }}" download="sunset-tour-{{ $album->slug }}-{{ $loop->iteration }}.jpg"
                                class="absolute bottom-2.5 right-2.5 z-20 grid h-10 w-10 place-items-center rounded-full bg-lagoon-950/70 text-sand-50 opacity-100 backdrop-blur-sm transition duration-300 hover:bg-sunset-amber hover:text-lagoon-950 lg:opacity-0 lg:group-hover:opacity-100"
                                aria-label="Télécharger cette photo">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v12m0 0 4-4m-4 4-4-4M4 21h16"/></svg>
                            </a>
                        </div>
                    @endforeach
                </div>

                <div class="mt-14 text-center">
                    <a href="mailto:info@sunset-tour.com?subject=Demande%20de%20retrait%20d'une%20photo%20-%20{{ urlencode($album->titre) }}"
                        class="text-xs text-lagoon-800/50 underline decoration-lagoon-800/20 underline-offset-4 transition hover:text-sunset-coral">
                        Une photo de vous que vous souhaitez retirer ? Demandez son retrait.
                    </a>
                </div>
            @endif
        </div>
    </section>

@endsection
