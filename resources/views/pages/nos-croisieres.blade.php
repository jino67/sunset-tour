@extends('layouts.app')

@section('title', 'Nos Croisières | Sunset Tour')

@section('content')

    <section class="bg-lagoon-900 pb-24 pt-36 text-sand-50">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <p class="text-sm font-medium uppercase tracking-[0.2em] text-sunset-amber">Calendrier</p>
            <h1 class="mt-3 font-serif text-4xl lg:text-5xl">Nos Croisières</h1>
            <p class="mt-4 max-w-xl text-sand-50/70">Les prochains départs sur la lagune Ébrié. Les places sont limitées, réservez la vôtre avant qu'il n'en reste plus.</p>
        </div>
    </section>

    <x-recherche-croisieres :zones="$zones" :themes="$themes" :selected="request()->only(['zone', 'theme', 'date'])" floating />

    <section class="bg-sand-50 pb-24 pt-20">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            @if ($croisieres->isEmpty())
                <div class="rounded-[2rem] bg-white py-20 text-center ring-1 ring-lagoon-900/5">
                    <p class="text-lagoon-800/60">Aucune croisière ne correspond à cette recherche pour le moment.</p>
                    <a href="{{ route('nos-croisieres') }}" class="mt-4 inline-block text-sm text-sunset-coral hover:underline">Réinitialiser les filtres</a>
                </div>
            @else
                @php $feature = $croisieres->first(); @endphp

                {{-- Carte vedette --}}
                <article class="group relative overflow-hidden rounded-[2rem] bg-lagoon-950 text-sand-50 {{ $feature->estComplete() ? 'opacity-70' : '' }}" data-reveal>
                    <div class="grid lg:grid-cols-2">
                        <div class="relative aspect-[3/4] overflow-hidden lg:aspect-auto" data-water-card>
                            <img
                                src="{{ asset('media/images/'.$feature->image) }}"
                                alt="{{ $feature->titre }}"
                                class="absolute inset-0 h-full w-full object-cover transition duration-700 group-hover:scale-105"
                                loading="lazy"
                            >
                            <div class="absolute inset-0 bg-gradient-to-t from-lagoon-950 via-transparent to-transparent lg:bg-gradient-to-r"></div>
                            <x-water-shine />
                            @if ($feature->recurrence === 'dimanche_recurrente')
                                <span class="gradient-sunset absolute left-6 top-6 z-20 rounded-full px-3 py-1 text-xs font-medium text-lagoon-950">
                                    Croisière du dimanche
                                </span>
                            @endif
                        </div>
                        <div class="flex flex-col justify-center p-8 lg:p-14">
                            <p class="text-xs font-medium uppercase tracking-[0.25em] text-sunset-amber">Prochain départ</p>
                            <h2 class="mt-3 font-serif text-3xl leading-tight lg:text-4xl">{{ $feature->titre }}</h2>
                            @if ($feature->theme)
                                <p class="mt-2 text-sand-50/60">{{ $feature->theme }}</p>
                            @endif

                            <div class="mt-8 flex flex-wrap gap-x-10 gap-y-4 text-sm">
                                <div>
                                    <p class="text-sand-50/40">Date</p>
                                    <p class="mt-1 font-medium">{{ $feature->date_heure->translatedFormat('l d F Y, H\hi') }}</p>
                                </div>
                                @if ($feature->lieu_depart)
                                    <div>
                                        <p class="text-sand-50/40">Départ</p>
                                        <p class="mt-1 font-medium">{{ $feature->lieu_depart }}</p>
                                    </div>
                                @endif
                                @if ($feature->affichage_places_restantes && ! $feature->estComplete())
                                    <div>
                                        <p class="text-sand-50/40">Places restantes</p>
                                        <p class="mt-1 font-medium text-sunset-amber">{{ $feature->placesRestantes() }} / {{ $feature->capacite_totale }}</p>
                                    </div>
                                @endif
                            </div>

                            <a
                                href="{{ route('reservation') }}"
                                class="mt-10 inline-block w-fit rounded-full {{ $feature->estComplete() ? 'pointer-events-none bg-sand-50/10 text-sand-50/40' : 'gradient-sunset text-lagoon-950' }} px-7 py-3 text-sm font-medium"
                            >
                                {{ $feature->estComplete() ? 'Complet' : 'Réserver cette croisière' }}
                            </a>
                        </div>
                    </div>
                </article>

                @if ($croisieres->count() > 1)
                    <div class="mt-8 grid gap-8 md:grid-cols-2">
                        @foreach ($croisieres->skip(1) as $croisiere)
                            @php $dark = $loop->even; @endphp
                            <article
                                class="group overflow-hidden rounded-[1.75rem] {{ $dark ? 'bg-lagoon-900 text-sand-50' : 'bg-white text-lagoon-900 ring-1 ring-lagoon-900/5' }} {{ $croisiere->estComplete() ? 'opacity-70' : '' }} {{ $loop->odd ? 'md:mt-10' : '' }}"
                                data-reveal
                            >
                                <div class="relative {{ $loop->even ? 'aspect-square' : 'aspect-[3/4]' }} overflow-hidden" data-water-card>
                                    <img
                                        src="{{ asset('media/images/'.$croisiere->image) }}"
                                        alt="{{ $croisiere->titre }}"
                                        class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                        loading="lazy"
                                    >
                                    <x-water-shine />
                                    @if ($croisiere->recurrence === 'dimanche_recurrente')
                                        <span class="gradient-sunset absolute left-4 top-4 z-20 rounded-full px-3 py-1 text-xs font-medium text-lagoon-950">
                                            Dimanche
                                        </span>
                                    @endif
                                    @if ($croisiere->estComplete())
                                        <span class="absolute right-4 top-4 z-20 rounded-full bg-lagoon-950/80 px-3 py-1 text-xs font-medium text-sand-50">
                                            Complet
                                        </span>
                                    @endif
                                </div>
                                <div class="p-6">
                                    <p class="text-xs uppercase tracking-wide {{ $dark ? 'text-sand-50/40' : 'text-lagoon-800/50' }}">
                                        {{ $croisiere->date_heure->translatedFormat('l d F Y, H\hi') }}
                                    </p>
                                    <h2 class="mt-2 font-serif text-xl">{{ $croisiere->titre }}</h2>
                                    @if ($croisiere->theme)
                                        <p class="mt-1 text-sm {{ $dark ? 'text-sand-50/60' : 'text-lagoon-800/60' }}">{{ $croisiere->theme }}</p>
                                    @endif
                                    @if ($croisiere->lieu_depart)
                                        <p class="mt-3 text-sm {{ $dark ? 'text-sand-50/60' : 'text-lagoon-800/60' }}">📍 {{ $croisiere->lieu_depart }}</p>
                                    @endif

                                    @if ($croisiere->affichage_places_restantes && ! $croisiere->estComplete())
                                        <p class="mt-3 text-sm font-medium {{ $dark ? 'text-sunset-amber' : 'text-lagoongreen-700' }}">
                                            {{ $croisiere->placesRestantes() }} places restantes sur {{ $croisiere->capacite_totale }}
                                        </p>
                                    @endif

                                    <a
                                        href="{{ route('reservation') }}"
                                        class="mt-5 inline-block rounded-full {{ $croisiere->estComplete() ? 'pointer-events-none bg-lagoon-900/10 text-lagoon-900/40' : 'gradient-sunset text-lagoon-950' }} px-5 py-2 text-sm font-medium"
                                    >
                                        {{ $croisiere->estComplete() ? 'Complet' : 'Réserver' }}
                                    </a>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            @endif
        </div>
    </section>

@endsection
