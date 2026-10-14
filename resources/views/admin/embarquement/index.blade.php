@extends('layouts.admin')

@section('title', 'Embarquement')
@section('heading', 'Contrôle des billets')

@section('content')

    <div class="grid gap-8 lg:grid-cols-[1.15fr_1fr]">

        <div>
            <div class="rounded-xl bg-lagoon-950 p-7 text-sand-50 shadow-card">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-sunset-amber">Vérifier un billet</p>

                <form method="POST" action="{{ route('admin.embarquement.recherche') }}" class="mt-5">
                    @csrf
                    <label for="recherche" class="sr-only">Référence ou lien du billet</label>
                    <div class="flex flex-col gap-3 sm:flex-row">
                        <input
                            type="text"
                            id="recherche"
                            name="recherche"
                            value="{{ old('recherche') }}"
                            placeholder="ST-8F3K2"
                            autocomplete="off"
                            autocapitalize="characters"
                            spellcheck="false"
                            autofocus
                            class="w-full rounded-xl border border-sand-50/15 bg-sand-50/5 px-4 py-3 font-mono text-lg tracking-widest text-sand-50 placeholder:text-sand-50/30 focus:border-sunset-amber/50 focus:outline-none"
                        >
                        <button type="submit" class="gradient-sunset shrink-0 rounded-xl px-6 py-3 text-sm font-semibold text-lagoon-950">
                            Vérifier
                        </button>
                    </div>
                </form>

                <p class="mt-4 text-sm leading-relaxed text-sand-50/55">
                    Accepte la référence (avec ou sans « ST- »), le jeton du billet,
                    ou le lien complet collé depuis un lecteur de QR.
                </p>
            </div>

            <div class="mt-6 rounded-xl border border-sand-100 bg-sand-50 p-6">
                <p class="text-sm font-semibold text-lagoon-900">Scanner sans rien installer</p>
                <ol class="mt-3 space-y-2 text-sm leading-relaxed text-lagoon-800/70">
                    <li><span class="font-medium text-lagoon-900">1.</span> Connectez-vous au back-office sur le téléphone qui servira au contrôle.</li>
                    <li><span class="font-medium text-lagoon-900">2.</span> Visez le QR du client avec l'appareil photo : le billet s'ouvre directement.</li>
                    <li><span class="font-medium text-lagoon-900">3.</span> La page affiche « valide », « déjà utilisé » ou « annulé », avec le bouton de validation.</li>
                </ol>
                <p class="mt-4 text-xs leading-relaxed text-lagoon-800/50">
                    Un billet validé ne peut plus l'être une seconde fois : si deux agents scannent le même code, seul le premier passe.
                </p>
            </div>
        </div>

        <div class="space-y-6">

            <section>
                <h2 class="font-serif text-lg text-lagoon-950">Embarqués aujourd'hui</h2>

                @if ($embarquesDuJour->isEmpty())
                    <p class="mt-3 rounded-xl bg-sand-50 px-4 py-6 text-center text-sm text-lagoon-800/50">Aucun embarquement validé aujourd'hui.</p>
                @else
                    <ul class="mt-3 divide-y divide-sand-100 overflow-hidden rounded-xl bg-white ring-1 ring-lagoon-900/5">
                        @foreach ($embarquesDuJour as $resa)
                            <li>
                                <a href="{{ route('billet', $resa->qr_token) }}" class="flex items-center justify-between gap-4 px-4 py-3 transition hover:bg-sand-50">
                                    <span>
                                        <span class="block text-sm font-medium text-lagoon-900">{{ $resa->nom }}</span>
                                        <span class="block font-mono text-xs text-lagoon-800/45">{{ $resa->reference }}</span>
                                    </span>
                                    <span class="shrink-0 text-right">
                                        <span class="block text-sm font-medium text-lagoongreen-700">{{ $resa->embarque_le->format('H\hi') }}</span>
                                        <span class="block text-xs text-lagoon-800/45">{{ $resa->nombre_personnes }} pers.</span>
                                    </span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>

            <section>
                <h2 class="font-serif text-lg text-lagoon-950">Billets valides en attente</h2>

                @if ($attendus->isEmpty())
                    <p class="mt-3 rounded-xl bg-sand-50 px-4 py-6 text-center text-sm text-lagoon-800/50">Aucune réservation confirmée en attente d'embarquement.</p>
                @else
                    <ul class="mt-3 divide-y divide-sand-100 overflow-hidden rounded-xl bg-white ring-1 ring-lagoon-900/5">
                        @foreach ($attendus as $resa)
                            <li>
                                <a href="{{ route('billet', $resa->qrToken()) }}" class="flex items-center justify-between gap-4 px-4 py-3 transition hover:bg-sand-50">
                                    <span class="min-w-0">
                                        <span class="block text-sm font-medium text-lagoon-900">{{ $resa->nomComplet() }}</span>
                                        <span class="block truncate text-xs text-lagoon-800/45">{{ $resa->croisiere_libelle ?: 'Croisière à préciser' }}</span>
                                    </span>
                                    <span class="shrink-0 text-right">
                                        {{-- Le solde d'un acompte se règle sur le quai : l'agent doit le voir avant de laisser monter. --}}
                                        @if ($resa->resteAPayer() > 0)
                                            <span class="block rounded-lg bg-sunset-amber/25 px-2 py-0.5 text-[11px] font-bold text-lagoon-900">reste {{ number_format($resa->resteAPayer(), 0, ',', ' ') }} F</span>
                                        @endif
                                        <span class="mt-0.5 block font-mono text-xs text-lagoon-800/45">{{ $resa->reference }}</span>
                                    </span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>

        </div>
    </div>

@endsection
