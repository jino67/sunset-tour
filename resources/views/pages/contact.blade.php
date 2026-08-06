@extends('layouts.app')

@section('title', 'Contact | Sunset Tour')

@section('content')

    <section class="bg-lagoon-900 pb-16 pt-36 text-sand-50">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <p class="text-sm font-medium uppercase tracking-[0.2em] text-sunset-amber">Contact</p>
            <h1 class="mt-3 font-serif text-4xl lg:text-5xl">Parlons-en</h1>
        </div>
    </section>

    <section class="bg-sand-50 py-16">
        <div class="mx-auto grid max-w-7xl gap-12 px-6 lg:grid-cols-2 lg:px-8">
            <div>
                {{-- TODO: brancher la soumission (mail / notification admin) --}}
                <form class="space-y-6 rounded-2xl bg-white p-8 shadow-sm ring-1 ring-lagoon-900/5">
                    <div>
                        <label for="nom" class="text-sm font-medium text-lagoon-900">Nom</label>
                        <input type="text" id="nom" name="nom" class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm" required>
                    </div>
                    <div>
                        <label for="email" class="text-sm font-medium text-lagoon-900">Email</label>
                        <input type="email" id="email" name="email" class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm" required>
                    </div>
                    <div>
                        <label for="message" class="text-sm font-medium text-lagoon-900">Message</label>
                        <textarea id="message" name="message" rows="4" class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm" required></textarea>
                    </div>
                    <button type="submit" class="gradient-sunset w-full rounded-full px-6 py-3 text-sm font-medium text-lagoon-950">Envoyer</button>
                </form>
            </div>

            <div class="space-y-8">
                <div>
                    <h2 class="font-serif text-xl text-lagoon-900">Coordonnées</h2>
                    {{-- TODO: remplacer par les vrais numéros/horaires du client --}}
                    <ul class="mt-4 space-y-2 text-sm text-lagoon-800/70">
                        <li>Cocody, Riviera Palmeraie, Abidjan, Côte d'Ivoire</li>
                        <li>+225 XX XX XX XX XX</li>
                        <li>Lun–Ven 08h00–17h30</li>
                    </ul>
                </div>
                <div>
                    <h2 class="font-serif text-xl text-lagoon-900">Réseaux</h2>
                    <ul class="mt-4 space-y-2 text-sm text-lagoon-800/70">
                        <li>Facebook</li>
                        <li>X (Twitter)</li>
                        <li>LinkedIn</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

@endsection
