@extends('layouts.app')

@section('title', 'Nos Croisières | Sunset Tour')

@section('content')

    <section class="gradient-lagoon relative overflow-hidden pb-16 pt-36 text-sand-50 shadow-[inset_0_-40px_60px_-40px_rgba(8, 22, 32,0.5)]">
        <div class="pointer-events-none absolute -right-24 -top-24 -z-0 h-72 w-72 rounded-full bg-sunset-amber/20 blur-3xl"></div>
        <div class="pointer-events-none absolute -left-20 bottom-0 -z-0 h-56 w-56 rounded-full bg-sunset-coral/10 blur-3xl"></div>
        <div class="pointer-events-none absolute inset-0 -z-0 opacity-[0.03]" style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 28px 28px;"></div>

        <div class="relative mx-auto max-w-7xl px-6 lg:px-8">
            <p class="text-sm font-medium uppercase tracking-[0.2em] text-sunset-amber drop-shadow-sm" data-reveal>Calendrier</p>
            <h1 class="mt-3 font-serif text-4xl lg:text-5xl" data-reveal>Nos <span class="font-script text-[1.25em] leading-none text-sunset-amber">Croisières</span></h1>
            <p class="mt-4 max-w-xl text-sand-50/70" data-reveal>Les prochains départs sur la lagune Ébrié. Les places sont limitées, réservez la vôtre avant qu'il n'en reste plus.</p>
        </div>
    </section>

    <div class="relative z-20 -mt-10 mb-6">
        <x-recherche-croisieres :zones="$zones" :themes="$themes" :selected="request()->only(['zone', 'theme', 'date'])" floating />
    </div>

    <section class="relative overflow-hidden gradient-sand py-20">
        <div class="pointer-events-none absolute right-0 top-1/3 -z-0 h-80 w-80 rounded-full bg-sunset-rose/10 blur-3xl"></div>

        <div class="relative mx-auto max-w-7xl px-6 lg:px-8">
            @if ($croisieres->isEmpty())
                <div class="rounded-[2rem] bg-white py-20 text-center shadow-xl ring-1 ring-lagoon-900/5">
                    <p class="text-lagoon-800/60">Aucune croisière ne correspond à cette recherche pour le moment.</p>
                    <a href="{{ route('nos-croisieres') }}" class="mt-4 inline-block text-sm text-sunset-coral hover:underline">Réinitialiser les filtres</a>
                </div>
            @else
                @php $feature = $croisieres->first(); @endphp

                <div class="relative">

                    <div class="pointer-events-none absolute -inset-3 rounded-[3rem] bg-gradient-to-br from-sunset-amber/25 via-sunset-coral/10 to-transparent opacity-70 blur-3xl"></div>

                    <article
                        class="gradient-lagoon group relative overflow-hidden rounded-[2rem] text-sand-50 shadow-[0_25px_70px_-20px_rgba(8, 22, 32,0.6)] {{ $feature->estComplete() ? 'opacity-70' : '' }}"
                        data-reveal
                    >
                        <div class="grid lg:grid-cols-2">
                            <div class="relative aspect-[3/4] overflow-hidden lg:aspect-auto">
                                <img
                                    src="{{ asset('media/images/'.$feature->image) }}"
                                    alt="{{ $feature->titre }}"
                                    class="absolute inset-0 h-full w-full object-cover transition duration-700 group-hover:scale-105"

                                >
                                <div class="absolute inset-0 bg-gradient-to-t from-lagoon-950 via-transparent to-transparent lg:bg-gradient-to-r"></div>
                                @if ($feature->recurrence === 'dimanche_recurrente')
                                    <span class="gradient-sunset absolute left-6 top-6 z-20 rounded-full px-3 py-1 text-xs font-medium text-lagoon-950 shadow-lg">
                                        Croisière du dimanche
                                    </span>
                                @endif
                            </div>
                            <div class="flex flex-col justify-center p-8 lg:p-14">
                                <p class="text-xs font-medium uppercase tracking-[0.25em] text-sunset-amber">Prochain départ</p>
                                <h2 class="mt-3 font-serif text-3xl leading-tight lg:text-4xl">
                                    <x-reveal-text>{{ $feature->titre }}</x-reveal-text>
                                </h2>
                                @if ($feature->theme)
                                    <p class="mt-2 text-sand-50/60">{{ $feature->theme }}</p>
                                @endif

                                <div class="mt-8 flex flex-wrap gap-x-10 gap-y-4 rounded-2xl border border-sand-50/10 bg-sand-50/5 p-5 text-sm shadow-inner backdrop-blur-sm">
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

                                @unless ($feature->estComplete())
                                    <x-compte-a-rebours
                                        :date="$feature->date_heure"
                                        tone="light"
                                        taille="compact"
                                        titre="Départ dans"
                                        class="mt-7"
                                    />
                                @endunless

                                <a
                                    href="{{ route('reservation') }}"
                                    class="group/btn relative isolate mt-10 inline-flex w-fit items-center gap-2 overflow-hidden rounded-full {{ $feature->estComplete() ? 'pointer-events-none bg-sand-50/10 text-sand-50/40' : 'gradient-sunset text-lagoon-950 shadow-[0_10px_30px_-8px_rgba(245, 163, 93,0.7)]' }} px-7 py-3 text-sm font-medium"
                                >
                                    <span class="absolute inset-0 -z-10 -translate-x-full bg-gradient-to-r from-transparent via-white/40 to-transparent transition-transform duration-700 group-hover/btn:translate-x-full"></span>
                                    {{ $feature->estComplete() ? 'Complet' : 'Réserver cette croisière' }}
                                    @unless ($feature->estComplete())
                                        <span class="inline-block">→</span>
                                    @endunless
                                </a>
                            </div>
                        </div>
                    </article>
                </div>

                @if ($croisieres->count() > 1)
                    <div class="mt-10 grid gap-6 md:grid-cols-2">
                        @foreach ($croisieres->skip(1) as $croisiere)
                            @php $dark = $loop->even; @endphp

                            <div class="group relative {{ $loop->odd ? 'md:mt-10' : '' }}">
                                <div class="pointer-events-none absolute -inset-2 rounded-[2.5rem] {{ $dark ? 'bg-lagoongreen-600/15' : 'bg-sunset-coral/15' }} opacity-0 blur-2xl transition-opacity duration-500 group-hover:opacity-100"></div>

                                <article
                                    class="relative overflow-visible {{ $croisiere->estComplete() ? 'opacity-70' : '' }}"
                                    data-reveal
                                    data-card-float
                                >

                                    <div class="relative {{ $loop->even ? 'aspect-square rounded-[1.75rem]' : 'aspect-[3/4] shape-arch' }} overflow-hidden shadow-[0_20px_45px_-18px_rgba(8, 22, 32,0.5)]" data-reveal-mask="up">
                                        <img
                                            src="{{ asset('media/images/'.$croisiere->image) }}"
                                            alt="{{ $croisiere->titre }}"
                                            class="h-full w-full object-cover transition duration-500 group-hover:scale-105"

                                        >
                                        <div class="absolute inset-0 bg-gradient-to-t from-lagoon-950/70 via-transparent to-transparent"></div>
                                        @if ($croisiere->recurrence === 'dimanche_recurrente')
                                            <span class="gradient-sunset absolute left-4 top-4 z-20 rounded-full px-3 py-1 text-xs font-medium text-lagoon-950 shadow-lg">
                                                Dimanche
                                            </span>
                                        @endif
                                        @if ($croisiere->estComplete())
                                            <span class="absolute right-4 top-4 z-20 rounded-full bg-lagoon-950/80 px-3 py-1 text-xs font-medium text-sand-50 shadow-lg">
                                                Complet
                                            </span>
                                        @endif
                                    </div>

                                    <div class="relative -mt-10 ml-5 mr-5 z-20 rounded-2xl {{ $dark ? 'bg-gradient-to-br from-lagoon-800/95 via-lagoon-900/95 to-lagoon-950/95 text-sand-50 ring-sand-50/10' : 'bg-white/90 text-lagoon-900 ring-lagoon-900/5' }} p-6 shadow-2xl ring-1 backdrop-blur-md transition-transform duration-500 group-hover:-translate-y-1.5">
                                        <p class="text-xs uppercase tracking-wide {{ $dark ? 'text-sand-50/40' : 'text-lagoon-800/50' }}">
                                            {{ $croisiere->date_heure->translatedFormat('l d F Y, H\hi') }}
                                        </p>
                                        <h2 class="mt-2 font-serif text-xl">
                                            <x-reveal-text>{{ $croisiere->titre }}</x-reveal-text>
                                        </h2>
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
                                            class="group/btn relative isolate mt-5 inline-flex items-center gap-1.5 overflow-hidden rounded-full {{ $croisiere->estComplete() ? 'pointer-events-none bg-lagoon-900/10 text-lagoon-900/40' : 'gradient-sunset text-lagoon-950 shadow-[0_8px_24px_-8px_rgba(245, 163, 93,0.7)]' }} px-5 py-2 text-sm font-medium"
                                        >
                                            <span class="absolute inset-0 -z-10 -translate-x-full bg-gradient-to-r from-transparent via-white/40 to-transparent transition-transform duration-700 group-hover/btn:translate-x-full"></span>
                                            {{ $croisiere->estComplete() ? 'Complet' : 'Réserver' }}
                                            @unless ($croisiere->estComplete())
                                                <span class="inline-block">→</span>
                                            @endunless
                                        </a>
                                    </div>
                                </article>
                            </div>
                        @endforeach
                    </div>
                @endif
            @endif
        </div>
    </section>

    <x-cta-banner
        eyebrow="Un événement à vous ?"
        title="Privatisez une croisière"
        accent="rien qu'à vous"
        text="Anniversaire, mariage, soirée d'entreprise : composez une traversée sur-mesure, de la déco à la playlist."
        :href="route('privatisation')"
        label="Découvrir la privatisation"
        tone="dark"
        class="gradient-sand pb-24 pt-4"
    />

@endsection
