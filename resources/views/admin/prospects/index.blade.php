@extends('layouts.admin')

@section('title', 'Contacts')
@section('heading', 'Contacts et QR code')

@section('content')

    @if (session('success'))
        <div class="mb-6 rounded-xl border border-lagoongreen-600/20 bg-lagoongreen-600/5 px-4 py-3 text-sm text-lagoongreen-700">{{ session('success') }}</div>
    @endif

    {{-- Le QR et le lien vont toujours ensemble : un QR s'imprime, un lien
         se colle dans un message. Les deux pointent au même endroit. --}}
    <div class="rounded-xl bg-lagoon-950 p-7 text-sand-50">
        <div class="flex flex-col gap-7 lg:flex-row lg:items-start">

            @if ($qrDataUri)
                <div class="shrink-0 text-center">
                    <img src="{{ $qrDataUri }}" alt="QR code vers la page de découverte" class="mx-auto h-44 w-44 rounded-lg bg-white p-2">
                    <a
                        href="{{ route('admin.prospects.qr', array_filter(['campagne' => $campagne])) }}"
                        class="mt-3 inline-block text-xs font-medium text-sunset-amber hover:underline"
                    >Télécharger en PNG</a>
                </div>
            @endif

            <div class="min-w-0 flex-1">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-sunset-amber">À partager</p>
                <h2 class="mt-2 font-serif text-xl">Votre page de découverte</h2>
                <p class="mt-2 text-sm leading-relaxed text-sand-50/65">
                    Une page qui présente vos formules et vos prochaines dates, et recueille
                    les coordonnées des personnes intéressées. Imprimez le QR sur vos flyers
                    et vos affiches, ou envoyez simplement le lien.
                </p>

                <div class="mt-5">
                    <label for="lien-partage" class="sr-only">Lien de la page</label>
                    <div class="flex flex-col gap-2 sm:flex-row">
                        <input
                            type="text"
                            id="lien-partage"
                            value="{{ $lien }}"
                            readonly
                            onclick="this.select()"
                            class="w-full rounded-lg border border-sand-50/15 bg-sand-50/5 px-4 py-2.5 text-sm text-sand-50"
                        >
                        <a
                            href="{{ $lien }}"
                            target="_blank"
                            rel="noopener"
                            class="gradient-sunset shrink-0 rounded-lg px-5 py-2.5 text-center text-sm font-semibold text-lagoon-950"
                        >Ouvrir la page</a>
                    </div>
                </div>

                <form method="GET" action="{{ route('admin.prospects.index') }}" class="mt-5">
                    <label for="campagne" class="block text-xs font-medium text-sand-50/50">
                        Nom de campagne (facultatif) : il s'ajoute au lien et permet de savoir quel support a fonctionné.
                    </label>
                    <div class="mt-2 flex flex-col gap-2 sm:flex-row">
                        <input
                            type="text"
                            id="campagne"
                            name="campagne"
                            value="{{ $campagne }}"
                            placeholder="salon-2026"
                            list="campagnes-connues"
                            class="w-full rounded-lg border border-sand-50/15 bg-sand-50/5 px-4 py-2.5 text-sm text-sand-50 placeholder:text-sand-50/30 sm:max-w-xs"
                        >
                        <datalist id="campagnes-connues">
                            @foreach ($campagnes as $connue)
                                <option value="{{ $connue }}"></option>
                            @endforeach
                        </datalist>
                        <button type="submit" class="shrink-0 rounded-lg border border-sand-50/20 px-5 py-2.5 text-sm font-medium text-sand-50 transition-colors hover:bg-sand-50/10">
                            Générer le QR
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="mt-8 grid gap-3 sm:grid-cols-3">
        @foreach ([
            ['Contacts au total', $totaux['tous']],
            ['Jamais ouverts', $totaux['non_lus']],
            ['Ce mois-ci', $totaux['ce_mois']],
        ] as [$etiquette, $valeur])
            <div class="rounded-xl bg-sand-50 px-5 py-4 ring-1 ring-lagoon-900/5">
                <p class="text-xs font-medium uppercase tracking-wider text-lagoon-800/45">{{ $etiquette }}</p>
                <p class="mt-1.5 font-serif text-2xl text-lagoon-950">{{ number_format($valeur, 0, ',', ' ') }}</p>
            </div>
        @endforeach
    </div>

    <div class="mt-8 flex flex-wrap items-center justify-between gap-4">
        <form method="GET" action="{{ route('admin.prospects.index') }}" class="flex w-full max-w-md items-center gap-2">
            <label for="recherche" class="sr-only">Rechercher un contact</label>
            <input type="search" id="recherche" name="recherche" value="{{ $recherche }}"
                placeholder="Nom, email, organisation…"
                class="w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">
            <button type="submit" class="shrink-0 rounded-lg bg-lagoon-950 px-5 py-2.5 text-sm font-medium text-sand-50">Chercher</button>
            @if ($recherche !== '' || $campagne !== '')
                <a href="{{ route('admin.prospects.index') }}" class="shrink-0 text-sm text-lagoon-800/50 hover:underline">Effacer</a>
            @endif
        </form>

        <div class="flex items-center gap-2">
            <a href="{{ route('admin.prospects.csv', request()->only('recherche')) }}"
                class="rounded-lg border border-lagoon-900/15 px-5 py-2.5 text-sm font-medium text-lagoon-800 transition-colors hover:bg-lagoon-900/5">Export CSV</a>
            <a href="{{ route('admin.prospects.pdf', request()->only('recherche')) }}"
                class="rounded-lg border border-lagoon-900/15 px-5 py-2.5 text-sm font-medium text-lagoon-800 transition-colors hover:bg-lagoon-900/5">Export PDF</a>
        </div>
    </div>

    @if ($prospects->isEmpty())
        <p class="mt-8 rounded-xl bg-sand-50 px-6 py-12 text-center text-sm text-lagoon-800/55">
            {{ $recherche !== '' || $campagne !== '' ? 'Aucun contact ne correspond à cette recherche.' : 'Aucun contact pour le moment. Partagez le QR code ou le lien ci-dessus.' }}
        </p>
    @else
        <div class="mt-6 overflow-x-auto rounded-xl ring-1 ring-lagoon-900/5">
            <table class="w-full min-w-[48rem] border-collapse bg-white text-sm">
                <thead>
                    <tr class="border-b border-sand-100 bg-sand-50 text-left">
                        <th class="px-5 py-3 text-xs font-semibold uppercase tracking-wider text-lagoon-800/45">Contact</th>
                        <th class="px-5 py-3 text-xs font-semibold uppercase tracking-wider text-lagoon-800/45">Organisation</th>
                        <th class="px-5 py-3 text-xs font-semibold uppercase tracking-wider text-lagoon-800/45">Sortie</th>
                        <th class="px-5 py-3 text-xs font-semibold uppercase tracking-wider text-lagoon-800/45">Reçu le</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($prospects as $prospect)
                        <tr class="border-b border-sand-100 transition last:border-b-0 hover:bg-sand-50/60">
                            <td class="px-5 py-3.5">
                                <a href="{{ route('admin.prospects.show', $prospect) }}" class="font-medium text-lagoon-900 hover:text-lagoon-800">
                                    @unless ($prospect->lu)
                                        <span class="mr-1.5 inline-block h-2 w-2 rounded-full bg-sunset-coral align-middle" title="Jamais ouvert"></span>
                                    @endunless
                                    {{ $prospect->nomComplet() }}
                                </a>
                                <p class="mt-0.5 truncate text-xs text-lagoon-800/50">{{ $prospect->email }}</p>
                            </td>
                            <td class="px-5 py-3.5 text-lagoon-900">
                                {{ $prospect->organisation ?: '·' }}
                                @if ($prospect->fonction)
                                    <span class="block text-xs text-lagoon-800/45">{{ $prospect->fonction }}</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-lagoon-900">
                                @if ($prospect->croisiere)
                                    <a href="{{ route('admin.evenements.show', $prospect->croisiere) }}" class="hover:underline">{{ $prospect->croisiere->titre }}</a>
                                    <span class="block text-xs text-lagoon-800/50">
                                        {{ $prospect->passLibelle() ?? 'Pass non précisé' }}@if ($prospect->nombre_enfants) · {{ $prospect->nombre_enfants }} enfant{{ $prospect->nombre_enfants > 1 ? 's' : '' }}@endif
                                    </span>
                                @else
                                    {{ $prospect->interet ?: '·' }}
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-lagoon-800/60">
                                {{ $prospect->created_at?->format('d/m/Y') }}
                                @if ($prospect->campagne)
                                    <span class="mt-0.5 block text-xs text-lagoon-800">{{ $prospect->campagne }}</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6">{{ $prospects->links() }}</div>
    @endif

@endsection
