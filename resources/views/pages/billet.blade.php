@extends('layouts.app')

@section('title', 'Billet '.$reservation->reference.' | Sunset Tour')

@section('robots')
    <meta name="robots" content="noindex, nofollow">
@endsection

@php
    $embarque = $reservation->estEmbarque();
    $confirmee = $reservation->statut === 'confirmee';
    $annulee = $reservation->statut === 'annulee';

    // Trois états possibles, et un seul message par état : à quai, l'agent doit
    // pouvoir trancher d'un coup d'œil, sans lire une fiche.
    if ($annulee) {
        $etat = ['ton' => 'rouge', 'titre' => 'Billet annulé', 'detail' => 'Cette réservation a été annulée.'];
    } elseif ($embarque) {
        $etat = ['ton' => 'rouge', 'titre' => 'Billet déjà utilisé', 'detail' => 'Embarquement validé le '.$reservation->embarque_le->translatedFormat('d/m/Y à H\hi').($reservation->embarque_par ? ' par '.$reservation->embarque_par : '').'.'];
    } elseif ($confirmee) {
        $etat = ['ton' => 'vert', 'titre' => 'Billet valide', 'detail' => 'Présentez ce code à l\'embarquement.'];
    } else {
        $etat = ['ton' => 'ambre', 'titre' => 'En attente de confirmation', 'detail' => 'Votre place sera validée après confirmation par notre équipe.'];
    }

    $tons = [
        'vert' => ['fond' => 'bg-lagoongreen-600/12', 'texte' => 'text-lagoongreen-700', 'filet' => 'ring-lagoongreen-600/25', 'pastille' => 'bg-lagoongreen-600'],
        'rouge' => ['fond' => 'bg-red-500/10', 'texte' => 'text-red-600', 'filet' => 'ring-red-500/25', 'pastille' => 'bg-red-500'],
        'ambre' => ['fond' => 'bg-sunset-amber/12', 'texte' => 'text-sunset-amber', 'filet' => 'ring-sunset-amber/30', 'pastille' => 'bg-sunset-amber'],
    ][$etat['ton']];

    $details = array_filter([
        'Croisière' => $reservation->croisiere_libelle,
        'Embarquement' => $reservation->croisiere?->lieu_depart,
        'Participants' => $reservation->nombre_personnes.' personne'.($reservation->nombre_personnes > 1 ? 's' : ''),
        'Montant' => $reservation->montant ? number_format($reservation->montant, 0, ',', ' ').' FCFA' : null,
    ]);
@endphp

