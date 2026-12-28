{{-- Onglets de la rubrique Codes promo. --}}
<div class="flex flex-wrap gap-2">
    @foreach ([
        'admin.codes-promo.index' => 'Codes',
        'admin.codes-promo.statistiques' => 'Statistiques',
        'admin.codes-promo.generation' => 'Générer plusieurs codes',
        'admin.codes-promo.journal' => 'Journal',
    ] as $route => $libelle)
        <a href="{{ route($route) }}"
           class="rounded-lg border px-4 py-2 text-sm font-medium transition {{ request()->routeIs($route) ? 'border-transparent bg-lagoon-950 text-sand-50' : 'border-sand-100 bg-white text-lagoon-800/70 hover:border-lagoon-900/20' }}">{{ $libelle }}</a>
    @endforeach
</div>
