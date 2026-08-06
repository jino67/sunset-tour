@extends('layouts.app')

@section('title', 'Politique de confidentialité | Sunset Tour')

@section('content')
    <section class="bg-lagoon-900 pb-12 pt-36 text-sand-50">
        <div class="mx-auto max-w-4xl px-6 lg:px-8">
            <h1 class="font-serif text-3xl">Politique de confidentialité</h1>
        </div>
    </section>
    <section class="bg-sand-50 py-16">
        <div class="prose prose-sm mx-auto max-w-4xl px-6 text-lagoon-800/80 lg:px-8">
            {{-- TODO: politique complète à rédiger (données collectées via réservation/webchat/WhatsApp, durée de conservation) --}}
            <p>Les informations transmises via le formulaire de réservation ou de contact sont utilisées exclusivement pour le traitement de votre demande par Sunset Tour et ne sont partagées avec aucun tiers à des fins commerciales.</p>
            <p>Pour toute question relative à vos données, vous pouvez nous contacter via la page <a href="{{ route('contact') }}" class="underline">Contact</a>.</p>
        </div>
    </section>
@endsection
