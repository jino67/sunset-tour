@extends('layouts.app')

@section('title', 'Mentions légales | Sunset Tour')

@section('content')
    <section class="bg-lagoon-900 pb-12 pt-36 text-sand-50">
        <div class="mx-auto max-w-4xl px-6 lg:px-8">
            <h1 class="font-serif text-3xl">Mentions légales</h1>
        </div>
    </section>
    <section class="bg-sand-50 py-16">
        <div class="prose prose-sm mx-auto max-w-4xl px-6 text-lagoon-800/80 lg:px-8">
            {{-- TODO: contenu à valider avec le client (RCCM, gérant, hébergeur définitif) --}}
            <p><strong>Éditeur du site</strong><br>GOOD FOR YOU SARL, Cocody, Riviera Palmeraie, Abidjan, Côte d'Ivoire<br>RCCM : CI-ABJ-03-2023-B12-06871<br>Représentée par M. Ouattara N'Ganon Husseyn, Gérant</p>
            <p><strong>Hébergement</strong><br>À compléter selon l'hébergeur retenu pour la mise en ligne.</p>
            <p><strong>Développement</strong><br>Site conçu et développé par KABORE Nebyinga Jures Orix Nickez.</p>
        </div>
    </section>
@endsection
