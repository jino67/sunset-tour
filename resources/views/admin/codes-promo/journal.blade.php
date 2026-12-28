@extends('layouts.admin')

@section('title', 'Journal des codes promo')
@section('heading', 'Journal des codes promo')

@section('content')

    @include('admin.codes-promo._onglets')

    <p class="mt-6 max-w-3xl text-sm text-lagoon-800/60">Qui a créé, modifié, activé, désactivé ou supprimé quel code, et quand.</p>

    <div class="mt-6 overflow-hidden rounded-xl border border-sand-100 bg-white shadow-card">
        @if ($lignes->isEmpty())
            <p class="px-6 py-12 text-center text-sm text-lagoon-800/50">Aucune action pour le moment.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[44rem] text-sm">
                    <thead>
                        <tr class="border-b border-sand-100 text-left text-xs uppercase tracking-wide text-lagoon-800/40">
                            <th class="px-5 py-3 font-medium">Date</th>
                            <th class="px-5 py-3 font-medium">Code</th>
                            <th class="px-5 py-3 font-medium">Action</th>
                            <th class="px-5 py-3 font-medium">Par</th>
                            <th class="px-5 py-3 font-medium">Détail</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sand-100">
                        @foreach ($lignes as $j)
                            <tr class="align-top">
                                <td class="whitespace-nowrap px-5 py-3 text-lagoon-800/70">{{ $j->created_at?->format('d/m/Y H:i') }}</td>
                                <td class="px-5 py-3 font-mono font-semibold">
                                    @if ($j->codePromo)
                                        <a href="{{ route('admin.codes-promo.show', $j->codePromo) }}" class="text-lagoon-950 hover:underline">{{ $j->code }}</a>
                                    @else
                                        <span class="text-lagoon-800/60">{{ $j->code }}</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3 text-lagoon-900">{{ $j->actionLibelle() }}</td>
                                <td class="px-5 py-3 text-lagoon-800/70">{{ $j->auteur ?? 'système' }}</td>
                                <td class="px-5 py-3 text-xs text-lagoon-800/70">{{ $j->details }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <div class="mt-6">{{ $lignes->links() }}</div>

@endsection
