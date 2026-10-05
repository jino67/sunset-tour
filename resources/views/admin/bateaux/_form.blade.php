@php
    $bateau ??= null;
@endphp

<div class="grid gap-6 sm:grid-cols-2">
    <div>
        <label for="nom" class="text-sm font-medium text-lagoon-900">Nom</label>
        <input type="text" id="nom" name="nom" value="{{ old('nom', $bateau?->nom) }}" required
            class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">
        <p class="mt-1 text-xs text-lagoon-800/50">Affiché sous la photo sur la page Flotte.</p>
    </div>

    <div>
        <label for="capacite" class="text-sm font-medium text-lagoon-900">Capacité (nombre d'invités)</label>
        <input type="number" id="capacite" name="capacite" min="1" value="{{ old('capacite', $bateau?->capacite) }}"
            class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm" placeholder="Optionnel">
        <p class="mt-1 text-xs text-lagoon-800/50">Laissez vide si vous ne souhaitez pas l'afficher.</p>
    </div>

    <div>
        <label for="ordre" class="text-sm font-medium text-lagoon-900">Ordre d'affichage</label>
        <input type="number" id="ordre" name="ordre" min="0" value="{{ old('ordre', $bateau?->ordre ?? 0) }}" required
            class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">
    </div>

    <label class="flex items-end gap-2 pb-2.5 text-sm text-lagoon-800/70">
        <input type="checkbox" name="actif" value="1" class="rounded border-lagoon-900/20"
            @checked(old('actif', $bateau?->actif ?? true))>
        Visible sur le site
    </label>
</div>

<div class="mt-6">
    <label for="description" class="text-sm font-medium text-lagoon-900">Description</label>
    <textarea id="description" name="description" rows="3"
        class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm" placeholder="Optionnel">{{ old('description', $bateau?->description) }}</textarea>
</div>

<div class="mt-6">
    <label for="image" class="text-sm font-medium text-lagoon-900">Photo</label>
    @if ($bateau?->image)
        <img src="{{ asset('media/images/'.$bateau->image) }}" alt="" class="mt-2 h-28 w-40 rounded-lg object-cover">
    @endif
    <input type="file" id="image" name="image" accept="image/*" {{ $bateau ? '' : 'required' }}
        class="mt-2 block w-full text-sm text-lagoon-800/70 file:mr-4 file:rounded-full file:border-0 file:bg-lagoon-900/5 file:px-4 file:py-2 file:text-sm">
    <p class="mt-1 text-xs text-lagoon-800/50">Format paysage recommandé. @if ($bateau) Laissez vide pour conserver la photo actuelle. @endif</p>
</div>

<div class="mt-8 flex gap-3">
    <button type="submit" class="gradient-sunset rounded-full px-6 py-2.5 text-sm font-medium text-lagoon-950">
        {{ $bateau ? 'Enregistrer' : 'Ajouter l\'embarcation' }}
    </button>
    <a href="{{ route('admin.bateaux.index') }}" class="rounded-full px-6 py-2.5 text-sm font-medium text-lagoon-800/70 hover:bg-lagoon-900/5">
        Annuler
    </a>
</div>
