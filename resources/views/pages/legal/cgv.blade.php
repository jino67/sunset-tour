@extends('layouts.app')

@section('title', 'Conditions générales de vente | Sunset Tour')

@section('content')
    <section class="bg-lagoon-900 pb-12 pt-36 text-sand-50">
        <div class="mx-auto max-w-4xl px-6 lg:px-8">
            <h1 class="font-serif text-3xl">Conditions générales de vente</h1>
        </div>
    </section>
    <section class="bg-sand-50 py-16">
        <div class="prose prose-sm mx-auto max-w-4xl px-6 text-lagoon-800/80 lg:px-8">
            {{-- TODO: CGV complètes à rédiger avec le client (réservation, annulation, remboursement, responsabilité) --}}
            <p><strong>Réservation</strong><br>Toute réservation est confirmée après validation des coordonnées du client et, le cas échéant, du paiement associé.</p>
            <p><strong>Annulation</strong><br>Les conditions d'annulation et de remboursement seront précisées lors de la réservation.</p>
            <p><strong>Responsabilité</strong><br>Sunset Tour décline toute responsabilité en cas de force majeure affectant le déroulement d'une croisière.</p>
        </div>
    </section>
@endsection
