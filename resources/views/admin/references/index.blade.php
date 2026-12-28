@extends('layouts.admin')

@section('title', 'Ils nous font confiance')
@section('heading', 'Ils nous font confiance')

@section('content')

    <div class="flex flex-wrap items-start justify-between gap-4">
        <p class="max-w-xl text-sm text-lagoon-800/60">
            Les clients et partenaires affichés sur la page d'accueil. Déposez leur logo, ou laissez
            le champ vide : leurs initiales s'afficheront à la place, dans la charte du site.
        </p>
        <a href="{{ route('admin.references.create') }}" class="gradient-sunset shrink-0 rounded-lg px-5 py-2.5 text-sm font-medium text-lagoon-950">
            + Ajouter une référence
        </a>
    </div>

    @if ($references->isEmpty())
        <div class="mt-6 rounded-xl border border-sand-100 bg-white py-16 text-center">
            <p class="text-sm text-lagoon-800/55">Aucune référence pour le moment.</p>
            <p class="mx-auto mt-1 max-w-sm text-xs text-lagoon-800/45">
                Tant que la liste est vide, la section n'apparaît pas sur le site.
            </p>
        </div>
    @else
        <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($references as $reference)
                <div class="flex flex-col rounded-xl border border-sand-100 bg-white p-5 shadow-card {{ $reference->actif ? '' : 'opacity-60' }}">
                    <div class="flex items-center gap-4">
                        @if ($reference->logo)
                            <img src="{{ asset('media/images/'.$reference->logo) }}" alt="{{ $reference->nom }}"
                                class="h-14 w-14 shrink-0 rounded-lg bg-sand-100 object-contain p-1.5">
                        @else
                            <span class="grid h-14 w-14 shrink-0 place-items-center rounded-lg bg-lagoon-950 font-serif text-lg text-sunset-amber">
                                {{ $reference->initiales() }}
                            </span>
                        @endif
                        <div class="min-w-0">
                            <p class="truncate font-medium text-lagoon-900">{{ $reference->nom }}</p>
                            @if ($reference->mention)
                                <p class="truncate text-xs text-lagoon-800/55">{{ $reference->mention }}</p>
                            @endif
                            @unless ($reference->actif)
                                <span class="mt-1 inline-block rounded-lg bg-lagoon-900/10 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-lagoon-800/60">Masquée</span>
                            @endunless
                        </div>
                    </div>

                    <div class="mt-5 flex items-center justify-between border-t border-sand-100 pt-4 text-sm">
                        <span class="text-xs text-lagoon-800/40">Ordre {{ $reference->ordre }}</span>
                        <div class="flex items-center gap-4">
                            <a href="{{ route('admin.references.edit', $reference) }}" class="font-medium text-lagoon-800 hover:underline">Modifier</a>
                            <form method="POST" action="{{ route('admin.references.destroy', $reference) }}"
                                onsubmit="return confirm('Supprimer {{ $reference->nom }} ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="font-medium text-red-600 hover:underline">Supprimer</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

@endsection
