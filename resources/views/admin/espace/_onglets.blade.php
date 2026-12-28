<div class="flex flex-wrap gap-2">
    @foreach ([
        'admin.espace.saisies.*' => ['admin.espace.saisies.index', 'Saisies'],
        'admin.espace.commerciaux.*' => ['admin.espace.commerciaux.index', 'Commerciaux'],
        'admin.espace.formulaires.*' => ['admin.espace.formulaires.index', 'Formulaires'],
    ] as $motif => [$route, $libelle])
        <a href="{{ route($route) }}"
           class="rounded-lg border px-4 py-2 text-sm font-medium transition {{ request()->routeIs($motif) ? 'border-transparent bg-lagoon-950 text-sand-50' : 'border-sand-100 bg-white text-lagoon-800/70 hover:border-lagoon-900/20' }}">{{ $libelle }}</a>
    @endforeach
    <a href="{{ route('espace.connexion') }}" target="_blank" class="ml-auto self-center text-sm font-medium text-lagoon-800/70 hover:text-lagoon-900">Ouvrir l'espace commercial ↗</a>
</div>
