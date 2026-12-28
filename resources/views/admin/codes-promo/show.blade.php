@extends('layouts.admin')

@use('App\Services\StatistiquesPromo')

@php
    $f = fn (int $m) => number_format($m, 0, ',', ' ').' FCFA';
    $confirmees = $reservations->where('statut', 'confirmee');
    $places = [];
    foreach ($confirmees as $r) {
        foreach (StatistiquesPromo::placesParFormule($r) as $formule => $n) {
            $places[$formule] = ($places[$formule] ?? 0) + $n;
        }
    }
    $paye = fn ($r) => (int) $r->paiements->sum('montant');
@endphp

@section('title', 'Code '.$code->code)
@section('heading', 'Code '.$code->code)

@section('content')

    @include('admin.codes-promo._onglets')

    <div class="mt-8 grid gap-6 lg:grid-cols-[1fr_1.2fr]">
        <div class="rounded-xl border border-sand-100 bg-white p-6 shadow-card">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <p class="font-mono text-2xl font-bold tracking-wider text-lagoon-950">{{ $code->code }}</p>
                    <p class="mt-1 text-sm text-lagoon-800/70">{{ $code->beneficiaire }} · {{ $code->type_beneficiaire }}</p>
                </div>
                <span class="rounded-lg px-3 py-1 text-xs font-medium {{ $code->statutBadge($confirmees->count()) }}">{{ $code->statutLibelle($confirmees->count()) }}</span>
            </div>

            <dl class="mt-6 space-y-3 text-sm">
                <div class="flex justify-between gap-4"><dt class="text-lagoon-800/50">Réduction</dt><dd class="text-right text-lagoon-900">{{ $code->reductionLibelle() }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-lagoon-800/50">Formules</dt><dd class="text-right text-lagoon-900">{{ $code->formulesLibelle() }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-lagoon-800/50">Validité</dt><dd class="text-right text-lagoon-900">{{ $code->periodeLibelle() }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-lagoon-800/50">Utilisations</dt><dd class="text-right text-lagoon-900">{{ $confirmees->count() }}{{ $code->max_utilisations ? ' sur '.$code->max_utilisations : ' (sans limite)' }}</dd></div>
                @if ($code->telephone)
                    <div class="flex justify-between gap-4"><dt class="text-lagoon-800/50">Téléphone</dt><dd><a href="tel:{{ $code->telephone }}" class="text-lagoon-800">{{ $code->telephone }}</a></dd></div>
                @endif
                @if ($code->email)
                    <div class="flex justify-between gap-4"><dt class="text-lagoon-800/50">E-mail</dt><dd class="text-lagoon-900">{{ $code->email }}</dd></div>
                @endif
            </dl>

            @if ($code->note)
                <p class="mt-5 whitespace-pre-line rounded-lg bg-sand-50 p-4 text-sm text-lagoon-800/80">{{ $code->note }}</p>
            @endif

            <div class="mt-6 rounded-lg border border-sand-200 bg-sand-50 p-4">
                <p class="text-xs font-semibold uppercase tracking-wider text-lagoon-800/45">Lien de réservation à partager</p>
                <p class="mt-2 break-all font-mono text-xs text-lagoon-900">{{ $code->lienReservation() }}</p>
                <button type="button" data-copier="{{ $code->lienReservation() }}" class="mt-3 rounded-lg bg-lagoon-950 px-4 py-2 text-xs font-medium text-sand-50">Copier le lien</button>
            </div>

            <div class="mt-6 flex flex-wrap gap-2 border-t border-sand-100 pt-5 text-sm">
                <a href="{{ route('admin.codes-promo.edit', $code) }}" class="rounded-lg border border-lagoon-900/15 px-4 py-2 font-medium text-lagoon-900 hover:bg-sand-50">Modifier</a>
                <a href="{{ route('admin.codes-promo.create', ['dupliquer' => $code->id]) }}" class="rounded-lg border border-lagoon-900/15 px-4 py-2 font-medium text-lagoon-900 hover:bg-sand-50">Dupliquer</a>
                <form method="POST" action="{{ route('admin.codes-promo.basculer', $code) }}">
                    @csrf @method('PATCH')
                    <button type="submit" class="rounded-lg border border-lagoon-900/15 px-4 py-2 font-medium text-lagoon-900 hover:bg-sand-50">{{ $code->actif ? 'Désactiver' : 'Activer' }}</button>
                </form>
                @if ($reservations->isEmpty())
                    <form method="POST" action="{{ route('admin.codes-promo.destroy', $code) }}" onsubmit="return confirm('Supprimer définitivement le code {{ $code->code }} ?');">
                        @csrf @method('DELETE')
                        <button type="submit" class="rounded-lg px-4 py-2 font-medium text-red-600 hover:bg-red-50">Supprimer</button>
                    </form>
                @else
                    <span class="self-center text-xs text-lagoon-800/50">Code déjà utilisé : il se désactive, il ne se supprime pas.</span>
                @endif
            </div>
        </div>

        <div class="space-y-6">
            <div class="grid gap-3 sm:grid-cols-2">
                @foreach ([
                    'Réservations confirmées' => $confirmees->count(),
                    'Places vendues' => array_sum($places),
                    "Chiffre d'affaires" => $f($confirmees->sum(fn ($r) => $paye($r))),
                    'Réductions accordées' => $f((int) $confirmees->sum('reduction_promo')),
                ] as $libelle => $valeur)
                    <div class="rounded-xl border border-sand-100 bg-white p-4 shadow-card">
                        <p class="text-xs text-lagoon-800/50">{{ $libelle }}</p>
                        <p class="mt-1 text-xl font-semibold text-lagoon-950">{{ $valeur }}</p>
                    </div>
                @endforeach
            </div>
            <p class="text-sm text-lagoon-800/70">
                @if ($places)
                    Places : {{ collect($places)->map(fn ($n, $t) => $n.' '.$t)->implode(' · ') }}.
                @endif
                Dernière utilisation : {{ $confirmees->max('created_at')?->translatedFormat('d F Y') ?? 'jamais' }}.
            </p>

            <div class="rounded-xl border border-sand-100 bg-white p-5 shadow-card">
                <h2 class="font-serif text-lg text-lagoon-950">Historique du code</h2>
                @if ($journal->isEmpty())
                    <p class="mt-3 text-sm text-lagoon-800/50">Aucune action enregistrée.</p>
                @else
                    <ul class="mt-3 divide-y divide-sand-100 text-sm">
                        @foreach ($journal as $j)
                            <li class="py-2.5">
                                <span class="font-medium text-lagoon-900">{{ $j->actionLibelle() }}</span>
                                <span class="text-xs text-lagoon-800/50">· {{ $j->created_at?->translatedFormat('d/m/Y H\hi') }} · {{ $j->auteur ?? 'système' }}</span>
                                @if ($j->details)
                                    <span class="block text-xs text-lagoon-800/60">{{ $j->details }}</span>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>

    <h2 class="mt-10 font-serif text-xl text-lagoon-950">Réservations avec ce code</h2>
    <div class="mt-4 overflow-hidden rounded-xl border border-sand-100 bg-white shadow-card">
        @if ($reservations->isEmpty())
            <p class="px-6 py-10 text-center text-sm text-lagoon-800/50">Ce code n'a pas encore servi.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[56rem] text-sm">
                    <thead>
                        <tr class="border-b border-sand-100 text-left text-xs uppercase tracking-wide text-lagoon-800/40">
                            <th class="px-5 py-3 font-medium">Date</th>
                            <th class="px-5 py-3 font-medium">Client</th>
                            <th class="px-5 py-3 font-medium">Croisière</th>
                            <th class="px-5 py-3 font-medium">Formule et places</th>
                            <th class="px-5 py-3 font-medium">Statut</th>
                            <th class="px-5 py-3 text-right font-medium">Payé</th>
                            <th class="px-5 py-3 text-right font-medium">Réduction</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sand-100">
                        @foreach ($reservations as $r)
                            <tr class="{{ $r->statut === 'confirmee' ? '' : 'text-lagoon-800/45' }}">
                                <td class="px-5 py-3.5">{{ $r->created_at->format('d/m/Y') }}</td>
                                <td class="px-5 py-3.5">
                                    <a href="{{ route('admin.reservations.show', $r) }}" class="font-medium hover:underline">{{ $r->nomComplet() }}</a>
                                    <span class="block font-mono text-xs opacity-70">{{ $r->reference }}</span>
                                </td>
                                <td class="px-5 py-3.5 text-xs">{{ $r->croisiere_libelle ?? '·' }}</td>
                                <td class="px-5 py-3.5 text-xs">{{ collect(StatistiquesPromo::placesParFormule($r))->map(fn ($n, $t) => $n.' '.$t)->implode(', ') }}</td>
                                <td class="px-5 py-3.5"><span class="rounded-lg px-2.5 py-1 text-xs {{ $r->statutBadge() }}">{{ $r->statutLibelle() }}</span></td>
                                <td class="px-5 py-3.5 text-right">{{ $f($paye($r)) }}</td>
                                <td class="px-5 py-3.5 text-right">{{ $r->reduction_promo ? '-'.$f($r->reduction_promo) : '·' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <p class="border-t border-sand-100 px-5 py-3 text-xs text-lagoon-800/50">Les réservations en attente ou annulées sont grisées : elles ne comptent ni dans les utilisations ni dans les statistiques.</p>
        @endif
    </div>

    @include('admin.codes-promo._copier')

@endsection
