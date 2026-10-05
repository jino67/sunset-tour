@extends('layouts.admin')

@section('title', 'Modifier la bannière')
@section('heading', 'Bannière · '.($labels[$hero->page] ?? $hero->page))

@section('content')
    <form method="POST" action="{{ route('admin.heros.update', $hero) }}" enctype="multipart/form-data"
        class="max-w-3xl rounded-2xl bg-white p-8 shadow-sm ring-1 ring-lagoon-900/5">
        @csrf
        @method('PUT')

        <div class="grid gap-6">
            <div>
                <label for="eyebrow" class="text-sm font-medium text-lagoon-900">Sur-titre (petit label au-dessus)</label>
                <input type="text" id="eyebrow" name="eyebrow" value="{{ old('eyebrow', $hero->eyebrow) }}"
                    class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">
            </div>

            <div class="grid gap-6 sm:grid-cols-2">
                <div>
                    <label for="titre" class="text-sm font-medium text-lagoon-900">Titre</label>
                    <input type="text" id="titre" name="titre" value="{{ old('titre', $hero->titre) }}"
                        class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">
                </div>
                <div>
                    <label for="titre_accent" class="text-sm font-medium text-lagoon-900">Mot mis en avant (script doré)</label>
                    <input type="text" id="titre_accent" name="titre_accent" value="{{ old('titre_accent', $hero->titre_accent) }}"
                        class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">
                    <p class="mt-1 text-xs text-lagoon-800/50">Affiché en écriture manuscrite dorée, à la suite du titre.</p>
                </div>
            </div>

            <div>
                <label for="sous_titre" class="text-sm font-medium text-lagoon-900">Sous-titre / paragraphe</label>
                <textarea id="sous_titre" name="sous_titre" rows="3"
                    class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">{{ old('sous_titre', $hero->sous_titre) }}</textarea>
                @if ($hero->page === 'presentation' || $hero->page === 'privatisation')
                    <p class="mt-1 text-xs text-lagoon-800/50">Laissez vide pour n'afficher que le titre (comportement actuel de cette page).</p>
                @endif
            </div>

            <div>
                <label for="image" class="text-sm font-medium text-lagoon-900">
                    @if ($hero->page === 'accueil') Image de secours (poster de la vidéo) @else Image de fond @endif
                </label>
                @if ($hero->image)
                    <img src="{{ asset('media/images/'.$hero->image) }}" alt="" class="mt-2 aspect-[16/9] w-64 rounded-lg object-cover">
                @endif
                <input type="file" id="image" name="image" accept="image/*"
                    class="mt-2 block w-full text-sm text-lagoon-800/70 file:mr-4 file:rounded-full file:border-0 file:bg-lagoon-900/5 file:px-4 file:py-2 file:text-sm">
                <p class="mt-1 text-xs text-lagoon-800/50">
                    @if ($hero->page === 'accueil')
                        L'accueil reste en vidéo ; cette image s'affiche le temps que la vidéo se charge.
                    @elseif ($hero->page === 'presentation')
                        Optionnel : ajoutez une image pour transformer ce hero (dégradé par défaut) en bannière photo.
                    @else
                        Grande photo de fond de la bannière.
                    @endif
                    @if ($hero->image) Laissez vide pour conserver l'image actuelle. @endif
                </p>
            </div>

            @if ($hero->page === 'accueil')
                <div>
                    <label for="video" class="text-sm font-medium text-lagoon-900">Vidéo de fond (boucle du hero)</label>
                    @if ($hero->video)
                        <video src="{{ asset('media/'.$hero->video) }}" class="mt-2 aspect-video w-64 rounded-lg object-cover" muted playsinline></video>
                    @endif
                    <input type="file" id="video" name="video" accept="video/mp4"
                        class="mt-2 block w-full text-sm text-lagoon-800/70 file:mr-4 file:rounded-full file:border-0 file:bg-lagoon-900/5 file:px-4 file:py-2 file:text-sm">
                    <p class="mt-1 text-xs text-lagoon-800/50">
                        Fichier MP4, idéalement court, muet et léger (boucle en fond d'accueil). Laissez vide pour conserver la vidéo actuelle.
                        Selon l'hébergement, la taille peut être limitée (upload_max_filesize de PHP).
                    </p>
                </div>
            @endif
        </div>

        <div class="mt-8 flex gap-3">
            <button type="submit" class="gradient-sunset rounded-full px-6 py-2.5 text-sm font-medium text-lagoon-950">Enregistrer</button>
            <a href="{{ route('admin.heros.index') }}" class="rounded-full px-6 py-2.5 text-sm font-medium text-lagoon-800/70 hover:bg-lagoon-900/5">Annuler</a>
        </div>
    </form>
@endsection
