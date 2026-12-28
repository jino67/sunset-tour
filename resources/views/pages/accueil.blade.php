@extends('layouts.app')

@section('title', 'Sunset Tour | La lagune, autrement')

@section('content')

    <section class="gradient-lagoon relative flex h-[88svh] min-h-[660px] items-end overflow-hidden">
        {{-- Champ vidéo vide en back-office = hero en image fixe. Déposer une vidéo
             dans la bannière Accueil suffit à repasser le hero en boucle animée. --}}
        @if ($hero->video)
            <video
                class="absolute inset-0 h-full w-full scale-105 object-cover transition-transform duration-[10s] ease-out hover:scale-100"
                src="{{ asset('media/'.$hero->video) }}"
                poster="{{ $hero->image ? asset('media/images/'.$hero->image) : asset('media/images/heros/hero-bateau-principal.webp') }}"
                autoplay
                muted
                loop
                playsinline
            ></video>
        @else
            <img
                class="absolute inset-0 h-full w-full scale-105 object-cover transition-transform duration-[10s] ease-out hover:scale-100"
                src="{{ $hero->image ? asset('media/images/'.$hero->image) : asset('media/images/heros/hero-bateau-principal.webp') }}"
                alt="Le double-pont Sunset Tour en navigation sur la lagune Ébrié au coucher du soleil, devant le skyline d'Abidjan"
                fetchpriority="high"
            >
        @endif

        <div class="absolute inset-0 bg-gradient-to-t from-lagoon-950/90 via-lagoon-950/45 to-lagoon-950/25"></div>
        {{-- Voile lateral : le titre vit a gauche, et l'image y est souvent la
             plus claire. Sans lui, le texte blanc disparait dans le ciel. --}}
        <div class="absolute inset-0 bg-gradient-to-r from-lagoon-950/85 via-lagoon-950/35 to-transparent"></div>

        @if ($prochaineCroisiere)
            <div class="pointer-events-none absolute inset-0 z-20 hidden lg:block" aria-hidden="true">
                <div class="relative mx-auto h-full max-w-7xl px-8">
                    <div class="absolute right-0 top-[22%] flex flex-col items-end gap-5">

                        <div data-reveal>
                            <div class="glass-float w-64 rounded-xl p-5 text-sand-50">
                                <div class="flex items-center gap-2">
                                    <span class="relative flex h-2 w-2">
                                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-sunset-amber opacity-75"></span>
                                        <span class="relative inline-flex h-2 w-2 rounded-full bg-sunset-amber"></span>
                                    </span>
                                    <p class="text-[0.65rem] font-semibold uppercase tracking-[0.2em] text-sunset-amber">Prochaine croisière</p>
                                </div>
                                <p class="mt-2.5 font-serif text-xl leading-tight">{{ $prochaineCroisiere->titre }}</p>
                                <p class="mt-1 text-xs text-sand-50/75">{{ $prochaineCroisiere->date_heure->translatedFormat('l d F · H\hi') }}</p>
                            </div>
                        </div>

                        @if ($prochaineCroisiere->affichage_places_restantes)
                            @php
                                $restantes = $prochaineCroisiere->placesRestantes();
                                $capacite = max($prochaineCroisiere->capacite_totale, 1);
                                $pct = round(($capacite - $restantes) / $capacite * 100);
                            @endphp
                            <div data-reveal class="mr-14">
                                <div class="glass-float w-56 rounded-xl p-5 text-sand-50">
                                    <div class="flex items-center gap-2 text-sunset-amber">
                                        <x-nav-icon name="buoy" class="h-4 w-4" />
                                        <p class="text-[0.65rem] font-semibold uppercase tracking-[0.2em]">Disponibilité</p>
                                    </div>
                                    <p class="mt-2.5 font-serif text-3xl leading-none">{{ $restantes }}<span class="text-base text-sand-50/60"> / {{ $prochaineCroisiere->capacite_totale }} places</span></p>
                                    <div class="mt-3 h-1.5 w-full overflow-hidden rounded-full bg-sand-50/15">
                                        <div class="gradient-sunset h-full rounded-full" style="width: {{ $pct }}%"></div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        <div class="relative z-10 mx-auto w-full max-w-7xl px-6 pb-20 pt-32 lg:px-8 lg:pb-24">
            <div class="max-w-3xl">
                @if ($hero->eyebrow)
                    <p class="inline-flex items-center gap-3 text-xs font-semibold uppercase tracking-[0.25em] text-sunset-amber drop-shadow-md" data-reveal>
                        <span class="h-[1px] w-8 bg-sunset-amber/50"></span>
                        {{ $hero->eyebrow }}
                    </p>
                @endif

                {{--
                    Tailles fluides, et non des paliers fixes : le titre vient du
                    back-office, donc sa longueur n'est pas connue a l'avance. En
                    tailles fixes il debordait de l'ecran sur telephone des que le
                    texte s'allongeait, le mot en script sortant par la droite.
                    `clamp` le fait suivre la largeur disponible, et `break-words`
                    garantit qu'aucun mot ne depasse, quel que soit le texte saisi.
                --}}
                <h1 class="mt-5 break-words font-serif text-[clamp(2rem,8.5vw,4.5rem)] leading-[1.05] text-sand-50 drop-shadow-[0_4px_32px_rgba(0, 8, 20,0.5)]" data-reveal>
                    {{ $hero->titre ?? 'La lagune vous invite.' }}
                    @if ($hero->titre_accent)
                        <span class="mt-1 block break-words font-script text-[clamp(1.9rem,7vw,4.5rem)] leading-[1] text-sunset-amber drop-shadow-[0_6px_30px_rgba(255, 214, 10,0.35)]">{{ $hero->titre_accent }}</span>
                    @endif
                </h1>

                @if ($hero->sous_titre)
                    <p class="mt-7 max-w-xl text-base leading-relaxed text-sand-50/90 lg:text-lg font-medium drop-shadow-sm" data-reveal>
                        {{ $hero->sous_titre }}
                    </p>
                @endif

                <div class="mt-10 flex flex-wrap items-center gap-5" data-reveal>

                    <a href="{{ route('privatisation') }}#demande-proforma" class="group flex items-center justify-center gap-2 rounded-lg border border-sunset-amber/60 bg-sunset-amber/10 px-8 py-3.5 text-sm font-semibold text-sand-50 backdrop-blur-sm transition-colors duration-300 hover:border-sunset-amber hover:bg-sunset-amber/20">
                        Privatiser un événement
                        <span aria-hidden="true">→</span>
                    </a>

                    <a href="{{ route('reservation') }}" class="group relative isolate flex items-center justify-center gap-2 rounded-lg px-8 py-3.5 text-sm font-semibold text-lagoon-950">
                        <span class="absolute inset-0 -z-10 rounded-full bg-gradient-to-r from-sunset-amber to-sunset-rose shadow-[0_0_20px_rgba(255, 214, 10,0.3)] transition-all duration-300 group-hover:shadow-[0_0_40px_rgba(255, 214, 10,0.6)]"></span>
                        <span class="absolute inset-0 -z-10 rounded-full bg-white/20 opacity-0 blur-md transition-opacity duration-300 group-hover:opacity-100"></span>
                        Réserver ma croisière
                        <span aria-hidden="true">→</span>
                    </a>

                    <a href="{{ route('nos-croisieres') }}" class="group flex items-center gap-2 rounded-lg border border-sand-50/20 bg-sand-50/5 px-8 py-3.5 text-sm font-medium text-sand-50 backdrop-blur-sm transition-colors duration-300 hover:border-sand-50/40 hover:bg-sand-50/10">
                        Voir les prochaines croisières
                        <span aria-hidden="true">→</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="pointer-events-none absolute bottom-6 left-1/2 z-10 hidden -translate-x-1/2 flex-col items-center gap-2 text-sand-50/50 lg:flex" aria-hidden="true">
            <span class="text-[0.6rem] font-medium uppercase tracking-[0.3em]">Défiler</span>
            <span class="flex h-9 w-5 justify-center rounded-full border border-sand-50/30 pt-1.5">
                <span class="h-1.5 w-1 animate-bounce rounded-full bg-sunset-amber"></span>
            </span>
        </div>
    </section>

    <div class="relative z-20 -mt-10">
        <x-recherche-croisieres :zones="$zones" :themes="$themes" floating />
    </div>

    @if ($prochaineCroisiere)
        <section class="gradient-sand-deep relative overflow-hidden py-24">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">

                <div class="group relative">
                    <div class="pointer-events-none absolute -inset-1 rounded-xl bg-gradient-to-r from-sunset-amber/25 to-lagoon-800/0 opacity-0 blur-2xl transition-opacity duration-500 group-hover:opacity-100"></div>

                    <div class="shadow-card-lg relative rounded-xl bg-white p-2 ring-1 ring-lagoon-900/5 transition-all duration-500 group-hover:ring-sunset-amber/30">

                    <div class="gradient-lagoon grid items-stretch overflow-hidden rounded-xl text-sand-50 lg:grid-cols-[1.1fr_1fr]">
                        <div class="relative z-10 flex flex-col justify-center p-10 lg:p-14" data-reveal>
                            <div class="flex items-center gap-3">
                                <span class="relative flex h-2.5 w-2.5">
                                  <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-sunset-amber opacity-75"></span>
                                  <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-sunset-amber"></span>
                                </span>
                                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-sunset-amber">Avant-première</p>
                            </div>

                            <h2 class="mt-5 font-serif text-3xl leading-tight lg:text-5xl">{{ $prochaineCroisiere->titre }}</h2>
                            @if ($prochaineCroisiere->theme)
                                <p class="mt-3 inline-block rounded-lg border border-sand-50/10 bg-sand-50/5 px-3 py-1 text-xs font-medium text-sand-50/70 backdrop-blur-sm">{{ $prochaineCroisiere->theme }}</p>
                            @endif

                            <div class="mt-8 grid grid-cols-2 gap-6 border-t border-sand-50/10 pt-8 text-sm sm:flex sm:flex-wrap sm:gap-10">
                                <div>
                                    <p class="text-xs uppercase tracking-wider text-sand-50/40">Départ</p>
                                    <p class="mt-1.5 font-medium">{{ $prochaineCroisiere->date_heure->translatedFormat('l d F, H\hi') }}</p>
                                </div>
                                @if ($prochaineCroisiere->lieu_depart)
                                    <div>
                                        <p class="text-xs uppercase tracking-wider text-sand-50/40">Lieu</p>
                                        <p class="mt-1.5 font-medium">{{ $prochaineCroisiere->lieu_depart }}</p>
                                    </div>
                                @endif
                                @if ($prochaineCroisiere->affichage_places_restantes)
                                    <div>
                                        <p class="text-xs uppercase tracking-wider text-sand-50/40">Disponibilité</p>
                                        <p class="mt-1.5 font-medium text-sunset-amber">{{ $prochaineCroisiere->placesRestantes() }} / {{ $prochaineCroisiere->capacite_totale }} places</p>
                                    </div>
                                @endif
                            </div>

                            <x-compte-a-rebours
                                :date="$prochaineCroisiere->date_heure"
                                tone="light"
                                titre="Départ dans"
                                class="mt-8 border-t border-sand-50/10 pt-8"
                            />

                            <div class="mt-10">
                                <a href="{{ route('nos-croisieres') }}" class="inline-flex items-center gap-2 rounded-lg border border-sunset-amber/30 bg-sunset-amber/10 px-6 py-2.5 text-sm font-medium text-sunset-amber transition-colors hover:bg-sunset-amber hover:text-lagoon-950">
                                    Voir toutes les croisières →
                                </a>
                            </div>
                        </div>

                        <div class="relative h-72 overflow-hidden lg:h-full">
                            <img
                                src="{{ asset('media/images/'.$prochaineCroisiere->image) }}"
                                alt="{{ $prochaineCroisiere->titre }}"
                                class="absolute inset-0 h-full w-full object-cover transition-transform duration-[1.5s] ease-out group-hover:scale-110"

                            >

                            <div class="absolute inset-0 bg-gradient-to-t from-lagoon-950 via-transparent to-transparent lg:bg-gradient-to-r lg:from-lagoon-950 lg:via-lagoon-950/40 lg:to-transparent"></div>
                        </div>
                    </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <section class="gradient-sand py-24 relative overflow-hidden">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <div class="mb-16 max-w-2xl" data-reveal>
                <div class="flex items-center gap-3">
                    <span class="h-px w-10 bg-sunset-coral/50"></span>
                    <p class="text-xs font-semibold uppercase tracking-[0.25em] text-lagoon-800">Le récit d'une traversée</p>
                </div>
                <h2 class="mt-5 font-serif text-4xl leading-[1.05] text-lagoon-950 lg:text-5xl">
                    Trois raisons de faire une balade avec <span class="font-script ml-1 text-[1.3em] leading-none text-lagoon-800">Sunset Tour</span>
                </h2>
            </div>
            @php
                // Chaque carte répond à une inquiétude du client avant de réserver
                // (cahier des charges du 9 décembre 2026). Les photos des cartes 01
                // et 02 ont été échangées à sa demande.
                $recits = [
                    ['titre' => "Embarquez l'esprit tranquille", 'desc' => "Un équipage expérimenté, des gilets de sauvetage pour tous et des bateaux entretenus : votre seule mission, profiter.", 'img' => 'flotte/983A2394.webp', 'parallax' => '0.10'],
                    ['titre' => "On s'occupe de tout", 'desc' => "Réservation en ligne en 2 minutes, accueil à l'embarquement, ambiance et parcours prévus. Vous arrivez, on vous fait vivre le moment.", 'img' => 'croisieres/image00003.webp', 'parallax' => '0.16'],
                    ['titre' => 'Un souvenir qui vous ressemble', 'desc' => "Entre amis, en couple, en famille ou entre collègues, au coucher du soleil sur la lagune : des photos et des émotions qu'on n'oublie pas. Privatisation possible.", 'img' => 'privatisation/983A1765.webp', 'parallax' => '0.22'],
                ];
            @endphp
            <div class="grid gap-8 lg:grid-cols-3">
                @foreach($recits as $index => $recit)
                    <article class="group relative {{ $index === 1 ? 'lg:mt-16' : '' }}" data-reveal>
                        <div class="relative aspect-[4/5] w-full overflow-hidden rounded-xl bg-sand-200 shadow-card transition-all duration-500 group-hover:-translate-y-2 group-hover:shadow-card-lg" data-parallax-wrap>
                            <img
                                src="{{ asset('media/images/'.$recit['img']) }}"
                                alt="{{ $recit['titre'] }}"
                                class="absolute inset-x-0 -top-[10%] h-[120%] w-full object-cover transition-transform duration-[1.4s] ease-out group-hover:scale-[1.06]"
                                data-parallax="{{ $recit['parallax'] }}"
                            >

                            <div class="absolute inset-0 bg-gradient-to-t from-lagoon-950 via-lagoon-950/35 to-lagoon-950/0"></div>

                            <div class="absolute inset-x-0 bottom-0 z-20 p-7">
                                <div class="flex items-center gap-3">
                                    <span class="font-serif text-3xl leading-none text-sand-50/40">0{{ $index + 1 }}</span>
                                    <span class="block h-px w-8 bg-sunset-amber/70 transition-all duration-500 group-hover:w-16"></span>
                                </div>
                                <h3 class="mt-3 font-serif text-2xl text-sand-50">{{ $recit['titre'] }}</h3>
                                <p class="mt-2 text-sm leading-relaxed text-sand-50/75">{{ $recit['desc'] }}</p>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-14 flex justify-center" data-reveal>
                <a
                    href="{{ route('reservation') }}"
                    class="gradient-sunset group inline-flex items-center gap-2 rounded-lg py-1.5 pl-5 pr-1.5 text-sm font-semibold text-lagoon-950 shadow-glow-amber"
                >
                    <span>Réserver ma balade</span>
                    <span class="grid h-8 w-8 place-items-center rounded-full bg-lagoon-950 text-sand-50 transition-transform duration-500 group-hover:rotate-45">
                        <span aria-hidden="true" class="text-sm">→</span>
                    </span>
                </a>
            </div>
        </div>
    </section>

    <div class="bg-sand-50 pb-6">
    </div>


    <section class="gradient-lagoon relative overflow-hidden py-24 text-sand-50">
        <div class="pointer-events-none absolute left-1/2 top-1/2 z-0 h-[420px] w-[720px] -translate-x-1/2 -translate-y-1/2 rounded-full bg-sunset-amber/10 blur-3xl"></div>
        <div class="relative z-10 mx-auto max-w-4xl px-6 text-center lg:px-8">
            <p class="text-xs font-semibold uppercase tracking-[0.25em] text-sunset-amber" data-reveal>Célébrations & cadeaux</p>
            <p class="mt-6 font-serif text-3xl leading-snug lg:text-4xl">
                <x-reveal-text>"Le cadre idéal pour vos célébrations les plus importantes."</x-reveal-text>
            </p>
            <p class="mx-auto mt-5 max-w-2xl text-base leading-relaxed text-sand-50/65" data-reveal>
                Offrez un moment d'exception sur la lagune Ébrié : un cadeau inoubliable pour ceux que vous aimez. Nous composons le décor de vos plus belles occasions.
            </p>

            @if ($occasions->isNotEmpty())
                <div class="mt-10 flex flex-wrap justify-center gap-2.5" data-reveal>
                    @foreach ($occasions as $occasion)
                        <span class="rounded-lg border border-sand-50/10 bg-sand-50/5 px-4 py-2 text-sm text-sand-50/75 backdrop-blur-sm transition-colors hover:border-sunset-amber/40 hover:text-sand-50">{{ $occasion->titre }}</span>
                    @endforeach
                </div>
            @endif

            <div class="mt-11" data-reveal>
                <a href="{{ route('privatisation') }}" class="group inline-flex items-center gap-2.5 rounded-lg bg-sand-50 py-2.5 pl-6 pr-2.5 text-sm font-semibold text-lagoon-950 shadow-[0_0_25px_rgba(255,255,255,0.12)]">
                    Organiser ma célébration
                    <span class="grid h-8 w-8 place-items-center rounded-full bg-lagoon-950 text-sand-50 transition-transform duration-500 group-hover:rotate-45">
                        <span aria-hidden="true">→</span>
                    </span>
                </a>
            </div>
        </div>
    </section>


    <section class="gradient-sand relative overflow-hidden py-24">
        <div class="relative mx-auto max-w-7xl px-6 lg:px-8">
            <div class="flex items-center justify-center gap-4" data-reveal>
                <span class="h-px w-12 bg-sunset-coral/40"></span>
                <p class="text-center text-xs font-semibold uppercase tracking-[0.25em] text-lagoon-800">En ce moment sur Sunset Tour</p>
                <span class="h-px w-12 bg-sunset-coral/40"></span>
            </div>

            @php
                $statMeta = [
                    ['icon' => 'wheel', 'chip' => 'bg-sunset-amber/15 text-lagoon-800', 'glow' => 'bg-sunset-amber/15'],
                    ['icon' => 'anchor', 'chip' => 'bg-sunset-coral/15 text-lagoon-800', 'glow' => 'bg-sunset-coral/15'],
                    ['icon' => 'sail', 'chip' => 'bg-lagoongreen-600/15 text-lagoongreen-700', 'glow' => 'bg-lagoongreen-600/15'],
                    ['icon' => 'buoy', 'chip' => 'bg-sunset-rose/20 text-lagoon-800', 'glow' => 'bg-sunset-rose/25'],
                ];
                $statList = [
                    ['value' => $stats['croisieres_programmees'], 'label' => 'Croisières programmées'],
                    ['value' => $stats['places_reservees_mois'], 'label' => 'Places réservées ce mois'],
                    ['value' => $stats['places_disponibles'], 'label' => 'Places disponibles à venir'],
                    ['value' => $stats['offres_actives'], 'label' => 'Formules actives'],
                ];
            @endphp

            <div class="mt-16 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($statList as $i => $stat)
                    <div class="group relative overflow-hidden rounded-xl border border-sand-100 bg-white p-7 shadow-card transition-transform duration-500 hover:-translate-y-1.5" data-reveal>
                        <div class="pointer-events-none absolute -right-6 -top-6 h-24 w-24 rounded-full {{ $statMeta[$i]['glow'] }} blur-2xl"></div>
                        <span class="relative grid h-11 w-11 place-items-center rounded-xl {{ $statMeta[$i]['chip'] }}">
                            <x-nav-icon :name="$statMeta[$i]['icon']" class="h-5 w-5" />
                        </span>
                        <p class="relative mt-5 font-serif text-5xl text-lagoon-950 lg:text-6xl">
                            <span data-counter="{{ $stat['value'] }}">0</span>
                        </p>
                        <p class="relative mt-2 text-xs font-medium uppercase tracking-wider text-lagoon-800/50">{{ $stat['label'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>


    {{--
        Ils nous font confiance. La section ne s'affiche que si des references
        existent : une rangee de logos vide dirait l'inverse de ce qu'elle est
        censee dire.
    --}}
    @if ($references->isNotEmpty())
        <section class="gradient-sand-deep relative overflow-hidden py-24">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <div class="flex items-center gap-3" data-reveal>
                    <span class="h-px w-10 bg-sunset-coral/50"></span>
                    <p class="text-xs font-semibold uppercase tracking-[0.25em] text-lagoon-800">Ils nous font confiance</p>
                </div>
                <h2 class="mt-4 max-w-2xl font-serif text-3xl text-lagoon-950 lg:text-4xl" data-reveal>
                    Des entreprises et des familles qui ont choisi <span class="font-script text-[1.2em] leading-none text-lagoon-800">la lagune</span>
                </h2>

                <div class="mt-12 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-5">
                    @foreach ($references as $reference)
                        @php
                            $carte = 'group flex h-full flex-col items-center justify-center gap-3 rounded-xl border border-sand-100 bg-white p-6 text-center shadow-card transition-colors';
                        @endphp

                        @if ($reference->site_url)
                            <a href="{{ $reference->site_url }}" target="_blank" rel="noopener" class="{{ $carte }} hover:border-sunset-coral/50" data-reveal data-card-float>
                        @else
                            <div class="{{ $carte }}" data-reveal data-card-float>
                        @endif

                            @if ($reference->logo)
                                <img
                                    src="{{ asset('media/images/'.$reference->logo) }}"
                                    alt="{{ $reference->nom }}"
                                    class="h-14 w-full object-contain"
                                    loading="lazy"
                                >
                            @else
                                {{-- Sans logo, les initiales tiennent le rang : une case vide ferait tache. --}}
                                <span class="grid h-14 w-14 place-items-center rounded-xl bg-lagoon-950 font-serif text-xl text-sunset-amber">
                                    {{ $reference->initiales() }}
                                </span>
                            @endif

                            <span class="min-w-0">
                                <span class="block truncate text-sm font-medium text-lagoon-900">{{ $reference->nom }}</span>
                                @if ($reference->mention)
                                    <span class="mt-0.5 block truncate text-xs text-lagoon-800/50">{{ $reference->mention }}</span>
                                @endif
                            </span>

                        @if ($reference->site_url)
                            </a>
                        @else
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="gradient-lagoon relative py-24 text-center text-sand-50 overflow-hidden">

        <div class="pointer-events-none absolute left-1/2 top-1/2 -z-10 h-[500px] w-[800px] -translate-x-1/2 -translate-y-1/2 rounded-full bg-[radial-gradient(ellipse_at_center,var(--tw-gradient-stops))] from-sunset-amber/15 via-lagoon-950/0 to-transparent blur-3xl"></div>


        <div class="mx-auto max-w-2xl px-6 relative z-10">
            <h2 class="font-serif text-5xl lg:text-6xl drop-shadow-lg" data-reveal>Prêt à <span class="font-script text-[1.25em] leading-none text-sunset-amber">embarquer</span> ?</h2>
            <p class="mt-6 text-lg text-sand-50/70" data-reveal>Réservez votre place ou composez une privatisation sur-mesure pour votre prochain événement.</p>

            <div class="mt-10 flex flex-wrap justify-center gap-5" data-reveal>
                <a href="{{ route('reservation') }}" class="group relative overflow-hidden rounded-lg bg-sand-50 px-8 py-4 text-sm font-bold text-lagoon-950 shadow-[0_0_20px_rgba(255,255,255,0.1)]">
                    <span class="absolute inset-0 bg-gradient-to-r from-sunset-amber to-sunset-rose opacity-0 transition-opacity duration-300 group-hover:opacity-100"></span>
                    <span class="relative z-10 flex items-center gap-2 transition-colors duration-300 group-hover:text-white">
                        Réserver maintenant
                        <span aria-hidden="true">→</span>
                    </span>
                </a>
                <a href="{{ route('privatisation') }}" class="rounded-lg border border-sand-50/20 px-8 py-4 text-sm font-medium backdrop-blur-sm transition-colors duration-300 hover:border-sand-50/60 hover:bg-white/5">
                    Privatiser une croisière
                </a>
            </div>
        </div>
    </section>

@endsection