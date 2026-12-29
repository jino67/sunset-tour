@php
    $contenu ??= null;
@endphp

<div class="grid gap-6 sm:grid-cols-2">
    <div>
        <label for="section" class="text-sm font-medium text-lagoon-900">Section</label>
        <select id="section" name="section" required
            class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">
            @foreach ($sections as $slug => $label)
                <option value="{{ $slug }}" @selected(old('section', $contenu?->section ?? ($sectionChoisie ?? null)) === $slug)>{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="ordre" class="text-sm font-medium text-lagoon-900">Ordre d'affichage</label>
        <input type="number" id="ordre" name="ordre" min="0" value="{{ old('ordre', $contenu?->ordre ?? 0) }}" required
            class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">
    </div>

    <div>
        <label for="titre" class="text-sm font-medium text-lagoon-900">Titre</label>
        <input type="text" id="titre" name="titre" value="{{ old('titre', $contenu?->titre) }}"
            class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">
        <p class="mt-1 text-xs text-lagoon-800/50">Services/Prestations/Trois raisons : le titre. Occasions : le libellé. Chiffres : la valeur (ex. « Jusqu'à 60 »).</p>
    </div>

    <div>
        <label for="icone" class="text-sm font-medium text-lagoon-900">Icône <span class="text-lagoon-800/40">(services)</span></label>
        <input type="text" id="icone" name="icone" value="{{ old('icone', $contenu?->icone) }}" placeholder="sail, anchor, wheel, compass…"
            class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">
        <p class="mt-1 text-xs text-lagoon-800/50">Nom d'icône nautique : compass, wheel, sail, wave, anchor, boat, buoy, sun.</p>
    </div>
</div>

<div class="mt-6">
    <label for="texte" class="text-sm font-medium text-lagoon-900">Texte</label>
    <textarea id="texte" name="texte" rows="2"
        class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">{{ old('texte', $contenu?->texte) }}</textarea>
    <p class="mt-1 text-xs text-lagoon-800/50">Services/Prestations/Trois raisons : le texte sous le titre. Chiffres : le libellé sous la valeur (ex. « invités à bord »). Occasions : laisser vide.</p>
</div>

<div class="mt-6">
    <label for="image" class="text-sm font-medium text-lagoon-900">Photo <span class="text-lagoon-800/40">(Trois raisons)</span></label>
    @if ($contenu?->image)
        <img src="{{ asset('media/images/'.$contenu->image) }}" alt="" class="mt-2 aspect-[4/5] w-40 rounded-lg object-cover">
    @endif
    <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp"
        class="mt-2 block w-full text-sm text-lagoon-800/70 file:mr-4 file:rounded-lg file:border-0 file:bg-lagoon-900/5 file:px-4 file:py-2 file:text-sm">
    <p class="mt-1 text-xs text-lagoon-800/50">
        JPG, PNG ou WebP, 8 Mo au plus. La carte est en hauteur : une photo verticale, ou dont le sujet est au centre, rend le mieux.
        @if ($contenu?->image) Laissez vide pour garder la photo actuelle. @endif
        Les autres sections n'affichent pas de photo.
    </p>
    @error('image')
        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
    @enderror
</div>

<div class="mt-6">
    <label for="items" class="text-sm font-medium text-lagoon-900">Puces <span class="text-lagoon-800/40">(services : une par ligne)</span></label>
    <textarea id="items" name="items" rows="4"
        class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">{{ old('items', $contenu ? implode("\n", $contenu->items ?? []) : '') }}</textarea>
</div>

<label class="mt-6 flex items-center gap-2 text-sm text-lagoon-800/70">
    <input type="checkbox" name="actif" value="1" class="rounded border-lagoon-900/20"
        @checked(old('actif', $contenu?->actif ?? true))>
    Visible sur le site
</label>

<div class="mt-8 flex gap-3">
    <button type="submit" class="gradient-sunset rounded-lg px-6 py-2.5 text-sm font-medium text-lagoon-950">
        {{ $contenu ? 'Enregistrer' : 'Ajouter le bloc' }}
    </button>
    <a href="{{ route('admin.contenus.index') }}" class="rounded-lg px-6 py-2.5 text-sm font-medium text-lagoon-800/70 hover:bg-lagoon-900/5">Annuler</a>
</div>
