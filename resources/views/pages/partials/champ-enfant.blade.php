{{--
    Un champ « Nom et prénom de l'enfant N ». Sert au rendu serveur (après une
    erreur de validation) et de modèle au script, qui remplace __N__.
--}}
<div data-enfant class="flex items-end gap-2">
    <div class="min-w-0 flex-1">
        <label class="text-sm font-medium text-lagoon-900" data-enfant-libelle>Nom et prénom de l'enfant {{ $numero }} <span class="text-sunset-coral">*</span></label>
        <input type="text" name="enfants[]" value="{{ $valeur }}" required maxlength="120" autocomplete="off"
            class="mt-2 w-full rounded-lg border border-lagoon-900/10 bg-white px-4 py-2.5 text-sm text-lagoon-900">
    </div>
    <button type="button" data-enfant-retirer class="mb-1 grid h-9 w-9 shrink-0 place-items-center rounded-lg text-lagoon-800/50 transition hover:bg-lagoon-900/5 hover:text-lagoon-900">
        <span class="sr-only">Retirer cet enfant</span>
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/></svg>
    </button>
</div>
