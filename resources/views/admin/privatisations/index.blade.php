@extends('layouts.admin')

@section('title', 'Privatisations')
@section('heading', 'Demandes de privatisation')

@section('content')

    @if (session('status'))
        <div class="mb-6 rounded-xl border border-lagoongreen-600/20 bg-lagoongreen-600/5 px-4 py-3 text-sm text-lagoongreen-700">{{ session('status') }}</div>
    @endif

    <p class="text-sm text-lagoon-800/60">
        Les demandes de proforma envoyéees depuis la page Privatisation. La proforma se rédige
        hors du site : rappelez le demandeur, puis faites avancer le statut pour qu'aucune
        demande ne reste sans réponse.
    </p>

    <div class="mt-6 flex flex-wrap gap-2">
        <a
            href="{{ route('admin.privatisations.index') }}"
            class="rounded-lg border px-4 py-2 text-sm font-medium transition {{ ! $statut ? 'border-transparent bg-lagoon-950 text-sand-50' : 'border-lagoon-900/15 text-lagoon-800/70 hover:border-lagoon-900/30' }}"
        >
            Toutes <span class="ml-1 text-xs {{ ! $statut ? 'text-sand-50/60' : 'text-lagoon-800/40' }}">{{ $total }}</span>
        </a>
        @foreach (\App\Models\DemandePrivatisation::STATUTS as $cle => $libelle)
            <a
                href="{{ route('admin.privatisations.index', ['statut' => $cle]) }}"
                class="rounded-lg border px-4 py-2 text-sm font-medium transition {{ $statut === $cle ? 'border-transparent bg-lagoon-950 text-sand-50' : 'border-lagoon-900/15 text-lagoon-800/70 hover:border-lagoon-900/30' }}"
            >
                {{ $libelle }}
                <span class="ml-1 text-xs {{ $statut === $cle ? 'text-sand-50/60' : 'text-lagoon-800/40' }}">{{ $compteurs[$cle] ?? 0 }}</span>
            </a>
        @endforeach
    </div>

    <div class="mt-6 overflow-x-auto rounded-xl bg-white shadow-sm ring-1 ring-lagoon-900/5">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-lagoon-900/5 text-xs uppercase tracking-wide text-lagoon-800/50">
                <tr>
                    <th class="px-5 py-4">Référence</th>
                    <th class="px-5 py-4">Demandeur</th>
                    <th class="px-5 py-4">Événement</th>
                    <th class="px-5 py-4">Personnes</th>
                    <th class="px-5 py-4">Date souhaitée</th>
                    <th class="px-5 py-4">Statut</th>
                    <th class="px-5 py-4"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-sand-100">
                @forelse ($demandes as $demande)
                    <tr class="transition hover:bg-sand-50">
                        <td class="px-5 py-4 font-mono text-xs font-semibold text-lagoon-950">
                            {{ $demande->reference }}
                            @unless ($demande->lu)
                                {{-- Pastille : personne n'a encore ouvert cette demande. --}}
                                <span class="ml-1 inline-block h-2 w-2 rounded-full bg-sunset-coral" title="Non lue"></span>
                            @endunless
                        </td>
                        <td class="px-5 py-4">
                            <p class="font-medium text-lagoon-900">{{ $demande->nomComplet() }}</p>
                            <p class="text-xs text-lagoon-800/50">
                                {{ $demande->telephone }}
                                @if ($demande->organisation) · {{ $demande->organisation }} @endif
                            </p>
                        </td>
                        <td class="max-w-[14rem] truncate px-5 py-4 text-lagoon-800/70">
                            {{ $demande->type_evenement }}
                            <span class="block text-xs text-lagoon-800/45">{{ $demande->statutDemandeurLibelle() }}</span>
                        </td>
                        <td class="px-5 py-4 text-lagoon-800/70">{{ $demande->nombre_personnes ?? '·' }}</td>
                        <td class="px-5 py-4 text-xs text-lagoon-800/60">
                            {{ $demande->date_souhaitee ? $demande->date_souhaitee->translatedFormat('d/m/Y') : '·' }}
                        </td>
                        <td class="px-5 py-4">
                            <span class="rounded-lg px-3 py-1 text-xs font-medium {{ $demande->statutBadge() }}">{{ $demande->statutLibelle() }}</span>
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex items-center justify-end gap-3">
                                <x-bouton-whatsapp :lien="$demande->lienWhatsApp()" variante="compact" libelle="WhatsApp le demandeur" />
                                <a href="{{ route('admin.privatisations.show', $demande) }}" class="text-sm font-medium text-lagoon-800 hover:underline">Ouvrir →</a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-5 py-10 text-center text-lagoon-800/50">
                            Aucune demande {{ $statut ? 'dans ce statut' : 'pour le moment' }}.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $demandes->links() }}
    </div>

@endsection
