@extends('layouts.admin')

@section('title', 'Réservation '.$reservation->reference)
@section('heading', 'Réservation '.$reservation->reference)

@section('content')

    @if (session('success'))
        <div class="mb-6 rounded-xl border border-lagoongreen-600/20 bg-lagoongreen-600/5 px-4 py-3 text-sm text-lagoongreen-700">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="mb-6 rounded-xl border border-red-500/20 bg-red-500/5 px-4 py-3 text-sm text-red-600">{{ session('error') }}</div>
    @endif

    <a href="{{ route('admin.reservations.index') }}" class="text-sm text-lagoon-800/50 transition hover:text-lagoon-900">← Toutes les réservations</a>

    <div class="mt-4 grid gap-6 lg:grid-cols-[1.2fr_1fr]">

        <div class="rounded-xl border border-sand-100 bg-white p-6 shadow-card">
            <div class="flex items-center justify-between">
                <h2 class="font-serif text-lg text-lagoon-950">Détails</h2>
                <span class="rounded-lg px-3 py-1 text-xs font-medium {{ $reservation->statutBadge() }}">{{ $reservation->statutLibelle() }}</span>
            </div>
            <dl class="mt-5 space-y-3 text-sm">
                <div class="flex justify-between gap-4"><dt class="text-lagoon-800/50">Client</dt><dd class="font-medium text-lagoon-900">{{ $reservation->nomComplet() }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-lagoon-800/50">Téléphone</dt><dd><a href="tel:{{ $reservation->telephone }}" class="font-medium text-lagoon-800">{{ $reservation->telephone }}</a></dd></div>
                @if ($reservation->email)
                    <div class="flex justify-between gap-4"><dt class="text-lagoon-800/50">Email</dt><dd class="text-lagoon-900">{{ $reservation->email }}</dd></div>
                @endif
                <div class="flex justify-between gap-4"><dt class="text-lagoon-800/50">Croisière</dt><dd class="max-w-[16rem] text-right text-lagoon-900">{{ $reservation->croisiere_libelle ?? '·' }}</dd></div>
                @if ($reservation->pass_libelle)
                    <div class="flex justify-between gap-4"><dt class="text-lagoon-800/50">Pass</dt><dd class="text-lagoon-900">{{ $reservation->pass_libelle }}</dd></div>
                @endif
                <div class="flex justify-between gap-4">
                    <dt class="text-lagoon-800/50">Personnes</dt>
                    <dd class="text-right text-lagoon-900">
                        {{ $reservation->nombre_personnes }}
                        @if ($reservation->compositionLibelle())
                            <span class="block text-xs text-lagoon-800/50">{{ $reservation->compositionLibelle() }}</span>
                        @endif
                    </dd>
                </div>
                @if ($reservation->paiement_reseau)
                    <div class="flex justify-between gap-4"><dt class="text-lagoon-800/50">Mobile Money</dt><dd class="text-right text-lagoon-900">{{ $reservation->moyen_paiement }}<span class="block text-xs text-lagoon-800/50">{{ $reservation->paiement_telephone }}</span></dd></div>
                @endif
                <div class="flex justify-between gap-4"><dt class="text-lagoon-800/50">Reçue le</dt><dd class="text-lagoon-900">{{ $reservation->created_at->translatedFormat('d F Y à H\hi') }}</dd></div>
                @if ($reservation->code_promo)
                    <div class="flex justify-between gap-4">
                        <dt class="text-lagoon-800/50">Code promo</dt>
                        <dd class="text-right text-lagoon-900">
                            @if ($reservation->codePromo)
                                <a href="{{ route('admin.codes-promo.show', $reservation->codePromo) }}" class="font-mono font-semibold hover:underline">{{ $reservation->code_promo }}</a>
                            @else
                                <span class="font-mono font-semibold">{{ $reservation->code_promo }}</span>
                            @endif
                            <span class="block text-xs text-lagoon-800/50">{{ $reservation->beneficiairePromo() }}@if ($reservation->codePromo) · {{ $reservation->codePromo->type_beneficiaire }}@endif</span>
                        </dd>
                    </div>
                    @if ($reservation->montant_initial)
                        <div class="flex justify-between gap-4"><dt class="text-lagoon-800/50">Prix initial</dt><dd class="text-lagoon-900">{{ number_format($reservation->montant_initial, 0, ',', ' ') }} FCFA</dd></div>
                    @endif
                    <div class="flex justify-between gap-4"><dt class="text-lagoon-800/50">Réduction</dt><dd class="text-lagoon-900">-{{ number_format($reservation->reduction_promo, 0, ',', ' ') }} FCFA</dd></div>
                @endif
                @if ($reservation->montant)
                    <div class="flex justify-between gap-4"><dt class="text-lagoon-800/50">Montant</dt><dd class="font-semibold text-lagoon-950">{{ number_format($reservation->montant, 0, ',', ' ') }} FCFA</dd></div>
                @endif
            </dl>

            {{-- Commentaire laisse par le client, distinct du bloc-notes interne. --}}
            @if ($reservation->commentaire)
                <div class="mt-5 rounded-xl border border-sand-100 bg-sand-50 p-4">
                    <p class="text-xs font-semibold uppercase tracking-wider text-lagoon-800/45">Commentaire du client</p>
                    <p class="mt-2 whitespace-pre-line text-sm text-lagoon-800/80">{{ $reservation->commentaire }}</p>
                </div>
            @endif

            {{--
                Le reglement se lit d'un coup d'oeil : combien est entre, ce qui
                reste, et par quelle voie. Le solde d'un acompte se regle le plus
                souvent en especes sur le quai, d'ou la saisie juste en dessous.
            --}}
            @if ($reservation->montant)
                <div class="mt-6 rounded-xl border border-sand-100 bg-sand-50 p-5">
                    <div class="flex flex-wrap items-baseline justify-between gap-3">
                        <p class="text-xs font-semibold uppercase tracking-wider text-lagoon-800/45">Règlement</p>
                        <span class="rounded-lg px-3 py-1 text-xs font-medium {{ $reservation->reglementBadge() }}">{{ $reservation->reglementLibelle() }}</span>
                    </div>

                    <div class="mt-4 grid gap-3 sm:grid-cols-3">
                        <div>
                            <p class="text-xs text-lagoon-800/50">Total</p>
                            <p class="font-semibold text-lagoon-950">{{ number_format($reservation->montant, 0, ',', ' ') }} FCFA</p>
                        </div>
                        <div>
                            <p class="text-xs text-lagoon-800/50">Déjà encaissé</p>
                            <p class="font-semibold text-lagoongreen-700">{{ number_format($reservation->montantPaye(), 0, ',', ' ') }} FCFA</p>
                        </div>
                        <div>
                            <p class="text-xs text-lagoon-800/50">Reste à payer</p>
                            <p class="font-semibold {{ $reservation->resteAPayer() > 0 ? 'text-lagoon-950' : 'text-lagoon-800/40' }}">{{ number_format($reservation->resteAPayer(), 0, ',', ' ') }} FCFA</p>
                        </div>
                    </div>

                    {{-- Code du solde en ligne et trace du solde (cahier des charges, partie 5.4). --}}
                    @if ($reservation->code_paiement || $reservation->solde_le)
                        <div class="mt-4 flex flex-wrap items-center justify-between gap-3 rounded-lg border border-sand-200 bg-white px-4 py-3 text-sm">
                            @if ($reservation->code_paiement)
                                <span>
                                    <span class="text-xs text-lagoon-800/50">Code de paiement</span>
                                    <span class="ml-2 font-mono text-base font-bold tracking-widest text-lagoon-950">{{ $reservation->code_paiement }}</span>
                                    <span class="block text-xs text-lagoon-800/50">
                                        {{ $reservation->code_envoye_le ? 'Envoyé au client le '.$reservation->code_envoye_le->translatedFormat('d/m/Y à H\hi') : 'Pas encore envoyé au client' }}
                                    </span>
                                </span>
                            @endif
                            @if ($reservation->solde_le)
                                <span class="text-xs text-lagoongreen-700">
                                    Soldé le {{ $reservation->solde_le->translatedFormat('d/m/Y à H\hi') }}
                                    @if ($reservation->solde_par) · {{ $reservation->solde_par }} @endif
                                </span>
                            @elseif ($reservation->code_paiement && $reservation->resteAPayer() > 0)
                                <form method="POST" action="{{ route('admin.reservations.envoyer-code', $reservation) }}">
                                    @csrf
                                    <button type="submit" class="rounded-lg border border-lagoon-900/15 px-3 py-1.5 text-xs font-medium text-lagoon-900 transition hover:bg-sand-100">
                                        {{ $reservation->code_envoye_le ? 'Renvoyer le code' : 'Envoyer le code' }}
                                    </button>
                                </form>
                            @endif
                        </div>
                    @elseif ($reservation->montantPaye() > 0 && $reservation->resteAPayer() > 0)
                        <form method="POST" action="{{ route('admin.reservations.envoyer-code', $reservation) }}" class="mt-4">
                            @csrf
                            <button type="submit" class="rounded-lg border border-lagoon-900/15 bg-white px-3 py-1.5 text-xs font-medium text-lagoon-900 transition hover:bg-sand-100">Créer et envoyer un code de paiement</button>
                        </form>
                    @endif

                    @if ($reservation->paiements->isNotEmpty())
                        <ul class="mt-5 divide-y divide-sand-200 border-t border-sand-200 pt-1 text-sm">
                            @foreach ($reservation->paiements as $versement)
                                <li class="flex flex-wrap items-center justify-between gap-2 py-2.5">
                                    <span class="text-lagoon-900">
                                        {{ number_format($versement->montant, 0, ',', ' ') }} FCFA
                                        <span class="text-xs text-lagoon-800/50">
                                            · {{ $versement->typeLibelle() }} · {{ $versement->moyenLibelle() }}
                                            @if ($versement->encaisse_par) · {{ $versement->encaisse_par }} @endif
                                        </span>
                                    </span>
                                    <span class="flex items-center gap-3">
                                        <span class="text-xs text-lagoon-800/45">{{ ($versement->encaisse_le ?? $versement->created_at)->translatedFormat('d/m/Y H\hi') }}</span>
                                        <span class="rounded-lg px-2.5 py-0.5 text-[11px] font-medium {{ $versement->statutBadge() }}">{{ $versement->statutLibelle() }}</span>
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    @endif

                    {{-- Un paiement en ligne reste en attente quand ni la passerelle
                         ni le client ne sont revenus vers le site (cas Wave). --}}
                    @if ($reservation->paiements->contains(fn ($v) => $v->statut === 'en_attente' && filled($v->reference)))
                        <form method="POST" action="{{ route('admin.reservations.verifier-paiement', $reservation) }}" class="mt-4 flex flex-wrap items-center gap-3">
                            @csrf
                            <button type="submit" class="rounded-lg border border-lagoon-900/15 bg-white px-4 py-2 text-sm font-medium text-lagoon-900 transition hover:bg-sand-100">Vérifier le paiement en ligne</button>
                            <span class="text-xs text-lagoon-800/50">Interroge l'opérateur sur le paiement resté en attente.</span>
                        </form>
                    @endif

                    @if ($reservation->resteAPayer() > 0)
                        <form method="POST" action="{{ route('admin.reservations.paiement', $reservation) }}" class="mt-5 border-t border-sand-200 pt-5">
                            @csrf
                            <p class="text-xs font-semibold uppercase tracking-wider text-lagoon-800/45">Enregistrer un versement</p>
                            <div class="mt-3 grid gap-3 sm:grid-cols-[1fr_1fr_auto]">
                                <input type="number" name="montant" min="1" max="{{ $reservation->resteAPayer() }}" value="{{ $reservation->resteAPayer() }}" required
                                    class="w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm text-lagoon-900" placeholder="Montant">
                                <select name="moyen" class="w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm text-lagoon-900">
                                    @foreach (\App\Models\Paiement::MOYENS as $cle => $libelle)
                                        <option value="{{ $cle }}" @selected($cle === 'especes')>{{ $libelle }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="gradient-sunset shrink-0 rounded-lg px-5 py-2.5 text-sm font-medium text-lagoon-950">Encaisser</button>
                            </div>
                            @error('montant')<p class="mt-2 text-xs text-red-600">{{ $message }}</p>@enderror
                        </form>

                        {{-- Solde payé en espèces ou par un autre moyen : un clic, le
                             reste exact est encaissé au nom de l'agent connecté. --}}
                        <form method="POST" action="{{ route('admin.reservations.paiement', $reservation) }}" class="mt-3 flex flex-wrap items-center gap-2"
                            onsubmit="return confirm('Marquer comme soldé : {{ number_format($reservation->resteAPayer(), 0, ',', ' ') }} FCFA encaissés par {{ addslashes(auth()->user()?->name ?? 'vous') }} ?');">
                            @csrf
                            <input type="hidden" name="montant" value="{{ $reservation->resteAPayer() }}">
                            <select name="moyen" class="rounded-lg border border-lagoon-900/10 px-3 py-2 text-sm text-lagoon-900">
                                @foreach (\App\Models\Paiement::MOYENS as $cle => $libelle)
                                    <option value="{{ $cle }}" @selected($cle === 'especes')>{{ $libelle }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="rounded-lg bg-lagoon-950 px-4 py-2 text-sm font-medium text-sand-50 transition hover:bg-lagoon-900">Marquer comme soldé</button>
                            <span class="text-xs text-lagoon-800/50">Enregistré au nom de {{ auth()->user()?->name }}.</span>
                        </form>
                    @endif
                </div>
            @endif

            <div class="mt-6 flex flex-wrap gap-3">
                <x-bouton-whatsapp :lien="$reservation->lienWhatsApp()" />
                <a href="{{ route('admin.reservations.facture', $reservation) }}" target="_blank" class="inline-flex items-center gap-2 rounded-lg border border-lagoon-900/15 px-5 py-2.5 text-sm font-medium text-lagoon-900 transition hover:bg-sand-50">Facture / Proforma</a>
            </div>

            {{-- Billet d'embarquement : visible ici pour pouvoir le montrer ou le
                 réimprimer sans dépendre de la boîte mail du client. --}}
            <div class="mt-7 rounded-xl border border-sand-100 bg-sand-50 p-5">
                <div class="flex flex-wrap items-start gap-5">
                    @if ($qrDataUri)
                        <img
                            src="{{ $qrDataUri }}"
                            alt="QR code du billet {{ $reservation->reference }}"
                            class="h-32 w-32 shrink-0 rounded-lg bg-white p-1.5 ring-1 ring-lagoon-900/10 {{ $reservation->estEmbarque() ? 'opacity-30 grayscale' : '' }}"
                        >
                    @endif

                    <div class="min-w-0 flex-1">
                        <p class="text-xs font-semibold uppercase tracking-wider text-lagoon-800/45">Billet d'embarquement</p>

                        @if ($reservation->estEmbarque())
                            <p class="mt-1.5 text-sm font-medium text-lagoon-900">
                                Utilisé le {{ $reservation->embarque_le->translatedFormat('d/m/Y à H\hi') }}@if ($reservation->embarque_par) par {{ $reservation->embarque_par }}@endif
                            </p>
                        @elseif ($reservation->statut === 'confirmee')
                            <p class="mt-1.5 text-sm font-medium text-lagoongreen-700">Valide, pas encore scanné</p>
                        @else
                            <p class="mt-1.5 text-sm font-medium text-lagoon-800">Valable après confirmation de la réservation</p>
                        @endif

                        <p class="mt-2 text-xs text-lagoon-800/50">
                            Récapitulatif :
                            @if ($reservation->recap_envoye_le)
                                envoyé le {{ $reservation->recap_envoye_le->translatedFormat('d/m/Y à H\hi') }}
                            @else
                                jamais envoyé
                            @endif
                        </p>

                        <div class="mt-4 flex flex-wrap items-center gap-3">
                            <a href="{{ route('billet', $reservation->qrToken()) }}" target="_blank" class="text-sm font-medium text-lagoon-800 hover:underline">Ouvrir le billet</a>

                            <form method="POST" action="{{ route('admin.reservations.recap', $reservation) }}">
                                @csrf
                                <button type="submit" class="rounded-lg border border-lagoon-900/15 bg-white px-4 py-2 text-sm font-medium text-lagoon-900 transition hover:bg-sand-100">
                                    {{ $reservation->recap_envoye_le ? 'Renvoyer le récapitulatif' : 'Envoyer le récapitulatif' }}
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="rounded-xl border border-sand-100 bg-white p-6 shadow-card">
            <h2 class="font-serif text-lg text-lagoon-950">Gestion</h2>

            @if ($errors->any())
                <div class="mt-4 rounded-lg bg-red-50 px-4 py-2.5 text-sm text-red-700">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('admin.reservations.update', $reservation) }}" class="mt-5 space-y-4">
                @csrf
                @method('PATCH')
                <div>
                    <label class="text-xs font-semibold uppercase tracking-wide text-lagoon-800/50">Statut</label>
                    <select name="statut" class="mt-1.5 w-full rounded-xl border border-lagoon-900/10 bg-sand-50/60 px-3 py-2.5 text-sm">
                        @foreach (\App\Models\Reservation::STATUTS as $k => $v)
                            <option value="{{ $k }}" @selected($reservation->statut === $k)>{{ $v }}</option>
                        @endforeach
                    </select>
                    <p class="mt-1 text-xs text-lagoon-800/40">« Confirmée » réserve automatiquement les places sur la croisière liée.</p>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="text-xs font-semibold uppercase tracking-wide text-lagoon-800/50">Montant (FCFA)</label>
                        <input type="number" name="montant" min="0" value="{{ old('montant', $reservation->montant) }}" class="mt-1.5 w-full rounded-xl border border-lagoon-900/10 bg-sand-50/60 px-3 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="text-xs font-semibold uppercase tracking-wide text-lagoon-800/50">Paiement</label>
                        <select name="paiement_statut" class="mt-1.5 w-full rounded-xl border border-lagoon-900/10 bg-sand-50/60 px-3 py-2.5 text-sm">
                            @foreach (\App\Models\Reservation::PAIEMENT_STATUTS as $k => $v)
                                <option value="{{ $k }}" @selected($reservation->paiement_statut === $k)>{{ $v }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase tracking-wide text-lagoon-800/50">Moyen de paiement</label>
                    <input type="text" name="moyen_paiement" value="{{ old('moyen_paiement', $reservation->moyen_paiement) }}" placeholder="Orange Money, Wave, Ray Money…" class="mt-1.5 w-full rounded-xl border border-lagoon-900/10 bg-sand-50/60 px-3 py-2.5 text-sm">
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase tracking-wide text-lagoon-800/50">Notes internes</label>
                    <textarea name="notes" rows="3" class="mt-1.5 w-full rounded-xl border border-lagoon-900/10 bg-sand-50/60 px-3 py-2.5 text-sm">{{ old('notes', $reservation->notes) }}</textarea>
                </div>
                <button type="submit" class="gradient-sunset w-full rounded-lg px-6 py-3 text-sm font-semibold text-lagoon-950">Enregistrer</button>
            </form>

            <form method="POST" action="{{ route('admin.reservations.destroy', $reservation) }}" class="mt-3" onsubmit="return confirm('Supprimer définitivement cette réservation ?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="w-full rounded-lg border border-red-200 px-6 py-2.5 text-sm font-medium text-red-600 transition hover:bg-red-50">Supprimer</button>
            </form>
        </div>
    </div>

@endsection
