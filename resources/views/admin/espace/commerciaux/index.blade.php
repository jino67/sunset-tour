@extends('layouts.admin')

@section('title', 'Commerciaux')
@section('heading', 'Espace commercial')

@section('content')

    @include('admin.espace._onglets')

    <div class="mt-6 flex flex-wrap items-center justify-between gap-3">
        <p class="max-w-2xl text-sm text-lagoon-800/60">
            Chaque commercial se connecte sur {{ preg_replace('#^https?://#', '', route('espace.connexion')) }} avec son identifiant et son code.
            Un compte désactivé ne peut plus se connecter, et ses saisies restent conservées.
        </p>
        <a href="{{ route('admin.espace.commerciaux.create') }}" class="gradient-sunset rounded-lg px-4 py-2 text-sm font-semibold text-lagoon-950">Nouveau commercial</a>
    </div>

    <div class="mt-6 overflow-hidden rounded-xl border border-sand-100 bg-white shadow-card">
        @if ($commerciaux->isEmpty())
            <p class="px-6 py-12 text-center text-sm text-lagoon-800/50">Aucun compte pour le moment.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[46rem] text-sm">
                    <thead>
                        <tr class="border-b border-sand-100 text-left text-xs uppercase tracking-wide text-lagoon-800/40">
                            <th class="px-5 py-3 font-medium">Commercial</th>
                            <th class="px-5 py-3 font-medium">Identifiant</th>
                            <th class="px-5 py-3 font-medium">Code promo</th>
                            <th class="px-5 py-3 font-medium">Saisies</th>
                            <th class="px-5 py-3 font-medium">Dernière connexion</th>
                            <th class="px-5 py-3 font-medium">Statut</th>
                            <th class="px-5 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sand-100">
                        @foreach ($commerciaux as $c)
                            <tr class="{{ $c->actif ? '' : 'text-lagoon-800/45' }}">
                                <td class="px-5 py-3.5">
                                    <a href="{{ route('admin.espace.commerciaux.edit', $c) }}" class="font-medium hover:underline">{{ $c->nom }}</a>
                                    <span class="block text-xs opacity-70">{{ $c->telephone }}</span>
                                </td>
                                <td class="px-5 py-3.5 font-mono text-xs">{{ $c->identifiant }}</td>
                                <td class="px-5 py-3.5 font-mono text-xs">
                                    @if ($c->codePromo)<a href="{{ route('admin.codes-promo.show', $c->codePromo) }}" class="hover:underline">{{ $c->codePromo->code }}</a>@else · @endif
                                </td>
                                <td class="px-5 py-3.5"><a href="{{ route('admin.espace.saisies.index', ['commercial_id' => $c->id]) }}" class="hover:underline">{{ $c->envoyees }}</a></td>
                                <td class="px-5 py-3.5 text-xs">{{ $c->derniere_connexion_le?->format('d/m/Y H:i') ?? 'jamais' }}</td>
                                <td class="px-5 py-3.5"><span class="rounded-lg px-2.5 py-1 text-xs {{ $c->actif ? 'bg-lagoongreen-600/10 text-lagoongreen-700' : 'bg-lagoon-900/5 text-lagoon-800/60' }}">{{ $c->actif ? 'Actif' : 'Désactivé' }}</span></td>
                                <td class="px-5 py-3.5 text-right">
                                    <form method="POST" action="{{ route('admin.espace.commerciaux.basculer', $c) }}">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="text-xs font-medium text-lagoon-800 hover:underline">{{ $c->actif ? 'Désactiver' : 'Réactiver' }}</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

@endsection
