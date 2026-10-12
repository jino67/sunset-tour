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
                            @foreach (['non_paye' => 'Non payé', 'en_cours' => 'En cours', 'paye' => 'Payé'] as $k => $v)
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
