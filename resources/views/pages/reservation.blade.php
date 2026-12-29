@extends('layouts.app')

@section('title', 'Réservation | Sunset Tour')

@section('content')

    <section class="gradient-lagoon relative overflow-hidden pb-12 pt-28 text-sand-50">
        <div class="relative z-10 mx-auto max-w-7xl px-6 lg:px-8">
            <p class="text-sm font-medium uppercase tracking-[0.2em] text-sunset-amber">Réserver</p>
            <h1 class="mt-3 font-serif text-4xl lg:text-5xl">Votre place à <span class="font-script text-[1.3em] leading-none text-sunset-amber">bord</span></h1>
            <p class="mt-4 max-w-xl text-sand-50/70">
                @if ($paiementActif)
                    Trois étapes, et vous payez par Mobile Money sans quitter le site.
                @else
                    Trois étapes, puis un conseiller finalise avec vous sur WhatsApp.
                @endif
            </p>
        </div>
    </section>

    <section class="gradient-sand relative overflow-hidden py-20">
        <div class="mx-auto grid max-w-6xl gap-12 px-6 lg:grid-cols-[1.3fr_1fr] lg:px-8">
            <div
                data-reservation-wizard
                data-store-url="{{ route('reservation.store') }}"
                data-retry-url="{{ route('reservation.paiement') }}"
                data-status-url="{{ route('reservation.paiement.statut') }}"
                data-tarifs="{{ json_encode($grilleTarifs) }}"
                data-acompte-pourcentage="{{ $acompteActif && $acompteMode === 'pourcentage' ? $acomptePourcentage : 0 }}"
                data-acompte-fixe="{{ $acompteActif && $acompteMode === 'fixe' ? $acompteFixe : 0 }}"
            >

                <div class="mb-10 flex items-center" data-reveal>
                    @foreach (['Croisière', 'Vos coordonnées', 'Pass et paiement'] as $i => $label)
                        <div class="flex flex-1 items-center last:flex-none">
                            <div class="flex flex-col items-center gap-2 text-center">
                                <span data-step-indicator="{{ $i }}" class="flex h-10 w-10 items-center justify-center rounded-full transition {{ $i === 0 ? 'gradient-sunset text-lagoon-950' : 'bg-lagoon-900/5 text-lagoon-800/40' }}">
                                    <span data-step-number class="text-xs font-medium {{ $i === 0 ? 'hidden' : '' }}">{{ $i + 1 }}</span>
                                    <x-nav-icon name="boat" class="h-4 w-4 {{ $i === 0 ? '' : 'hidden' }}" data-step-icon />
                                </span>
                                <span class="w-24 text-[11px] leading-tight text-lagoon-800/50">{{ $label }}</span>
                            </div>
                            @if (! $loop->last)
                                <span class="mx-2 mb-5 h-px flex-1 border-t-2 border-dotted border-lagoon-900/15"></span>
                            @endif
                        </div>
                    @endforeach
                </div>

                <div class="rounded-xl bg-white p-8 shadow-sm ring-1 ring-lagoon-900/5" data-reveal>

                    {{-- Étape 1 : la date --}}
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
                            class="rounded-xl bg-sand-50 px-5 py-4 ring-1 ring-lagoon-900/5"
                        />

                        <button type="button" data-step-next class="gradient-sunset w-full rounded-lg px-6 py-3 text-sm font-medium text-lagoon-950">
                            Continuer
                        </button>
                    </div>

                    {{-- Étape 2 : qui embarque --}}
                    <div data-step="1" class="hidden space-y-6">
                        <div class="grid gap-6 sm:grid-cols-2">
                            <div>
                                <label for="nom" class="text-sm font-medium text-lagoon-900">Nom</label>
                                <input type="text" id="nom" data-field="nom" autocomplete="family-name" class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm" required>
                            </div>
                            <div>
                                <label for="prenom" class="text-sm font-medium text-lagoon-900">Prénoms</label>
                                <input type="text" id="prenom" data-field="prenom" autocomplete="given-name" class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm" required>
                            </div>
                            <div>
                                <label for="telephone" class="text-sm font-medium text-lagoon-900">Numéro (téléphone / WhatsApp)</label>
                                <x-champ-telephone champ="telephone" id="telephone" requis
                                    classe="rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm" />
                            </div>
                            <div>
                                <label for="email" class="text-sm font-medium text-lagoon-900">E-mail</label>
                                <input type="email" id="email" data-field="email" autocomplete="email" class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm" required>
                                <p class="mt-1.5 text-xs text-lagoon-800/50">Votre billet et son QR code y seront envoyés.</p>
                            </div>
                        </div>

                        {{--
                            Composition du groupe. Les deux compteurs sont la saisie, et le
                            total s'en déduit : demander les trois laisserait le visiteur
                            produire un total qui ne correspond pas à sa composition. Le
                            tarif se calcule sur ces deux nombres, pas sur le total.
                        --}}
                        <div>
                            <p class="text-sm font-medium text-lagoon-900">Composition du groupe</p>
                            <div class="mt-3 grid gap-4 sm:grid-cols-3">
                                <div>
                                    <label for="adultes" class="text-xs font-medium uppercase tracking-wide text-lagoon-800/60">Adultes</label>
                                    <input type="number" id="adultes" data-field="adultes" min="1" max="200" value="1" class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm" required>
                                </div>
                                <div>
                                    <label for="enfants" class="text-xs font-medium uppercase tracking-wide text-lagoon-800/60">Enfants</label>
                                    <input type="number" id="enfants" data-field="enfants" min="0" max="200" value="0" class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm" required>
                                </div>
                                <div>
                                    <span class="text-xs font-medium uppercase tracking-wide text-lagoon-800/60">Nombre de personnes</span>
                                    <p class="mt-2 rounded-lg bg-sand-100 px-4 py-2.5 text-sm font-semibold text-lagoon-950" data-total-personnes aria-live="polite">1</p>
                                </div>
                            </div>
                            @if ($passEnfant)
                                <p class="mt-2 text-xs text-lagoon-800/50">
                                    Chaque enfant est facturé au tarif {{ $passEnfant->titre }} ({{ number_format($passEnfant->prix_a_partir_de, 0, ',', ' ') }} FCFA).
                                </p>
                            @endif
                        </div>

                        <div>
                            <label for="commentaire" class="text-sm font-medium text-lagoon-900">Commentaire <span class="font-normal text-lagoon-800/50">(facultatif)</span></label>
                            <textarea id="commentaire" data-field="commentaire" rows="3" class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm" placeholder="Une allergie, un anniversaire à bord, une demande particulière…"></textarea>
                        </div>

                        <div class="flex gap-3">
                            <button type="button" data-step-prev class="rounded-lg px-6 py-3 text-sm font-medium text-lagoon-800/70 transition hover:bg-lagoon-900/5">
                                Retour
                            </button>
                            <button type="button" data-step-next class="gradient-sunset flex-1 rounded-lg px-6 py-3 text-sm font-medium text-lagoon-950">
                                Continuer
                            </button>
                        </div>
                    </div>

                    {{-- Étape 3 : pass, puis paiement --}}
                    <div data-step="2" class="space-y-6 hidden">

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
                                        <span class="shrink-0 text-sm font-semibold text-lagoon-800">{{ number_format($offre->prix_a_partir_de, 0, ',', ' ') }} FCFA</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        {{--
                            Code promo, facultatif : « Non » par défaut, et le visiteur
                            qui n'en a pas réserve exactement comme avant. La
                            vérification et le calcul se font sur le serveur.
                        --}}
                        <div data-promo data-url="{{ route('reservation.promo') }}" data-initial="{{ $promoInitial }}">
                            <p class="text-sm font-medium text-lagoon-900">Avez-vous un code promo ?</p>
                            <div class="mt-2 flex gap-2">
                                @foreach (['non' => 'Non', 'oui' => 'Oui'] as $valeur => $libelle)
                                    <label class="cursor-pointer rounded-lg border border-lagoon-900/10 px-5 py-2 text-sm font-medium text-lagoon-900 transition has-checked:border-sunset-coral has-checked:bg-sunset-coral/10">
                                        <input type="radio" name="a_promo" value="{{ $valeur }}" data-promo-choix class="sr-only" @checked($promoInitial !== '' ? $valeur === 'oui' : $valeur === 'non')>
                                        {{ $libelle }}
                                    </label>
                                @endforeach
                            </div>
                            <div data-promo-zone class="mt-3 {{ $promoInitial !== '' ? '' : 'hidden' }}">
                                <label for="code_promo" class="sr-only">Code promo</label>
                                <div class="flex gap-2">
                                    <input type="text" id="code_promo" data-promo-champ maxlength="40" autocomplete="off" autocapitalize="characters" spellcheck="false"
                                        value="{{ $promoInitial }}" placeholder="Votre code"
                                        class="w-full min-w-0 rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm uppercase tracking-wider">
                                    <button type="button" data-promo-appliquer class="shrink-0 rounded-lg bg-lagoon-950 px-5 py-2.5 text-sm font-medium text-sand-50 transition hover:bg-lagoon-900">Appliquer</button>
                                </div>
                                <p data-promo-message class="mt-2 hidden text-sm" role="status" aria-live="polite"></p>
                                <button type="button" data-promo-retirer class="mt-1 hidden text-xs font-medium text-lagoon-800/70 underline">Retirer le code</button>
                            </div>
                        </div>

                        <div class="rounded-xl bg-sand-100 p-4 text-sm text-lagoon-800/70">
                            <p class="font-medium text-lagoon-900">Récapitulatif</p>
                            <p class="mt-1" data-recap-croisiere></p>
                            <p data-recap-personnes></p>
                            <div class="mt-2 space-y-0.5 text-xs" data-recap-lignes></div>
                            <div class="mt-2 hidden space-y-0.5 border-t border-lagoon-900/10 pt-2 text-xs" data-recap-promo></div>
                            <p data-recap-montant class="mt-2 border-t border-lagoon-900/10 pt-2 font-semibold text-lagoon-950"></p>
                        </div>

                        @if ($paiementActif && $acompteActif)
                            {{--
                                Acompte : le visiteur regle une partie maintenant et solde
                                le jour du depart. Le minimum est recalcule en direct, et
                                revérifié côté serveur : le montant saisi n'est jamais pris
                                tel quel.
                            --}}
                            <div data-acompte-bloc>
                                <p class="text-sm font-medium text-lagoon-900">Combien souhaitez-vous régler maintenant ?</p>

                                <div class="mt-3 space-y-2">
                                    <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-lagoon-900/10 px-4 py-3 transition has-checked:border-sunset-coral has-checked:bg-sunset-coral/5">
                                        <input type="radio" name="type_paiement" data-field="type_paiement" value="total" class="sr-only" checked>
                                        <span class="flex-1 text-sm font-medium text-lagoon-900">La totalité</span>
                                        <span class="text-sm font-semibold text-lagoon-800" data-acompte-total></span>
                                    </label>

                                    <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-lagoon-900/10 px-4 py-3 transition has-checked:border-sunset-coral has-checked:bg-sunset-coral/5">
                                        <input type="radio" name="type_paiement" data-field="type_paiement" value="acompte" class="sr-only">
                                        <span class="flex-1 text-sm font-medium text-lagoon-900">
                                            Un acompte
                                            <span class="block text-xs font-normal text-lagoon-800/55">Le reste se règle le jour du départ</span>
                                        </span>
                                    </label>
                                </div>

                                <div data-acompte-champ class="mt-4 hidden">
                                    <label for="montant_acompte" class="text-sm font-medium text-lagoon-900">Montant de l'acompte</label>
                                    <div class="mt-2 flex items-center gap-3">
                                        <input type="number" id="montant_acompte" data-field="montant_acompte" step="500" min="0"
                                            class="w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm text-lagoon-900">
                                        <span class="shrink-0 text-sm font-medium text-lagoon-800/60">FCFA</span>
                                    </div>
                                    <p class="mt-2 text-xs text-lagoon-800/60" data-acompte-detail aria-live="polite"></p>
                                </div>
                            </div>
                        @endif

                        @if ($paiementActif && $operateurs !== [])
                            {{--
                                Paiement sans redirection : le visiteur choisit son
                                opérateur et son numéro ici, la passerelle pousse l'invite
                                de paiement sur son téléphone, et il valide dessus. Il ne
                                quitte jamais le site.
                            --}}
                            <div data-paiement-form>
                                <p class="text-sm font-medium text-lagoon-900">Payer par Mobile Money</p>
                                <p class="mt-1 text-xs text-lagoon-800/50">Vous validez le paiement directement sur votre téléphone.</p>

                                <div class="mt-3 grid gap-3 sm:grid-cols-2">
                                    @foreach ($operateurs as $i => $operateur)
                                        <label class="flex cursor-pointer items-center justify-between gap-2 rounded-xl border border-lagoon-900/10 px-4 py-3 text-sm font-medium text-lagoon-800/70 transition has-checked:border-sunset-coral has-checked:bg-sunset-coral/5 has-checked:text-lagoon-900">
                                            <input
                                                type="radio"
                                                name="paiement_reseau"
                                                data-field="paiement_reseau"
                                                data-exige-otp="{{ $operateur['otp'] ? '1' : '0' }}"
                                                value="{{ $operateur['cle'] }}"
                                                class="sr-only"
                                                {{ $i === 0 ? 'checked' : '' }}
                                            >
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
                                        {{-- Mobile Money ivoirien : l'indicatif est imposé, pas de liste. --}}
                                        <div class="mt-2 flex gap-2">
                                            <span class="inline-flex shrink-0 items-center rounded-lg border border-lagoon-900/10 bg-sand-100 px-3 text-sm tabular-nums text-lagoon-900">+225</span>
                                            <input type="tel" id="paiement_telephone" data-field="paiement_telephone" inputmode="tel" placeholder="07 00 00 00 00" class="w-full min-w-0 flex-1 rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">
                                        </div>
                                        <p class="mt-1.5 text-xs text-lagoon-800/50">Le numéro ivoirien qui porte le compte, s'il diffère du vôtre.</p>
                                    </div>

                                    {{--
                                        Code à usage unique : seul Orange Côte d'Ivoire le
                                        demande, le client le génère lui-même sur son
                                        téléphone. Le champ n'apparaît donc que pour cet
                                        opérateur, sinon il ferait douter les autres.
                                    --}}
                                    <div data-otp-bloc class="hidden">
                                        <label for="otp" class="text-sm font-medium text-lagoon-900">Code de validation</label>
                                        <input type="text" id="otp" data-field="otp" inputmode="numeric" autocomplete="one-time-code" class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">
                                        {{--
                                            Le montant est rappelé ici parce que chez Orange le
                                            code est lié à la somme : un code généré pour un
                                            autre montant est rejeté par la passerelle
                                            (« Wrong OTP Amount »). L'afficher évite l'erreur
                                            avant qu'elle n'arrive.
                                        --}}
                                        <p class="mt-1.5 text-xs leading-relaxed text-lagoon-800/60">
                                            Composez <span class="rounded bg-lagoon-900/10 px-1.5 py-0.5 font-mono text-[0.72rem] font-bold text-lagoon-950">#144*82#</span>
                                            sur votre téléphone Orange pour obtenir le code<span data-otp-montant class="font-semibold text-lagoon-900"></span>,
                                            puis saisissez-le ici. Il expire vite : saisissez-le juste après l'avoir obtenu.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="rounded-xl border border-lagoon-900/10 bg-sand-100 p-4 text-sm text-lagoon-800/70">
                                <p class="font-medium text-lagoon-900">Paiement à la confirmation</p>
                                <p class="mt-1">Un conseiller vous recontacte pour finaliser le règlement.</p>
                            </div>
                        @endif

                        <p data-reservation-error class="hidden rounded-lg bg-red-50 px-4 py-2.5 text-sm text-red-700"></p>

                        <div data-reservation-actions class="flex gap-3">
                            <button type="button" data-step-prev class="rounded-lg px-6 py-3 text-sm font-medium text-lagoon-800/70 transition hover:bg-lagoon-900/5">
                                Retour
                            </button>
                            <button type="button" data-reservation-submit class="gradient-sunset shadow-glow-amber relative isolate flex-1 overflow-hidden rounded-lg px-6 py-3 text-center text-sm font-semibold text-lagoon-950 disabled:opacity-60">
                                {{ $paiementActif && $operateurs !== [] ? 'Payer maintenant' : 'Envoyer ma demande' }}
                            </button>
                        </div>

                        {{-- Attente de la validation sur le téléphone du client --}}
                        <div data-paiement-attente class="hidden rounded-xl border border-sunset-coral/30 bg-sunset-coral/5 p-6 text-center">
                            <span class="mx-auto block h-9 w-9 animate-spin rounded-full border-2 border-lagoon-900/15 border-t-lagoon-900/70" aria-hidden="true"></span>
                            <p class="mt-4 font-serif text-lg text-lagoon-950">Validez sur votre téléphone</p>
                            <p class="mt-1 text-sm text-lagoon-800/70" data-paiement-message></p>
                            {{--
                                Wave n'envoie pas d'invite sur le téléphone : il rend un
                                lien qui ouvre son application. Ce lien est posé ici en
                                bouton plutôt qu'ouvert par le script, parce qu'une
                                ouverture déclenchée après un appel réseau n'est plus
                                rattachée au geste du visiteur : les navigateurs mobiles
                                la bloquent sans rien dire, et le paiement n'arrive jamais.
                            --}}
                            <a
                                href="#"
                                data-paiement-lien
                                target="_blank"
                                rel="noopener"
                                class="gradient-sunset mt-5 hidden w-full items-center justify-center gap-2 rounded-lg px-6 py-3.5 text-sm font-semibold text-lagoon-950"
                            >
                                <span data-paiement-lien-libelle>Ouvrir l'application pour payer</span>
                                <span aria-hidden="true">→</span>
                            </a>

                            <p class="mt-3 text-xs text-lagoon-800/50">Cette page se met à jour automatiquement. Ne la fermez pas.</p>
                        </div>

                        {{-- Paiement encaissé --}}
                        <div data-paiement-succes class="hidden rounded-xl border border-lagoongreen-600/20 bg-lagoongreen-600/5 p-6 text-center">
                            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-lagoongreen-600/15 text-lagoongreen-700">
                                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <p class="mt-3 font-serif text-xl text-lagoon-950">Paiement confirmé</p>
                            <p class="mt-1 text-sm text-lagoon-800/70">Référence : <span data-reservation-reference class="font-semibold text-lagoon-950"></span></p>
                            <p class="mt-1 text-xs text-lagoon-800/50">Votre billet et son QR code viennent de partir par email.</p>
                            {{-- Après un acompte : le code qui permettra de solder en ligne, même à bord. --}}
                            <div data-paiement-code class="mt-5 hidden rounded-xl bg-lagoon-950 px-5 py-4 text-sand-50">
                                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-sunset-amber">Votre code de paiement</p>
                                <p class="mt-1 font-mono text-3xl font-bold tracking-[0.2em]" data-paiement-code-valeur></p>
                                <p class="mt-2 text-xs leading-relaxed text-sand-50/70">
                                    Votre acompte est bien reçu. Gardez ce code : il vous permettra de solder les
                                    <span data-paiement-code-reste class="font-semibold text-sand-50"></span> restants en ligne, même à bord,
                                    sur la page <a href="{{ route('solder') }}" class="underline">Solder mon paiement</a>. Il vient aussi de partir par e-mail.
                                </p>
                            </div>
                            <a href="#" data-paiement-billet class="mt-5 inline-flex items-center gap-2 rounded-lg bg-lagoon-950 px-6 py-3 text-sm font-medium text-sand-50 transition hover:bg-lagoon-900">
                                Voir mon billet
                                <span aria-hidden="true">→</span>
                            </a>
                        </div>

                        {{-- Demande enregistrée, paiement à finaliser autrement --}}
                        <div data-reservation-success class="hidden rounded-xl border border-lagoongreen-600/20 bg-lagoongreen-600/5 p-6 text-center">
                            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-lagoongreen-600/15 text-lagoongreen-700">
                                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <p class="mt-3 font-serif text-xl text-lagoon-950">Demande enregistrée</p>
                            <p class="mt-1 text-sm text-lagoon-800/70">Votre référence : <span data-reservation-reference class="font-semibold text-lagoon-950"></span></p>
                            <p class="mt-1 text-xs text-lagoon-800/50">Un conseiller Sunset Tour vous recontacte pour finaliser. Vous pouvez aussi poursuivre tout de suite sur WhatsApp.</p>
                            <a href="#" target="_blank" rel="noopener" data-reservation-whatsapp class="mt-5 inline-flex items-center gap-2 rounded-lg bg-lagoongreen-600 px-6 py-3 text-sm font-medium text-white transition hover:bg-lagoongreen-700">
                                Continuer sur WhatsApp
                                <span aria-hidden="true">→</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <aside class="space-y-6" data-reveal>
                <div class="gradient-lagoon rounded-xl p-8 text-sand-50 shadow-[0_20px_45px_-20px_rgba(0,0,0,0.5)]">
                    <x-nav-icon name="anchor" class="h-6 w-6 text-sunset-amber" />
                    <p class="mt-4 font-serif text-xl leading-snug">Vous vous apprêtez à vivre bien plus qu'une balade</p>

                    <ul class="mt-6 space-y-4 text-sm leading-relaxed text-sand-50/85">
                        <li class="flex items-start gap-3"><svg class="mt-0.5 h-4 w-4 shrink-0 text-sunset-amber" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m5 13 4 4L19 7"/></svg><span>Admirez la beauté de la lagune autrement.</span></li>
                        <li class="flex items-start gap-3"><svg class="mt-0.5 h-4 w-4 shrink-0 text-sunset-amber" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m5 13 4 4L19 7"/></svg><span>Vibrez au rythme d'une ambiance unique.</span></li>
                        <li class="flex items-start gap-3"><svg class="mt-0.5 h-4 w-4 shrink-0 text-sunset-amber" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m5 13 4 4L19 7"/></svg><span>Partagez des moments inoubliables à bord.</span></li>
                    </ul>

                    {{--
                        Les garanties pratiques passent en second plan : elles rassurent,
                        mais ce n'est pas elles qui donnent envie d'embarquer.
                    --}}
                    <ul class="mt-7 space-y-2 border-t border-sand-50/10 pt-5 text-xs text-sand-50/55">
                        <li>Places limitées, confirmées en direct</li>
                        <li>Paiement Mobile Money sans quitter le site</li>
                        <li>Billet et QR code envoyés par email</li>
                    </ul>
                </div>
                <div class="rounded-xl bg-white p-8 ring-1 ring-lagoon-900/5">
                    <p class="text-sm font-medium text-lagoon-900">Un événement privé plutôt ?</p>
                    <p class="mt-2 text-sm text-lagoon-800/60">Pour un groupe, une entreprise ou une occasion particulière, demandez une proforma.</p>
                    <a href="{{ route('privatisation') }}#demande-proforma" class="mt-4 inline-block text-sm font-medium text-lagoon-800 hover:underline">Demander une proforma →</a>
                </div>
                <div class="rounded-xl bg-white p-8 ring-1 ring-lagoon-900/5">
                    <p class="text-sm font-medium text-lagoon-900">Une question avant de réserver ?</p>
                    <p class="mt-2 text-sm text-lagoon-800/60">Contactez directement un conseiller.</p>
                    <a href="{{ route('contact') }}" class="mt-4 inline-block text-sm font-medium text-lagoon-800 hover:underline">Voir nos coordonnées →</a>
                </div>
            </aside>
        </div>
    </section>

@endsection
