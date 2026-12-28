@extends('layouts.espace')

@section('title', 'Accueil')

@section('content')
    <h1 class="font-serif text-3xl text-lagoon-950">Bonjour {{ $commercial->nom }}</h1>
    <p class="mt-1 text-sm text-lagoon-800/60">Que voulez-vous remplir ?</p>

    <div class="mt-6 grid gap-4 sm:grid-cols-2">
        @forelse ($formulaires as $f)
            <div class="flex flex-col rounded-xl bg-white p-5 shadow-sm ring-1 ring-lagoon-900/5">
                <h2 class="font-serif text-xl text-lagoon-950">{{ $f->titre }}</h2>
                <p class="mt-1 text-xs text-lagoon-800/60">
                    {{ $f->envoyees }} saisie{{ $f->envoyees > 1 ? 's' : '' }}
                    @if ($f->brouillons) · {{ $f->brouillons }} brouillon{{ $f->brouillons > 1 ? 's' : '' }} à terminer @endif
                </p>
                <div class="mt-4 flex flex-wrap gap-2 pt-1">
                    <a href="{{ route('espace.creer', $f) }}" class="gradient-sunset rounded-lg px-4 py-2.5 text-sm font-semibold text-lagoon-950">Nouvelle saisie</a>
                    <a href="{{ route('espace.saisies', ['formulaire' => $f->cle]) }}" class="rounded-lg border border-lagoon-900/15 px-4 py-2.5 text-sm font-medium text-lagoon-900">Voir mes saisies</a>
                </div>
            </div>
        @empty
            <p class="text-sm text-lagoon-800/60">Aucun document à remplir pour le moment.</p>
        @endforelse
    </div>

    @if ($relances)
        <section class="mt-10">
            <h2 class="font-serif text-xl text-lagoon-950">Mes relances</h2>
            <p class="mt-1 text-xs text-lagoon-800/60">Tirées de votre suivi commercial : le dernier échange de chaque client, s'il n'est ni abandonné ni confirmé.</p>
            <ul class="mt-4 divide-y divide-sand-100 overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-lagoon-900/5">
                @foreach ($relances as $r)
                    <li class="flex flex-wrap items-center justify-between gap-3 px-5 py-3 text-sm">
                        <span>
                            <span class="font-medium text-lagoon-900">{{ $r['saisie']->valeur('nom_du_client') ?: $r['saisie']->valeur('telephone_du_client') }}</span>
                            <span class="block text-xs text-lagoon-800/60">{{ $r['saisie']->valeur('prochaine_action') ?: $r['saisie']->valeur('statut_apres_lechange') }}</span>
                        </span>
                        <span class="flex items-center gap-3">
                            <span class="rounded-lg px-2.5 py-1 text-xs font-medium {{ $r['etat'] === 'En retard' ? 'bg-red-50 text-red-700' : ($r['etat'] === "Aujourd'hui" ? 'bg-sunset-amber/25 text-lagoon-950' : 'bg-lagoon-900/5 text-lagoon-800') }}">{{ $r['etat'] }} · {{ $r['date']->format('d/m') }}</span>
                            <a href="{{ route('espace.creer', ['formulaire' => 'suivi-commercial', 'telephone' => $r['saisie']->valeur('telephone_du_client'), 'nom' => $r['saisie']->valeur('nom_du_client')]) }}" class="text-xs font-medium text-lagoon-800 underline">Noter l'échange</a>
                        </span>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif

    @if ($promo)
        <section class="mt-10 rounded-xl bg-white p-5 shadow-sm ring-1 ring-lagoon-900/5">
            <div class="flex flex-wrap items-baseline justify-between gap-3">
                <h2 class="font-serif text-xl text-lagoon-950">Mon code promo</h2>
                <span class="font-mono text-lg font-bold tracking-wider text-lagoon-950">{{ $promo['code']->code }}</span>
            </div>
            <p class="mt-1 text-xs text-lagoon-800/60">{{ $promo['code']->reductionLibelle() }} · {{ $promo['code']->statutLibelle() }}. Lien à partager :</p>
            <p class="mt-1 break-all font-mono text-xs text-lagoon-900">{{ $promo['code']->lienReservation() }}</p>
            <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-3">
                <div class="rounded-lg bg-sand-50 p-3"><p class="text-xs text-lagoon-800/55">Réservations confirmées</p><p class="text-2xl font-semibold text-lagoon-950">{{ $promo['reservations'] }}</p></div>
                <div class="rounded-lg bg-sand-50 p-3"><p class="text-xs text-lagoon-800/55">Places vendues</p><p class="text-2xl font-semibold text-lagoon-950">{{ $promo['places_total'] }}</p></div>
                <div class="col-span-2 rounded-lg bg-sand-50 p-3 sm:col-span-1">
                    <p class="text-xs text-lagoon-800/55">Détail</p>
                    <p class="text-sm text-lagoon-900">{{ $promo['places'] ? collect($promo['places'])->map(fn ($n, $t) => $n.' '.$t)->implode(', ') : 'Pas encore de place vendue' }}</p>
                </div>
            </div>
            @if ($promo['derniere'])
                <p class="mt-3 text-xs text-lagoon-800/55">Dernière réservation le {{ $promo['derniere']->translatedFormat('d F Y') }}.</p>
            @endif
        </section>
    @endif

    @if ($dernieres->isNotEmpty())
        <section class="mt-10">
            <h2 class="font-serif text-xl text-lagoon-950">Mes dernières saisies</h2>
            @include('espace._liste', ['saisies' => $dernieres])
        </section>
    @endif
@endsection
