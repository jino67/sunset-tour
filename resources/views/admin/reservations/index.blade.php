@extends('layouts.admin')

@section('title', 'Réservations')
@section('heading', 'Réservations')

@section('content')

    @if (session('success'))
        <div class="mb-6 rounded-xl border border-lagoongreen-600/20 bg-lagoongreen-600/5 px-4 py-3 text-sm text-lagoongreen-700">{{ session('success') }}</div>
    @endif

    @php
        $onglets = [
            '' => ['label' => 'Toutes', 'n' => $compteurs['toutes']],
            'en_attente' => ['label' => 'En attente', 'n' => $compteurs['en_attente']],
            'confirmee' => ['label' => 'Confirmées', 'n' => $compteurs['confirmee']],
            'annulee' => ['label' => 'Annulées', 'n' => $compteurs['annulee']],
        ];
    @endphp

    <div class="flex flex-wrap gap-2">
        @foreach ($onglets as $val => $o)
            <a href="{{ route('admin.reservations.index', $val ? ['statut' => $val] : []) }}"
               class="rounded-lg border px-4 py-2 text-sm font-medium transition {{ (string) $statut === (string) $val ? 'border-transparent bg-lagoon-950 text-sand-50' : 'border-sand-100 bg-white text-lagoon-800/70 hover:border-lagoon-900/20' }}">
                {{ $o['label'] }} <span class="ml-1 text-xs opacity-70">{{ $o['n'] }}</span>
            </a>
        @endforeach

        <form method="GET" class="ml-auto flex items-center gap-2">
            @if ($statut)<input type="hidden" name="statut" value="{{ $statut }}">@endif
            <input type="search" name="q" value="{{ $recherche }}" placeholder="Code de paiement, référence, nom…"
                class="w-64 rounded-lg border border-lagoon-900/10 bg-white px-4 py-2 text-sm">
            <button type="submit" class="rounded-lg bg-lagoon-950 px-4 py-2 text-sm font-medium text-sand-50">Chercher</button>
        </form>
    </div>

    <div class="mt-6 overflow-hidden rounded-xl border border-sand-100 bg-white shadow-card">
        @if ($reservations->isEmpty())
            <p class="px-6 py-12 text-center text-sm text-lagoon-800/50">Aucune réservation pour ce filtre.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-sand-100 text-left text-xs uppercase tracking-wide text-lagoon-800/40">
                            <th class="px-5 py-3 font-medium">Réf.</th>
                            <th class="px-5 py-3 font-medium">Client</th>
                            <th class="px-5 py-3 font-medium">Croisière</th>
                            <th class="px-5 py-3 font-medium">Pers.</th>
                            <th class="px-5 py-3 font-medium">Reçue</th>
                            <th class="px-5 py-3 font-medium">Statut</th>
                            <th class="px-5 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sand-100">
                        @foreach ($reservations as $r)
                            <tr class="transition hover:bg-sand-50">
                                <td class="px-5 py-4 font-mono text-xs font-semibold text-lagoon-950">
                                    {{ $r->reference }}
                                    @if ($r->code_paiement)
                                        <span class="mt-0.5 block font-normal text-lagoon-800/50" title="Code de paiement du solde">{{ $r->code_paiement }}</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4">
                                    <p class="font-medium text-lagoon-900">{{ $r->nomComplet() }}</p>
                                    <p class="text-xs text-lagoon-800/50">{{ $r->telephone }}</p>
                                </td>
                                <td class="max-w-[16rem] truncate px-5 py-4 text-lagoon-800/70">{{ $r->croisiere_libelle ?? '·' }}</td>
                                <td class="px-5 py-4 text-lagoon-800/70">{{ $r->nombre_personnes }}</td>
                                <td class="px-5 py-4 text-xs text-lagoon-800/50">{{ $r->created_at->translatedFormat('d/m/Y H\hi') }}</td>
                                <td class="px-5 py-4">
                                    <span class="rounded-lg px-3 py-1 text-xs font-medium {{ $r->statutBadge() }}">{{ $r->statutLibelle() }}</span>
                                    @if ($r->montant)
                                        <span class="mt-1 block rounded-lg px-2 py-0.5 text-center text-[10px] font-semibold uppercase tracking-wide {{ $r->reglementBadge() }}">{{ $r->reglementLibelle() }}</span>
                                        @if ($r->resteAPayer() > 0 && $r->montantPaye() > 0)
                                            <span class="mt-0.5 block text-center text-[10px] text-lagoon-800/50">reste {{ number_format($r->resteAPayer(), 0, ',', ' ') }} F</span>
                                        @endif
                                    @endif
                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-end gap-3">
                                        <x-bouton-whatsapp :lien="$r->lienWhatsApp()" variante="compact" />
                                        <a href="{{ route('admin.reservations.show', $r) }}" class="text-sm font-medium text-lagoon-800 hover:underline">Gérer →</a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <div class="mt-6">{{ $reservations->links() }}</div>

@endsection
