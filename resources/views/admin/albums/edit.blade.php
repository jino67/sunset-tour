@extends('layouts.admin')

@section('title', 'Éditer l\'album')
@section('heading', 'Album · '.$album->titre)

@section('content')

    {{-- Métadonnées de l'album --}}
    <form method="POST" action="{{ route('admin.albums.update', $album) }}" class="rounded-2xl bg-white p-8 shadow-sm ring-1 ring-lagoon-900/5">
        @csrf
        @method('PUT')
        @include('admin.albums._form')
        <div class="mt-8 flex flex-wrap items-center gap-3">
            <button type="submit" class="gradient-sunset rounded-full px-6 py-2.5 text-sm font-medium text-lagoon-950">Enregistrer</button>
            <a href="{{ route('admin.albums.index') }}" class="rounded-full px-6 py-2.5 text-sm font-medium text-lagoon-800/70 hover:bg-lagoon-900/5">Retour</a>
            @if ($album->publie)
                <a href="{{ route('souvenirs.show', $album) }}" target="_blank" class="ml-auto text-sm font-medium text-sunset-coral hover:underline">Voir sur le site ↗</a>
            @endif
        </div>
    </form>

    {{-- Lien de partage privé --}}
    <div class="mt-6 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-lagoon-900/5">
        <div class="flex items-start gap-3">
            <span class="mt-0.5 grid h-9 w-9 shrink-0 place-items-center rounded-full bg-sunset-amber/15 text-sunset-coral">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M9 15l6-6M8.5 9.5 7 11a3 3 0 0 0 4 4l1.5-1.5M15.5 14.5 17 13a3 3 0 0 0-4-4l-1.5 1.5"/></svg>
            </span>
            <div class="min-w-0 flex-1">
                <h2 class="font-serif text-lg text-lagoon-950">Lien de partage privé</h2>
                <p class="mt-1 text-sm text-lagoon-800/55">Envoyez ce lien à un client pour qu'il télécharge les photos (tout l'album en ZIP ou une par une), <span class="font-medium text-lagoon-900">même si l'album n'est pas publié</span> sur le site.</p>

                @if ($album->partage_token)
                    <div class="mt-4 flex flex-wrap items-center gap-2">
                        <input type="text" readonly value="{{ $album->lienPartage() }}" onclick="this.select()"
                            class="min-w-0 flex-1 rounded-lg border border-lagoon-900/10 bg-lagoon-900/[0.03] px-3 py-2 text-sm text-lagoon-800">
                        <button type="button"
                            onclick="navigator.clipboard && navigator.clipboard.writeText('{{ $album->lienPartage() }}'); this.textContent = 'Copié ✓';"
                            class="shrink-0 rounded-full bg-lagoon-950 px-4 py-2 text-sm font-medium text-sand-50 transition hover:bg-lagoon-900">Copier</button>
                    </div>
                    <div class="mt-3 flex items-center gap-4 text-sm">
                        <form method="POST" action="{{ route('admin.albums.lien.generer', $album) }}">
                            @csrf
                            <button type="submit" class="text-sunset-coral hover:underline">Régénérer le lien</button>
                        </form>
                        <form method="POST" action="{{ route('admin.albums.lien.revoquer', $album) }}" onsubmit="return confirm('Désactiver ce lien ? Il ne fonctionnera plus pour le client.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:underline">Désactiver</button>
                        </form>
                    </div>
                @else
                    <form method="POST" action="{{ route('admin.albums.lien.generer', $album) }}" class="mt-4">
                        @csrf
                        <button type="submit" class="gradient-sunset rounded-full px-5 py-2.5 text-sm font-medium text-lagoon-950">Générer un lien de partage</button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    {{-- Gestion des photos --}}
    <div class="mt-8 rounded-2xl bg-white p-8 shadow-sm ring-1 ring-lagoon-900/5"
         data-photo-manager
         data-upload-url="{{ route('admin.albums.photos.store', $album) }}"
         data-csrf="{{ csrf_token() }}">

        <div>
            <h2 class="font-serif text-xl text-lagoon-950">Photos</h2>
            <p class="mt-1 text-sm text-lagoon-800/50">
                Glissez plusieurs photos d'un coup : elles sont automatiquement redimensionnées et optimisées.
                <span data-photo-count>{{ $album->photos->count() }}</span> photo(s).
            </p>
        </div>

        <label data-dropzone
            class="mt-5 flex cursor-pointer flex-col items-center justify-center gap-2 rounded-2xl border-2 border-dashed border-lagoon-900/15 bg-lagoon-900/[0.02] px-6 py-10 text-center transition hover:border-sunset-amber hover:bg-sunset-amber/5">
            <svg class="h-8 w-8 text-lagoon-800/30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 16V4m0 0L8 8m4-4 4 4M4 20h16"/></svg>
            <span class="text-sm font-medium text-lagoon-900">Cliquez ou déposez vos photos ici</span>
            <span class="text-xs text-lagoon-800/40">JPG, PNG ou WebP · plusieurs à la fois</span>
            <input type="file" data-file-input accept="image/jpeg,image/png,image/webp" multiple class="hidden">
        </label>

        <div data-photo-grid class="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4">
            @foreach ($album->photos as $photo)
                <div data-photo-card data-photo-id="{{ $photo->id }}"
                    data-delete-url="{{ route('admin.albums.photos.destroy', [$album, $photo]) }}"
                    data-cover-url="{{ route('admin.albums.couverture', [$album, $photo]) }}"
                    class="group relative aspect-square overflow-hidden rounded-xl bg-lagoon-900/5 ring-1 ring-lagoon-900/5">
                    <img src="{{ asset('media/images/'.$photo->vignette()) }}" alt="" class="h-full w-full object-cover">
                    @if ($album->couverture === $photo->image)
                        <span data-cover-badge class="absolute left-1.5 top-1.5 rounded-full bg-sunset-amber px-1.5 py-0.5 text-[9px] font-bold text-lagoon-950">Couverture</span>
                    @endif
                    <div class="absolute inset-0 flex items-end justify-between gap-1 bg-gradient-to-t from-lagoon-950/70 to-transparent p-1.5 opacity-0 transition group-hover:opacity-100">
                        <button type="button" data-set-cover class="rounded-full bg-white/90 px-2 py-1 text-[10px] font-medium text-lagoon-900 hover:bg-white">Couverture</button>
                        <button type="button" data-delete-photo class="rounded-full bg-red-500/90 px-2 py-1 text-[10px] font-medium text-white hover:bg-red-500">Suppr.</button>
                    </div>
                </div>
            @endforeach
        </div>

        <p data-empty-hint class="mt-4 text-center text-sm text-lagoon-800/40 {{ $album->photos->isNotEmpty() ? 'hidden' : '' }}">Aucune photo pour l'instant.</p>
    </div>

    <script>
        (function () {
            const manager = document.querySelector('[data-photo-manager]');
            if (!manager) return;

            const uploadUrl = manager.dataset.uploadUrl;
            const csrf = manager.dataset.csrf;
            const input = manager.querySelector('[data-file-input]');
            const dropzone = manager.querySelector('[data-dropzone]');
            const grid = manager.querySelector('[data-photo-grid]');
            const countEl = manager.querySelector('[data-photo-count]');
            const emptyHint = manager.querySelector('[data-empty-hint]');

            const updateCount = (delta) => {
                const n = Math.max(0, parseInt(countEl.textContent || '0', 10) + delta);
                countEl.textContent = n;
                emptyHint.classList.toggle('hidden', n > 0);
            };

            function placeholderCard() {
                const card = document.createElement('div');
                card.className = 'relative aspect-square overflow-hidden rounded-xl bg-lagoon-900/5 ring-1 ring-lagoon-900/5';
                card.innerHTML = '<div class="grid h-full w-full place-items-center"><svg class="h-6 w-6 animate-spin text-sunset-coral" viewBox="0 0 24 24" fill="none"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v4a4 4 0 0 0-4 4H4z"/></svg></div>';
                grid.prepend(card);
                return card;
            }

            function realCard(data) {
                const card = document.createElement('div');
                card.className = 'group relative aspect-square overflow-hidden rounded-xl bg-lagoon-900/5 ring-1 ring-lagoon-900/5';
                card.setAttribute('data-photo-card', '');
                card.dataset.photoId = data.id;
                card.dataset.deleteUrl = data.delete_url;
                card.dataset.coverUrl = data.cover_url;
                card.innerHTML =
                    '<img src="' + data.thumb + '" alt="" class="h-full w-full object-cover">' +
                    '<div class="absolute inset-0 flex items-end justify-between gap-1 bg-gradient-to-t from-lagoon-950/70 to-transparent p-1.5 opacity-0 transition group-hover:opacity-100">' +
                    '<button type="button" data-set-cover class="rounded-full bg-white/90 px-2 py-1 text-[10px] font-medium text-lagoon-900 hover:bg-white">Couverture</button>' +
                    '<button type="button" data-delete-photo class="rounded-full bg-red-500/90 px-2 py-1 text-[10px] font-medium text-white hover:bg-red-500">Suppr.</button>' +
                    '</div>';
                return card;
            }

            function errorCard(message) {
                const card = document.createElement('div');
                card.className = 'relative aspect-square overflow-hidden rounded-xl bg-red-50 p-2 ring-1 ring-red-200';
                card.innerHTML = '<div class="grid h-full w-full place-items-center text-center text-[10px] leading-tight text-red-600">' + message + '</div>';
                setTimeout(() => card.remove(), 5000);
                return card;
            }

            async function upload(file) {
                const placeholder = placeholderCard();
                const form = new FormData();
                form.append('photo', file);
                try {
                    const res = await fetch(uploadUrl, {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                        body: form,
                    });
                    if (!res.ok) {
                        const err = await res.json().catch(() => ({}));
                        placeholder.replaceWith(errorCard(err.message || 'Échec de l\'envoi'));
                        return;
                    }
                    placeholder.replaceWith(realCard(await res.json()));
                    updateCount(1);
                } catch (e) {
                    placeholder.replaceWith(errorCard('Erreur réseau'));
                }
            }

            // Envoi séquentiel (une requête par photo) pour ménager l'hébergement mutualisé.
            function handleFiles(files) {
                [...files].reduce((chain, file) => chain.then(() => upload(file)), Promise.resolve());
            }

            input.addEventListener('change', () => { handleFiles(input.files); input.value = ''; });

            ['dragover', 'dragenter'].forEach((ev) => dropzone.addEventListener(ev, (e) => {
                e.preventDefault();
                dropzone.classList.add('border-sunset-amber', 'bg-sunset-amber/5');
            }));
            ['dragleave', 'drop'].forEach((ev) => dropzone.addEventListener(ev, (e) => {
                e.preventDefault();
                dropzone.classList.remove('border-sunset-amber', 'bg-sunset-amber/5');
            }));
            dropzone.addEventListener('drop', (e) => {
                if (e.dataTransfer && e.dataTransfer.files.length) handleFiles(e.dataTransfer.files);
            });

            // Méthode POST + spoofing _method : le plus fiable côté Laravel.
            async function spoof(url, method) {
                const fd = new FormData();
                fd.append('_method', method);
                fd.append('_token', csrf);
                return fetch(url, { method: 'POST', headers: { 'Accept': 'application/json' }, body: fd });
            }

            grid.addEventListener('click', async (e) => {
                const card = e.target.closest('[data-photo-card]');
                if (!card) return;

                if (e.target.closest('[data-delete-photo]')) {
                    if (!confirm('Supprimer cette photo ?')) return;
                    const res = await spoof(card.dataset.deleteUrl, 'DELETE');
                    if (res.ok) { card.remove(); updateCount(-1); }
                    return;
                }

                if (e.target.closest('[data-set-cover]')) {
                    const res = await spoof(card.dataset.coverUrl, 'PATCH');
                    if (res.ok) {
                        grid.querySelectorAll('[data-cover-badge]').forEach((b) => b.remove());
                        const badge = document.createElement('span');
                        badge.setAttribute('data-cover-badge', '');
                        badge.className = 'absolute left-1.5 top-1.5 rounded-full bg-sunset-amber px-1.5 py-0.5 text-[9px] font-bold text-lagoon-950';
                        badge.textContent = 'Couverture';
                        card.prepend(badge);
                    }
                }
            });
        })();
    </script>

@endsection
