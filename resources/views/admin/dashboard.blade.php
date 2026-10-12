@extends('layouts.admin')

@section('title', 'Tableau de bord')
@section('heading', 'Tableau de bord')

@section('content')

    @php
        $cards = [
            ['label' => 'Réservations en attente', 'value' => $stats['reservations_en_attente'], 'icon' => 'buoy', 'chip' => 'bg-sunset-coral/15 text-lagoon-800', 'glow' => 'bg-sunset-coral/15', 'href' => route('admin.reservations.index', ['statut' => 'en_attente'])],
            ['label' => 'Croisières à venir', 'value' => $stats['croisieres_a_venir'], 'icon' => 'wheel', 'chip' => 'bg-sunset-amber/15 text-lagoon-800', 'glow' => 'bg-sunset-amber/15', 'href' => route('admin.croisieres.index')],
            ['label' => 'Places réservées ce mois', 'value' => $stats['places_reservees_mois'], 'icon' => 'anchor', 'chip' => 'bg-lagoongreen-600/15 text-lagoongreen-700', 'glow' => 'bg-lagoongreen-600/15', 'href' => route('admin.croisieres.index')],
            ['label' => 'Offres actives', 'value' => $stats['offres_actives'], 'icon' => 'sail', 'chip' => 'bg-sunset-rose/20 text-lagoon-800', 'glow' => 'bg-sunset-rose/25', 'href' => route('admin.offres.index')],
            ['label' => 'Messages chatbot', 'value' => $stats['messages_chatbot'], 'icon' => 'compass', 'chip' => 'bg-lagoon-900/10 text-lagoon-900', 'glow' => 'bg-lagoon-900/10', 'href' => route('admin.dashboard')],
            ['label' => 'Messages non lus', 'value' => $stats['messages_non_lus'], 'icon' => 'mail', 'chip' => 'bg-sunset-amber/15 text-lagoon-800', 'glow' => 'bg-sunset-amber/15', 'href' => route('admin.messages.index')],
        ];
    @endphp

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($cards as $c)
            <a href="{{ $c['href'] }}" class="group relative overflow-hidden rounded-xl border border-sand-100 bg-white p-6 shadow-card transition-transform duration-300 hover:-translate-y-1">
                <div class="pointer-events-none absolute -right-6 -top-6 h-24 w-24 rounded-full {{ $c['glow'] }} blur-2xl"></div>
                <span class="relative grid h-11 w-11 place-items-center rounded-xl {{ $c['chip'] }}">
                    <x-nav-icon :name="$c['icon']" class="h-5 w-5" />
                </span>
                <p class="relative mt-5 font-serif text-4xl text-lagoon-950">{{ $c['value'] }}</p>
                <p class="relative mt-1 text-sm text-lagoon-800/60">{{ $c['label'] }}</p>
            </a>
        @endforeach
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">

        <div class="rounded-xl border border-sand-100 bg-white p-6 shadow-card">
            <div class="flex items-center justify-between">
                <h2 class="font-serif text-lg text-lagoon-950">Réservations récentes</h2>
                <a href="{{ route('admin.reservations.index') }}" class="text-sm font-medium text-lagoon-800 transition hover:underline">Voir tout →</a>
            </div>

            @if ($reservationsRecentes->isEmpty())
                <p class="mt-4 text-sm text-lagoon-800/60">Aucune réservation reçue pour l'instant.</p>
            @else
                <ul class="mt-4 divide-y divide-lagoon-900/5">
                    @foreach ($reservationsRecentes as $r)
                        <li class="-mx-2 flex items-center gap-3 rounded-lg px-2 transition hover:bg-sand-50">
                            <a href="{{ route('admin.reservations.show', $r) }}" class="flex min-w-0 flex-1 items-center justify-between gap-3 py-3 text-sm">
                                <div class="min-w-0">
                                    <p class="truncate font-medium text-lagoon-900">{{ $r->nomComplet() }} · <span class="font-mono text-xs text-lagoon-800/50">{{ $r->reference }}</span></p>
                                    <p class="truncate text-xs text-lagoon-800/50">{{ $r->croisiere_libelle ?? $r->nombre_personnes.' pers.' }}</p>
                                </div>
                                <span class="shrink-0 rounded-lg px-3 py-1 text-xs font-medium {{ $r->statutBadge() }}">{{ $r->statutLibelle() }}</span>
                            </a>
                            <x-bouton-whatsapp :lien="$r->lienWhatsApp()" variante="compact" />
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        <div class="rounded-xl border border-sand-100 bg-white p-6 shadow-card">
            <div class="flex items-center justify-between">
                <h2 class="font-serif text-lg text-lagoon-950">Prochaines croisières</h2>
                <a href="{{ route('admin.croisieres.index') }}" class="text-sm font-medium text-lagoon-800 transition hover:underline">Voir tout →</a>
            </div>

            @if ($prochainesCroisieres->isEmpty())
                <p class="mt-4 text-sm text-lagoon-800/60">Aucune croisière à venir programmée.</p>
            @else
                <ul class="mt-4 divide-y divide-lagoon-900/5">
                    @foreach ($prochainesCroisieres as $croisiere)
                        <li class="flex items-center justify-between py-3 text-sm">
                            <div>
                                <p class="font-medium text-lagoon-900">{{ $croisiere->titre }}</p>
                                <p class="text-lagoon-800/60">{{ $croisiere->date_heure->translatedFormat('d F Y, H\hi') }}</p>
                            </div>
                            <span class="rounded-lg bg-sand-100 px-3 py-1 text-xs font-medium text-lagoon-800/70">{{ $croisiere->placesRestantes() }} / {{ $croisiere->capacite_totale }} places</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>

@endsection
