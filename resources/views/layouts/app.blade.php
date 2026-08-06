<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', 'Sunset Tour | Croisières lagunaires à Abidjan')</title>
        <meta name="description" content="@yield('description', 'Croisières lagunaires festives et exclusives sur la lagune Ébrié, Abidjan, Assinie, Jacqueville. Sunset Tour, référence depuis 2023.')">

        <link rel="icon" type="image/png" href="{{ asset('media/images/favicon.png') }}">
        <link rel="apple-touch-icon" href="{{ asset('media/images/favicon.png') }}">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=fraunces:500,600,600i,700|instrument-sans:400,500,600" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-sand-50 text-lagoon-900 font-sans antialiased">
        <x-preloader />
        <x-page-transition />
        <x-webchat />
        <x-custom-cursor />

        <a href="#contenu" class="sr-only focus:not-sr-only focus:absolute focus:z-50 focus:bg-white focus:px-4 focus:py-2">Aller au contenu</a>

        <div data-barba="wrapper">

        <header class="fixed inset-x-0 top-0 z-40 bg-lagoon-900/90 backdrop-blur-sm text-sand-50">
            <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4 lg:px-8">
                <a href="{{ route('accueil') }}" class="flex items-center">
                    <img src="{{ asset('media/images/logo.png') }}" alt="Sunset Tour" class="h-14 w-auto lg:h-16">
                </a>

                <nav class="hidden items-center gap-1 rounded-full border border-sand-50/10 bg-sand-50/5 p-1.5 text-sm lg:flex">
                    @php
                        $navLinks = [
                            'presentation' => ['label' => 'Présentation', 'icon' => 'compass'],
                            'nos-croisieres' => ['label' => 'Nos Croisières', 'icon' => 'wheel'],
                            'nos-offres' => ['label' => 'Nos Offres', 'icon' => 'sail'],
                            'vie-a-bord' => ['label' => 'Vie à bord', 'icon' => 'wave'],
                            'privatisation' => ['label' => 'Privatisation', 'icon' => 'anchor'],
                            'flotte' => ['label' => 'Flotte', 'icon' => 'boat'],
                            'contact' => ['label' => 'Contact', 'icon' => 'buoy'],
                        ];
                    @endphp
                    @foreach ($navLinks as $routeName => $nav)
                        <a
                            href="{{ route($routeName) }}"
                            data-nav-link
                            class="group relative isolate rounded-full px-3 py-2 transition hover:text-sunset-amber {{ request()->routeIs($routeName) ? 'text-sunset-amber' : '' }}"
                        >
                            <span class="pointer-events-none absolute inset-0 -z-10 rounded-full bg-sand-50/0 transition duration-300 ease-out group-hover:bg-sand-50/10"></span>
                            <span class="pointer-events-none absolute inset-0 -z-10 flex scale-75 items-center justify-center text-sunset-amber opacity-0 transition duration-300 ease-out group-hover:scale-125 group-hover:opacity-[0.18]">
                                <x-nav-icon :name="$nav['icon']" class="h-7 w-7" />
                            </span>
                            {{ $nav['label'] }}
                        </a>
                    @endforeach
                </nav>

                <a
                    href="{{ route('reservation') }}"
                    class="gradient-sunset hidden rounded-full px-5 py-2 text-sm font-medium text-lagoon-950 lg:inline-block"
                >
                    Réserver
                </a>

                <button
                    type="button"
                    data-mobile-menu-toggle
                    class="group relative inline-flex h-11 w-11 items-center justify-center rounded-full border border-sand-50/30 transition hover:border-sunset-amber lg:hidden"
                    aria-expanded="false"
                    aria-controls="menu-mobile"
                >
                    <span class="sr-only">Ouvrir le menu</span>
                    <span class="relative flex h-3.5 w-5 flex-col items-center justify-between">
                        <span class="h-[1.5px] w-full rounded-full bg-sand-50 transition-all duration-300 ease-out origin-center group-aria-expanded:translate-y-[6.5px] group-aria-expanded:rotate-45"></span>
                        <span class="h-[1.5px] w-full rounded-full bg-sunset-amber transition-all duration-200 ease-out group-aria-expanded:scale-x-0 group-aria-expanded:opacity-0"></span>
                        <span class="h-[1.5px] w-full rounded-full bg-sand-50 transition-all duration-300 ease-out origin-center group-aria-expanded:-translate-y-[6.5px] group-aria-expanded:-rotate-45"></span>
                    </span>
                </button>
            </div>

            <nav id="menu-mobile" data-mobile-menu class="hidden flex-col gap-1 border-t border-sand-50/10 px-6 pb-6 pt-2 lg:hidden">
                @foreach ($navLinks as $routeName => $nav)
                    <a href="{{ route($routeName) }}" data-nav-link class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm hover:bg-sand-50/10 {{ request()->routeIs($routeName) ? 'text-sunset-amber' : '' }}">
                        <x-nav-icon :name="$nav['icon']" class="h-4 w-4 text-sunset-amber" />
                        {{ $nav['label'] }}
                    </a>
                @endforeach
                <a href="{{ route('reservation') }}" class="gradient-sunset mt-2 rounded-full px-4 py-2 text-center text-sm font-medium text-lagoon-950">
                    Réserver
                </a>
            </nav>
        </header>

        <main id="contenu" data-barba="container" data-barba-namespace="{{ Route::currentRouteName() }}">
            @yield('content')
        </main>

        <footer class="bg-lagoon-950 text-sand-50/80">
            <div class="mx-auto grid max-w-7xl gap-10 px-6 py-16 lg:grid-cols-4 lg:px-8">
                <div>
                    <img src="{{ asset('media/images/logo.png') }}" alt="Sunset Tour" class="h-16 w-auto">
                    <p class="mt-3 text-sm leading-relaxed">
                        Croisières lagunaires festives et exclusives sur la lagune Ébrié, Abidjan, Assinie, Jacqueville. Référence depuis 2023.
                    </p>
                </div>

                <div>
                    <p class="text-sm font-medium text-sand-50">Explorer</p>
                    <ul class="mt-3 space-y-2 text-sm">
                        <li><a href="{{ route('nos-croisieres') }}" class="hover:text-sunset-amber">Nos Croisières</a></li>
                        <li><a href="{{ route('nos-offres') }}" class="hover:text-sunset-amber">Nos Offres</a></li>
                        <li><a href="{{ route('privatisation') }}" class="hover:text-sunset-amber">Privatisation</a></li>
                        <li><a href="{{ route('flotte') }}" class="hover:text-sunset-amber">Flotte</a></li>
                    </ul>
                </div>

                <div>
                    <p class="text-sm font-medium text-sand-50">Contact</p>
                    <ul class="mt-3 space-y-2 text-sm">
                        <li>Cocody, Abidjan, Côte d'Ivoire</li>
                        <li><a href="tel:+2252735957572" class="hover:text-sunset-amber">+225 27 35 95 75 72</a></li>
                        <li><a href="tel:+2250758783093" class="hover:text-sunset-amber">+225 07 58 78 30 93</a></li>
                        <li><a href="tel:+2250789127702" class="hover:text-sunset-amber">+225 07 89 12 77 02</a></li>
                        <li>Lun–Ven 08h00–17h30</li>
                    </ul>
                </div>

                <div>
                    <p class="text-sm font-medium text-sand-50">Légal</p>
                    <ul class="mt-3 space-y-2 text-sm">
                        <li><a href="{{ route('mentions-legales') }}" class="hover:text-sunset-amber">Mentions légales</a></li>
                        <li><a href="{{ route('cgv') }}" class="hover:text-sunset-amber">CGV</a></li>
                        <li><a href="{{ route('confidentialite') }}" class="hover:text-sunset-amber">Confidentialité</a></li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-sand-50/10 px-6 py-6 text-center text-xs text-sand-50/50">
                © {{ date('Y') }} Sunset Tour, GOOD FOR YOU SARL. Tous droits réservés.
            </div>
        </footer>

        </div>
    </body>
</html>
