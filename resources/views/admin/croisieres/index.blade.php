@extends('layouts.admin')

@section('title', 'Croisières')
@section('heading', 'Croisières')

@section('content')

    <div class="flex flex-wrap items-center justify-between gap-4">

        {{--
            Trois vues, parce qu'une date passée ne disparaît plus du site toute
            seule : on doit pouvoir voir d'un coup d'œil ce qui est encore
            affiché et ce qui a été retiré.
        --}}
        <div class="flex flex-wrap gap-2">
            @foreach ([
                'en-ligne' => 'En ligne',
                'archivees' => 'Archivées',
                'toutes' => 'Toutes',
            ] as $cle => $libelle)
                <a
                    href="{{ route('admin.croisieres.index', ['vue' => $cle]) }}"
                    class="rounded-lg border px-4 py-2 text-sm font-medium transition {{ $vue === $cle ? 'border-transparent bg-lagoon-950 text-sand-50' : 'border-lagoon-900/15 text-lagoon-800/70 hover:border-lagoon-900/30' }}"
                >
                    {{ $libelle }}
                    <span class="ml-1 text-xs {{ $vue === $cle ? 'text-sand-50/60' : 'text-lagoon-800/40' }}">{{ $compteurs[$cle] }}</span>
                </a>
            @endforeach
        </div>

        <a href="{{ route('admin.croisieres.create') }}" class="gradient-sunset rounded-lg px-5 py-2.5 text-sm font-medium text-lagoon-950">
            + Nouvelle croisière
        </a>
    </div>

    <div class="mt-6 overflow-x-auto rounded-xl bg-white shadow-sm ring-1 ring-lagoon-900/5">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-lagoon-900/5 text-xs uppercase tracking-wide text-lagoon-800/50">
                <tr>
                    <th class="px-6 py-4">Croisière</th>
                    <th class="px-6 py-4">Date</th>
                    <th class="px-6 py-4">Places</th>
                    <th class="px-6 py-4">Statut</th>
                    <th class="px-6 py-4">Compteur public</th>
                    <th class="px-6 py-4">Lien à partager</th>
                    <th class="px-6 py-4"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-lagoon-900/5">
                @forelse ($croisieres as $croisiere)
                    <tr class="{{ $croisiere->estArchivee() ? 'bg-sand-100/60' : '' }}">
                        <td class="px-6 py-4">
                            <p class="font-medium text-lagoon-900">{{ $croisiere->titre }}</p>
                            <p class="text-lagoon-800/50">{{ $croisiere->theme }}</p>
                            @unless ($croisiere->estEnBilletterie())
                                <span class="mt-1 inline-block rounded-lg bg-lagoon-900/5 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-lagoon-800/70">{{ $croisiere->typeLibelle() }}</span>
                            @endunless
                        </td>
                        <td class="px-6 py-4 text-lagoon-800/70">
                            {{ $croisiere->date_heure->translatedFormat('d/m/Y H\hi') }}
                            @if ($croisiere->estArchivee())
                                <span class="mt-1 block rounded-lg bg-lagoon-900/5 px-2 py-0.5 text-center text-[10px] font-semibold uppercase tracking-wide text-lagoon-800/60">Retirée du site</span>
                            @elseif ($croisiere->estPassee())
                                <span class="mt-1 block rounded-lg bg-sunset-amber/20 px-2 py-0.5 text-center text-[10px] font-semibold uppercase tracking-wide text-lagoon-900">Passée, encore en ligne</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-lagoon-800/70">{{ $croisiere->places_reservees }} / {{ $croisiere->capacite_totale }}</td>
                        <td class="px-6 py-4">
                            <span class="rounded-lg px-2.5 py-1 text-xs {{ $croisiere->statut === 'ouverte' ? 'bg-lagoongreen-600/10 text-lagoongreen-700' : 'bg-lagoon-900/5 text-lagoon-800/60' }}">
                                {{ $croisiere->statutLibelle() }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <form method="POST" action="{{ route('admin.croisieres.toggle-places', $croisiere) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="text-xs {{ $croisiere->affichage_places_restantes ? 'text-lagoongreen-700' : 'text-lagoon-800/40' }} hover:underline">
                                    {{ $croisiere->affichage_places_restantes ? 'Affiché' : 'Masqué' }}
                                </button>
                            </form>
                        </td>

                        {{--
                            Lien de partage : il mène au formulaire déjà pré-rempli avec
                            cette date, pas au calendrier. Quelqu'un qui reçoit ce lien
                            veut s'inscrire à CETTE sortie.
                        --}}
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <button
                                    type="button"
                                    data-copier="{{ $croisiere->lienPartage() }}"
                                    class="inline-flex items-center gap-1.5 rounded-lg border border-lagoon-900/15 px-3 py-1.5 text-xs font-medium text-lagoon-800 transition hover:border-sunset-coral hover:bg-sand-50"
                                >
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8 8V5a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-3M5 8h9a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-9a2 2 0 0 1 2-2Z"/></svg>
                                    <span data-copier-libelle>Copier</span>
                                </button>
                                <a
                                    href="{{ $croisiere->lienPartage() }}"
                                    target="_blank"
                                    rel="noopener"
                                    title="Ouvrir le lien"
                                    aria-label="Ouvrir le lien de partage"
                                    class="text-xs text-lagoon-800/50 transition hover:text-lagoon-900"
                                >↗</a>
                            </div>
                        </td>

                        <td class="px-6 py-4 text-right">
                            <div class="flex flex-wrap items-center justify-end gap-x-4 gap-y-1">
                                <a href="{{ route('admin.evenements.show', $croisiere) }}" class="font-medium text-lagoon-900 hover:underline">Participants</a>
                                <a href="{{ route('admin.croisieres.edit', $croisiere) }}" class="text-lagoon-800 hover:underline">Modifier</a>

                                {{--
                                    Archiver, et non supprimer : la croisière quitte le site
                                    mais reste en base, avec ses réservations. C'est ce qui
                                    permet de la remettre en ligne, ou de la retrouver.
                                --}}
                                <form method="POST" action="{{ route('admin.croisieres.archiver', $croisiere) }}" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="text-lagoon-800/70 hover:underline">
                                        {{ $croisiere->estArchivee() ? 'Remettre en ligne' : 'Archiver' }}
                                    </button>
                                </form>

                                <form method="POST" action="{{ route('admin.croisieres.destroy', $croisiere) }}" class="inline"
                                    onsubmit="return confirm('Supprimer définitivement cette croisière ? Pour la retirer du site sans perdre ses données, utilisez plutôt Archiver.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:underline">Supprimer</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-8 text-center text-lagoon-800/50">
                            {{ $vue === 'archivees' ? 'Aucune croisière archivée.' : 'Aucune croisière pour le moment.' }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $croisieres->links() }}
    </div>

    {{--
        Copie du lien. Script en ligne plutôt que dans app.js : le back-office
        n'embarque pas le bundle JS du site, et une recompilation pour un bouton
        de copie n'aurait pas de sens.
    --}}
    <script>
        document.querySelectorAll('[data-copier]').forEach((bouton) => {
            bouton.addEventListener('click', async () => {
                const lien = bouton.getAttribute('data-copier');
                const libelle = bouton.querySelector('[data-copier-libelle]');
                const origine = libelle ? libelle.textContent : '';

                try {
                    // `navigator.clipboard` n'existe qu'en contexte sécurisé : en
                    // HTTP simple on retombe sur un champ temporaire, sinon le
                    // bouton ne ferait rien sans rien dire.
                    if (navigator.clipboard && window.isSecureContext) {
                        await navigator.clipboard.writeText(lien);
                    } else {
                        const champ = document.createElement('textarea');
                        champ.value = lien;
                        champ.setAttribute('readonly', '');
                        champ.style.position = 'fixed';
                        champ.style.opacity = '0';
                        document.body.appendChild(champ);
                        champ.select();
                        document.execCommand('copy');
                        document.body.removeChild(champ);
                    }

                    if (libelle) {
                        libelle.textContent = 'Copié !';
                        setTimeout(() => { libelle.textContent = origine; }, 1800);
                    }
                } catch (e) {
                    if (libelle) {
                        libelle.textContent = 'Échec';
                        setTimeout(() => { libelle.textContent = origine; }, 1800);
                    }
                }
            });
        });
    </script>

@endsection
