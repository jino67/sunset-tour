<!DOCTYPE html>
<html lang="fr" data-theme="{{ \App\Models\Reglage::theme() }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        {{-- Espace privé : jamais indexé. --}}
        <meta name="robots" content="noindex, nofollow">
        <title>@yield('title', 'Espace commercial') | Sunset Tour</title>
        <link rel="icon" type="image/png" href="{{ asset('media/images/favicon.png') }}">
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=ephesis:400|poppins:400,500,600,700,800" rel="stylesheet" />
        {{-- La feuille de style du site seulement : aucune animation ici. --}}
        @vite(['resources/css/app.css'])
    </head>
    <body class="min-h-screen bg-sand-50 font-sans text-lagoon-900 antialiased">
        <header class="gradient-lagoon text-sand-50">
            <div class="mx-auto flex max-w-5xl flex-wrap items-center justify-between gap-4 px-5 py-4">
                <a href="{{ isset($commercial) ? route('espace.accueil') : route('espace.connexion') }}" class="flex items-center gap-3">
                    <img src="{{ asset('media/images/logo.png') }}" alt="Sunset Tour" class="h-10 w-auto">
                    <span class="border-l border-sand-50/20 pl-3 text-sm font-medium">Espace commercial</span>
                </a>
                @isset($commercial)
                    <nav class="flex flex-wrap items-center gap-1 text-sm">
                        <a href="{{ route('espace.accueil') }}" class="rounded-lg px-3 py-2 {{ request()->routeIs('espace.accueil') ? 'bg-sand-50/10 text-sunset-amber' : 'text-sand-50/80 hover:text-sand-50' }}">Accueil</a>
                        <a href="{{ route('espace.saisies') }}" class="rounded-lg px-3 py-2 {{ request()->routeIs('espace.saisies', 'espace.modifier') ? 'bg-sand-50/10 text-sunset-amber' : 'text-sand-50/80 hover:text-sand-50' }}">Mes saisies</a>
                        @php
                            // Pastille : fils non lus, et clients qui attendent un conseiller.
                            // Même compte que le back-office.
                            $conversationsATraiter = \App\Models\Conversation::where(fn ($q) => $q
                                ->where('lu', false)
                                ->orWhere(fn ($q) => $q->attendentUnConseiller()))
                                ->count();
                        @endphp
                        <a href="{{ route('espace.conversations.index') }}" class="inline-flex items-center gap-2 rounded-lg px-3 py-2 {{ request()->routeIs('espace.conversations.*') ? 'bg-sand-50/10 text-sunset-amber' : 'text-sand-50/80 hover:text-sand-50' }}">
                            Conversations
                            @if ($conversationsATraiter > 0)
                                <span class="rounded-lg bg-sunset-coral px-1.5 py-0.5 text-[11px] font-bold leading-none text-lagoon-950">{{ $conversationsATraiter }}</span>
                            @endif
                        </a>
                        <form method="POST" action="{{ route('espace.deconnexion') }}">
                            @csrf
                            <button type="submit" class="rounded-lg px-3 py-2 text-sand-50/80 hover:text-sand-50">Se déconnecter</button>
                        </form>
                    </nav>
                @endisset
            </div>
        </header>

        <main class="mx-auto max-w-5xl px-5 py-8">
            @if (session('espace_succes'))
                <p class="mb-6 rounded-xl border border-lagoongreen-600/20 bg-lagoongreen-600/10 px-5 py-3 text-sm font-medium text-lagoongreen-700">{{ session('espace_succes') }}</p>
            @endif
            @if (session('espace_message'))
                <p class="mb-6 rounded-xl border border-sand-200 bg-white px-5 py-3 text-sm text-lagoon-800">{{ session('espace_message') }}</p>
            @endif

            @yield('content')
        </main>

        @isset($commercial)
            {{--
                Déconnexion automatique : le serveur coupe la session après 30
                minutes sans activité. Cette page se recharge à ce moment-là,
                pour qu'un écran laissé ouvert n'affiche plus de saisies.
            --}}
            <script>
                (() => {
                    const delai = {{ \App\Http\Middleware\EspaceCommercial::INACTIVITE_SECONDES }} * 1000 + 5000;
                    let minuteur;
                    const armer = () => {
                        clearTimeout(minuteur);
                        minuteur = setTimeout(() => window.location.assign(@json(route('espace.accueil'))), delai);
                    };
                    // Taper dans un formulaire compte comme une activité : un signal
                    // part au plus toutes les 5 minutes, pour qu'une longue saisie
                    // ne soit pas perdue à l'enregistrement.
                    let dernierSignal = Date.now();
                    const activite = () => {
                        armer();
                        if (Date.now() - dernierSignal > 300000) {
                            dernierSignal = Date.now();
                            fetch(@json(route('espace.presence')), { headers: { Accept: 'application/json' } }).catch(() => {});
                        }
                    };
                    ['keydown', 'input'].forEach((e) => document.addEventListener(e, activite, { passive: true }));
                    armer();
                })();
            </script>
        @endisset
    </body>
</html>
