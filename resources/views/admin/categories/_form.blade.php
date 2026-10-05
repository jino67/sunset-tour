@php $categorie ??= null; @endphp

<div class="grid gap-6 sm:grid-cols-2">
    <div>
        <label for="nom" class="text-sm font-medium text-lagoon-900">Nom</label>
        <input type="text" id="nom" name="nom" value="{{ old('nom', $categorie?->nom) }}" required
            class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm" placeholder="Destinations">
    </div>

    <div>
        <label for="couleur" class="text-sm font-medium text-lagoon-900">Couleur</label>
        <div class="mt-2 flex items-center gap-3">
            <input type="color" id="couleur" name="couleur" value="{{ old('couleur', $categorie?->couleur ?? '#E8A04B') }}"
                class="h-11 w-16 cursor-pointer rounded-lg border border-lagoon-900/10 p-1">
            <span class="text-xs text-lagoon-800/50">Couleur de la puce de catégorie sur le blog.</span>
        </div>
    </div>

    <div class="sm:col-span-2">
        <label for="description" class="text-sm font-medium text-lagoon-900">Description <span class="text-lagoon-800/40">(optionnel)</span></label>
        <input type="text" id="description" name="description" value="{{ old('description', $categorie?->description) }}"
            class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm" placeholder="Ex. Lieux à visiter, activités, patrimoine">
    </div>

    <div>
        <label for="ordre" class="text-sm font-medium text-lagoon-900">Ordre d'affichage</label>
        <input type="number" id="ordre" name="ordre" min="0" value="{{ old('ordre', $categorie?->ordre ?? 0) }}" required
            class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">
    </div>
</div>