@section('content')

    <section class="gradient-lagoon pb-16 pt-36 text-sand-50">
        <div class="mx-auto max-w-2xl px-6 lg:px-8">
            <p class="text-sm font-medium uppercase tracking-[0.2em] text-sunset-amber">Billet d'embarquement</p>
            <h1 class="mt-3 font-serif text-4xl lg:text-5xl">{{ $reservation->nom }}</h1>
        </div>
    </section>

    <section class="gradient-sand py-20">
        <div class="mx-auto max-w-2xl px-6 lg:px-8">

            <div class="overflow-hidden rounded-[2rem] bg-white shadow-card ring-1 ring-lagoon-900/5">

                <div class="flex items-center gap-3 px-8 py-5 {{ $tons['fond'] }}">
                    <span class="h-2.5 w-2.5 shrink-0 rounded-full {{ $tons['pastille'] }}"></span>
                    <div>
                        <p class="font-serif text-lg {{ $tons['texte'] }}">{{ $etat['titre'] }}</p>
                        <p class="mt-0.5 text-sm text-lagoon-800/60">{{ $etat['detail'] }}</p>
                    </div>
                </div>

                <div class="border-t border-sand-100 px-8 py-8 text-center">
                    @if ($qrDataUri && ! $embarque && ! $annulee)
                        <img
                            src="{{ $qrDataUri }}"
                            alt="QR code du billet {{ $reservation->reference }}"
                            class="mx-auto h-56 w-56 rounded-xl ring-1 ring-lagoon-900/10"
                        >
                    @elseif ($qrDataUri)
                        <img
                            src="{{ $qrDataUri }}"
                            alt="QR code du billet {{ $reservation->reference }}"
                            class="mx-auto h-56 w-56 rounded-xl opacity-25 ring-1 ring-lagoon-900/10 grayscale"
                        >
                    @endif

                    <p class="mt-6 text-xs font-semibold uppercase tracking-[0.2em] text-lagoon-800/40">Référence</p>
                    <p class="mt-1 font-mono text-2xl font-bold tracking-[0.15em] text-lagoon-950">{{ $reservation->reference }}</p>
                </div>

                <dl class="border-t border-sand-100 px-8 py-6 text-sm">
                    @foreach ($details as $etiquette => $valeur)
                        <div class="flex items-start justify-between gap-6 border-b border-sand-100 py-3 last:border-b-0">
                            <dt class="text-lagoon-800/50">{{ $etiquette }}</dt>
                            <dd class="text-right font-medium text-lagoon-900">{{ $valeur }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>

            @auth
                {{-- Vue équipe : le même QR sert au client et au contrôle à quai.
                     Les coordonnées et le bouton n'apparaissent qu'ici. --}}
                <div class="mt-8 rounded-[1.75rem] border border-lagoon-900/10 bg-white p-7 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-sunset-coral">Contrôle à l'embarquement</p>

                    @if (session('success'))
                        <p class="mt-4 rounded-xl bg-lagoongreen-600/10 px-4 py-3 text-sm text-lagoongreen-700 ring-1 ring-lagoongreen-600/15">{{ session('success') }}</p>
                    @endif

                    @error('embarquement')
                        <p class="mt-4 rounded-xl bg-red-500/10 px-4 py-3 text-sm text-red-600 ring-1 ring-red-500/20">{{ $message }}</p>
                    @enderror

                    <dl class="mt-5 space-y-2 text-sm">
                        <div class="flex justify-between gap-6">
                            <dt class="text-lagoon-800/50">Téléphone</dt>
                            <dd><a href="tel:{{ preg_replace('/[^0-9+]/', '', $reservation->telephone) }}" class="font-medium text-sunset-coral">{{ $reservation->telephone }}</a></dd>
                        </div>
                        @if ($reservation->email)
                            <div class="flex justify-between gap-6">
                                <dt class="text-lagoon-800/50">Email</dt>
                                <dd class="font-medium text-lagoon-900">{{ $reservation->email }}</dd>
                            </div>
                        @endif
                        <div class="flex justify-between gap-6">
                            <dt class="text-lagoon-800/50">Statut</dt>
                            <dd><span class="rounded-full px-2.5 py-0.5 text-xs font-medium {{ $reservation->statutBadge() }}">{{ $reservation->statutLibelle() }}</span></dd>
                        </div>
                    </dl>

                    <div class="mt-6 flex flex-wrap items-center gap-3">
                        @if ($embarque)
                            <form method="POST" action="{{ route('admin.embarquement.annuler', $reservation) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-full border border-lagoon-900/15 px-5 py-2.5 text-sm font-medium text-lagoon-800 transition-colors hover:bg-lagoon-900/5">
                                    Annuler l'embarquement
                                </button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('admin.embarquement.valider', $reservation) }}">
                                @csrf
                                <button type="submit" class="gradient-sunset rounded-full px-7 py-3 text-sm font-semibold text-lagoon-950">
                                    Valider l'embarquement
                                </button>
                            </form>
                        @endif

                        <a href="{{ route('admin.reservations.show', $reservation) }}" class="text-sm font-medium text-sunset-coral hover:underline">Ouvrir la fiche</a>
                        <a href="{{ route('admin.embarquement.index') }}" class="text-sm font-medium text-lagoon-800/60 hover:underline">Scanner un autre billet</a>
                    </div>
                </div>
            @endauth

            <p class="mt-8 text-center text-sm text-lagoon-800/55">
                Une question ? <a href="{{ route('contact') }}" class="font-medium text-sunset-coral hover:underline">Contactez-nous</a>
                ou appelez le <a href="tel:+2252735957572" class="font-medium text-sunset-coral hover:underline">+225 27 35 95 75 72</a>.
            </p>

        </div>
    </section>

@endsection
