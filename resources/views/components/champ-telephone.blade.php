@props([
    // Nom du champ envoyé ; la liste part sous « {nom}_indicatif ». Null pour
    // un formulaire piloté par script (data-field), comme la réservation.
    'nom' => null,
    // Attribut data-field du numéro ; la liste reçoit « {champ}_indicatif ».
    'champ' => null,
    'id',
    // Valeur enregistrée ou old() : « +33 6 12… » est redécoupée en
    // indicatif + numéro, un ancien « 07 58… » revient avec +225.
    'valeur' => null,
    'requis' => false,
    'placeholder' => '07 00 00 00 00',
    // Habillage commun à la liste et au champ (bordure, fond, marges
    // internes, taille et couleur du texte), sans largeur ni marge externe.
    'classe' => 'rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm text-lagoon-900',
    // Marge au-dessus du bloc, celle que portait le champ seul.
    'marge' => 'mt-2',
])

@php
    $parties = \App\Support\Telephone::decouper($valeur);
    $defaut = \App\Support\Telephone::INDICATIF_DEFAUT;
    // « r[telephone_du_client] » donne « r[telephone_du_client_indicatif] » :
    // le suffixe va dans le dernier crochet, sinon PHP ne l'imbrique pas.
    $nomListe = $nom === null ? null
        : (str_ends_with($nom, ']') ? substr($nom, 0, -1).'_indicatif]' : $nom.'_indicatif');
    // La liste garde l'habillage du champ, avec des marges internes serrées
    // pour que l'indicatif reste lisible dans une colonne étroite.
    $classeListe = trim(preg_replace('/(^|\s)(px|pl|pr)-\S+/', ' ', $classe)).' w-32 shrink-0 pl-3 pr-2';
@endphp

{{--
    Indicatif + numéro, réunis côté serveur par le middleware
    FusionnerIndicatifs avant toute validation. Marche sans script.
    Le libellé commence par l'indicatif : c'est lui qui reste visible
    quand la liste est fermée. Le champ porte w-full : sans largeur, il
    imposerait sa largeur naturelle à la grille du formulaire, qui
    déborderait sur un petit écran.
--}}
<div class="{{ $marge }} flex gap-2">
    <select
        @if ($nomListe) name="{{ $nomListe }}" @endif
        @if ($champ) data-field="{{ $champ }}_indicatif" @endif
        aria-label="Indicatif du pays"
        autocomplete="tel-country-code"
        class="{{ $classeListe }}"
    >
        <option value="{{ $defaut }}" @selected($parties['indicatif'] === $defaut)>+225 Côte d'Ivoire</option>
        @foreach (\App\Support\Telephone::PAYS as $groupe => $pays)
            <optgroup label="{{ $groupe }}">
                @foreach ($pays as $nomPays => $indicatif)
                    @continue($indicatif === $defaut)
                    <option value="{{ $indicatif }}" @selected($parties['indicatif'] === $indicatif)>+{{ $indicatif }} {{ $nomPays }}</option>
                @endforeach
            </optgroup>
        @endforeach
    </select>
    <input
        type="tel"
        id="{{ $id }}"
        @if ($nom) name="{{ $nom }}" @endif
        @if ($champ) data-field="{{ $champ }}" @endif
        value="{{ $parties['numero'] }}"
        inputmode="tel"
        autocomplete="tel-national"
        placeholder="{{ $placeholder }}"
        @if ($requis) required @endif
        {{ $attributes->merge(['class' => $classe.' w-full min-w-0 flex-1']) }}
    >
</div>
