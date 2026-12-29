@extends('layouts.admin')

@section('title', 'Contact')
@section('heading', $prospect->nomComplet())

@section('content')

    <a href="{{ route('admin.prospects.index') }}" class="text-sm text-lagoon-800/50 transition hover:text-lagoon-900">&larr; Tous les contacts</a>

    <div class="mt-6 grid gap-6 lg:grid-cols-[1.4fr_1fr]">

        <div class="rounded-xl border border-sand-100 bg-white p-7 shadow-card">
            <p class="text-xs font-semibold uppercase tracking-wider text-lagoon-800">Coordonnées</p>

            <dl class="mt-5 space-y-3 text-sm">
                @foreach (array_filter([
                    'Prénom' => $prospect->prenom,
                    'Nom' => $prospect->nom,
                    'Email' => $prospect->email,
                    'Téléphone' => $prospect->telephone,
                    'Organisation' => $prospect->organisation,
                    'Fonction' => $prospect->fonction,
                    'Intérêt' => $prospect->interet,
                ]) as $etiquette => $valeur)
                    <div class="flex justify-between gap-6 border-b border-sand-100 pb-3 last:border-b-0">
                        <dt class="text-lagoon-800/50">{{ $etiquette }}</dt>
                        <dd class="text-right font-medium text-lagoon-900">
                            @if ($etiquette === 'Email')
                                <a href="mailto:{{ $valeur }}" class="text-lagoon-800 hover:underline">{{ $valeur }}</a>
                            @elseif ($etiquette === 'Téléphone')
                                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $valeur) }}" class="text-lagoon-800 hover:underline">{{ $valeur }}</a>
                            @else
                                {{ $valeur }}
                            @endif
                        </dd>
                    </div>
                @endforeach
            </dl>

            @if ($prospect->croisiere || $prospect->pass || $prospect->nombre_enfants)
                <div class="mt-6 rounded-lg border border-sand-100 p-5">
                    <p class="text-xs font-semibold uppercase tracking-wider text-lagoon-800/45">Sa sortie</p>
                    <dl class="mt-3 space-y-2 text-sm">
                        <div class="flex justify-between gap-6">
                            <dt class="text-lagoon-800/50">Sortie</dt>
                            <dd class="text-right font-medium text-lagoon-900">
                                @if ($prospect->croisiere)
                                    <a href="{{ route('admin.evenements.show', $prospect->croisiere) }}" class="hover:underline">{{ $prospect->croisiere->libelleSortie() }}</a>
                                @else
                                    Non précisée
                                @endif
                            </dd>
                        </div>
                        <div class="flex justify-between gap-6">
                            <dt class="text-lagoon-800/50">Pass</dt>
                            <dd class="font-medium text-lagoon-900">{{ $prospect->passLibelle() ?? 'Non précisé' }}</dd>
                        </div>
                        <div class="flex justify-between gap-6">
                            <dt class="text-lagoon-800/50">Enfants</dt>
                            <dd class="text-right font-medium text-lagoon-900">
                                @forelse ($prospect->nomsEnfants() as $enfant)
                                    <span class="block">{{ $enfant }}</span>
                                @empty
                                    Aucun
                                @endforelse
                            </dd>
                        </div>
                    </dl>
                </div>
            @endif

            @if ($prospect->message)
                <div class="mt-6 rounded-lg bg-sand-50 p-5">
                    <p class="text-xs font-semibold uppercase tracking-wider text-lagoon-800/45">Ses attentes</p>
                    <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-lagoon-900">{{ $prospect->message }}</p>
                </div>
            @endif

            <div class="mt-7 flex flex-wrap gap-3">
                <a href="mailto:{{ $prospect->email }}"
                    class="gradient-sunset rounded-lg px-5 py-2.5 text-sm font-semibold text-lagoon-950">Répondre par email</a>

                @if ($prospect->telephone)
                    <a href="https://wa.me/{{ \App\Support\Telephone::international($prospect->telephone) }}" target="_blank" rel="noopener"
                        class="rounded-lg bg-lagoongreen-600 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-lagoongreen-700">WhatsApp</a>
                @endif
            </div>
        </div>

        <div class="rounded-xl border border-sand-100 bg-white p-7 shadow-card">
            <p class="text-xs font-semibold uppercase tracking-wider text-lagoon-800">Origine</p>

            <dl class="mt-5 space-y-3 text-sm">
                <div class="flex justify-between gap-6">
                    <dt class="text-lagoon-800/50">Reçu le</dt>
                    <dd class="font-medium text-lagoon-900">{{ $prospect->created_at?->translatedFormat('d F Y à H\hi') }}</dd>
                </div>
                <div class="flex justify-between gap-6">
                    <dt class="text-lagoon-800/50">Support</dt>
                    <dd class="font-medium text-lagoon-900">{{ $prospect->campagne ?: 'Lien ou QR général' }}</dd>
                </div>
            </dl>

            <form method="POST" action="{{ route('admin.prospects.destroy', $prospect) }}" class="mt-8 border-t border-sand-100 pt-6"
                onsubmit="return confirm('Supprimer définitivement ce contact ?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-sm font-medium text-red-600 hover:underline">Supprimer ce contact</button>
            </form>
        </div>
    </div>

@endsection
