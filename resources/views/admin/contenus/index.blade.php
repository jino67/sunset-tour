@extends('layouts.admin')

@section('title', 'Contenus')
@section('heading', 'Contenus éditoriaux')

@section('content')

    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="inline-flex flex-wrap rounded-full bg-lagoon-900/5 p-1 text-sm">
            <a href="{{ route('admin.contenus.index') }}"
                class="rounded-lg px-4 py-1.5 font-medium transition {{ $sectionActive === null ? 'bg-white text-lagoon-900 shadow-sm' : 'text-lagoon-800/60 hover:text-lagoon-900' }}">Tous</a>
            @foreach ($sections as $slug => $label)
                <a href="{{ route('admin.contenus.index', ['section' => $slug]) }}"
                    class="rounded-lg px-4 py-1.5 font-medium transition {{ $sectionActive === $slug ? 'bg-white text-lagoon-900 shadow-sm' : 'text-lagoon-800/60 hover:text-lagoon-900' }}">{{ \Illuminate\Support\Str::before($label, ' (') }}</a>
            @endforeach
        </div>
        <a href="{{ route('admin.contenus.create', $sectionActive ? ['section' => $sectionActive] : []) }}" class="gradient-sunset rounded-lg px-5 py-2.5 text-sm font-medium text-lagoon-950">+ Nouveau bloc</a>
    </div>

    @if ($sectionActive === 'raisons')
        {{-- Les cartes sont les blocs ci-dessous ; le titre de la section, lui, est un réglage. --}}
        <form method="POST" action="{{ route('admin.contenus.entete') }}" class="mt-6 rounded-xl bg-white p-6 shadow-sm ring-1 ring-lagoon-900/5">
            @csrf
            @method('PUT')
            <h2 class="font-serif text-lg text-lagoon-950">Titre de la section</h2>
            <p class="mt-1 text-sm text-lagoon-800/60">Sur l'accueil, au-dessus des cartes. Le mot en écriture manuscrite suit le titre. Un champ vidé reprend le texte d'origine.</p>
            <div class="mt-5 grid gap-4 sm:grid-cols-3">
                <div>
                    <label for="surtitre" class="text-sm font-medium text-lagoon-900">Sur-titre</label>
                    <input type="text" id="surtitre" name="surtitre" maxlength="80" value="{{ old('surtitre', $enteteRaisons['surtitre']) }}"
                        class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">
                </div>
                <div>
                    <label for="titre" class="text-sm font-medium text-lagoon-900">Titre</label>
                    <input type="text" id="titre" name="titre" maxlength="120" value="{{ old('titre', $enteteRaisons['titre']) }}"
                        class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">
                </div>
                <div>
                    <label for="accent" class="text-sm font-medium text-lagoon-900">Mot manuscrit</label>
                    <input type="text" id="accent" name="accent" maxlength="40" value="{{ old('accent', $enteteRaisons['accent']) }}"
                        class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">
                </div>
            </div>
            <button type="submit" class="gradient-sunset mt-5 rounded-lg px-6 py-2.5 text-sm font-medium text-lagoon-950">Enregistrer le titre</button>
        </form>
        <p class="mt-6 text-sm text-lagoon-800/60">Les cartes, dans l'ordre d'affichage. « Modifier » permet de changer le titre, le texte et la photo d'une carte ; « Masqué » la retire de l'accueil sans la supprimer.</p>
    @endif

    <div class="mt-6 overflow-x-auto rounded-xl bg-white shadow-sm ring-1 ring-lagoon-900/5">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-lagoon-900/5 text-xs uppercase tracking-wide text-lagoon-800/50">
                <tr>
                    <th class="px-6 py-4">Section</th>
                    @if ($sectionActive === 'raisons')
                        <th class="px-6 py-4">Photo</th>
                    @endif
                    <th class="px-6 py-4">Titre</th>
                    <th class="px-6 py-4">Texte</th>
                    <th class="px-6 py-4">Ordre</th>
                    <th class="px-6 py-4">Statut</th>
                    <th class="px-6 py-4"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-lagoon-900/5">
                @forelse ($blocs as $bloc)
                    <tr>
                        <td class="px-6 py-4 text-xs font-medium uppercase tracking-wide text-lagoon-800/50">{{ \Illuminate\Support\Str::before($sections[$bloc->section] ?? $bloc->section, ' (') }}</td>
                        @if ($sectionActive === 'raisons')
                            <td class="px-6 py-4">
                                @if ($bloc->image)
                                    <img src="{{ asset('media/images/'.$bloc->image) }}" alt="" class="aspect-[4/5] w-12 rounded-lg object-cover">
                                @else
                                    <span class="text-lagoon-800/40">·</span>
                                @endif
                            </td>
                        @endif
                        <td class="px-6 py-4 font-medium text-lagoon-900">{{ $bloc->titre ?: '·' }}</td>
                        <td class="px-6 py-4 text-lagoon-800/60">{{ \Illuminate\Support\Str::limit($bloc->texte, 50) ?: '·' }}</td>
                        <td class="px-6 py-4 text-lagoon-800/70">{{ $bloc->ordre }}</td>
                        <td class="px-6 py-4">
                            <span class="rounded-lg px-2.5 py-1 text-xs {{ $bloc->actif ? 'bg-lagoongreen-600/10 text-lagoongreen-700' : 'bg-lagoon-900/5 text-lagoon-800/60' }}">{{ $bloc->actif ? 'Visible' : 'Masqué' }}</span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('admin.contenus.edit', $bloc) }}" class="text-lagoon-800 hover:underline">Modifier</a>
                            <form method="POST" action="{{ route('admin.contenus.destroy', $bloc) }}" class="inline" onsubmit="return confirm('Supprimer ce bloc ?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="ml-4 text-red-500 hover:underline">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="{{ $sectionActive === 'raisons' ? 7 : 6 }}" class="px-6 py-8 text-center text-lagoon-800/50">Aucun bloc pour cette section.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

@endsection
