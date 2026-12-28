@extends('layouts.admin')

@section('title', 'Espace commercial')
@section('heading', 'Espace commercial')

@section('content')

    @include('admin.espace._onglets')

    <form method="GET" class="mt-6 grid gap-3 rounded-xl border border-sand-100 bg-sand-50 p-4 sm:grid-cols-2 lg:grid-cols-[1fr_1fr_1fr_auto_auto_auto]">
        <select name="commercial_id" class="rounded-lg border border-lagoon-900/10 bg-white px-3 py-2 text-sm">
            <option value="">Tous les commerciaux</option>
            @foreach ($commerciaux as $c)
                <option value="{{ $c->id }}" @selected($f['commercial_id'] === $c->id)>{{ $c->nom }}{{ $c->actif ? '' : ' (désactivé)' }}</option>
            @endforeach
        </select>
        <select name="formulaire" class="rounded-lg border border-lagoon-900/10 bg-white px-3 py-2 text-sm">
            <option value="">Tous les documents</option>
            @foreach ($formulaires as $fo)
                <option value="{{ $fo->cle }}" @selected($f['formulaire']?->is($fo))>{{ $fo->titre }}</option>
            @endforeach
        </select>
        <select name="statut" class="rounded-lg border border-lagoon-900/10 bg-white px-3 py-2 text-sm">
            <option value="">Envoyées et brouillons</option>
            @foreach (\App\Models\Saisie::STATUTS as $cle => $libelle)
                <option value="{{ $cle }}" @selected($f['statut'] === $cle)>{{ $libelle }}s</option>
            @endforeach
        </select>
        <label class="flex items-center gap-2 text-xs text-lagoon-800/60">Du
            <input type="date" name="du" value="{{ $f['du'] }}" class="rounded-lg border border-lagoon-900/10 bg-white px-2 py-1.5 text-sm text-lagoon-900">
        </label>
        <label class="flex items-center gap-2 text-xs text-lagoon-800/60">au
            <input type="date" name="au" value="{{ $f['au'] }}" class="rounded-lg border border-lagoon-900/10 bg-white px-2 py-1.5 text-sm text-lagoon-900">
        </label>
        <button type="submit" class="rounded-lg bg-lagoon-950 px-4 py-2 text-sm font-medium text-sand-50">Filtrer</button>
    </form>

    <div class="mt-4 flex flex-wrap items-center gap-2">
        <span class="text-sm text-lagoon-800/60">{{ $saisies->total() }} saisie{{ $saisies->total() > 1 ? 's' : '' }}.</span>
        <span class="ml-auto text-xs text-lagoon-800/50">Export Excel, avec les filtres :</span>
        @foreach ($f['formulaire'] ? collect([$f['formulaire']]) : $formulaires as $fo)
            <a href="{{ route('admin.espace.saisies.xlsx', array_merge(['formulaire' => $fo->cle], request()->except('formulaire', 'page'))) }}"
               class="rounded-lg border border-lagoon-900/15 bg-white px-3 py-1.5 text-sm font-medium text-lagoon-900">{{ $fo->titre }} (.xlsx)</a>
        @endforeach
    </div>

    <div class="mt-4 overflow-hidden rounded-xl border border-sand-100 bg-white shadow-card">
        @if ($saisies->isEmpty())
            <p class="px-6 py-12 text-center text-sm text-lagoon-800/50">Aucune saisie pour ce filtre.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[48rem] text-sm">
                    <thead>
                        <tr class="border-b border-sand-100 text-left text-xs uppercase tracking-wide text-lagoon-800/40">
                            <th class="px-5 py-3 font-medium">Date</th>
                            <th class="px-5 py-3 font-medium">Commercial</th>
                            <th class="px-5 py-3 font-medium">Document</th>
                            <th class="px-5 py-3 font-medium">Aperçu</th>
                            <th class="px-5 py-3 font-medium">Statut</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sand-100">
                        @foreach ($saisies as $s)
                            <tr class="transition hover:bg-sand-50/60">
                                <td class="whitespace-nowrap px-5 py-3 text-lagoon-800/70">{{ $s->created_at->format('d/m/Y H:i') }}</td>
                                <td class="px-5 py-3 text-lagoon-900">{{ $s->commercial?->nom }}</td>
                                <td class="px-5 py-3"><a href="{{ route('admin.espace.saisies.show', $s) }}" class="font-medium text-lagoon-900 hover:underline">{{ $s->formulaire->titre }}</a></td>
                                <td class="max-w-md truncate px-5 py-3 text-xs text-lagoon-800/70">{{ $s->apercu($s->formulaire->champs, 4) }}</td>
                                <td class="px-5 py-3"><span class="rounded-lg px-2.5 py-1 text-xs {{ $s->estBrouillon() ? 'bg-sunset-amber/20 text-lagoon-900' : 'bg-lagoongreen-600/10 text-lagoongreen-700' }}">{{ \App\Models\Saisie::STATUTS[$s->statut] }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <div class="mt-6">{{ $saisies->links() }}</div>

@endsection
