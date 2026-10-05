@php $article ??= null; @endphp

<link rel="stylesheet" href="{{ asset('vendor/trix/trix.css') }}">
<style>
    trix-editor {
        min-height: 340px;
        border-radius: 0.5rem;
        border-color: rgb(8 22 32 / 0.12);
        background: #fff;
        font-size: 0.95rem;
    }
    trix-editor:empty:not(:focus)::before { color: rgb(8 22 32 / 0.35); }
    trix-editor img { border-radius: 0.5rem; }
    trix-toolbar .trix-button-group { border-color: rgb(8 22 32 / 0.12); }
</style>

<div class="grid gap-8 lg:grid-cols-3">
    <div class="space-y-6 lg:col-span-2">
        <div>
            <label for="titre" class="text-sm font-medium text-lagoon-900">Titre</label>
            <input type="text" id="titre" name="titre" value="{{ old('titre', $article?->titre) }}" required
                class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm" placeholder="7 endroits à découvrir sur la lagune Ébrié">
        </div>

        <div>
            <label for="chapo" class="text-sm font-medium text-lagoon-900">Chapô / accroche <span class="text-lagoon-800/40">(extrait des cartes + description SEO)</span></label>
            <textarea id="chapo" name="chapo" rows="2"
                class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm" placeholder="Découvrez les lieux incontournables accessibles lors d'une balade sur la lagune d'Abidjan.">{{ old('chapo', $article?->chapo) }}</textarea>
        </div>

        <div>
            <label class="text-sm font-medium text-lagoon-900">Contenu</label>
            <input type="hidden" id="contenu-input" name="contenu" value="{{ old('contenu', $article?->contenu) }}">
            <trix-editor input="contenu-input" placeholder="Rédigez votre article…" class="mt-2 block"></trix-editor>
            <p class="mt-1.5 text-xs text-lagoon-800/50">Astuce : glissez une image dans l'éditeur (ou bouton trombone) pour l'insérer dans le texte : elle est optimisée automatiquement.</p>
        </div>
    </div>

    <div class="space-y-6">
        <div>
            <label for="categorie_id" class="text-sm font-medium text-lagoon-900">Catégorie</label>
            <select id="categorie_id" name="categorie_id" class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">
                <option value="">Aucune catégorie</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" @selected((int) old('categorie_id', $article?->categorie_id) === $cat->id)>{{ $cat->nom }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="image" class="text-sm font-medium text-lagoon-900">Image de couverture</label>
            @if ($article?->image)
                <img src="{{ asset('media/images/'.$article->image) }}" alt="" class="mt-2 aspect-[3/2] w-full rounded-lg object-cover">
            @endif
            <input type="file" id="image" name="image" accept="image/*"
                class="mt-2 block w-full text-sm text-lagoon-800/70 file:mr-4 file:rounded-full file:border-0 file:bg-lagoon-900/5 file:px-4 file:py-2 file:text-sm">
            @if ($article)
                <p class="mt-1 text-xs text-lagoon-800/50">Laissez vide pour conserver l'image actuelle.</p>
            @endif
        </div>

        <div>
            <label for="auteur" class="text-sm font-medium text-lagoon-900">Auteur <span class="text-lagoon-800/40">(optionnel)</span></label>
            <input type="text" id="auteur" name="auteur" value="{{ old('auteur', $article?->auteur) }}"
                class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm" placeholder="Sunset Tour">
        </div>

        <div>
            <label for="date_publication" class="text-sm font-medium text-lagoon-900">Date de publication</label>
            <input type="datetime-local" id="date_publication" name="date_publication"
                value="{{ old('date_publication', $article?->date_publication?->format('Y-m-d\TH:i')) }}"
                class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">
            <p class="mt-1 text-xs text-lagoon-800/50">Vide = fixée automatiquement à la mise en ligne.</p>
        </div>

        <div class="space-y-3 rounded-xl bg-lagoon-900/[0.02] p-4 ring-1 ring-lagoon-900/5">
            <label class="flex items-center gap-2 text-sm text-lagoon-800/80">
                <input type="checkbox" name="a_la_une" value="1" class="rounded border-lagoon-900/20" @checked(old('a_la_une', $article?->a_la_une))>
                Mettre à la une <span class="text-xs text-lagoon-800/40">(un seul à la fois)</span>
            </label>
            <label class="flex items-center gap-2 text-sm text-lagoon-800/80">
                <input type="checkbox" name="publie" value="1" class="rounded border-lagoon-900/20" @checked(old('publie', $article?->publie))>
                Publié (visible sur le site)
            </label>
        </div>
    </div>
</div>

<script src="{{ asset('vendor/trix/trix.umd.min.js') }}"></script>
<script>
    (function () {
        var uploadUrl = @json(route('admin.articles.upload'));
        var csrf = @json(csrf_token());

        document.addEventListener('trix-attachment-add', function (event) {
            var attachment = event.attachment;
            if (!attachment.file) return; // image déjà uploadée (édition) → on ne re-upload pas

            var data = new FormData();
            data.append('file', attachment.file);

            var xhr = new XMLHttpRequest();
            xhr.open('POST', uploadUrl, true);
            xhr.setRequestHeader('X-CSRF-TOKEN', csrf);
            xhr.setRequestHeader('Accept', 'application/json');

            xhr.upload.addEventListener('progress', function (e) {
                if (e.lengthComputable) attachment.setUploadProgress((e.loaded / e.total) * 100);
            });
            xhr.addEventListener('load', function () {
                if (xhr.status >= 200 && xhr.status < 300) {
                    var res = JSON.parse(xhr.responseText);
                    attachment.setAttributes({ url: res.url, href: res.url });
                } else {
                    attachment.remove();
                    alert("Échec de l'envoi de l'image.");
                }
            });
            xhr.addEventListener('error', function () { attachment.remove(); });
            xhr.send(data);
        });
    })();
</script>
