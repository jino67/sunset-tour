@extends('layouts.app')

@section('title', 'Découvrir Sunset Tour | Croisières lagunaires à Abidjan')
@section('description', 'Nos formules de croisière sur la lagune Ébrié, les prochaines dates, et de quoi être rappelé pour organiser votre sortie ou votre événement.')

@section('content')

    <section class="gradient-lagoon relative overflow-hidden pb-12 pt-28 text-sand-50">
        <div class="relative z-10 mx-auto max-w-3xl px-6 text-center lg:px-8">
            <p class="text-sm font-medium uppercase tracking-[0.2em] text-sunset-amber">Bienvenue à bord</p>
            <h1 class="mt-3 font-serif text-4xl lg:text-5xl">
                La lagune <span class="font-script text-[1.25em] leading-none text-sunset-amber">autrement</span>
            </h1>
            <p class="mx-auto mt-4 max-w-xl text-sand-50/75">
                Croisières festives, afterworks, privatisations et team building sur la lagune Ébrié.
                Voici nos formules, nos prochaines dates, et le moyen le plus simple de nous joindre.
            </p>

            <a href="#rester-informe" class="gradient-sunset mt-8 inline-block rounded-lg px-7 py-3 text-sm font-semibold text-lagoon-950">
                Être rappelé
            </a>
        </div>
    </section>

    {{-- Les formules d'abord : on montre ce qu'on vend avant de demander
         quoi que ce soit. --}}
    @if ($offres->isNotEmpty())
        <section class="gradient-sand py-20">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <h2 class="font-serif text-3xl text-lagoon-950">Nos formules</h2>
                <p class="mt-2 text-sm text-lagoon-800/60">Tout compris, à bord, au coucher du soleil.</p>

                <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($offres as $offre)
                        <article class="flex flex-col rounded-xl bg-white p-7 shadow-card ring-1 ring-lagoon-900/5" data-reveal>
                            <h3 class="font-serif text-xl text-lagoon-950">{{ $offre->titre }}</h3>

                            @if ($offre->prix_a_partir_de)
                                <p class="mt-2 font-serif text-3xl text-sunset-deep">
                                    {{ number_format($offre->prix_a_partir_de, 0, ',', ' ') }}
                                    <span class="text-sm font-sans text-lagoon-800/50">FCFA</span>
                                </p>
                            @endif

                            @if ($offre->accroche)
                                <p class="mt-3 text-sm leading-relaxed text-lagoon-800/70">{{ $offre->accroche }}</p>
                            @endif

                            @if (is_array($offre->inclus) && count($offre->inclus))
                                <ul class="mt-5 space-y-2 text-sm text-lagoon-800/75">
                                    @foreach ($offre->inclus as $element)
                                        <li class="flex items-start gap-2">
                                            <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-sunset-coral"></span>
                                            {{ $element }}
                                        </li>
                                    @endforeach
                                </ul>
                            @endif

                            <a
                                href="{{ route('reservation', ['offre' => $offre->id]) }}"
                                class="mt-auto pt-6 text-sm font-medium text-sunset-deep hover:underline"
                            >Réserver cette formule &rarr;</a>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($croisieres->isNotEmpty())
        <section class="gradient-lagoon py-20 text-sand-50">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <h2 class="font-serif text-3xl">Prochaines sorties</h2>

                <div class="mt-10 grid gap-6 md:grid-cols-3">
                    @foreach ($croisieres as $croisiere)
                        <article class="flex flex-col rounded-xl border border-sand-50/10 bg-sand-50/5 p-6" data-reveal>
                            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-sunset-amber">
                                {{ $croisiere->date_heure->translatedFormat('D d M') }}
                            </p>
                            <h3 class="mt-2 font-serif text-lg">{{ $croisiere->titre }}</h3>

                            @if ($croisiere->theme)
                                <p class="mt-1 text-sm text-sand-50/60">{{ $croisiere->theme }}</p>
                            @endif

                            <x-compte-a-rebours
                                :date="$croisiere->date_heure"
                                tone="light"
                                taille="compact"
                                titre="Départ dans"
                                class="mt-5 border-t border-sand-50/10 pt-5"
                            />

                            <a
                                href="{{ route('reservation', ['croisiere' => $croisiere->id]) }}"
                                class="mt-auto pt-5 text-sm font-medium text-sunset-amber hover:underline"
                            >S'inscrire &rarr;</a>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section id="rester-informe" class="gradient-sand py-20">
        <div class="mx-auto max-w-2xl px-6 lg:px-8">
            <h2 class="font-serif text-3xl text-lagoon-950">Restons en contact</h2>
            <p class="mt-2 text-sm leading-relaxed text-lagoon-800/65">
                Laissez-nous de quoi vous rappeler. Nous revenons vers vous avec les dates,
                les tarifs de groupe et les possibilités de privatisation.
            </p>

            @if (session('prospect_success'))
                <p class="mt-6 rounded-xl border border-lagoongreen-600/25 bg-lagoongreen-600/10 px-5 py-4 text-sm font-medium text-lagoongreen-700">
                    {{ session('prospect_success') }}
                </p>
            @endif

            @if ($errors->any())
                <ul class="mt-6 list-inside list-disc rounded-xl border border-red-500/20 bg-red-500/5 px-5 py-4 text-sm text-red-600">
                    @foreach ($errors->all() as $erreur)
                        <li>{{ $erreur }}</li>
                    @endforeach
                </ul>
            @endif

            <form method="POST" action="{{ route('decouvrir.store') }}" class="mt-8 space-y-5">
                @csrf
                <input type="hidden" name="campagne" value="{{ $campagne }}">

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="prenom" class="text-sm font-medium text-lagoon-900">Prénom <span class="text-sunset-deep">*</span></label>
                        <input type="text" id="prenom" name="prenom" value="{{ old('prenom') }}" required autocomplete="given-name"
                            class="mt-2 w-full rounded-lg border border-lagoon-900/10 bg-white px-4 py-2.5 text-sm">
                    </div>
                    <div>
                        <label for="nom" class="text-sm font-medium text-lagoon-900">Nom <span class="text-sunset-deep">*</span></label>
                        <input type="text" id="nom" name="nom" value="{{ old('nom') }}" required autocomplete="family-name"
                            class="mt-2 w-full rounded-lg border border-lagoon-900/10 bg-white px-4 py-2.5 text-sm">
                    </div>
                </div>

                <div>
                    <label for="email" class="text-sm font-medium text-lagoon-900">Adresse email <span class="text-sunset-deep">*</span></label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autocomplete="email"
                        class="mt-2 w-full rounded-lg border border-lagoon-900/10 bg-white px-4 py-2.5 text-sm">
                </div>

                <p class="pt-2 text-xs font-semibold uppercase tracking-wider text-lagoon-800/45">Facultatif</p>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="telephone" class="text-sm font-medium text-lagoon-900">Téléphone</label>
                        <input type="tel" id="telephone" name="telephone" value="{{ old('telephone') }}" autocomplete="tel"
                            class="mt-2 w-full rounded-lg border border-lagoon-900/10 bg-white px-4 py-2.5 text-sm">
                    </div>
                    <div>
                        <label for="organisation" class="text-sm font-medium text-lagoon-900">Organisation</label>
                        <input type="text" id="organisation" name="organisation" value="{{ old('organisation') }}" autocomplete="organization"
                            class="mt-2 w-full rounded-lg border border-lagoon-900/10 bg-white px-4 py-2.5 text-sm">
                    </div>
                    <div>
                        <label for="fonction" class="text-sm font-medium text-lagoon-900">Fonction</label>
                        <input type="text" id="fonction" name="fonction" value="{{ old('fonction') }}"
                            class="mt-2 w-full rounded-lg border border-lagoon-900/10 bg-white px-4 py-2.5 text-sm">
                    </div>
                    <div>
                        <label for="interet" class="text-sm font-medium text-lagoon-900">Ce qui vous intéresse</label>
                        <select id="interet" name="interet" class="mt-2 w-full rounded-lg border border-lagoon-900/10 bg-white px-4 py-2.5 text-sm">
                            <option value="">À préciser</option>
                            @foreach (['Croisière en billetterie', 'Privatisation', 'Team building', 'Excursion d\'entreprise', 'Anniversaire ou célébration'] as $choix)
                                <option value="{{ $choix }}" @selected(old('interet') === $choix)>{{ $choix }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label for="message" class="text-sm font-medium text-lagoon-900">Votre projet en deux mots</label>
                    <textarea id="message" name="message" rows="3"
                        class="mt-2 w-full rounded-lg border border-lagoon-900/10 bg-white px-4 py-2.5 text-sm">{{ old('message') }}</textarea>
                </div>

                <button type="submit" class="gradient-sunset w-full rounded-lg px-6 py-3.5 text-sm font-semibold text-lagoon-950">
                    Envoyer mes coordonnées
                </button>

                <p class="text-xs leading-relaxed text-lagoon-800/50">
                    Vos coordonnées servent uniquement à vous recontacter au sujet de Sunset Tour.
                    Elles ne sont ni revendues ni transmises à des tiers.
                    <a href="{{ route('confidentialite') }}" class="underline">Politique de confidentialité</a>
                </p>
            </form>
        </div>
    </section>

@endsection
