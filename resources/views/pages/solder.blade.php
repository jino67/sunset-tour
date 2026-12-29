@extends('layouts.app')

@section('title', 'Solder mon paiement | Sunset Tour')
@section('description', 'Réglez le reste de votre réservation Sunset Tour en ligne, avec le code reçu après votre acompte.')
@section('robots')
    <meta name="robots" content="noindex, follow">
@endsection

@section('content')

    @php
        $f = fn (int $m) => number_format($m, 0, ',', ' ').' FCFA';
    @endphp

    <section class="gradient-lagoon relative overflow-hidden pb-20 pt-28 text-sand-50">
        <div class="pointer-events-none absolute -right-24 -top-24 h-72 w-72 rounded-full bg-sunset-amber/15 blur-3xl"></div>

        <div class="relative z-10 mx-auto max-w-2xl px-6 lg:px-8">
            <p class="text-sm font-medium uppercase tracking-[0.2em] text-sunset-amber">Paiement en ligne</p>
            <h1 class="mt-3 font-serif text-3xl leading-tight lg:text-4xl">Solder mon <span class="font-script text-[1.2em] leading-none text-sunset-amber">paiement</span></h1>

            {{-- La carte réinitialise la couleur du texte, comme sur Découvrir. --}}
            <div class="mt-8 rounded-xl bg-white p-7 text-lagoon-900 shadow-card-lg lg:p-9" data-solder
                data-url-payer="{{ route('solder.payer') }}"
                data-url-statut="{{ route('solder.statut') }}">

                @if (! $reservation)
                    {{-- Étape 1 : saisie du code --}}
                    <p class="text-sm leading-relaxed text-lagoon-800/70">
                        Saisissez le code de paiement reçu après votre acompte, par e-mail, ou la référence de paiement reçue par WhatsApp.
                        Il commence par ST- et compte cinq caractères.
                    </p>

                    <form method="POST" action="{{ route('solder.valider') }}" class="mt-6 space-y-4">
                        @csrf
                        <div>
                            <label for="code" class="text-sm font-medium text-lagoon-900">Code de paiement</label>
                            <input type="text" id="code" name="code" required autocomplete="off" autocapitalize="characters" spellcheck="false"
                                value="{{ old('code', $saisie) }}" placeholder="ST-7K4P9" maxlength="20"
                                class="mt-2 w-full rounded-lg border border-lagoon-900/15 bg-white px-4 py-3 font-mono text-lg uppercase tracking-[0.2em] text-lagoon-950 placeholder:text-lagoon-800/30">
                            @error('code')
                                <p class="mt-2 rounded-lg bg-red-50 px-4 py-2.5 text-sm text-red-700">{{ $message }}</p>
                            @enderror
                            <p class="mt-2 text-xs text-lagoon-800/50">Ce code est différent du numéro de votre réservation.</p>
                        </div>
                        <button type="submit" class="gradient-sunset shadow-glow-amber w-full rounded-lg px-6 py-3.5 text-base font-bold text-lagoon-950">Valider</button>
                    </form>
                @else
                    {{-- Étape 2 : récapitulatif --}}
                    @php
                        $soldee = $reservation->estSoldee();
                        $reste = $reservation->resteAPayer();
                        $croisiere = $reservation->croisiere;
                    @endphp

                    @if (session('solde_erreur'))
                        <p class="mb-5 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700">{{ session('solde_erreur') }}</p>
                    @endif

                    <div data-solder-succes class="{{ $soldee && session('solde_succes') ? '' : 'hidden' }} mb-6 rounded-xl border border-lagoongreen-600/20 bg-lagoongreen-600/5 p-6 text-center">
                        <p class="font-serif text-2xl text-lagoon-950">Félicitations ! Votre paiement est soldé.</p>
                        <p class="mt-2 text-sm text-lagoon-800/70">Merci d'avoir choisi Sunset Tour. Bonne balade en bateau !</p>
                        <p class="mt-2 text-xs text-lagoon-800/50">Votre reçu de paiement vient de partir par e-mail.</p>
                    </div>

                    @if ($soldee && ! session('solde_succes'))
                        <p data-solder-deja class="mb-6 rounded-xl border border-lagoongreen-600/20 bg-lagoongreen-600/5 p-5 text-center text-sm font-medium text-lagoongreen-700">
                            Votre paiement est déjà soldé. Bonne balade avec Sunset Tour !
                        </p>
                    @endif

                    <dl class="space-y-3 text-sm">
                        <div class="flex justify-between gap-6 border-b border-sand-100 pb-3">
                            <dt class="text-lagoon-800/55">Client</dt>
                            <dd class="text-right font-medium">{{ trim($reservation->prenom.' '.$reservation->nom) }}</dd>
                        </div>
                        <div class="flex justify-between gap-6 border-b border-sand-100 pb-3">
                            <dt class="text-lagoon-800/55">Sortie</dt>
                            <dd class="text-right font-medium">
                                @if ($croisiere)
                                    {{ $croisiere->titre }}
                                    <span class="block text-xs font-normal text-lagoon-800/60">{{ ucfirst($croisiere->date_heure->translatedFormat('l j F Y')) }} à {{ $croisiere->date_heure->format('H\hi') }}</span>
                                @else
                                    {{ $reservation->croisiere_libelle ?: 'À préciser' }}
                                @endif
                            </dd>
                        </div>
                        <div class="flex justify-between gap-6 border-b border-sand-100 pb-3">
                            <dt class="text-lagoon-800/55">Pass et participants</dt>
                            <dd class="text-right font-medium">
                                {{ $reservation->pass_libelle ?: 'Pass' }}
                                <span class="block text-xs font-normal text-lagoon-800/60">{{ $reservation->compositionLibelle() ?? $reservation->nombre_personnes.' personne(s)' }}</span>
                            </dd>
                        </div>
                        <div class="flex justify-between gap-6 border-b border-sand-100 pb-3">
                            <dt class="text-lagoon-800/55">Montant total</dt>
                            <dd class="font-medium">{{ $f((int) $reservation->montant) }}</dd>
                        </div>
                        <div class="flex justify-between gap-6 border-b border-sand-100 pb-3">
                            <dt class="text-lagoon-800/55">{{ $soldee ? 'Total réglé' : 'Acompte déjà payé' }}</dt>
                            <dd class="text-right font-medium">
                                {{ $f($reservation->montantPaye()) }}
                                @if ($acompte && ! $soldee)
                                    <span class="block text-xs font-normal text-lagoon-800/60">le {{ ($acompte->encaisse_le ?? $acompte->created_at)->translatedFormat('j F Y') }}</span>
                                @endif
                            </dd>
                        </div>
                    </dl>

                    <div class="mt-6 rounded-xl bg-lagoon-950 px-6 py-5 text-center text-sand-50">
                        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-sunset-amber">Reste à payer</p>
                        <p class="mt-1 font-serif text-4xl" data-solder-reste>{{ $f($reste) }}</p>
                    </div>

                    @if (! $soldee)
                        @if ($paiementActif && $operateurs !== [])
                            <div data-solder-form class="mt-7">
                                <p class="text-sm font-medium text-lagoon-900">Payer par Mobile Money</p>
                                <div class="mt-3 grid gap-3 sm:grid-cols-2">
                                    @foreach ($operateurs as $i => $operateur)
                                        <label class="flex cursor-pointer items-center justify-between gap-2 rounded-xl border border-lagoon-900/10 px-4 py-3 text-sm font-medium text-lagoon-800/70 transition has-checked:border-sunset-coral has-checked:bg-sunset-coral/5 has-checked:text-lagoon-900">
                                            <input type="radio" name="paiement_reseau" value="{{ $operateur['cle'] }}" data-exige-otp="{{ $operateur['otp'] ? '1' : '0' }}" class="sr-only" @checked($i === 0)>
                                            <span>{{ $operateur['libelle'] }}</span>
                                            @if ($operateur['otp'])
                                                <span class="rounded-lg bg-lagoon-900/5 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-lagoon-800/60">code requis</span>
                                            @endif
                                        </label>
                                    @endforeach
                                </div>
                                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                                    <div>
                                        <label for="paiement_telephone" class="text-sm font-medium text-lagoon-900">Numéro Mobile Money</label>
                                        @php
                                            // Le numéro qui a déjà payé, sinon celui du client s'il est
                                            // ivoirien : un numéro étranger ne paie pas en Mobile Money.
                                            $numeroPaiement = $reservation->paiement_telephone
                                                ? preg_replace('/^225/', '', $reservation->paiement_telephone)
                                                : (\App\Support\Telephone::estIvoirien($reservation->telephone)
                                                    ? \App\Support\Telephone::decouper($reservation->telephone)['numero']
                                                    : '');
                                        @endphp
                                        {{-- Mobile Money ivoirien : l'indicatif est imposé, pas de liste. --}}
                                        <div class="mt-2 flex gap-2">
                                            <span class="inline-flex shrink-0 items-center rounded-lg border border-lagoon-900/10 bg-sand-100 px-3 text-sm tabular-nums text-lagoon-900">+225</span>
                                            <input type="tel" id="paiement_telephone" name="paiement_telephone" value="{{ $numeroPaiement }}" inputmode="tel" placeholder="07 00 00 00 00"
                                                class="w-full min-w-0 flex-1 rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">
                                        </div>
                                    </div>
                                    <div data-otp-bloc class="hidden">
                                        <label for="otp" class="text-sm font-medium text-lagoon-900">Code de validation</label>
                                        <input type="text" id="otp" name="otp" inputmode="numeric" autocomplete="one-time-code" class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">
                                        <p class="mt-1.5 text-xs leading-relaxed text-lagoon-800/60">
                                            Composez <span class="rounded bg-lagoon-900/10 px-1.5 py-0.5 font-mono text-[0.72rem] font-bold text-lagoon-950">#144*82#</span>
                                            pour obtenir le code pour {{ $f($reste) }}, puis saisissez-le ici.
                                        </p>
                                    </div>
                                </div>

                                <p data-solder-erreur class="mt-4 hidden rounded-lg bg-red-50 px-4 py-2.5 text-sm text-red-700"></p>

                                <button type="button" data-solder-payer class="gradient-sunset shadow-glow-amber mt-5 w-full rounded-lg px-6 py-3.5 text-base font-bold text-lagoon-950 disabled:opacity-60">
                                    Solder maintenant
                                </button>
                            </div>

                            <div data-solder-attente class="mt-7 hidden rounded-xl border border-sunset-coral/30 bg-sunset-coral/5 p-6 text-center">
                                <span class="mx-auto block h-9 w-9 animate-spin rounded-full border-2 border-lagoon-900/15 border-t-lagoon-900/70" aria-hidden="true"></span>
                                <p class="mt-4 font-serif text-lg text-lagoon-950">Validez sur votre téléphone</p>
                                <p class="mt-1 text-sm text-lagoon-800/70" data-solder-message></p>
                                <a href="#" data-solder-lien target="_blank" rel="noopener"
                                    class="gradient-sunset mt-5 hidden w-full items-center justify-center gap-2 rounded-lg px-6 py-3.5 text-sm font-semibold text-lagoon-950">
                                    Ouvrir l'application pour payer <span aria-hidden="true">→</span>
                                </a>
                                <p class="mt-3 text-xs text-lagoon-800/50">Cette page se met à jour automatiquement. Ne la fermez pas.</p>
                            </div>
                        @else
                            <p class="mt-6 rounded-xl bg-sand-100 p-4 text-sm text-lagoon-800/70">
                                Le paiement en ligne est momentanément indisponible. Vous pouvez régler le reste à l'embarquement,
                                ou nous écrire sur WhatsApp au +225 07 11 11 16 26.
                            </p>
                        @endif
                    @endif

                    <form method="POST" action="{{ route('solder.quitter') }}" class="mt-6 text-center">
                        @csrf
                        <button type="submit" class="text-sm text-lagoon-800/60 hover:underline">Saisir un autre code</button>
                    </form>
                @endif
            </div>
        </div>
    </section>

    {{-- Confettis du solde réussi : dessinés par le script, coupés si l'utilisateur réduit les animations. --}}
    @if (session('solde_succes'))
        <div data-confettis hidden></div>
    @endif

@endsection
