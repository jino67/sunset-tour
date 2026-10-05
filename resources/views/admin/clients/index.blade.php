@extends('layouts.admin')

@section('title', 'Clients')
@section('heading', 'Répertoire clients')

@section('content')

    <p class="text-sm text-lagoon-800/60">
        Toutes les personnes ayant réservé une croisière, regroupées par email ou par numéro de téléphone.
        Les montants ne comptent que les réservations confirmées.
    </p>

    <div class="mt-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ([
            ['Clients', number_format($totaux['clients'], 0, ',', ' ')],
            ['Réservations', number_format($totaux['reservations'], 0, ',', ' ')],
            ['Personnes embarquées', number_format($totaux['personnes'], 0, ',', ' ')],
            ['Chiffre confirmé', number_format($totaux['chiffre'], 0, ',', ' ').' F'],
        ] as [$etiquette, $valeur])
            <div class="rounded-xl bg-sand-50 px-5 py-4 ring-1 ring-lagoon-900/5">
                <p class="text-xs font-medium uppercase tracking-wider text-lagoon-800/45">{{ $etiquette }}</p>
                <p class="mt-1.5 font-serif text-2xl text-lagoon-950">{{ $valeur }}</p>
            </div>
        @endforeach
    </div>

    <div class="mt-8 flex flex-wrap items-center justify-between gap-4">
        <form method="GET" action="{{ route('admin.clients.index') }}" class="flex w-full max-w-md items-center gap-2">
            <label for="recherche" class="sr-only">Rechercher un client</label>
            <input
                type="search"
                id="recherche"
                name="recherche"
                value="{{ $recherche }}"
                placeholder="Nom, téléphone, email, référence…"
                class="w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm"
            >
            <button type="submit" class="shrink-0 rounded-lg bg-lagoon-950 px-5 py-2.5 text-sm font-medium text-sand-50">Chercher</button>
            @if ($recherche !== '')
                <a href="{{ route('admin.clients.index') }}" class="shrink-0 text-sm text-lagoon-800/50 hover:underline">Effacer</a>
            @endif
        </form>

        <div class="flex items-center gap-2">
            <a
                href="{{ route('admin.clients.csv', request()->only('recherche')) }}"
                class="rounded-full border border-lagoon-900/15 px-5 py-2.5 text-sm font-medium text-lagoon-800 transition-colors hover:bg-lagoon-900/5"
            >Export CSV</a>
            <a
                href="{{ route('admin.clients.pdf', request()->only('recherche')) }}"
                class="rounded-full border border-lagoon-900/15 px-5 py-2.5 text-sm font-medium text-lagoon-800 transition-colors hover:bg-lagoon-900/5"
            >Export PDF</a>
        </div>
    </div>

    @if ($clients->isEmpty())
        <p class="mt-8 rounded-2xl bg-sand-50 px-6 py-12 text-center text-sm text-lagoon-800/55">
            {{ $recherche !== '' ? 'Aucun client ne correspond à cette recherche.' : 'Aucune réservation enregistrée pour le moment.' }}
        </p>
    @else
        <div class="mt-6 overflow-x-auto rounded-2xl ring-1 ring-lagoon-900/5">
            <table class="w-full min-w-[56rem] border-collapse bg-white text-sm">
                <thead>
                    <tr class="border-b border-sand-100 bg-sand-50 text-left">
                        <th class="px-5 py-3 text-xs font-semibold uppercase tracking-wider text-lagoon-800/45">Client</th>
                        <th class="px-5 py-3 text-xs font-semibold uppercase tracking-wider text-lagoon-800/45">Contact</th>
                        <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wider text-lagoon-800/45">Résas</th>
                        <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wider text-lagoon-800/45">Pers.</th>
                        <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wider text-lagoon-800/45">Montant</th>
                        <th class="px-5 py-3 text-xs font-semibold uppercase tracking-wider text-lagoon-800/45">Dernière croisière</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($clients as $client)
                        <tr class="border-b border-sand-100 transition last:border-b-0 hover:bg-sand-50/60">
                            <td class="px-5 py-3.5">
                                <p class="font-medium text-lagoon-900">{{ $client['nom'] }}</p>
                                <p class="mt-0.5 text-xs text-lagoon-800/45">
                                    Depuis le {{ $client['premiere']?->format('d/m/Y') }}
                                    @if ($client['embarquements'] > 0)
                                        · {{ $client['embarquements'] }} embarquement{{ $client['embarquements'] > 1 ? 's' : '' }}
                                    @endif
                                </p>
                            </td>
                            <td class="px-5 py-3.5">
                                @if ($client['telephone'])
                                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $client['telephone']) }}" class="block text-lagoon-900 hover:text-sunset-coral">{{ $client['telephone'] }}</a>
                                @endif
                                @if ($client['email'])
                                    <a href="mailto:{{ $client['email'] }}" class="mt-0.5 block truncate text-xs text-lagoon-800/50 hover:text-sunset-coral">{{ $client['email'] }}</a>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <span class="font-medium text-lagoon-900">{{ $client['reservations'] }}</span>
                                @if ($client['annulees'] > 0)
                                    <span class="block text-xs text-red-500/70">{{ $client['annulees'] }} annulée{{ $client['annulees'] > 1 ? 's' : '' }}</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-right text-lagoon-900">{{ $client['personnes'] }}</td>
                            <td class="px-5 py-3.5 text-right">
                                @if ($client['montant'] > 0)
                                    <span class="font-medium text-lagoon-900">{{ number_format($client['montant'], 0, ',', ' ') }} F</span>
                                @else
                                    <span class="text-lagoon-800/35">·</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5">
                                <p class="max-w-xs truncate text-lagoon-900">{{ $client['derniere_croisiere'] ?: 'Non précisée' }}</p>
                                <p class="mt-0.5 text-xs text-lagoon-800/45">{{ $client['derniere']?->format('d/m/Y') }} · {{ $client['reference_recente'] }}</p>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $clients->links() }}
        </div>
    @endif

@endsection
