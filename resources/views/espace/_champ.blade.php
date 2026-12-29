@php
    $nom = 'r['.$champ->cle.']';
    $id = 'r_'.$champ->cle;
    $classe = 'mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-base sm:text-sm';
    $large = in_array($champ->type, ['texte_long'], true);
@endphp

@if ($champ->estSection())
    <h2 class="border-b border-sand-100 pb-2 pt-3 font-serif text-lg text-lagoon-950 sm:col-span-2">{{ $champ->libelle }}</h2>
@else
    <div class="{{ $large ? 'sm:col-span-2' : '' }}">
        <label for="{{ $id }}" class="text-sm font-medium text-lagoon-900">
            {{ $champ->libelle }}@if ($champ->obligatoire)<span class="text-red-600"> *</span>@endif
        </label>

        @switch($champ->type)
            @case('texte_long')
                <textarea id="{{ $id }}" name="{{ $nom }}" rows="4" class="{{ $classe }}">{{ $valeur }}</textarea>
                @break
            @case('nombre')
            @case('montant')
                <input type="number" id="{{ $id }}" name="{{ $nom }}" value="{{ $valeur }}" min="0" step="1" inputmode="numeric" class="{{ $classe }}">
                @break
            @case('date')
                <input type="date" id="{{ $id }}" name="{{ $nom }}" value="{{ $valeur }}" class="{{ $classe }}">
                @break
            @case('telephone')
                <x-champ-telephone :nom="$nom" :id="$id" :valeur="$valeur" classe="rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-base sm:text-sm" />
                @break
            @case('email')
                <input type="email" id="{{ $id }}" name="{{ $nom }}" value="{{ $valeur }}" class="{{ $classe }}">
                @break
            @case('liste')
                <select id="{{ $id }}" name="{{ $nom }}" class="{{ $classe }}">
                    <option value="">Choisir…</option>
                    @foreach ($champ->options ?? [] as $option)
                        <option value="{{ $option }}" @selected((string) $valeur === (string) $option)>{{ $option }}</option>
                    @endforeach
                </select>
                @break
            @case('oui_non')
                <div class="mt-2 flex gap-2">
                    @foreach (['oui' => 'Oui', 'non' => 'Non'] as $v => $l)
                        <label class="cursor-pointer rounded-lg border border-lagoon-900/10 px-5 py-2 text-sm has-checked:border-sunset-coral has-checked:bg-sunset-coral/10">
                            <input type="radio" name="{{ $nom }}" value="{{ $v }}" class="sr-only" @checked($valeur === $v)> {{ $l }}
                        </label>
                    @endforeach
                </div>
                @break
            @default
                <input type="text" id="{{ $id }}" name="{{ $nom }}" value="{{ $valeur }}" class="{{ $classe }}">
        @endswitch

        @if ($champ->aide)
            <p class="mt-1.5 text-xs text-lagoon-800/55">{{ $champ->aide }}</p>
        @endif
        @error('r.'.$champ->cle)<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
    </div>
@endif
