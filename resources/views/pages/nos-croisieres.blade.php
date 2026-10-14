@extends('layouts.app')

@section('title', 'Nos Croisières | Sunset Tour')

@section('content')

    <section class="gradient-lagoon relative overflow-hidden pb-12 pt-28 text-sand-50 shadow-[inset_0_-40px_60px_-40px_rgba(0, 8, 20,0.5)]">
        <div class="pointer-events-none absolute -right-24 -top-24 -z-0 h-72 w-72 rounded-full bg-sunset-amber/20 blur-3xl"></div>
        <div class="pointer-events-none absolute -left-20 bottom-0 -z-0 h-56 w-56 rounded-full bg-sunset-coral/10 blur-3xl"></div>

        <div class="relative mx-auto max-w-7xl px-6 lg:px-8">
            <p class="text-sm font-medium uppercase tracking-[0.2em] text-sunset-amber drop-shadow-sm" data-reveal>Calendrier</p>
            <h1 class="mt-3 font-serif text-4xl lg:text-5xl" data-reveal>Nos <span class="font-script text-[1.25em] leading-none text-sunset-amber">Croisières</span></h1>
            <p class="mt-4 max-w-xl text-sand-50/70" data-reveal>Les prochains départs sur la lagune Ébrié. Les places sont limitées, réservez la vôtre avant qu'il n'en reste plus.</p>
        </div>
    </section>

    <x-sous-onglets-offres />

    {{--
        La marge negative faisait flotter la recherche sur le bord du hero, du
        temps ou elle le suivait directement. Depuis l'ajout des sous-onglets
        collants, qui sont au-dessus (z-30), elle passait dessous et se faisait
        rogner de 40 px. Elle se place donc normalement sous eux.
    --}}
    <div class="relative mt-8 mb-6">
        <x-recherche-croisieres :zones="$zones" :themes="$themes" :selected="request()->only(['zone', 'theme', 'date'])" floating />
    </div>

    <section class="relative overflow-hidden gradient-sand py-20">
        <div class="pointer-events-none absolute right-0 top-1/3 -z-0 h-80 w-80 rounded-full bg-sunset-rose/10 blur-3xl"></div>

        <div class="relative mx-auto max-w-7xl px-6 lg:px-8">
            @if ($croisieres->isEmpty() && $passees->isEmpty())
                <div class="rounded-xl bg-white py-20 text-center shadow-xl ring-1 ring-lagoon-900/5">
                    <p class="text-lagoon-800/60">Aucune croisière ne correspond à cette recherche pour le moment.</p>
                    <a href="{{ route('nos-croisieres') }}" class="mt-4 inline-block text-sm text-lagoon-800 hover:underline">Réinitialiser les filtres</a>
                </div>
            @elseif ($croisieres->isEmpty())
                <div class="rounded-xl bg-white py-16 text-center shadow-xl ring-1 ring-lagoon-900/5">
                    <p class="font-serif text-xl text-lagoon-950">Aucune date à venir pour l'instant</p>
                    <p class="mx-auto mt-2 max-w-md text-sm text-lagoon-800/60">
                        Le prochain calendrier arrive. En attendant, vous pouvez privatiser une sortie à la date qui vous arrange.
                    </p>
                    <a href="{{ route('privatisation') }}#demande-proforma" class="gradient-sunset mt-6 inline-block rounded-lg px-6 py-3 text-sm font-medium text-lagoon-950">
                        Demander une proforma
                    </a>
                </div>
            @else
                @php $feature = $croisieres->first(); @endphp

                <div class="relative">

                    <div class="pointer-events-none absolute -inset-3 rounded-xl bg-gradient-to-br from-sunset-amber/25 via-sunset-coral/10 to-transparent opacity-70 blur-3xl"></div>

                    <article
                        class="gradient-lagoon group relative overflow-hidden rounded-xl text-sand-50 shadow-[0_25px_70px_-20px_rgba(0, 8, 20,0.6)] {{ $feature->estComplete() ? 'opacity-70' : '' }}"
                        data-reveal
                    >
                        <div class="grid lg:grid-cols-2">
                            {{--
                                `object-contain` et non `cover` : ces images sont des
                                affiches, pas des photos. Les recadrer coupe le titre.
                                Le fond sombre tient lieu de passe-partout quand le
                                format de l'affiche ne remplit pas la case.
                            --}}
                            {{--
                                La case prend la proportion exacte de l'affiche, lue sur
                                le fichier. Les affiches arrivent dans des formats varies :
                                imposer une case recadrerait les unes et laisserait des
                                bandes vides autour des autres.
                            --}}
                            {{--
                                `self-start` : sans lui, la colonne s'etirerait a la
                                hauteur du texte et ecraserait la proportion de
                                l'affiche, qui serait alors recadree.
                            --}}
                            <div class="relative self-start overflow-hidden bg-lagoon-950" style="aspect-ratio: {{ $feature->ratioCss() }}">
                                <img
                                    src="{{ asset('media/images/'.$feature->image) }}"
                                    alt="{{ $feature->titre }}"
                                    class="absolute inset-0 h-full w-full object-cover"

                                >
                                <div class="pointer-events-none absolute inset-x-0 bottom-0 h-16 bg-gradient-to-t from-lagoon-950/60 to-transparent lg:hidden"></div>
                                @if ($feature->recurrence === 'dimanche_recurrente')
                                    <span class="gradient-sunset absolute left-6 top-6 z-20 rounded-lg px-3 py-1 text-xs font-medium text-lagoon-950 shadow-lg">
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

                                <div class="mt-8 flex flex-wrap gap-x-10 gap-y-4 rounded-xl border border-sand-50/10 bg-sand-50/5 p-5 text-sm shadow-inner backdrop-blur-sm">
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
                                    href="{{ route('reservation', ['croisiere' => $feature->id]) }}"
                                    class="group/btn relative isolate mt-10 inline-flex w-fit items-center gap-2 overflow-hidden rounded-lg {{ $feature->estComplete() ? 'pointer-events-none bg-sand-50/10 text-sand-50/40' : 'gradient-sunset text-lagoon-950 shadow-[0_10px_30px_-8px_rgba(255, 214, 10,0.7)]' }} px-7 py-3 text-sm font-medium"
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
                    <div class="mt-10 grid items-start gap-6 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($croisieres->skip(1) as $croisiere)
                            @php $dark = $loop->even; @endphp

                            <div class="group relative">
                                <div class="pointer-events-none absolute -inset-2 rounded-xl {{ $dark ? 'bg-lagoongreen-600/15' : 'bg-sunset-coral/15' }} opacity-0 blur-2xl transition-opacity duration-500 group-hover:opacity-100"></div>

                                <article
                                    class="relative overflow-visible {{ $croisiere->estComplete() ? 'opacity-70' : '' }}"
                                    data-reveal
                                    data-card-float
                                >

                                    {{--
                                        Fond clair et non sombre : ces cartes vivent sur
                                        une page claire. Si une affiche d'un autre format
                                        laisse une bande, elle se fond dans la page au
                                        lieu de poser un bloc noir.
                                    --}}
                                    <div class="relative overflow-hidden rounded-xl bg-sand-100 shadow-[0_20px_45px_-18px_rgba(0, 8, 20,0.5)]" style="aspect-ratio: {{ $croisiere->ratioCss() }}" data-reveal-mask="up">
                                        <img
                                            src="{{ asset('media/images/'.$croisiere->image) }}"
                                            alt="{{ $croisiere->titre }}"
                                            class="h-full w-full object-cover"

                                        >

                                        @if ($croisiere->recurrence === 'dimanche_recurrente')
                                            <span class="gradient-sunset absolute left-4 top-4 z-20 rounded-lg px-3 py-1 text-xs font-medium text-lagoon-950 shadow-lg">
                                                Dimanche
                                            </span>
                                        @endif
                                        @if ($croisiere->estComplete())
                                            <span class="absolute right-4 top-4 z-20 rounded-lg bg-lagoon-950/80 px-3 py-1 text-xs font-medium text-sand-50 shadow-lg">
                                                Complet
                                            </span>
                                        @endif
                                    </div>

                                    <div class="relative -mt-10 ml-5 mr-5 z-20 rounded-xl {{ $dark ? 'bg-gradient-to-br from-lagoon-800/95 via-lagoon-900/95 to-lagoon-950/95 text-sand-50 ring-sand-50/10' : 'bg-white/90 text-lagoon-900 ring-lagoon-900/5' }} p-6 shadow-2xl ring-1 backdrop-blur-md transition-transform duration-500 group-hover:-translate-y-1.5">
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
                                            href="{{ route('reservation', ['croisiere' => $croisiere->id]) }}"
                                            class="group/btn relative isolate mt-5 inline-flex items-center gap-1.5 overflow-hidden rounded-lg {{ $croisiere->estComplete() ? 'pointer-events-none bg-lagoon-900/10 text-lagoon-900/40' : 'gradient-sunset text-lagoon-950 shadow-[0_8px_24px_-8px_rgba(255, 214, 10,0.7)]' }} px-5 py-2 text-sm font-medium"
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

    {{--
        Dates passées. Une croisière ne quitte le site que lorsqu'on l'archive
        en back-office : le calendrier ne se vide donc plus tout seul. Elles sont
        présentées à part, sans compte à rebours ni bouton de réservation, parce
        qu'on ne monte pas à bord d'une sortie d'hier.
    --}}
    @if ($passees->isNotEmpty())
        <section class="gradient-sand-deep relative overflow-hidden py-20">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <div class="flex items-center gap-3" data-reveal>
                    <span class="h-px w-10 bg-lagoon-900/20"></span>
                    <p class="text-xs font-semibold uppercase tracking-[0.25em] text-lagoon-800/70">Déjà passées</p>
                </div>
                <h2 class="mt-4 max-w-xl font-serif text-2xl text-lagoon-950 lg:text-3xl" data-reveal>
                    Nos sorties récentes
                </h2>
                <p class="mt-3 max-w-xl text-sm text-lagoon-800/60" data-reveal>
                    Pour vous donner une idée de nos thèmes et de nos rythmes. Ces dates sont passées,
                    mais elles reviennent régulièrement au calendrier.
                </p>

                <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($passees as $passee)
                        <article class="flex gap-4 rounded-xl bg-white p-4 shadow-card ring-1 ring-lagoon-900/5" data-reveal>
                            <img
                                src="{{ asset('media/images/'.$passee->image) }}"
                                alt="{{ $passee->titre }}"
                                class="h-20 w-20 shrink-0 rounded-lg bg-lagoon-950/5 object-contain p-0.5 opacity-80 grayscale"
                                loading="lazy"
                            >
                            <div class="min-w-0">
                                <p class="text-[11px] uppercase tracking-wide text-lagoon-800/45">
                                    {{ $passee->date_heure->translatedFormat('d F Y') }}
                                </p>
                                <h3 class="mt-1 truncate font-serif text-base text-lagoon-950">{{ $passee->titre }}</h3>
                                @if ($passee->theme)
                                    <p class="mt-0.5 truncate text-xs text-lagoon-800/55">{{ $passee->theme }}</p>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{--
        Les PASS vivent ici, et non plus sur Nos Offres : c'est au moment de
        choisir une date qu'on veut savoir ce que ça coûte.
    --}}
    @if ($offres->isNotEmpty())
        <section id="les-pass" class="gradient-sand relative overflow-hidden py-24">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <div class="max-w-2xl" data-reveal>
                    <p class="text-sm font-medium uppercase tracking-[0.2em] text-lagoon-800">Tarifs</p>
                    <h2 class="mt-3 font-serif text-3xl text-lagoon-950 lg:text-4xl">
                        Nos <span class="font-script text-[1.25em] leading-none text-lagoon-800">Pass</span>
                    </h2>
                    <p class="mt-4 text-lagoon-800/70">
                        Un même départ, trois façons d'en profiter. Les enfants bénéficient
                        automatiquement du tarif enfant dans un groupe.
                    </p>
                </div>

                <div class="mt-14 grid gap-x-8 gap-y-24 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($offres as $offre)
                        <article class="group relative flex flex-col" data-reveal data-card-float>
                            <span class="pointer-events-none absolute -top-10 left-0 font-serif text-7xl text-lagoon-900/5 lg:text-8xl" aria-hidden="true">
                                {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                            </span>

                            <div class="relative aspect-[3/2] w-full overflow-hidden rounded-xl" data-reveal-mask="up">
                                <img
                                    src="{{ asset('media/images/'.$offre->image) }}"
                                    alt="{{ $offre->titre }}"
                                    class="h-full w-full object-cover transition duration-700 group-hover:scale-105"
                                >
                                <div class="absolute inset-0 bg-gradient-to-t from-lagoon-950/80 via-lagoon-950/10 to-transparent"></div>
                                <div class="absolute inset-x-5 bottom-5 z-20 text-sand-50">
                                    <p class="font-serif text-2xl leading-none transition-transform duration-500 group-hover:-translate-y-1">{{ $offre->titre }}</p>
                                    @if ($offre->accroche)
                                        <p class="mt-1.5 text-xs text-sand-50/70">{{ $offre->accroche }}</p>
                                    @endif
                                </div>
                            </div>

                            <div class="relative z-10 -mt-8 ml-5 w-fit rounded-xl bg-white px-5 py-3 shadow-lg shadow-lagoon-950/10 ring-1 ring-lagoon-900/5">
                                <p class="text-[10px] uppercase tracking-wide text-lagoon-800/40">À partir de</p>
                                <p class="font-serif text-xl text-lagoon-950">{{ number_format($offre->prix_a_partir_de, 0, ',', ' ') }} <span class="text-sm">FCFA</span></p>
                            </div>

                            <div class="mt-6 flex flex-1 flex-col px-1">
                                @if ($offre->description)
                                    <p class="text-sm leading-relaxed text-lagoon-800/70">{{ $offre->description }}</p>
                                @endif

                                @if ($offre->inclus)
                                    <ul class="mt-4 space-y-1.5 text-sm text-lagoon-800/70">
                                        @foreach ($offre->inclus as $item)
                                            <li class="flex items-start gap-2">
                                                <span class="mt-1.5 h-1 w-1 shrink-0 rounded-full bg-sunset-coral"></span>
                                                {{ $item }}
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif

                                <a href="{{ route('reservation', ['offre' => $offre->id]) }}" class="mt-6 inline-flex w-fit items-center gap-2 border-b border-lagoon-900/20 pb-1 text-sm font-medium text-lagoon-900 transition group-hover:border-sunset-coral group-hover:text-lagoon-800">
                                    Choisir ce pass
                                    <span aria-hidden="true">→</span>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <x-cta-banner
        eyebrow="Un événement à vous ?"
        title="Privatisez une croisière"
        accent="rien qu'à vous"
        text="Anniversaire, mariage, soirée d'entreprise : composez une traversée sur-mesure, de la déco à la playlist."
        :href="route('privatisation').'#demande-proforma'"
        label="Demander une proforma"
        tone="dark"
        class="gradient-sand pb-24 pt-4"
    />

@endsection
