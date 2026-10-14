@extends('layouts.app')

@section('title', 'Privatisation | Sunset Tour')

@section('content')

    <section class="relative flex h-[56svh] min-h-[360px] items-end overflow-hidden bg-sand-50">

        <div class="absolute inset-0">
            <img
                src="{{ asset('media/images/'.($hero->image ?? 'flotte/pont-superieur.webp')) }}"
                alt="Événement privatisé Sunset Tour"
                class="absolute inset-0 h-full w-full object-cover"
            >
            <div class="absolute inset-0 bg-gradient-to-t from-lagoon-950 via-lagoon-950/50 to-lagoon-950/10"></div>
        </div>

        <div class="relative z-10 mx-auto w-full max-w-7xl px-6 pb-16 lg:px-8">
            {{--
                Accent doré, et non `lagoon-*` : la famille structurelle est une
                échelle de gris foncés, illisible sur ce voile sombre. Sur fond
                sombre, c'est l'or qui porte le texte.
            --}}
            @if ($hero->eyebrow)<p class="text-sm font-medium uppercase tracking-[0.2em] text-sunset-amber">{{ $hero->eyebrow }}</p>@endif
            <h1 class="mt-3 max-w-xl font-serif text-4xl text-sand-50 lg:text-5xl">{{ $hero->titre ?? 'Préparez votre' }} @if ($hero->titre_accent)<span class="font-script text-[1.3em] leading-none text-sunset-amber">{{ $hero->titre_accent }}</span>@endif</h1>
            @if ($hero->sous_titre)<p class="mt-4 max-w-xl text-sand-50/75">{{ $hero->sous_titre }}</p>@endif
        </div>
    </section>

    <x-sous-onglets-offres />

    {{--
        Le formulaire ouvre la page, à la demande du client : c'est l'action
        attendue ici, et le bouton « Demander une proforma » du menu y mène
        directement. Les éléments de réassurance suivent, pour qui veut lire
        avant de se décider.
    --}}
    <section id="demande-proforma" class="gradient-lagoon relative overflow-hidden py-20 text-sand-50 lg:py-24">
        <div class="pointer-events-none absolute -right-24 -top-24 h-72 w-72 rounded-full bg-sunset-amber/15 blur-3xl"></div>

        <div class="relative z-10 mx-auto grid max-w-7xl gap-12 px-6 lg:grid-cols-[1fr_1.15fr] lg:gap-16 lg:px-8">

            <div data-reveal>
                <p class="text-sm font-medium uppercase tracking-[0.2em] text-sunset-amber">Sur-mesure</p>
                <h2 class="mt-3 font-serif text-3xl leading-tight lg:text-4xl">
                    Parlons de votre <span class="font-script text-[1.25em] leading-none text-sunset-amber">événement</span>
                </h2>
                <p class="mt-5 text-sand-50/75">
                    Décrivez-nous votre projet en deux minutes. Nous revenons vers vous avec une proforma
                    chiffré, adapté à votre groupe, votre date et vos envies.
                </p>

                <ul class="mt-8 space-y-4 text-sm text-sand-50/70">
                    <li class="flex items-start gap-3">
                        <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-sunset-amber"></span>
                        Jusqu'à 60 invités, de 3 à 4 heures sur la lagune
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-sunset-amber"></span>
                        Animation, restauration, décoration : tout se compose
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-sunset-amber"></span>
                        Réponse d'un conseiller, pas d'un formulaire automatique
                    </li>
                </ul>

                <div class="mt-10 rounded-xl border border-sand-50/10 bg-sand-50/5 p-5">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-sand-50/50">Vous préférez parler ?</p>
                    <a href="tel:+2250711111626" class="mt-2 block font-serif text-xl text-sunset-amber transition-colors hover:text-sunset-coral">+225 07 11 11 16 26</a>
                    <p class="mt-1 text-xs text-sand-50/50">Votre conseiller Sunset Tour, par téléphone ou WhatsApp.</p>
                </div>
            </div>

            <div class="rounded-xl bg-white p-7 text-lagoon-900 shadow-card-lg lg:p-9" data-reveal>

                @if (session('privatisation_success'))
                    <div class="mb-7 rounded-xl border border-lagoongreen-600/25 bg-lagoongreen-600/5 p-5 text-center">
                        <div class="mx-auto flex h-11 w-11 items-center justify-center rounded-full bg-lagoongreen-600/15 text-lagoongreen-700">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <p class="mt-3 font-serif text-lg text-lagoon-950">Demande bien reçue</p>
                        <p class="mx-auto mt-2 max-w-sm text-sm leading-relaxed text-lagoon-800/70">
                            Nous vous remercions pour votre demande. Nous l'avons bien reçue,
                            et notre équipe la traite dans un délai de 3 heures.
                        </p>
                        <p class="mt-3 text-xs text-lagoon-800/55">
                            Votre référence : <span class="font-semibold text-lagoon-950">{{ session('privatisation_success') }}</span>
                        </p>
                    </div>
                @endif

                <p class="font-serif text-xl text-lagoon-950">Demander une proforma</p>
                <p class="mt-1.5 text-sm text-lagoon-800/60">Les champs marqués d'une étoile sont nécessaires pour vous répondre.</p>

                <form method="POST" action="{{ route('privatisation.store') }}" class="mt-7 space-y-5">
                    @csrf

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="p_nom" class="text-sm font-medium text-lagoon-900">Nom <span class="text-sunset-coral">*</span></label>
                            <input type="text" id="p_nom" name="nom" value="{{ old('nom') }}" autocomplete="family-name" required
                                class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm text-lagoon-900 placeholder:text-lagoon-800/40 @error('nom') border-red-400 @enderror">
                            @error('nom')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="p_prenom" class="text-sm font-medium text-lagoon-900">Prénom <span class="text-sunset-coral">*</span></label>
                            <input type="text" id="p_prenom" name="prenom" value="{{ old('prenom') }}" autocomplete="given-name" required
                                class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm text-lagoon-900 placeholder:text-lagoon-800/40 @error('prenom') border-red-400 @enderror">
                            @error('prenom')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="p_telephone" class="text-sm font-medium text-lagoon-900">Téléphone <span class="text-sunset-coral">*</span></label>
                            <input type="tel" id="p_telephone" name="telephone" value="{{ old('telephone') }}" autocomplete="tel" placeholder="07 00 00 00 00" required
                                class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm text-lagoon-900 placeholder:text-lagoon-800/40 @error('telephone') border-red-400 @enderror">
                            @error('telephone')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="p_email" class="text-sm font-medium text-lagoon-900">E-mail</label>
                            <input type="email" id="p_email" name="email" value="{{ old('email') }}" autocomplete="email"
                                class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm text-lagoon-900 placeholder:text-lagoon-800/40 @error('email') border-red-400 @enderror">
                            @error('email')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="p_statut" class="text-sm font-medium text-lagoon-900">Vous êtes <span class="text-sunset-coral">*</span></label>
                            <select id="p_statut" name="statut_demandeur" data-statut-demandeur required
                                class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm text-lagoon-900 placeholder:text-lagoon-800/40 @error('statut_demandeur') border-red-400 @enderror">
                                @foreach ($statutsDemandeur as $cle => $libelle)
                                    <option value="{{ $cle }}" @selected(old('statut_demandeur') === $cle)>{{ $libelle }}</option>
                                @endforeach
                            </select>
                            @error('statut_demandeur')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>

                        {{--
                            Le nom de la structure n'a de sens que pour une entreprise :
                            le champ n'apparaît qu'alors, plutôt que de demander à un
                            particulier de quelle société il vient.
                        --}}
                        <div data-bloc-organisation class="{{ old('statut_demandeur') === 'entreprise' ? '' : 'hidden' }}">
                            <label for="p_organisation" class="text-sm font-medium text-lagoon-900">Organisation</label>
                            <input type="text" id="p_organisation" name="organisation" value="{{ old('organisation') }}" autocomplete="organization"
                                class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm text-lagoon-900 placeholder:text-lagoon-800/40">
                        </div>
                    </div>

                    <div>
                        <label for="p_type" class="text-sm font-medium text-lagoon-900">Type d'événement <span class="text-sunset-coral">*</span></label>
                        <select id="p_type" name="type_evenement" required
                            class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm text-lagoon-900 placeholder:text-lagoon-800/40 @error('type_evenement') border-red-400 @enderror">
                            @foreach ($typesEvenement as $type)
                                <option value="{{ $type }}" @selected(old('type_evenement') === $type)>{{ $type }}</option>
                            @endforeach
                        </select>
                        @error('type_evenement')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="p_personnes" class="text-sm font-medium text-lagoon-900">Nombre de personnes</label>
                            <input type="number" id="p_personnes" name="nombre_personnes" value="{{ old('nombre_personnes') }}" min="1" max="500" placeholder="30"
                                class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm text-lagoon-900 placeholder:text-lagoon-800/40 @error('nombre_personnes') border-red-400 @enderror">
                            @error('nombre_personnes')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="p_date" class="text-sm font-medium text-lagoon-900">Date souhaitée</label>
                            <input type="date" id="p_date" name="date_souhaitee" value="{{ old('date_souhaitee') }}" min="{{ now()->toDateString() }}"
                                class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm text-lagoon-900 placeholder:text-lagoon-800/40 @error('date_souhaitee') border-red-400 @enderror">
                            @error('date_souhaitee')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div>
                        <label for="p_commentaire" class="text-sm font-medium text-lagoon-900">Commentaire</label>
                        <textarea id="p_commentaire" name="commentaire" rows="4" placeholder="Votre projet en quelques mots : ambiance, restauration, horaires souhaités…"
                            class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm text-lagoon-900 placeholder:text-lagoon-800/40 @error('commentaire') border-red-400 @enderror">{{ old('commentaire') }}</textarea>
                        @error('commentaire')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <button type="submit" class="gradient-sunset shadow-glow-amber w-full rounded-lg px-6 py-3.5 text-sm font-semibold text-lagoon-950">
                        Demander ma proforma
                    </button>
                </form>
            </div>
        </div>
    </section>

    <section class="gradient-sand relative overflow-hidden py-20">
        <div class="mx-auto max-w-5xl px-6 text-center lg:px-8">
            <p class="text-sm font-medium uppercase tracking-[0.2em] text-lagoon-800" data-reveal>Une parenthèse rien qu'à vous</p>
            <p class="mx-auto mt-5 max-w-3xl text-lg leading-relaxed text-lagoon-800/80 lg:text-xl" data-reveal>
                Anniversaire, mariage, événement d'entreprise ou simplement une envie d'exclusivité : privatisez une embarcation Sunset Tour et
                laissez-nous composer une expérience entièrement à votre image, de la décoration à la restauration.
            </p>

            @if ($chiffres->isNotEmpty())
                <div class="mt-14 grid gap-5 sm:grid-cols-3">
                    @foreach ($chiffres as $chiffre)
                        <div class="rounded-xl border border-sand-100 bg-white p-8 shadow-card" data-reveal data-card-float>
                            <p class="font-serif text-4xl text-lagoon-950 lg:text-5xl">{{ $chiffre->titre }}</p>
                            <p class="mt-2 text-sm font-medium uppercase tracking-wide text-lagoon-800/50">{{ $chiffre->texte }}</p>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    @if ($prestations->isNotEmpty() || $occasions->isNotEmpty())
    <section class="gradient-lagoon relative overflow-hidden py-24 text-sand-50">
        <div class="relative z-10 mx-auto max-w-7xl px-6 lg:px-8">
            <div class="max-w-2xl" data-reveal>
                <p class="text-sm font-medium uppercase tracking-[0.2em] text-sunset-amber">Sur-mesure</p>
                <h2 class="mt-3 font-serif text-3xl lg:text-4xl">Ce que nous <span class="font-script text-[1.2em] leading-none text-sunset-amber">composons</span> pour vous</h2>
                <p class="mt-4 text-sand-50/70">Dites-nous votre projet ; nous orchestrons chaque détail pour que vous n'ayez qu'à embarquer et profiter.</p>
            </div>

            @if ($prestations->isNotEmpty())
                <div class="mt-14 grid gap-x-8 gap-y-12 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($prestations as $presta)
                        <div data-reveal>
                            <span class="font-serif text-4xl text-sand-50/15">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <h3 class="mt-4 font-serif text-xl leading-tight text-sand-50">{{ $presta->titre }}</h3>
                            @if ($presta->texte)<p class="mt-2 text-sm leading-relaxed text-sand-50/60">{{ $presta->texte }}</p>@endif
                        </div>
                    @endforeach
                </div>
            @endif

            @if ($occasions->isNotEmpty())
                <div class="mt-16 border-t border-sand-50/10 pt-10" data-reveal>
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-sand-50/40">Idéal pour</p>
                    <div class="mt-4 flex flex-wrap gap-2.5">
                        @foreach ($occasions as $occasion)
                            <span class="rounded-lg border border-sand-50/10 bg-sand-50/5 px-4 py-2 text-sm text-sand-50/75 backdrop-blur-sm transition-colors hover:border-sunset-amber/40 hover:text-sand-50">{{ $occasion->titre }}</span>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
    @endif

    @if ($galerie->isNotEmpty())
        <section class="gradient-sand relative overflow-hidden py-24">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <div class="mb-10 flex items-center gap-3" data-reveal>
                    <span class="h-px w-10 bg-sunset-coral/50"></span>
                    <p class="text-xs font-semibold uppercase tracking-[0.25em] text-lagoon-800">Ils ont privatisé · en images</p>
                </div>
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($galerie as $photo)
                        <img
                            src="{{ asset('media/images/'.$photo->image) }}"
                            alt="{{ $photo->legende ?: 'Événement privatisé' }}"
                            class="{{ $photo->format === 'portrait' ? 'aspect-[2/3]' : 'aspect-[3/2]' }} w-full rounded-xl object-cover shadow-card"
                            data-reveal-mask="{{ $loop->index % 2 === 0 ? 'up' : 'diagonal' }}"

                            data-reveal
                        >
                    @endforeach
                </div>

                <div class="mt-12 text-center" data-reveal>
                    <a href="#demande-proforma" class="group inline-flex items-center gap-2.5 rounded-lg border border-lagoon-900/15 py-2.5 pl-6 pr-2.5 text-sm font-medium text-lagoon-900 transition-colors hover:border-sunset-coral hover:bg-lagoon-900/5">
                        Demander une proforma
                        <span class="grid h-8 w-8 place-items-center rounded-full bg-sunset-amber text-lagoon-950 transition-transform duration-500 group-hover:rotate-45">
                            <span aria-hidden="true">→</span>
                        </span>
                    </a>
                </div>
            </div>
        </section>
    @endif

@endsection
