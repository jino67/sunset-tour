@php
    $offre ??= null;
@endphp

<div class="grid gap-6 sm:grid-cols-2">
    <div>
        <label for="titre" class="text-sm font-medium text-lagoon-900">Titre</label>
        <input type="text" id="titre" name="titre" value="{{ old('titre', $offre?->titre) }}" required
            class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">
    </div>

    <div>
        <label for="accroche" class="text-sm font-medium text-lagoon-900">Accroche</label>
        <input type="text" id="accroche" name="accroche" value="{{ old('accroche', $offre?->accroche) }}"
            class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">
    </div>

    <div>
        <label for="prix_a_partir_de" class="text-sm font-medium text-lagoon-900">Prix à partir de (FCFA)</label>
        <input type="number" id="prix_a_partir_de" name="prix_a_partir_de" min="0"
            value="{{ old('prix_a_partir_de', $offre?->prix_a_partir_de) }}" required
            class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">
    </div>

    <div>
        <label for="ordre" class="text-sm font-medium text-lagoon-900">Ordre d'affichage</label>
        <input type="number" id="ordre" name="ordre" min="0" value="{{ old('ordre', $offre?->ordre ?? 0) }}" required
            class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">
    </div>
</div>

<div class="mt-6">
    <label for="description" class="text-sm font-medium text-lagoon-900">Description</label>
    <textarea id="description" name="description" rows="3"
        class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">{{ old('description', $offre?->description) }}</textarea>
</div>

<div class="mt-6">
    <label for="inclus" class="text-sm font-medium text-lagoon-900">Inclus (un élément par ligne)</label>
    <textarea id="inclus" name="inclus" rows="4"
        class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">{{ old('inclus', $offre ? implode("\n", $offre->inclus ?? []) : '') }}</textarea>
</div>

<label class="mt-6 flex items-center gap-2 text-sm text-lagoon-800/70">
    <input type="checkbox" name="actif" value="1" class="rounded border-lagoon-900/20"
        @checked(old('actif', $offre?->actif ?? true))>
    Offre active (visible sur le site)
</label>

<div class="mt-6">
    <label for="image" class="text-sm font-medium text-lagoon-900">Photo</label>
    @if ($offre?->image)
        <img src="{{ asset('media/images/'.$offre->image) }}" alt="" class="mt-2 h-24 w-24 rounded-lg object-cover">
    @endif
    <input type="file" id="image" name="image" accept="image/*"
        class="mt-2 block w-full text-sm text-lagoon-800/70 file:mr-4 file:rounded-full file:border-0 file:bg-lagoon-900/5 file:px-4 file:py-2 file:text-sm">
</div>

<div class="mt-8 flex gap-3">
    <button type="submit" class="gradient-sunset rounded-full px-6 py-2.5 text-sm font-medium text-lagoon-950">
        {{ $offre ? 'Enregistrer' : 'Créer l\'offre' }}
    </button>
    <a href="{{ route('admin.offres.index') }}" class="rounded-full px-6 py-2.5 text-sm font-medium text-lagoon-800/70 hover:bg-lagoon-900/5">
        Annuler
    </a>
</div>
