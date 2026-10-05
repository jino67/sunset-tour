@php $album ??= null; @endphp

<div class="grid gap-6 sm:grid-cols-2">
    <div class="sm:col-span-2">
        <label for="titre" class="text-sm font-medium text-lagoon-900">Titre de la soirée</label>
        <input type="text" id="titre" name="titre" value="{{ old('titre', $album?->titre) }}" required
            class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm" placeholder="Sunset du dimanche">
    </div>

    <div>
        <label for="date_evenement" class="text-sm font-medium text-lagoon-900">Date de la soirée</label>
        <input type="date" id="date_evenement" name="date_evenement" value="{{ old('date_evenement', $album?->date_evenement?->format('Y-m-d')) }}"
            class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">
    </div>

    <div>
        <label for="croisiere_id" class="text-sm font-medium text-lagoon-900">Croisière liée <span class="text-lagoon-800/40">(optionnel)</span></label>
        <select id="croisiere_id" name="croisiere_id" class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">
            <option value="">Aucune</option>
            @foreach ($croisieres as $croisiere)
                <option value="{{ $croisiere->id }}" @selected((int) old('croisiere_id', $album?->croisiere_id) === $croisiere->id)>{{ $croisiere->titre }}</option>
            @endforeach
        </select>
    </div>

    <div class="sm:col-span-2">
        <label for="description" class="text-sm font-medium text-lagoon-900">Description <span class="text-lagoon-800/40">(optionnel)</span></label>
        <textarea id="description" name="description" rows="3"
            class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm" placeholder="Quelques mots sur la soirée…">{{ old('description', $album?->description) }}</textarea>
    </div>

    <div>
        <label for="ordre" class="text-sm font-medium text-lagoon-900">Ordre d'affichage</label>
        <input type="number" id="ordre" name="ordre" min="0" value="{{ old('ordre', $album?->ordre ?? 0) }}" required
            class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">
    </div>

    <label class="flex items-end gap-2 pb-2 text-sm text-lagoon-800/70">
        <input type="checkbox" name="publie" value="1" class="rounded border-lagoon-900/20" @checked(old('publie', $album?->publie ?? false))>
        Publié (visible sur le site)
    </label>
</div>
