@php
    // Les trois pages commerciales forment un seul parcours : on les présente
    // comme des onglets, pas comme des pages sans lien entre elles.
    //
    // Une page retirée du site en Réglages disparaît aussi d'ici : sans ce
    // filtre, l'onglet mènerait à une page qui renvoie un 404.
    $onglets = collect([
        // Les formules PASS ont demenage sur Nos Croisieres : le sous-titre
        // decrivait une page qui ne les porte plus.
        'nos-offres' => ['libelle' => 'Nos Offres', 'detail' => null],
        'nos-croisieres' => ['libelle' => 'Nos Croisières', 'detail' => 'Les dates à venir'],
        'privatisation' => ['libelle' => 'Privatisation', 'detail' => 'Votre événement'],
    ])->filter(fn ($_, $route) => \App\Models\Reglage::pageVisible($route));
@endphp

@if ($onglets->count() > 1)
    {{-- `top` dégage la barre flottante de l'en-tête, qui reste au-dessus. --}}
    <div class="sticky top-[5.5rem] z-30 border-y border-lagoon-900/10 bg-sand-50/95 backdrop-blur-md lg:top-24">
        <nav class="mx-auto flex max-w-7xl gap-1 overflow-x-auto px-6 scrollbar-discret lg:px-8" aria-label="Nos offres">
            @foreach ($onglets as $route => $onglet)
                @php $actif = request()->routeIs($route); @endphp
                <a
                    href="{{ route($route) }}"
                    @if ($actif) aria-current="page" @endif
                    class="group shrink-0 border-b-2 px-4 py-3.5 transition-colors {{ $actif ? 'border-sunset-coral' : 'border-transparent hover:border-lagoon-900/20' }}"
                >
                    <span class="block text-sm font-semibold {{ $actif ? 'text-lagoon-950' : 'text-lagoon-800/60 group-hover:text-lagoon-900' }}">{{ $onglet['libelle'] }}</span>
                    @if ($onglet['detail'])
                        <span class="hidden text-xs {{ $actif ? 'text-lagoon-800' : 'text-lagoon-800/40' }} sm:block">{{ $onglet['detail'] }}</span>
                    @endif
                </a>
            @endforeach
        </nav>
    </div>
@endif
