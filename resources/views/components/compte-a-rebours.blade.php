@props([
    'date' => null,                 // Carbon|string : instant du départ
    'tone' => 'light',              // 'light' sur fond sombre, 'dark' sur fond clair
    'taille' => 'normal',           // 'normal' ou 'compact'
    'titre' => 'Départ dans',
])

@php
    use Illuminate\Support\Carbon;

    $depart = $date instanceof \DateTimeInterface
        ? Carbon::instance($date)
        : ($date ? Carbon::parse($date) : null);

    // Les valeurs sont calculées côté serveur : le bloc affiche le bon décompte
    // dès le premier rendu, sans attendre le JS ni montrer une rangée de zéros.
    $restant = $depart ? max(0, $depart->getTimestamp() - now()->getTimestamp()) : 0;

    $unites = [
        'jours' => ['valeur' => intdiv($restant, 86400), 'libelle' => 'Jours'],
        'heures' => ['valeur' => intdiv($restant % 86400, 3600), 'libelle' => 'Heures'],
        'minutes' => ['valeur' => intdiv($restant % 3600, 60), 'libelle' => 'Min'],
        'secondes' => ['valeur' => $restant % 60, 'libelle' => 'Sec'],
    ];

    $clair = $tone === 'light';
    $compact = $taille === 'compact';

    $couleurChiffre = $clair ? 'text-sand-50' : 'text-lagoon-950';
    $couleurLibelle = $clair ? 'text-sand-50/40' : 'text-lagoon-800/45';
    $couleurFilet = $clair ? 'bg-sand-50/10' : 'bg-lagoon-900/10';
    // Sur fond clair l'or du client tombe a 1,4:1 : le sur-titre y passe au navy.
    $couleurSurtitre = $clair ? 'text-sunset-amber' : 'text-lagoon-800';

    $tailleChiffre = $compact ? 'text-2xl' : 'text-3xl lg:text-4xl';
    // « Heures » est le libelle le plus large : a 0,65rem en majuscules avec
    // l'interlettrage, il reclame 48 px, soit 4 de plus que les 44 px de `w-11`,
    // et se faisait couper dans la version compacte. Mesure faite sur la page,
    // pas estimee.
    $largeurUnite = $compact ? 'w-12' : 'w-14';
    $hauteurFilet = $compact ? 'h-6' : 'h-8';
@endphp

<div
    data-countdown="{{ $depart?->toIso8601String() }}"
    {{ $attributes->class([$depart ? '' : 'hidden']) }}
>
    <p class="text-xs font-semibold uppercase tracking-[0.2em] {{ $couleurSurtitre }}">{{ $titre }}</p>

    {{-- Le décompte chiffré est masqué aux lecteurs d'écran : annoncer une valeur
         qui change chaque seconde rend la page inutilisable. La date complète,
         elle, est lisible juste en dessous. --}}
    <div data-countdown-grille class="mt-3 flex items-start" aria-hidden="true">
        @foreach ($unites as $cle => $unite)
            @if (! $loop->first)
                <span class="mx-3 mt-1.5 w-px shrink-0 {{ $hauteurFilet }} {{ $couleurFilet }}"></span>
            @endif
            <div class="shrink-0 text-center {{ $largeurUnite }}">
                <p
                    data-countdown-valeur="{{ $cle }}"
                    class="font-serif leading-none tabular-nums {{ $tailleChiffre }} {{ $couleurChiffre }}"
                >{{ str_pad((string) $unite['valeur'], 2, '0', STR_PAD_LEFT) }}</p>
                <p class="mt-1.5 text-[0.65rem] font-medium uppercase tracking-[0.1em] {{ $couleurLibelle }}">{{ $unite['libelle'] }}</p>
            </div>
        @endforeach
    </div>

    <p data-countdown-date class="sr-only">{{ $depart?->translatedFormat('\D\é\p\a\r\t \l\e l d F Y \à H\hi') }}</p>

    <p data-countdown-fini class="mt-3 hidden text-sm font-medium {{ $couleurSurtitre }}">
        C'est l'heure : rendez-vous à l'embarcadère.
    </p>
</div>
