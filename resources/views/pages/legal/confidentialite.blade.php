@extends('layouts.app')

@section('title', 'Politique de confidentialité | Sunset Tour')

@section('content')

    <x-legal-shell title="Politique de" accent="confidentialité" intro="Comment Sunset Tour collecte et protège vos données personnelles.">

        <x-legal-block titre="Données collectées">
            <p>Nous collectons uniquement les informations que vous nous transmettez via le formulaire de réservation, le formulaire de contact ou le webchat : nom, téléphone, email et détails de votre demande.</p>
            <p>Les échanges avec notre assistant, sur le webchat comme sur WhatsApp, sont conservés afin que notre équipe puisse reprendre votre demande et y répondre. Vous pouvez à tout moment demander leur suppression en nous écrivant.</p>
        </x-legal-block>

        <x-legal-block titre="Finalités">
            <p>Ces informations sont utilisées exclusivement pour :</p>
            <ul>
                <li>traiter et confirmer votre réservation ou votre demande ;</li>
                <li>vous recontacter au sujet de votre événement ;</li>
                <li>améliorer la qualité de nos services.</li>
            </ul>
        </x-legal-block>

        <x-legal-block titre="Partage des données">
            <p>Vos données ne sont <strong>partagées avec aucun tiers à des fins commerciales</strong>. Elles peuvent uniquement être transmises à un prestataire de paiement dans le cadre d'une transaction que vous initiez.</p>
        </x-legal-block>

        <x-legal-block titre="Conservation">
            <p>Vos données sont conservées le temps nécessaire au traitement de votre demande, puis archivées ou supprimées conformément à la réglementation applicable.</p>
        </x-legal-block>

        <x-legal-block titre="Vos droits">
            <p>Vous disposez d'un droit d'accès, de rectification et de suppression de vos données. Pour l'exercer, contactez-nous via la page <a href="{{ route('contact') }}">Contact</a>.</p>
        </x-legal-block>

    </x-legal-shell>

@endsection
