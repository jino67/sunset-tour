@extends('layouts.app')

@section('title', 'Découvrir Sunset Tour | Croisières lagunaires à Abidjan')
@section('description', 'Laissez-nous vos coordonnées : nous revenons vers vous avec les dates, les tarifs de groupe et les possibilités de privatisation.')

@section('content')

    {{--
        Le formulaire ouvre la page, à la demande du client. C'est la
        destination d'un QR code imprimé : la personne qui le scanne a déjà vu
        l'affiche, elle n'a pas besoin qu'on lui represente l'offre.

        La bande reste sombre bien qu'elle porte un formulaire : l'en-tête
        flottant est un voile foncé à texte blanc, et le poser sur une section
        claire rendrait le menu illisible. Toutes les pages du site commencent
        pour cette raison par une bande sombre.
    --}}
    <section id="rester-informe" class="gradient-lagoon relative overflow-hidden pb-20 pt-28 text-sand-50">
        <div class="pointer-events-none absolute -right-24 -top-24 h-72 w-72 rounded-full bg-sunset-amber/15 blur-3xl"></div>

        <div class="relative z-10 mx-auto max-w-2xl px-6 lg:px-8">
            <p class="text-sm font-medium uppercase tracking-[0.2em] text-sunset-amber">Bienvenue à bord</p>
            <h1 class="mt-3 font-serif text-3xl leading-tight lg:text-4xl">Enregistrez-vous avant <span class="font-script text-[1.2em] leading-none text-sunset-amber">l'embarquement</span></h1>

            {{--
                La carte réinitialise la couleur du texte. Sans cela, les champs
                et les options des menus déroulants hériteraient du blanc de la
                bande et se retrouveraient blancs sur blanc : on remplirait le
                formulaire sans rien voir.
            --}}
            <div class="mt-8 rounded-xl bg-white p-7 text-lagoon-900 shadow-card-lg lg:p-9">

                <p class="text-sm leading-relaxed text-lagoon-800/70">
                    Enregistrez-vous avant l'embarquement et rejoignez nos clients privilégiés Sunset Tour !
                    Profitez chaque mois de réductions exclusives, de surprises et de cadeaux spécialement
                    réservés à notre communauté. Votre prochaine expérience commence ici !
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

                <form method="POST" action="{{ route('decouvrir.store') }}" class="mt-7 space-y-5">
                    @csrf
                    <input type="hidden" name="campagne" value="{{ $campagne }}">

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="prenom" class="text-sm font-medium text-lagoon-900">Prénom <span class="text-sunset-coral">*</span></label>
                            <input type="text" id="prenom" name="prenom" value="{{ old('prenom') }}" required autocomplete="given-name"
                                class="mt-2 w-full rounded-lg border border-lagoon-900/10 bg-white px-4 py-2.5 text-sm text-lagoon-900 placeholder:text-lagoon-800/40">
                        </div>
                        <div>
                            <label for="nom" class="text-sm font-medium text-lagoon-900">Nom <span class="text-sunset-coral">*</span></label>
                            <input type="text" id="nom" name="nom" value="{{ old('nom') }}" required autocomplete="family-name"
                                class="mt-2 w-full rounded-lg border border-lagoon-900/10 bg-white px-4 py-2.5 text-sm text-lagoon-900 placeholder:text-lagoon-800/40">
                        </div>
                    </div>

                    <div>
                        <label for="email" class="text-sm font-medium text-lagoon-900">Adresse email <span class="text-sunset-coral">*</span></label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required autocomplete="email"
                            class="mt-2 w-full rounded-lg border border-lagoon-900/10 bg-white px-4 py-2.5 text-sm text-lagoon-900 placeholder:text-lagoon-800/40">
                    </div>

                    {{--
                        « Événement du jour » pilote la suite, en direct (app.js,
                        initFormulaireVenue) et à l'identique côté serveur
                        (DecouverteController) :
                          - billetterie : sortie, pass VIP / Standard, enfants ;
                          - événement privé : sortie de ce type et enfants, sans pass ;
                          - aucun événement ouvert de ce type : simple contact, et un
                            lien vers la demande de proforma pour un événement privé.
                        Une zone cachée est un <fieldset> désactivé : un champ
                        `required` invisible bloquerait l'envoi sans rien montrer.
                        L'état de départ est calculé ici, pour qu'une erreur de
                        saisie ou un lien « S'inscrire » réaffiche le bon formulaire.
                    --}}
                    @php
                        $types = \App\Models\Croisiere::TYPES;
                        $typeActif = old('type_evenement', $typeChoisi);
                        $typeActif = array_key_exists((string) $typeActif, $types) ? (string) $typeActif : null;
                        $sortiesActives = $typeActif ? $sorties->filter(fn ($s) => $s->typeCle() === $typeActif) : collect();
                        $montrerSortie = $typeActif && $sortiesActives->isNotEmpty();
                        $montrerPass = $montrerSortie && $typeActif === \App\Models\Croisiere::TYPE_BILLETTERIE;
                        $montrerAucune = $typeActif && $sortiesActives->isEmpty();
                        $enfantsAnciens = array_values((array) old('enfants', []));
                        $avecEnfants = old('avec_enfants');
                    @endphp
                    <div data-venue class="space-y-5 rounded-xl border border-lagoon-900/10 bg-sand-100 p-5">
                        <p class="text-xs font-semibold uppercase tracking-wider text-lagoon-800/60">Votre venue</p>

                        <div>
                            <label for="type_evenement" class="text-sm font-medium text-lagoon-900">Événement du jour <span class="text-sunset-coral">*</span></label>
                            <select id="type_evenement" name="type_evenement" required data-venue-type
                                class="mt-2 w-full rounded-lg border border-lagoon-900/10 bg-white px-4 py-2.5 text-sm text-lagoon-900">
                                <option value="">Choisissez l'événement</option>
                                @foreach ($types as $cle => $libelle)
                                    <option value="{{ $cle }}" @selected($typeActif === $cle)>{{ $libelle }}</option>
                                @endforeach
                            </select>
                        </div>

                        <fieldset data-venue-sortie class="min-w-0 space-y-5 {{ $montrerSortie ? '' : 'hidden' }}" @disabled(! $montrerSortie)>
                            <div>
                                <label for="croisiere_id" class="text-sm font-medium text-lagoon-900">Sortie concernée <span class="text-sunset-coral">*</span></label>
                                <select id="croisiere_id" name="croisiere_id" required data-venue-sorties
                                    class="mt-2 w-full rounded-lg border border-lagoon-900/10 bg-white px-4 py-2.5 text-sm text-lagoon-900">
                                    <option value="">Choisissez votre sortie</option>
                                    @foreach ($sortiesActives as $sortie)
                                        <option value="{{ $sortie->id }}" @selected((int) old('croisiere_id', $sortieChoisie) === $sortie->id) data-type="{{ $sortie->typeCle() }}">{{ $sortie->libelleSortie() }}</option>
                                    @endforeach
                                </select>
                                {{--
                                    Toutes les sorties ouvertes : le script reconstruit le
                                    menu à chaque changement d'événement. Masquer une
                                    <option> ne marche pas sur Safari iPhone.
                                --}}
                                <template data-venue-modele>
                                    @foreach ($sorties as $sortie)
                                        <option value="{{ $sortie->id }}" data-type="{{ $sortie->typeCle() }}">{{ $sortie->libelleSortie() }}</option>
                                    @endforeach
                                </template>
                            </div>

                            {{-- Le pass n'existe qu'en billetterie : un événement privé n'en vend pas. --}}
                            <fieldset data-venue-pass class="min-w-0 {{ $montrerPass ? '' : 'hidden' }}" @disabled(! $montrerPass)>
                                <label for="pass" class="text-sm font-medium text-lagoon-900">Type de pass <span class="text-sunset-coral">*</span></label>
                                <select id="pass" name="pass" required
                                    class="mt-2 w-full rounded-lg border border-lagoon-900/10 bg-white px-4 py-2.5 text-sm text-lagoon-900">
                                    <option value="">Choisissez votre pass</option>
                                    @foreach (\App\Models\Prospect::PASS as $cle => $libelle)
                                        <option value="{{ $cle }}" @selected(old('pass') === $cle)>{{ $libelle }}</option>
                                    @endforeach
                                </select>
                                <p class="mt-1.5 text-xs text-lagoon-800/50">Le Pass Enfant (jusqu'à 12 ans) est compté automatiquement pour les enfants déclarés ci-dessous.</p>
                            </fieldset>

                            <fieldset data-enfants class="min-w-0">
                                <legend class="text-sm font-medium text-lagoon-900">Venez-vous avec un ou des enfants ? <span class="text-sunset-coral">*</span></legend>
                                <div class="mt-2 grid grid-cols-2 gap-3">
                                    @foreach (['1' => 'Oui', '0' => 'Non'] as $valeur => $libelle)
                                        <label class="flex cursor-pointer items-center justify-center gap-2 rounded-lg border border-lagoon-900/15 bg-white px-4 py-2.5 text-sm font-medium text-lagoon-900 has-[:checked]:border-lagoon-900 has-[:checked]:ring-1 has-[:checked]:ring-lagoon-900">
                                            <input type="radio" name="avec_enfants" value="{{ $valeur }}" required data-enfants-choix
                                                @checked($avecEnfants === $valeur) class="h-4 w-4 accent-lagoon-900">
                                            {{ $libelle }}
                                        </label>
                                    @endforeach
                                </div>

                                <div data-enfants-bloc class="mt-5 space-y-4 {{ $avecEnfants === '1' ? '' : 'hidden' }}">
                                    <div>
                                        <label for="nombre_enfants" class="text-sm font-medium text-lagoon-900">Nombre d'enfants <span class="text-sunset-coral">*</span></label>
                                        <input type="number" id="nombre_enfants" name="nombre_enfants" min="1" max="10" inputmode="numeric" data-enfants-nombre
                                            value="{{ old('nombre_enfants', max(1, count($enfantsAnciens))) }}" @disabled($avecEnfants !== '1')
                                            class="mt-2 w-28 rounded-lg border border-lagoon-900/10 bg-white px-4 py-2.5 text-sm text-lagoon-900">
                                    </div>

                                    <div data-enfants-liste class="space-y-3">
                                        @if ($avecEnfants === '1')
                                            @foreach ($enfantsAnciens ?: [''] as $i => $nomEnfant)
                                                @include('pages.partials.champ-enfant', ['numero' => $i + 1, 'valeur' => $nomEnfant])
                                            @endforeach
                                        @endif
                                    </div>

                                    <button type="button" data-enfants-ajouter class="text-sm font-semibold text-lagoon-800 hover:underline">+ Ajouter un autre enfant</button>
                                </div>

                                <template data-enfants-modele>
                                    @include('pages.partials.champ-enfant', ['numero' => '__N__', 'valeur' => ''])
                                </template>
                            </fieldset>
                        </fieldset>

                        <div data-venue-aucune class="rounded-lg border border-lagoon-900/10 bg-white px-4 py-3.5 text-sm leading-relaxed text-lagoon-800/80 {{ $montrerAucune ? '' : 'hidden' }}">
                            <p>Aucun événement de ce type n'est ouvert aux inscriptions pour le moment. Laissez vos coordonnées : nous revenons vers vous.</p>
                            <a href="{{ route('privatisation') }}#demande-proforma" data-venue-proforma
                                class="mt-2 inline-block font-semibold text-lagoon-900 underline {{ $typeActif === \App\Models\Croisiere::TYPE_BILLETTERIE ? 'hidden' : '' }}">Demander une proforma &rarr;</a>
                        </div>
                    </div>

                    <p class="pt-2 text-xs font-semibold uppercase tracking-wider text-lagoon-800/45">Facultatif</p>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="telephone" class="text-sm font-medium text-lagoon-900">Téléphone</label>
                            <input type="tel" id="telephone" name="telephone" value="{{ old('telephone') }}" autocomplete="tel"
                                class="mt-2 w-full rounded-lg border border-lagoon-900/10 bg-white px-4 py-2.5 text-sm text-lagoon-900 placeholder:text-lagoon-800/40">
                        </div>

                        {{--
                            La date de naissance ne sert qu'aux attentions d'anniversaire :
                            on le dit, plutôt que de demander une donnée personnelle sans
                            expliquer pourquoi.
                        --}}
                        <div>
                            <label for="date_naissance" class="text-sm font-medium text-lagoon-900">Jour et date de naissance</label>
                            <input type="date" id="date_naissance" name="date_naissance" value="{{ old('date_naissance') }}" max="{{ now()->toDateString() }}"
                                class="mt-2 w-full rounded-lg border border-lagoon-900/10 bg-white px-4 py-2.5 text-sm text-lagoon-900">
                            <p class="mt-1.5 text-xs text-lagoon-800/50">Pour vous gâter le jour J.</p>
                        </div>

                        <div>
                            <label for="fonction" class="text-sm font-medium text-lagoon-900">Fonction</label>
                            <input type="text" id="fonction" name="fonction" value="{{ old('fonction') }}"
                                class="mt-2 w-full rounded-lg border border-lagoon-900/10 bg-white px-4 py-2.5 text-sm text-lagoon-900 placeholder:text-lagoon-800/40">
                        </div>
                        <div>
                            <label for="organisation" class="text-sm font-medium text-lagoon-900">Organisation</label>
                            <input type="text" id="organisation" name="organisation" value="{{ old('organisation') }}" autocomplete="organization"
                                class="mt-2 w-full rounded-lg border border-lagoon-900/10 bg-white px-4 py-2.5 text-sm text-lagoon-900 placeholder:text-lagoon-800/40">
                            <p class="mt-1.5 text-xs text-lagoon-800/50">Entreprise, facultatif.</p>
                        </div>
                    </div>

                    <div>
                        <label for="message" class="text-sm font-medium text-lagoon-900">Votre projet en deux mots</label>
                        <textarea id="message" name="message" rows="3"
                            class="mt-2 w-full rounded-lg border border-lagoon-900/10 bg-white px-4 py-2.5 text-sm text-lagoon-900 placeholder:text-lagoon-800/40">{{ old('message') }}</textarea>
                    </div>

                    {{--
                        Le consentement est une case a cocher distincte, et decochee
                        par defaut : s'enregistrer et accepter de recevoir des offres
                        sont deux choses differentes.
                    --}}
                    <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-lagoon-900/10 bg-sand-100 p-4">
                        <input type="checkbox" name="consentement_offres" value="1" @checked(old('consentement_offres'))
                            class="mt-0.5 h-4 w-4 shrink-0 rounded border-lagoon-900/25 text-sunset-coral focus:ring-sunset-amber">
                        <span class="text-xs leading-relaxed text-lagoon-800/70">
                            Je souhaite recevoir les réductions, cadeaux et offres réservés à la communauté Sunset Tour.
                        </span>
                    </label>

                    <button type="submit" class="gradient-sunset shadow-glow-amber w-full rounded-lg px-6 py-4 text-base font-bold text-lagoon-950">
                        Enregistrer
                    </button>

                    <p class="text-xs leading-relaxed text-lagoon-800/50">
                        Vos coordonnées servent uniquement à vous recontacter au sujet de Sunset Tour.
                        Elles ne sont ni revendues ni transmises à des tiers.
                        <a href="{{ route('confidentialite') }}" class="underline">Politique de confidentialité</a>
                    </p>
                </form>
            </div>
        </div>
    </section>

    {{-- Les prochaines dates viennent juste après le formulaire. --}}
    @if ($sorties->isNotEmpty())
        <section class="gradient-sand py-20">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <h2 class="font-serif text-3xl text-lagoon-950">Prochaines sorties</h2>

                <div class="mt-10 grid items-start gap-6 md:grid-cols-3">
                    @foreach ($sorties->take(6) as $croisiere)
                        <article class="flex flex-col rounded-xl bg-white p-6 shadow-card ring-1 ring-lagoon-900/5" data-reveal>
                            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-lagoon-800/60">
                                {{ $croisiere->date_heure->translatedFormat('D d M') }} · {{ $croisiere->date_heure->format('H\\hi') }}
                            </p>
                            <h3 class="mt-2 font-serif text-lg text-lagoon-950">{{ $croisiere->titre }}</h3>
                            @unless ($croisiere->estEnBilletterie())
                                <p class="mt-1 text-xs font-medium text-lagoon-800/70">{{ $croisiere->typeLibelle() }}</p>
                            @endunless

                            @if ($croisiere->theme)
                                <p class="mt-1 text-sm text-lagoon-800/60">{{ $croisiere->theme }}</p>
                            @endif

                            <x-compte-a-rebours
                                :date="$croisiere->date_heure"
                                tone="dark"
                                taille="compact"
                                titre="Départ dans"
                                class="mt-5 border-t border-lagoon-900/10 pt-5"
                            />

                            {{-- « S'inscrire » remonte au formulaire, la sortie déjà choisie. --}}
                            <a
                                href="{{ route('decouvrir', array_filter(['sortie' => $croisiere->id, 'c' => $campagne])) }}#rester-informe"
                                data-choisir-sortie="{{ $croisiere->id }}"
                                data-choisir-type="{{ $croisiere->typeCle() }}"
                                data-barba-prevent="self"
                                class="mt-auto pt-5 text-sm font-medium text-lagoon-800 hover:underline"
                            >S'inscrire &rarr;</a>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

@endsection
