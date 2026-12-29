<!DOCTYPE html>
<html lang="fr" data-theme="{{ \App\Models\Reglage::theme() }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', 'Back-office') | Sunset Tour</title>
        <meta name="robots" content="noindex, nofollow">

        <link rel="icon" type="image/png" href="{{ asset('media/images/favicon.png') }}">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=fraunces:600,700|instrument-sans:400,500,600" rel="stylesheet" />

        <link href="https://fonts.bunny.net/css?family=ephesis:400" rel="stylesheet" />

        @vite(['resources/css/app.css'])

        <style>
            @keyframes fadeInScale {
                0% { opacity: 0; transform: scale(0.98); }
                100% { opacity: 1; transform: scale(1); }
            }
            .animate-fade-in {
                animation: fadeInScale 0.4s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            }
        </style>
    </head>
    <body class="min-h-screen bg-sand-100 text-lagoon-900 font-sans antialiased lg:flex lg:justify-center lg:p-6">

        <aside class="flex flex-col bg-lagoon-950 px-6 py-4 text-sand-50 shadow-2xl lg:w-64 lg:shrink-0 lg:items-stretch lg:justify-start lg:rounded-xl lg:border lg:border-sand-50/10 lg:py-8 lg:shadow-[0_20px_40px_-15px_rgba(0,0,0,0.3)] z-20 lg:sticky lg:top-6 lg:max-h-[calc(100vh-3rem)] lg:overflow-hidden">

            <div class="flex items-center justify-between lg:block">
                <a href="{{ route('admin.dashboard') }}" class="group flex items-center gap-3 transition-transform hover:-translate-y-0.5">
                    <img src="{{ asset('media/images/logo.png') }}" alt="Sunset Tour" class="h-10 w-auto drop-shadow-md">
                    <span class="rounded-md bg-white/5 px-2 py-1 text-[10px] font-sans font-medium uppercase tracking-[0.2em] text-sunset-amber/80 backdrop-blur-sm transition-colors group-hover:bg-white/10">Back-office</span>
                </a>

                {{--
                    Le bouton n'existe que sous `lg`, la ou le menu lateral
                    n'est pas affiche. Au-dessus, la barre est toujours la et
                    le bouton n'aurait rien a ouvrir.
                --}}
                <button
                    type="button"
                    data-menu-admin-bouton
                    aria-expanded="false"
                    aria-controls="menu-admin"
                    class="group relative inline-flex h-11 w-11 items-center justify-center rounded-xl border border-sand-50/20 bg-sand-50/5 transition-colors hover:border-sunset-amber/60 lg:hidden"
                >
                    <span class="sr-only">Ouvrir le menu du back-office</span>
                    <span class="relative flex h-3.5 w-5 flex-col items-center justify-between">
                        <span class="h-[1.5px] w-full origin-center rounded-full bg-sand-50 transition-all duration-300 ease-out group-aria-expanded:translate-y-[6.5px] group-aria-expanded:rotate-45"></span>
                        <span class="h-[1.5px] w-full rounded-full bg-sunset-amber transition-all duration-200 ease-out group-aria-expanded:scale-x-0 group-aria-expanded:opacity-0"></span>
                        <span class="h-[1.5px] w-full origin-center rounded-full bg-sand-50 transition-all duration-300 ease-out group-aria-expanded:-translate-y-[6.5px] group-aria-expanded:-rotate-45"></span>
                    </span>
                </button>
            </div>

            {{--
                `hidden` par defaut, deplie par `data-open`. Au-dessus de `lg`
                il reprend sa disposition laterale et le drapeau n'a plus
                d'effet. `lg:min-h-0` reste indispensable : sans lui un enfant
                flex refuse de descendre sous la hauteur de son contenu et ne
                defile jamais.

                Chaque entree porte `shrink-0`. Sans lui, quand la liste depasse
                la hauteur de l'ecran, le navigateur ecrase les entrees au lieu
                de faire defiler le menu : leur `overflow-hidden` leur permet de
                descendre sous la hauteur de leur contenu, et un libelle sur deux
                lignes (« Ils nous font confiance ») se retrouve coupe.
            --}}
            <nav
                id="menu-admin"
                data-menu-admin
                data-open="false"
                class="scrollbar-discret hidden gap-2 text-sm data-[open=true]:mt-4 data-[open=true]:flex data-[open=true]:max-h-[70vh] data-[open=true]:flex-col data-[open=true]:overflow-y-auto lg:mt-12 lg:flex lg:max-h-none lg:min-h-0 lg:flex-1 lg:flex-col lg:overflow-y-auto lg:pr-1.5"
            >
                <div class="mb-2 px-3 text-xs font-semibold uppercase tracking-wider text-sand-50/40">Menu Principal</div>
                @php
                    $adminLinks = [
                        'admin.dashboard' => ['label' => 'Tableau de bord', 'icon' => 'compass'],
                        'admin.reservations.index' => ['label' => 'Réservations', 'icon' => 'buoy'],
                        'admin.privatisations.index' => ['label' => 'Privatisations', 'icon' => 'sun', 'aide' => 'Demandes de proforma'],
                        'admin.evenements.index' => ['label' => 'Événements', 'icon' => 'calendar', 'aide' => 'Participants par sortie, listes à télécharger'],
                        'admin.embarquement.index' => ['label' => 'Embarquement', 'icon' => 'ticket'],
                        'admin.espace.saisies.index' => ['label' => 'Espace commercial', 'icon' => 'briefcase', 'aide' => 'Saisies, comptes et formulaires des commerciaux', 'actif' => 'admin.espace.*'],
                        'admin.codes-promo.index' => ['label' => 'Codes promo', 'icon' => 'tag', 'aide' => 'Codes, bénéficiaires et statistiques', 'actif' => 'admin.codes-promo.*'],
                        'admin.clients.index' => ['label' => 'Clients', 'icon' => 'users'],
                        'admin.prospects.index' => ['label' => 'Contacts QR', 'icon' => 'pin'],
                        'admin.messages.index' => ['label' => 'Messages', 'icon' => 'mail'],
                        'admin.conversations.index' => ['label' => 'Conversations', 'icon' => 'mail', 'aide' => "Échanges de l'assistant, webchat et WhatsApp"],
                        'admin.croisieres.index' => ['label' => 'Croisières', 'icon' => 'wheel'],
                        'admin.offres.index' => ['label' => 'Offres', 'icon' => 'sail'],
                        'admin.bateaux.index' => ['label' => 'Flotte', 'icon' => 'boat'],
                        'admin.photos.index' => ['label' => 'Photos des pages', 'icon' => 'wave', 'aide' => 'Visuels de Vie à bord et Privatisation'],
                        'admin.albums.index' => ['label' => 'Galerie', 'icon' => 'camera', 'aide' => 'Albums de soirée, onglet Galerie du site'],
                        'admin.articles.index' => ['label' => 'Blog', 'icon' => 'blog'],
                        'admin.categories.index' => ['label' => 'Catégories', 'icon' => 'blocks'],
                        'admin.heros.index' => ['label' => 'Bannières', 'icon' => 'sun'],
                        'admin.contenus.index' => ['label' => 'Contenus', 'icon' => 'blocks'],
                        'admin.references.index' => ['label' => 'Ils nous font confiance', 'icon' => 'users', 'aide' => "Clients et partenaires affichés sur l'accueil"],
                        'admin.reglages.index' => ['label' => 'Réglages', 'icon' => 'gear'],
                    ];
                    $messagesNonLus = \App\Models\MessageContact::where('lu', false)->count();
                    $prospectsNonLus = \App\Models\Prospect::nonLus()->count();
                    $privatisationsNonLues = \App\Models\DemandePrivatisation::where('lu', false)->count();
                    // Un client qui attend un conseiller reste compté tant que
                    // personne ne lui a répondu, même si le fil a été ouvert.
                    $conversationsNonLues = \App\Models\Conversation::where(fn ($q) => $q
                        ->where('lu', false)
                        ->orWhere(fn ($q) => $q->attendentUnConseiller()))
                        ->count();
                @endphp
                @foreach ($adminLinks as $routeName => $link)
                    <a
                        href="{{ route($routeName) }}"
                        @isset($link['aide']) title="{{ $link['aide'] }}" @endisset
                        class="group relative flex shrink-0 items-center gap-3 overflow-hidden rounded-xl px-3 py-2.5 font-medium transition-all duration-300 {{ request()->routeIs($link['actif'] ?? $routeName.'*') ? 'text-sunset-amber' : 'text-sand-50/70 hover:text-sand-50' }}"
                    >
                        @if(request()->routeIs($link['actif'] ?? $routeName.'*'))
                            <span class="absolute inset-0 rounded-xl bg-gradient-to-r from-sunset-amber/15 to-transparent"></span>
                            <span class="absolute left-0 top-1/4 h-1/2 w-1 rounded-r-full bg-sunset-amber"></span>
                        @endif
                        <span class="relative z-10 grid h-8 w-8 shrink-0 place-items-center rounded-lg transition-colors {{ request()->routeIs($link['actif'] ?? $routeName.'*') ? 'bg-sunset-amber/15 text-sunset-amber' : 'bg-white/5 text-sand-50/50 group-hover:text-sand-50' }}">
                            <x-nav-icon :name="$link['icon']" class="h-4 w-4" />
                        </span>
                        <span class="relative z-10 min-w-0 leading-tight transition-transform duration-300 group-hover:translate-x-0.5">{{ $link['label'] }}</span>
                        @if ($routeName === 'admin.prospects.index' && $prospectsNonLus > 0)
                            <span class="relative z-10 ml-auto grid h-5 min-w-[1.25rem] place-items-center rounded-lg bg-sunset-amber px-1.5 text-[10px] font-bold text-lagoon-950">{{ $prospectsNonLus }}</span>
                        @endif
                        @if ($routeName === 'admin.messages.index' && $messagesNonLus > 0)
                            <span class="relative z-10 ml-auto grid h-5 min-w-[1.25rem] place-items-center rounded-lg bg-sunset-amber px-1.5 text-[10px] font-bold text-lagoon-950">{{ $messagesNonLus }}</span>
                        @endif
                        @if ($routeName === 'admin.privatisations.index' && $privatisationsNonLues > 0)
                            <span class="relative z-10 ml-auto grid h-5 min-w-[1.25rem] place-items-center rounded-lg bg-sunset-amber px-1.5 text-[10px] font-bold text-lagoon-950">{{ $privatisationsNonLues }}</span>
                        @endif
                        @if ($routeName === 'admin.conversations.index' && $conversationsNonLues > 0)
                            <span class="relative z-10 ml-auto grid h-5 min-w-[1.25rem] place-items-center rounded-lg bg-sunset-amber px-1.5 text-[10px] font-bold text-lagoon-950">{{ $conversationsNonLues }}</span>
                        @endif
                    </a>
                @endforeach

                <div class="mt-8 mb-2 px-3 text-xs font-semibold uppercase tracking-wider text-sand-50/40">Système</div>

                <a href="{{ route('admin.compte.edit') }}" class="group flex shrink-0 items-center justify-between rounded-xl px-4 py-2.5 font-medium transition-all duration-300 hover:bg-white/5 {{ request()->routeIs('admin.compte.*') ? 'text-sunset-amber' : 'text-sand-50/60 hover:text-sand-50' }}">
                    <span>Mon compte</span>
                </a>

                <a href="{{ route('accueil') }}" target="_blank" class="group flex shrink-0 items-center justify-between rounded-xl px-4 py-2.5 font-medium text-sand-50/60 transition-all duration-300 hover:bg-white/5 hover:text-sand-50">
                    <span>Voir le site</span>
                    <span class="opacity-0 transition-all duration-300 group-hover:translate-x-1 group-hover:opacity-100">↗</span>
                </a>

                <form method="POST" action="{{ route('admin.logout') }}" class="mt-1 shrink-0">
                    @csrf
                    <button type="submit" class="w-full rounded-xl px-4 py-2.5 text-left font-medium text-sand-50/60 transition-all duration-300 hover:bg-red-500/10 hover:text-red-400">
                        Déconnexion
                    </button>
                </form>
            </nav>
        </aside>

        {{--
            Script en ligne : le back-office ne charge pas le bundle JS du site,
            et recompiler tout Vite pour un bouton de menu n'aurait pas de sens.
        --}}
        <script>
            (function () {
                var bouton = document.querySelector('[data-menu-admin-bouton]');
                var menu = document.querySelector('[data-menu-admin]');
                if (!bouton || !menu) return;

                bouton.addEventListener('click', function () {
                    var ouvert = menu.getAttribute('data-open') === 'true';
                    menu.setAttribute('data-open', ouvert ? 'false' : 'true');
                    bouton.setAttribute('aria-expanded', ouvert ? 'false' : 'true');
                });
            })();
        </script>

        <div class="flex-1 lg:ml-6 lg:max-w-[calc(100%-17rem)]">
            <main class="animate-fade-in mx-auto w-full rounded-xl bg-white px-6 py-10 shadow-[0_8px_30px_rgb(0,0,0,0.04)] lg:min-h-[calc(100vh-3rem)] lg:px-12 lg:py-12 border border-sand-100">

                @if (session('status'))
                    <div class="mb-8 flex items-center gap-3 rounded-xl border border-lagoongreen-600/20 bg-lagoongreen-600/10 px-5 py-4 text-sm font-medium text-lagoongreen-700 shadow-sm animate-fade-in">
                        <svg class="h-5 w-5 text-lagoongreen-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-8 rounded-xl border border-red-200 bg-red-50/50 p-5 text-sm text-red-700 shadow-sm animate-fade-in">
                        <div class="flex items-center gap-2 font-semibold mb-2">
                            <svg class="h-5 w-5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Oups, une erreur est survenue :
                        </div>
                        <ul class="list-inside list-disc space-y-1 text-red-600/90 ml-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="flex flex-wrap items-end justify-between gap-4 border-b border-sand-100 pb-6">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-lagoon-800">Back-office · {{ now()->translatedFormat('l d F Y') }}</p>
                        <h1 class="mt-1 font-serif text-3xl font-medium tracking-tight text-lagoon-950">@yield('heading')</h1>
                    </div>
                    @auth
                        <p class="hidden text-sm text-lagoon-800/50 sm:block">Ravi de vous revoir, <span class="font-medium text-lagoon-900">{{ Auth::user()->name }}</span> <span class="font-script text-xl text-lagoon-800">à bord</span></p>
                    @endauth
                </div>

                <div class="mt-8">
                    @yield('content')
                </div>
            </main>
        </div>
    </body>
</html>