@extends('layouts.admin')

@section('title', $evenement->titre)
@section('heading', $evenement->titre)

@section('content')

    @use('App\Services\ParticipantsEvenement')
    @php
        $badgesPaiement = [
            'solde' => 'bg-lagoongreen-600/15 text-lagoongreen-700',
            'acompte' => 'bg-sunset-amber/25 text-lagoon-900',
            'non_paye' => 'bg-lagoon-900/10 text-lagoon-800/70',
        ];
    @endphp

    <a href="{{ route('admin.evenements.index') }}" class="text-sm text-lagoon-800/50 transition hover:text-lagoon-900">&larr; Tous les événements</a>

    @if (session('success'))
        <div class="mt-4 rounded-xl border border-lagoongreen-600/20 bg-lagoongreen-600/5 px-4 py-3 text-sm text-lagoongreen-700">{{ session('success') }}</div>
    @endif

    <div class="mt-4 flex flex-wrap items-start justify-between gap-4">
        <div class="text-sm text-lagoon-800/70">
            <p>
                <span class="font-medium text-lagoon-900">{{ $evenement->typeLibelle() }}</span>
                · {{ ucfirst($evenement->date_heure?->translatedFormat('l j F Y')) }} à {{ $evenement->date_heure?->format('H\hi') }}
                @if ($evenement->lieu_depart) · {{ $evenement->lieu_depart }} @endif
            </p>
            <p class="mt-1">
                <span class="rounded-lg px-2 py-0.5 text-xs {{ $evenement->statut === 'ouverte' ? 'bg-lagoongreen-600/10 text-lagoongreen-700' : 'bg-lagoon-900/5 text-lagoon-800/60' }}">{{ $evenement->statutLibelle() }}</span>
                <a href="{{ route('admin.croisieres.edit', $evenement) }}" class="ml-3 text-lagoon-800 hover:underline">Modifier l'événement</a>
                <button type="button" data-copier="{{ $evenement->lienPartage() }}" class="ml-3 text-lagoon-800 hover:underline">
                    <span data-copier-libelle>Copier le lien d'inscription</span>
                </button>
            </p>
        </div>

        {{-- Téléchargement de la liste : Excel pour travailler, PDF pour le quai. --}}
        <div class="flex flex-col items-end gap-2">
            <p class="text-xs font-semibold uppercase tracking-wider text-lagoon-800/50">Télécharger la liste des participants</p>
            <div class="flex gap-2">
                <a href="{{ route('admin.evenements.xlsx', $evenement) }}" class="rounded-lg border border-lagoon-900/15 bg-white px-4 py-2 text-sm font-medium text-lagoon-900 transition hover:border-lagoon-900/40">Excel (.xlsx)</a>
                <a href="{{ route('admin.evenements.pdf', $evenement) }}" class="gradient-sunset rounded-lg px-4 py-2 text-sm font-semibold text-lagoon-950">PDF d'embarquement</a>
            </div>
        </div>
    </div>

    {{-- Un événement privé ne vend pas de pass : on y compte des adultes. --}}
    @php $billetterie = $evenement->estEnBilletterie(); @endphp
    <div class="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-3 {{ $billetterie ? 'lg:grid-cols-6' : 'lg:grid-cols-5' }}">
        @foreach (array_filter([
            ['Inscrits', $compteurs['inscrits']],
            $billetterie ? ['Pass VIP', $compteurs['vip']] : null,
            $billetterie ? ['Pass Standard', $compteurs['standard']] : ['Adultes', $compteurs['adultes']],
            ['Enfants', $compteurs['enfants']],
            ['À bord', $compteurs['a_bord'].' / '.$evenement->capacite_totale],
            ['Places restantes', $compteurs['places_restantes']],
        ]) as [$libelle, $valeur])
            <div class="rounded-xl border border-sand-100 bg-white px-4 py-3.5 shadow-card">
                <p class="text-xs text-lagoon-800/55">{{ $libelle }}</p>
                <p class="mt-1 font-serif text-2xl text-lagoon-950">{{ $valeur }}</p>
            </div>
        @endforeach
    </div>
    @if ($billetterie && $compteurs['sans_pass'] > 0)
        <p class="mt-2 text-xs text-lagoon-800/55">Dont {{ $compteurs['sans_pass'] }} adulte{{ $compteurs['sans_pass'] > 1 ? 's' : '' }} sans pass précisé.</p>
    @endif

    <div id="participants" class="mt-8 flex flex-wrap items-center gap-3">
        <form method="GET" class="flex flex-1 flex-wrap items-center gap-2">
            <input type="search" name="recherche" value="{{ $recherche }}" placeholder="Rechercher un nom, un téléphone…"
                class="min-w-[14rem] flex-1 rounded-lg border border-lagoon-900/10 bg-white px-4 py-2 text-sm">
            @if ($billetterie)
                <select name="pass" onchange="this.form.submit()" class="rounded-lg border border-lagoon-900/10 bg-white px-3 py-2 text-sm">
                    <option value="">Tous les pass</option>
                    @foreach (\App\Models\Prospect::PASS as $cle => $libelle)
                        <option value="{{ $cle }}" @selected($pass === $cle)>{{ $libelle }}</option>
                    @endforeach
                    <option value="aucun" @selected($pass === 'aucun')>Pass non précisé</option>
                </select>
            @endif
            <button type="submit" class="rounded-lg bg-lagoon-950 px-4 py-2 text-sm font-medium text-sand-50">Filtrer</button>
            @if ($recherche !== '' || $pass !== '')
                <a href="{{ route('admin.evenements.show', $evenement) }}" class="text-sm text-lagoon-800/60 hover:underline">Effacer</a>
            @endif
        </form>
        <a href="{{ route('admin.evenements.participants.create', $evenement) }}" class="rounded-lg border border-lagoon-900/15 bg-white px-4 py-2 text-sm font-medium text-lagoon-900 transition hover:border-lagoon-900/40">+ Ajouter un participant</a>
    </div>

    <div class="mt-4 overflow-hidden rounded-xl border border-sand-100 bg-white shadow-card">
        @if ($lignes->isEmpty())
            <p class="px-6 py-12 text-center text-sm text-lagoon-800/50">
                {{ $recherche !== '' || $pass !== '' ? 'Aucun participant ne correspond à ce filtre.' : "Personne n'est encore inscrit à cet événement." }}
            </p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[64rem] text-sm">
                    <thead>
                        <tr class="border-b border-sand-100 text-left text-xs uppercase tracking-wide text-lagoon-800/40">
                            <th class="px-4 py-3 font-medium">Présent</th>
                            <th class="px-4 py-3 font-medium">Participant</th>
                            <th class="px-4 py-3 font-medium">Contact</th>
                            <th class="px-4 py-3 font-medium">Organisation</th>
                            @if ($billetterie)
                                <th class="px-4 py-3 font-medium">Pass</th>
                            @endif
                            <th class="px-4 py-3 font-medium">Enfants</th>
                            <th class="px-4 py-3 font-medium">Paiement</th>
                            <th class="px-4 py-3 font-medium">Inscrit le</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sand-100">
                        @foreach ($lignes as $l)
                            <tr class="{{ $l->present ? 'bg-lagoongreen-600/5' : '' }}">
                                <td class="px-4 py-3">
                                    <form method="POST" action="{{ route('admin.evenements.presence', [$evenement, $l->source, $l->id]) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="present" value="{{ $l->present ? '0' : '1' }}">
                                        <label class="inline-flex cursor-pointer items-center">
                                            <input type="checkbox" @checked($l->present) onchange="this.form.submit()" class="h-5 w-5 accent-lagoongreen-600">
                                            <span class="sr-only">Présent</span>
                                        </label>
                                    </form>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="font-medium text-lagoon-900">{{ \Illuminate\Support\Str::upper($l->nom) }} {{ $l->prenom }}</span>
                                    @if ($l->adultes > 1)
                                        <span class="ml-1 text-xs text-lagoon-800/55">· {{ $l->adultes }} adultes</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-lagoon-800/70">
                                    {{ $l->telephone ?: '·' }}
                                    @if ($l->email)
                                        <span class="block truncate text-xs">{{ $l->email }}</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-lagoon-800/70">{{ $l->organisation ?: '·' }}</td>
                                @if ($billetterie)
                                    <td class="px-4 py-3 text-lagoon-900">{{ ParticipantsEvenement::libellePass($l->pass) }}</td>
                                @endif
                                <td class="px-4 py-3 text-lagoon-900">
                                    {{ $l->nombre_enfants ?: '·' }}
                                    @foreach ($l->enfants as $enfant)
                                        <span class="block text-xs text-lagoon-800/60">{{ $enfant }}</span>
                                    @endforeach
                                </td>
                                <td class="px-4 py-3">
                                    <span class="rounded-lg px-2 py-0.5 text-xs font-medium {{ $badgesPaiement[$l->paiement] ?? $badgesPaiement['non_paye'] }}">{{ ParticipantsEvenement::libellePaiement($l->paiement) }}</span>
                                    @if ($l->code_paiement)
                                        <span class="mt-1 block font-mono text-xs text-lagoon-800/70">{{ $l->code_paiement }}</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-lagoon-800/60">{{ $l->date?->format('d/m/Y') }}</td>
                                <td class="whitespace-nowrap px-4 py-3 text-right">
                                    @if ($l->reservation)
                                        <a href="{{ route('admin.reservations.show', $l->reservation) }}" class="text-xs text-lagoon-800 hover:underline">{{ $l->reservation->reference }}</a>
                                    @endif
                                    @if ($l->inscription)
                                        <a href="{{ route('admin.evenements.participants.edit', [$evenement, $l->inscription]) }}" class="ml-3 text-xs text-lagoon-800 hover:underline">Modifier</a>
                                        <form method="POST" action="{{ route('admin.evenements.participants.destroy', [$evenement, $l->inscription]) }}" class="inline"
                                            onsubmit="return confirm('Retirer cette personne de la liste ?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="ml-3 text-xs text-red-600 hover:underline">Supprimer</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <p class="mt-3 text-xs text-lagoon-800/50">
        Une réservation en ligne et une inscription au même e-mail ou au même téléphone ne forment qu'une ligne.
        Pour une réservation, cocher « Présent » pointe aussi l'embarquement de son billet.
    </p>

    <script>
        // Copie du lien d'inscription, avec repli hors contexte sécurisé.
        document.querySelectorAll('[data-copier]').forEach((bouton) => {
            bouton.addEventListener('click', async () => {
                const texte = bouton.dataset.copier;
                try {
                    await navigator.clipboard.writeText(texte);
                } catch {
                    const champ = Object.assign(document.createElement('textarea'), { value: texte });
                    document.body.appendChild(champ);
                    champ.select();
                    document.execCommand('copy');
                    champ.remove();
                }
                const libelle = bouton.querySelector('[data-copier-libelle]');
                const avant = libelle.textContent;
                libelle.textContent = 'Lien copié';
                setTimeout(() => (libelle.textContent = avant), 1800);
            });
        });
    </script>

@endsection
