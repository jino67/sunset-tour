@extends('layouts.app')

@section('title', 'Réservation | Sunset Tour')

@section('content')

    <section class="gradient-lagoon relative overflow-hidden pb-16 pt-36 text-sand-50">
        <div class="relative z-10 mx-auto max-w-7xl px-6 lg:px-8">
            <p class="text-sm font-medium uppercase tracking-[0.2em] text-sunset-amber">Réserver</p>
            <h1 class="mt-3 font-serif text-4xl lg:text-5xl">Votre place à <span class="font-script text-[1.3em] leading-none text-sunset-amber">bord</span></h1>
            <p class="mt-4 max-w-xl text-sand-50/70">Trois étapes, puis un conseiller finalise avec vous sur WhatsApp.</p>
        </div>
    </section>

    <section class="gradient-sand relative overflow-hidden py-20">
        <div class="mx-auto grid max-w-6xl gap-12 px-6 lg:grid-cols-[1.3fr_1fr] lg:px-8">
            <div data-reservation-wizard data-store-url="{{ route('reservation.store') }}">

                <div class="mb-10 flex items-center" data-reveal>
                    @foreach (['Croisière', 'Vos coordonnées', 'Paiement'] as $i => $label)
                        <div class="flex flex-1 items-center last:flex-none">
                            <div class="flex flex-col items-center gap-2 text-center">
                                <span data-step-indicator="{{ $i }}" class="flex h-10 w-10 items-center justify-center rounded-full transition {{ $i === 0 ? 'gradient-sunset text-lagoon-950' : 'bg-lagoon-900/5 text-lagoon-800/40' }}">
                                    <span data-step-number class="text-xs font-medium {{ $i === 0 ? 'hidden' : '' }}">{{ $i + 1 }}</span>
                                    <x-nav-icon name="boat" class="h-4 w-4 {{ $i === 0 ? '' : 'hidden' }}" data-step-icon />
                                </span>
                                <span class="w-20 text-[11px] leading-tight text-lagoon-800/50">{{ $label }}</span>
                            </div>
                            @if (! $loop->last)
                                <span class="mx-2 mb-5 h-px flex-1 border-t-2 border-dotted border-lagoon-900/15"></span>
                            @endif
                        </div>
                    @endforeach
                </div>

                <div class="rounded-[1.75rem] bg-white p-8 shadow-sm ring-1 ring-lagoon-900/5" data-reveal>

                    <div data-step="0" class="space-y-6">
                        <div>
                            <label for="croisiere" class="text-sm font-medium text-lagoon-900">Croisière souhaitée</label>
                            <select id="croisiere" data-field="croisiere" class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">
                                @forelse ($croisieres as $croisiere)
                                    <option value="{{ $croisiere->id }}" data-depart="{{ $croisiere->date_heure->toIso8601String() }}" @selected(($croisiereSelectionnee ?? null) && $croisiere->id == $croisiereSelectionnee) {{ $croisiere->estComplete() ? 'disabled' : '' }}>
                                        {{ $croisiere->titre }} : {{ $croisiere->date_heure->translatedFormat('d F, H\hi') }}@if ($croisiere->estComplete()) (complet)@endif
                                    </option>
                                @empty
                                    <option value="" disabled>Aucune croisière disponible pour le moment</option>
                                @endforelse
                            </select>
                        </div>

                        @php
                            // Le décompte doit refléter ce que le <select> affiche au
                            // premier rendu : la croisière passée en lien profond, sinon
                            // la première option réellement sélectionnable par le navigateur.
                            $croisiereRebours = ($croisiereSelectionnee ?? null)
                                ? $croisieres->firstWhere('id', $croisiereSelectionnee)
                                : $croisieres->first(fn ($c) => ! $c->estComplete());
                        @endphp

                        <x-compte-a-rebours
                            :date="$croisiereRebours?->date_heure"
                            tone="dark"
                            taille="compact"
                            titre="Départ dans"
                            class="rounded-2xl bg-sand-50 px-5 py-4 ring-1 ring-lagoon-900/5"
                        />

                        <button type="button" data-step-next class="gradient-sunset w-full rounded-full px-6 py-3 text-sm font-medium text-lagoon-950">
                            Continuer
                        </button>
                    </div>

                    <div data-step="1" class="hidden space-y-6">
                        <div class="grid gap-6 sm:grid-cols-2">
                            <div>
                                <label for="nom" class="text-sm font-medium text-lagoon-900">Nom complet</label>
                                <input type="text" id="nom" data-field="nom" class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm" required>
                            </div>
                            <div>
                                <label for="telephone" class="text-sm font-medium text-lagoon-900">Téléphone / WhatsApp</label>
                                <input type="tel" id="telephone" data-field="telephone" class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm" required>
                            </div>
                        </div>
                        <div>
                            <label for="personnes" class="text-sm font-medium text-lagoon-900">Nombre de personnes</label>
                            <input type="number" id="personnes" data-field="personnes" min="1" value="1" class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm" required>
                        </div>
                        <div class="flex gap-3">
                            <button type="button" data-step-prev class="rounded-full px-6 py-3 text-sm font-medium text-lagoon-800/70 transition hover:bg-lagoon-900/5">
                                Retour
                            </button>
                            <button type="button" data-step-next class="gradient-sunset flex-1 rounded-full px-6 py-3 text-sm font-medium text-lagoon-950">
                                Continuer
                            </button>
                        </div>
                    </div>

                    <div data-step="2" class="hidden space-y-6">

                        @if ($offres->isNotEmpty())
                        <div>
                            <p class="text-sm font-medium text-lagoon-900">Votre pass</p>
                            <div class="mt-3 space-y-2">
                                @foreach ($offres as $i => $offre)
                                    <label class="flex cursor-pointer items-center gap-4 rounded-xl border border-lagoon-900/10 px-4 py-3 transition has-checked:border-sunset-coral has-checked:bg-sunset-coral/5">
                                        <input type="radio" name="offre" data-field="offre" data-field-prix="{{ $offre->prix_a_partir_de }}" value="{{ $offre->id }}" class="sr-only" @checked(($offreSelectionnee ?? null) ? $offre->id == $offreSelectionnee : $i === 0)>
                                        <div class="flex-1">
                                            <span class="text-sm font-medium text-lagoon-900">{{ $offre->titre }}</span>
                                            @if ($offre->accroche)
                                                <span class="ml-2 text-xs text-lagoon-800/55">· {{ $offre->accroche }}</span>
                                            @endif
                                        </div>
                                        <span class="shrink-0 text-sm font-semibold text-sunset-coral">{{ number_format($offre->prix_a_partir_de, 0, ',', ' ') }} FCFA</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <div>
                            <p class="text-sm font-medium text-lagoon-900">Moyen de paiement</p>
                            <p class="mt-1 text-xs text-lagoon-800/50">Paiement Mobile Money sécurisé via Ray Plus Money.</p>
                            <div class="mt-3 grid gap-3 sm:grid-cols-3">
                                @foreach (['Orange Money', 'MTN Money', 'Wave'] as $i => $moyen)
                                    <label class="flex cursor-pointer items-center justify-center rounded-xl border border-lagoon-900/10 px-4 py-3 text-center text-sm font-medium text-lagoon-800/70 transition has-checked:border-sunset-coral has-checked:bg-sunset-coral/5 has-checked:text-sunset-coral">
                                        <input type="radio" name="moyen_paiement" data-field="moyen_paiement" value="{{ $moyen }}" class="sr-only" {{ $i === 0 ? 'checked' : '' }}>
                                        {{ $moyen }}
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="rounded-xl bg-sand-100 p-4 text-sm text-lagoon-800/70">
                            <p class="font-medium text-lagoon-900">Récapitulatif</p>
                            <p class="mt-1" data-recap-croisiere></p>
                            <p data-recap-personnes></p>
                            <p data-recap-montant class="mt-1 font-semibold text-lagoon-950"></p>
                        </div>

                        <p data-reservation-error class="hidden rounded-lg bg-red-50 px-4 py-2.5 text-sm text-red-700"></p>

                        <div data-reservation-actions class="flex gap-3">
                            <button type="button" data-step-prev class="rounded-full px-6 py-3 text-sm font-medium text-lagoon-800/70 transition hover:bg-lagoon-900/5">
                                Retour
                            </button>
                            <button type="button" data-reservation-submit class="gradient-sunset shadow-glow-amber relative isolate flex-1 overflow-hidden rounded-full px-6 py-3 text-center text-sm font-semibold text-lagoon-950 disabled:opacity-60">
                                Payer maintenant
                            </button>
                        </div>

                        <div data-reservation-success class="hidden rounded-2xl border border-lagoongreen-600/20 bg-lagoongreen-600/5 p-6 text-center">
                            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-lagoongreen-600/15 text-lagoongreen-700">
                                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <p class="mt-3 font-serif text-xl text-lagoon-950">Demande enregistrée !</p>
                            <p class="mt-1 text-sm text-lagoon-800/70">Votre référence : <span data-reservation-reference class="font-semibold text-lagoon-950"></span></p>
                            <p class="mt-1 text-xs text-lagoon-800/50">Un conseiller Sunset Tour vous recontacte pour finaliser. Vous pouvez aussi poursuivre tout de suite sur WhatsApp.</p>
                            <a href="#" target="_blank" rel="noopener" data-reservation-whatsapp class="mt-5 inline-flex items-center gap-2 rounded-full bg-lagoongreen-600 px-6 py-3 text-sm font-medium text-white transition hover:bg-lagoongreen-700">
                                Continuer sur WhatsApp
                                <span aria-hidden="true">→</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <aside class="space-y-6" data-reveal>
                <div class="gradient-lagoon rounded-[1.75rem] p-8 text-sand-50 shadow-[0_20px_45px_-20px_rgba(0,0,0,0.5)]">
                    <x-nav-icon name="anchor" class="h-6 w-6 text-sunset-amber" />
                    <p class="mt-4 font-serif text-xl">Pourquoi réserver avec nous</p>
                    <ul class="mt-4 space-y-3 text-sm text-sand-50/70">
                        <li>Places limitées, confirmées en direct par un conseiller</li>
                        <li>Paiement Mobile Money (Orange Money, MTN Money, Wave)</li>
                        <li>Récapitulatif envoyé par WhatsApp après confirmation</li>
                    </ul>
                </div>
                <div class="rounded-[1.75rem] bg-white p-8 ring-1 ring-lagoon-900/5">
                    <p class="text-sm font-medium text-lagoon-900">Une question avant de réserver ?</p>
                    <p class="mt-2 text-sm text-lagoon-800/60">Contactez directement un conseiller.</p>
                    <a href="{{ route('contact') }}" class="mt-4 inline-block text-sm font-medium text-sunset-coral hover:underline">Voir nos coordonnées →</a>
                </div>
            </aside>
        </div>
    </section>

@endsection
