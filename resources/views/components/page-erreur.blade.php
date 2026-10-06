@props([
    'code' => '404',
    'titre' => 'Page introuvable',
    'message' => '',
])

{{--
    Corps commun aux pages d'erreur « douces » : celles où le site tourne
    normalement et où seule la page demandée pose problème. Le visiteur garde
    donc le menu et le pied de page, et repart en un clic.

    Les erreurs serveur (500, 503) n'utilisent PAS ce composant : si la base ou
    la configuration sont en panne, le layout lui-même ne peut pas se rendre.
--}}
<section class="gradient-lagoon relative overflow-hidden pb-24 pt-36 text-sand-50">
    <div class="relative z-10 mx-auto max-w-3xl px-6 text-center lg:px-8">

        <p class="font-serif text-7xl leading-none text-sunset-amber lg:text-8xl">{{ $code }}</p>

        <h1 class="mt-6 font-serif text-3xl lg:text-4xl">{{ $titre }}</h1>

        @if ($message)
            <p class="mx-auto mt-4 max-w-xl text-sand-50/70">{{ $message }}</p>
        @endif

        <div class="mt-10 flex flex-wrap items-center justify-center gap-3">
            <a href="{{ route('accueil') }}" class="gradient-sunset rounded-lg px-7 py-3 text-sm font-semibold text-lagoon-950">
                Retour à l'accueil
            </a>
            <a href="{{ route('contact') }}" class="rounded-lg border border-sand-50/20 px-7 py-3 text-sm font-medium text-sand-50 transition-colors hover:bg-sand-50/10">
                Nous contacter
            </a>
        </div>

        {{ $slot }}
    </div>
</section>

<section class="gradient-sand py-20">
    <div class="mx-auto max-w-5xl px-6 lg:px-8">
        <p class="text-center text-xs font-semibold uppercase tracking-[0.2em] text-lagoon-800">Ce que vous cherchiez, peut-être</p>

        @php
            // Une page retirée en back-office ne doit pas être proposée ici :
            // le visiteur retomberait sur la même erreur.
            $pistes = collect([
                ['route' => 'nos-croisieres', 'titre' => 'Nos Croisières', 'detail' => 'Les prochaines dates'],
                ['route' => 'nos-offres', 'titre' => 'Nos Offres', 'detail' => 'Les formules PASS'],
                ['route' => 'privatisation', 'titre' => 'Privatisation', 'detail' => 'Votre événement sur l\'eau'],
                ['route' => 'reservation', 'titre' => 'Réserver', 'detail' => 'En trois étapes'],
            ])->filter(fn ($p) => \App\Models\Reglage::pageVisible($p['route']));
        @endphp

        <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($pistes as $piste)
                <a href="{{ route($piste['route']) }}" class="rounded-xl bg-white p-5 shadow-card ring-1 ring-lagoon-900/5 transition hover:ring-sunset-coral">
                    <span class="block font-serif text-lg text-lagoon-950">{{ $piste['titre'] }}</span>
                    <span class="mt-1 block text-sm text-lagoon-800/60">{{ $piste['detail'] }}</span>
                </a>
            @endforeach
        </div>
    </div>
</section>
