@php
    $photo ??= null;
@endphp

<div class="grid gap-6 sm:grid-cols-2">
    <div>
        <label for="galerie" class="text-sm font-medium text-lagoon-900">Galerie</label>
        <select id="galerie" name="galerie" required
            class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">
            @foreach ($galeries as $slug => $label)
                <option value="{{ $slug }}" @selected(old('galerie', $photo?->galerie) === $slug)>{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="format" class="text-sm font-medium text-lagoon-900">Orientation</label>
        <select id="format" name="format" required
            class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">
            <option value="paysage" @selected(old('format', $photo?->format ?? 'paysage') === 'paysage')>Paysage (horizontale)</option>
            <option value="portrait" @selected(old('format', $photo?->format) === 'portrait')>Portrait (verticale)</option>
        </select>
        <p class="mt-1 text-xs text-lagoon-800/50">Pilote la place de la photo dans la mosaïque.</p>
    </div>

    <div>
        <label for="legende" class="text-sm font-medium text-lagoon-900">Légende</label>
        <input type="text" id="legende" name="legende" value="{{ old('legende', $photo?->legende) }}"
            class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm" placeholder="Optionnel">
    </div>

    <div>
        <label for="ordre" class="text-sm font-medium text-lagoon-900">Ordre d'affichage</label>
        <input type="number" id="ordre" name="ordre" min="0" value="{{ old('ordre', $photo?->ordre ?? 0) }}" required
            class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">
    </div>
</div>

<label class="mt-6 flex items-center gap-2 text-sm text-lagoon-800/70">
    <input type="checkbox" name="actif" value="1" class="rounded border-lagoon-900/20"
        @checked(old('actif', $photo?->actif ?? true))>
    Visible sur le site
</label>

<div class="mt-6">
    <label for="image" class="text-sm font-medium text-lagoon-900">Photo</label>
    @if ($photo?->image)
        <img src="{{ asset('media/images/'.$photo->image) }}" alt="" class="mt-2 h-28 w-40 rounded-lg object-cover">
    @endif
    <input type="file" id="image" name="image" accept="image/*" {{ $photo ? '' : 'required' }}
        class="mt-2 block w-full text-sm text-lagoon-800/70 file:mr-4 file:rounded-full file:border-0 file:bg-lagoon-900/5 file:px-4 file:py-2 file:text-sm">
    @if ($photo)
        <p class="mt-1 text-xs text-lagoon-800/50">Laissez vide pour conserver la photo actuelle.</p>
    @endif
</div>

<div class="mt-8 flex gap-3">
    <button type="submit" class="gradient-sunset rounded-full px-6 py-2.5 text-sm font-medium text-lagoon-950">
        {{ $photo ? 'Enregistrer' : 'Ajouter la photo' }}
    </button>
    <a href="{{ route('admin.photos.index') }}" class="rounded-full px-6 py-2.5 text-sm font-medium text-lagoon-800/70 hover:bg-lagoon-900/5">
        Annuler
    </a>
</div>
