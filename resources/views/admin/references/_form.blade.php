@csrf
@isset($reference) @method('PUT') @endisset

<div class="grid gap-5 sm:grid-cols-2">
    <div>
        <label for="nom" class="text-sm font-medium text-lagoon-900">Nom <span class="text-sunset-coral">*</span></label>
        <input type="text" id="nom" name="nom" value="{{ old('nom', $reference->nom ?? '') }}" required
            class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm text-lagoon-900">
        @error('nom')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="mention" class="text-sm font-medium text-lagoon-900">Mention</label>
        <input type="text" id="mention" name="mention" value="{{ old('mention', $reference->mention ?? '') }}"
            placeholder="Privatisation, Team building…"
            class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm text-lagoon-900 placeholder:text-lagoon-800/40">
        <p class="mt-1.5 text-xs text-lagoon-800/50">Un mot qui situe la collaboration. Facultatif.</p>
    </div>

    <div>
        <label for="site_url" class="text-sm font-medium text-lagoon-900">Adresse de leur site</label>
        <input type="url" id="site_url" name="site_url" value="{{ old('site_url', $reference->site_url ?? '') }}"
            placeholder="https://exemple.com"
            class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm text-lagoon-900 placeholder:text-lagoon-800/40">
        @error('site_url')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="ordre" class="text-sm font-medium text-lagoon-900">Ordre d'affichage</label>
        <input type="number" id="ordre" name="ordre" min="0" max="999" value="{{ old('ordre', $reference->ordre ?? 0) }}"
            class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm text-lagoon-900">
        <p class="mt-1.5 text-xs text-lagoon-800/50">Le plus petit nombre passe en premier.</p>
    </div>
</div>

<div class="mt-5">
    <label for="logo" class="text-sm font-medium text-lagoon-900">Logo</label>
    <input type="file" id="logo" name="logo" accept="image/*"
        class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm text-lagoon-900 file:mr-3 file:rounded-md file:border-0 file:bg-lagoon-950 file:px-3 file:py-1.5 file:text-xs file:font-medium file:text-sand-50">
    @error('logo')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
    <p class="mt-1.5 text-xs text-lagoon-800/50">
        Un logo sur fond transparent ou blanc rend le mieux. Sans logo, les initiales s'affichent.
    </p>

    @isset($reference)
        @if ($reference->logo)
            <div class="mt-3 flex items-center gap-3">
                <img src="{{ asset('media/images/'.$reference->logo) }}" alt="{{ $reference->nom }}"
                    class="h-14 w-14 rounded-lg bg-sand-100 object-contain p-1.5">
                <span class="text-xs text-lagoon-800/50">Logo actuel. Déposez-en un autre pour le remplacer.</span>
            </div>
        @endif
    @endisset
</div>

<label class="mt-5 flex cursor-pointer items-start gap-3 rounded-xl border border-sand-100 bg-sand-50 p-4">
    <input type="checkbox" name="actif" value="1" @checked(old('actif', $reference->actif ?? true))
        class="mt-0.5 h-4 w-4 shrink-0 rounded border-lagoon-900/25 text-sunset-coral focus:ring-sunset-amber">
    <span class="text-sm text-lagoon-800/80">
        <span class="font-medium text-lagoon-900">Afficher sur le site</span>
        <span class="mt-0.5 block text-xs text-lagoon-800/55">Décoché, la référence est conservée mais n'apparaît plus.</span>
    </span>
</label>

<div class="mt-7 flex items-center gap-4">
    <button type="submit" class="gradient-sunset rounded-lg px-6 py-2.5 text-sm font-medium text-lagoon-950">Enregistrer</button>
    <a href="{{ route('admin.references.index') }}" class="text-sm text-lagoon-800/60 hover:underline">Annuler</a>
</div>
