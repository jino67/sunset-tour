@extends('layouts.app')

@section('title', 'Conditions générales de vente | Sunset Tour')

@section('content')

    <x-legal-shell title="Conditions générales de" accent="vente" intro="Les conditions applicables à la réservation d'une croisière ou d'une privatisation Sunset Tour.">

        <x-legal-block titre="Objet">
            <p>Les présentes conditions régissent la réservation et la participation aux croisières lagunaires et prestations proposées par GOOD FOR YOU SARL sous la marque Sunset Tour.</p>
        </x-legal-block>

        <x-legal-block titre="Réservation">
            <p>Toute réservation est confirmée après validation des coordonnées du client et, le cas échéant, du paiement associé. Le nombre de places étant limité, une réservation n'est garantie qu'une fois confirmée par Sunset Tour.</p>
        </x-legal-block>

        <x-legal-block titre="Tarifs & paiement">
            <p>Les tarifs sont indiqués en francs CFA (FCFA), toutes taxes comprises. Le paiement s'effectue par Mobile Money (Orange Money, MTN Money, Wave) ou selon les modalités convenues avec un conseiller.</p>
        </x-legal-block>

        <x-legal-block titre="Annulation & remboursement">
            <p>Les conditions d'annulation et de remboursement sont précisées lors de la réservation. En cas d'annulation du fait de Sunset Tour (météo, force majeure), une nouvelle date ou un remboursement est proposé au client.</p>
        </x-legal-block>

        <x-legal-block titre="Déroulement & responsabilité">
            <p>Le client s'engage à respecter les consignes de sécurité à bord. Sunset Tour décline toute responsabilité en cas de force majeure affectant le déroulement d'une croisière, ainsi qu'en cas de non-respect des consignes par le client.</p>
        </x-legal-block>

        <x-legal-block titre="Réclamations">
            <p>Toute réclamation peut être adressée via la page <a href="{{ route('contact') }}">Contact</a> ou par téléphone. Nous nous engageons à y répondre dans les meilleurs délais.</p>
        </x-legal-block>

    </x-legal-shell>

@endsection
