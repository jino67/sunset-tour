@extends('layouts.admin')

@section('title', 'Codes promo')
@section('heading', 'Codes promo')

@section('content')

    @include('admin.codes-promo._onglets')

    <form method="GET" class="mt-6 grid gap-3 rounded-xl border border-sand-100 bg-sand-50 p-4 sm:grid-cols-2 lg:grid-cols-[1.4fr_1fr_1fr_auto_auto_auto]">
        <input type="search" name="q" value="{{ $filtres['q'] }}" placeholder="Code, bénéficiaire, contact…"
            class="rounded-lg border border-lagoon-900/10 bg-white px-4 py-2 text-sm">
        <select name="type" class="rounded-lg border border-lagoon-900/10 bg-white px-3 py-2 text-sm">
            <option value="">Tous les types</option>
            @foreach ($types as $type)
                <option value="{{ $type }}" @selected($filtres['type'] === $type)>{{ $type }}</option>
            @endforeach
        </select>
        <select name="statut" class="rounded-lg border border-lagoon-900/10 bg-white px-3 py-2 text-sm">
            <option value="">Tous les statuts</option>
            @foreach (['actif' => 'Actifs', 'inactif' => 'Inactifs', 'programme' => 'Pas encore valables', 'expire' => 'Expirés'] as $cle => $libelle)
                <option value="{{ $cle }}" @selected($filtres['statut'] === $cle)>{{ $libelle }}</option>
            @endforeach
        </select>
        <label class="flex items-center gap-2 text-xs text-lagoon-800/60">Valable du
            <input type="date" name="du" value="{{ $filtres['du'] }}" class="rounded-lg border border-lagoon-900/10 bg-white px-2 py-1.5 text-sm text-lagoon-900">
        </label>
        <label class="flex items-center gap-2 text-xs text-lagoon-800/60">au
            <input type="date" name="au" value="{{ $filtres['au'] }}" class="rounded-lg border border-lagoon-900/10 bg-white px-2 py-1.5 text-sm text-lagoon-900">
        </label>
        <div class="flex gap-2">
            <button type="submit" class="rounded-lg bg-lagoon-950 px-4 py-2 text-sm font-medium text-sand-50">Filtrer</button>
            @if (array_filter($filtres))
                <a href="{{ route('admin.codes-promo.index') }}" class="rounded-lg border border-lagoon-900/15 bg-white px-3 py-2 text-sm text-lagoon-800">Effacer</a>
            @endif
        </div>
    </form>

    <div class="mt-6 flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-lagoon-800/60">{{ $codes->total() }} code{{ $codes->total() > 1 ? 's' : '' }}</p>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.codes-promo.generation') }}" class="rounded-lg border border-lagoon-900/15 px-4 py-2 text-sm font-medium text-lagoon-900 hover:bg-sand-50">Générer plusieurs codes</a>
            <a href="{{ route('admin.codes-promo.create') }}" class="gradient-sunset rounded-lg px-4 py-2 text-sm font-semibold text-lagoon-950">Nouveau code</a>
        </div>
    </div>

    <div class="mt-4 overflow-hidden rounded-xl border border-sand-100 bg-white shadow-card">
        @if ($codes->isEmpty())
            <p class="px-6 py-12 text-center text-sm text-lagoon-800/50">
                Aucun code pour ce filtre. <a href="{{ route('admin.codes-promo.create') }}" class="font-medium text-lagoon-800 underline">Créer un code</a>
            </p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[60rem] text-sm">
                    <thead>
                        <tr class="border-b border-sand-100 text-left text-xs uppercase tracking-wide text-lagoon-800/40">
                            <th class="px-5 py-3 font-medium">Code</th>
                            <th class="px-5 py-3 font-medium">Bénéficiaire</th>
                            <th class="px-5 py-3 font-medium">Réduction</th>
                            <th class="px-5 py-3 font-medium">Validité</th>
                            <th class="px-5 py-3 font-medium">Utilisations</th>
                            <th class="px-5 py-3 font-medium">Statut</th>
                            <th class="px-5 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sand-100">
                        @foreach ($codes as $c)
                            <tr class="align-top transition hover:bg-sand-50/60">
                                <td class="px-5 py-3.5">
                                    <a href="{{ route('admin.codes-promo.show', $c) }}" class="font-mono font-semibold tracking-wider text-lagoon-950 hover:underline">{{ $c->code }}</a>
                                    <button type="button" data-copier="{{ $c->lienReservation() }}" class="mt-1 block text-xs font-medium text-lagoon-800/60 hover:text-lagoon-900">Copier le lien</button>
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="text-lagoon-900">{{ $c->beneficiaire }}</span>
                                    <span class="block text-xs text-lagoon-800/50">{{ $c->type_beneficiaire }}</span>
                                </td>
                                <td class="px-5 py-3.5 text-lagoon-900">
                                    {{ $c->reductionLibelle() }}
                                    <span class="block text-xs text-lagoon-800/50">{{ $c->formulesLibelle() }}</span>
                                </td>
                                <td class="px-5 py-3.5 text-xs text-lagoon-800/70">{{ $c->periodeLibelle() }}</td>
                                <td class="px-5 py-3.5 text-lagoon-900">{{ $c->utilisations }}{{ $c->max_utilisations ? ' / '.$c->max_utilisations : '' }}</td>
                                <td class="px-5 py-3.5">
                                    <span class="rounded-lg px-2.5 py-1 text-xs {{ $c->statutBadge($c->utilisations) }}">{{ $c->statutLibelle($c->utilisations) }}</span>
                                </td>
                                <td class="px-5 py-3.5">
                                    <div class="flex flex-wrap justify-end gap-x-3 gap-y-1 text-xs font-medium">
                                        <a href="{{ route('admin.codes-promo.edit', $c) }}" class="text-lagoon-800 hover:underline">Modifier</a>
                                        <a href="{{ route('admin.codes-promo.create', ['dupliquer' => $c->id]) }}" class="text-lagoon-800 hover:underline">Dupliquer</a>
                                        <form method="POST" action="{{ route('admin.codes-promo.basculer', $c) }}">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="text-lagoon-800 hover:underline">{{ $c->actif ? 'Désactiver' : 'Activer' }}</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <div class="mt-6">{{ $codes->links() }}</div>

    {{-- Types de bénéficiaire : la liste proposée dans les formulaires. --}}
    <details class="mt-10 rounded-xl border border-sand-100 bg-sand-50 p-5">
        <summary class="cursor-pointer text-sm font-medium text-lagoon-900">Types de bénéficiaire</summary>
        <form method="POST" action="{{ route('admin.codes-promo.types') }}" class="mt-4 max-w-md">
            @csrf
            <label for="types" class="text-xs text-lagoon-800/60">Un type par ligne. Un type retiré reste affiché sur les codes qui le portent.</label>
            <textarea id="types" name="types" rows="6" class="mt-2 w-full rounded-lg border border-lagoon-900/10 bg-white px-4 py-2.5 text-sm">{{ implode("\n", $typesEnregistres) }}</textarea>
            <button type="submit" class="mt-3 rounded-lg bg-lagoon-950 px-4 py-2 text-sm font-medium text-sand-50">Enregistrer les types</button>
        </form>
    </details>

    @include('admin.codes-promo._copier')

@endsection
