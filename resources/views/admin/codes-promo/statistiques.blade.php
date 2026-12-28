@extends('layouts.admin')

@use('App\Services\StatistiquesPromo')

@php
    $fcfa = fn (int $m) => number_format($m, 0, ',', ' ').' FCFA';
    $requete = request()->query();
    $parCode = $f['groupe'] === 'code';
@endphp

@section('title', 'Statistiques des codes promo')
@section('heading', 'Statistiques des codes promo')

@section('content')

    @include('admin.codes-promo._onglets')

    <form method="GET" class="mt-6 grid gap-3 rounded-xl border border-sand-100 bg-sand-50 p-4 sm:grid-cols-2 lg:grid-cols-4">
        <label class="text-xs text-lagoon-800/60">Période sur
            <select name="base" class="mt-1 w-full rounded-lg border border-lagoon-900/10 bg-white px-3 py-2 text-sm text-lagoon-900">
                @foreach (StatistiquesPromo::BASES as $cle => $libelle)
                    <option value="{{ $cle }}" @selected($f['base'] === $cle)>{{ $libelle }}</option>
                @endforeach
            </select>
        </label>
        <label class="text-xs text-lagoon-800/60">Du
            <input type="date" name="du" value="{{ $f['du'] }}" class="mt-1 w-full rounded-lg border border-lagoon-900/10 bg-white px-3 py-2 text-sm text-lagoon-900">
        </label>
        <label class="text-xs text-lagoon-800/60">Au
            <input type="date" name="au" value="{{ $f['au'] }}" class="mt-1 w-full rounded-lg border border-lagoon-900/10 bg-white px-3 py-2 text-sm text-lagoon-900">
        </label>
        <label class="text-xs text-lagoon-800/60">Formule
            <select name="offre_id" class="mt-1 w-full rounded-lg border border-lagoon-900/10 bg-white px-3 py-2 text-sm text-lagoon-900">
                <option value="">Toutes</option>
                @foreach ($offres as $o)
                    <option value="{{ $o->id }}" @selected($f['offre_id'] === $o->id)>{{ $o->titre }}</option>
                @endforeach
            </select>
        </label>
        <label class="text-xs text-lagoon-800/60">Type de bénéficiaire
            <select name="type" class="mt-1 w-full rounded-lg border border-lagoon-900/10 bg-white px-3 py-2 text-sm text-lagoon-900">
                <option value="">Tous</option>
                @foreach ($types as $type)
                    <option value="{{ $type }}" @selected($f['type'] === $type)>{{ $type }}</option>
                @endforeach
            </select>
        </label>
        <label class="text-xs text-lagoon-800/60">Bénéficiaire
            <select name="beneficiaire" class="mt-1 w-full rounded-lg border border-lagoon-900/10 bg-white px-3 py-2 text-sm text-lagoon-900">
                <option value="">Tous</option>
                @foreach ($beneficiaires as $b)
                    <option value="{{ $b }}" @selected($f['beneficiaire'] === $b)>{{ $b }}</option>
                @endforeach
            </select>
        </label>
        <label class="text-xs text-lagoon-800/60">Regrouper
            <select name="groupe" class="mt-1 w-full rounded-lg border border-lagoon-900/10 bg-white px-3 py-2 text-sm text-lagoon-900">
                @foreach (StatistiquesPromo::GROUPES as $cle => $libelle)
                    <option value="{{ $cle }}" @selected($f['groupe'] === $cle)>{{ $libelle }}</option>
                @endforeach
            </select>
        </label>
        <label class="text-xs text-lagoon-800/60">Classer par
            <select name="tri" class="mt-1 w-full rounded-lg border border-lagoon-900/10 bg-white px-3 py-2 text-sm text-lagoon-900">
                @foreach (StatistiquesPromo::TRIS as $cle => $libelle)
                    <option value="{{ $cle }}" @selected($f['tri'] === $cle)>{{ $libelle }}</option>
                @endforeach
            </select>
        </label>
        <div class="flex flex-wrap gap-2 sm:col-span-2 lg:col-span-4">
            <button type="submit" class="rounded-lg bg-lagoon-950 px-5 py-2 text-sm font-medium text-sand-50">Appliquer</button>
            <a href="{{ route('admin.codes-promo.statistiques') }}" class="rounded-lg border border-lagoon-900/15 bg-white px-4 py-2 text-sm text-lagoon-800">Effacer</a>
            <span class="ml-auto flex gap-2">
                <a href="{{ route('admin.codes-promo.statistiques.xlsx', $requete) }}" class="rounded-lg border border-lagoon-900/15 bg-white px-4 py-2 text-sm font-medium text-lagoon-900">Export Excel</a>
                <a href="{{ route('admin.codes-promo.statistiques.csv', $requete) }}" class="rounded-lg border border-lagoon-900/15 bg-white px-4 py-2 text-sm font-medium text-lagoon-900">Export CSV</a>
            </span>
        </div>
    </form>

    {{-- Avec code contre sans code, sur la même période. --}}
    <div class="mt-6 grid gap-4 md:grid-cols-2">
        @foreach (['avec' => 'Avec code promo', 'sans' => 'Sans code promo'] as $cle => $titre)
            @php $c = $comparaison[$cle]; $total = $comparaison['avec']['reservations'] + $comparaison['sans']['reservations']; @endphp
            <div class="rounded-xl border border-sand-100 bg-white p-5 shadow-card">
                <div class="flex items-baseline justify-between">
                    <p class="text-sm font-medium text-lagoon-900">{{ $titre }}</p>
                    <p class="text-xs text-lagoon-800/50">{{ $total ? round($c['reservations'] * 100 / $total) : 0 }} % des réservations</p>
                </div>
                <div class="mt-3 grid grid-cols-3 gap-3 text-sm">
                    <div><p class="text-xs text-lagoon-800/50">Réservations</p><p class="text-lg font-semibold text-lagoon-950">{{ $c['reservations'] }}</p></div>
                    <div><p class="text-xs text-lagoon-800/50">Places</p><p class="text-lg font-semibold text-lagoon-950">{{ $c['places_total'] }}</p></div>
                    <div><p class="text-xs text-lagoon-800/50">Encaissé</p><p class="text-lg font-semibold text-lagoon-950">{{ $fcfa($c['ca']) }}</p></div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-6 overflow-hidden rounded-xl border border-sand-100 bg-white shadow-card">
        @if ($lignes === [])
            <p class="px-6 py-12 text-center text-sm text-lagoon-800/50">Aucun code pour ces filtres.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[64rem] text-sm">
                    <thead>
                        <tr class="border-b border-sand-100 text-left text-xs uppercase tracking-wide text-lagoon-800/40">
                            <th class="px-4 py-3 font-medium">#</th>
                            <th class="px-4 py-3 font-medium">{{ $parCode ? 'Code' : ($f['groupe'] === 'type' ? 'Type' : 'Bénéficiaire') }}</th>
                            <th class="px-4 py-3 text-right font-medium">Réservations</th>
                            <th class="px-4 py-3 text-right font-medium">Places</th>
                            @foreach ($formules as $titre)
                                <th class="px-4 py-3 text-right font-medium">{{ $titre }}</th>
                            @endforeach
                            <th class="px-4 py-3 text-right font-medium">Chiffre d'affaires</th>
                            <th class="px-4 py-3 text-right font-medium">Réductions</th>
                            <th class="px-4 py-3 font-medium">Dernière utilisation</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sand-100">
                        @foreach ($lignes as $i => $l)
                            <tr class="{{ $l['reservations'] ? '' : 'text-lagoon-800/45' }}">
                                <td class="px-4 py-3 text-lagoon-800/50">{{ $i + 1 }}</td>
                                <td class="px-4 py-3">
                                    @if ($l['code'])
                                        <a href="{{ route('admin.codes-promo.show', $l['code']) }}" class="font-mono font-semibold text-lagoon-950 hover:underline">{{ $l['libelle'] }}</a>
                                    @else
                                        <span class="font-medium text-lagoon-900">{{ $l['libelle'] }}</span>
                                    @endif
                                    <span class="block text-xs text-lagoon-800/50">{{ $l['detail'] ?? '' }}{{ ! $parCode ? ($l['detail'] ? ' · ' : '').implode(', ', $l['codes']) : '' }}</span>
                                </td>
                                <td class="px-4 py-3 text-right font-semibold text-lagoon-950">{{ $l['reservations'] }}</td>
                                <td class="px-4 py-3 text-right">{{ $l['places_total'] }}</td>
                                @foreach ($formules as $titre)
                                    <td class="px-4 py-3 text-right">{{ $l['places'][$titre] ?? 0 }}</td>
                                @endforeach
                                <td class="px-4 py-3 text-right">{{ $fcfa($l['ca']) }}</td>
                                <td class="px-4 py-3 text-right">{{ $fcfa($l['reductions']) }}</td>
                                <td class="px-4 py-3 text-xs">{{ $l['derniere']?->format('d/m/Y') ?? '·' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="border-t-2 border-sand-200 font-semibold text-lagoon-950">
                            <td class="px-4 py-3"></td>
                            <td class="px-4 py-3">Total</td>
                            <td class="px-4 py-3 text-right">{{ $totaux['reservations'] }}</td>
                            <td class="px-4 py-3 text-right">{{ $totaux['places_total'] }}</td>
                            @foreach ($formules as $titre)
                                <td class="px-4 py-3 text-right">{{ array_sum(array_map(fn ($l) => $l['places'][$titre] ?? 0, $lignes)) }}</td>
                            @endforeach
                            <td class="px-4 py-3 text-right">{{ $fcfa($totaux['ca']) }}</td>
                            <td class="px-4 py-3 text-right">{{ $fcfa($totaux['reductions']) }}</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        @endif
    </div>
    <p class="mt-3 text-xs text-lagoon-800/50">
        Seules les réservations confirmées comptent. Le chiffre d'affaires est ce que les clients ont réellement payé ;
        les réductions sont ce que les codes ont coûté.
    </p>

@endsection
