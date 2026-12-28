<!DOCTYPE html>
<html lang="fr" class="scroll-smooth" data-theme="{{ \App\Models\Reglage::theme() }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>@yield('title', 'Sunset Tour | Croisières lagunaires à Abidjan')</title>
        <meta name="description" content="@yield('description', 'Croisières lagunaires festives et exclusives sur la lagune Ébrié, Abidjan, Assinie, Jacqueville.')">
        @yield('robots')
        @yield('head')

        <link rel="icon" type="image/png" href="{{ asset('media/images/favicon.png') }}">
        <link rel="apple-touch-icon" href="{{ asset('media/images/favicon.png') }}">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=ephesis:400|poppins:400,500,600,700,800" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <script async src="https://www.googletagmanager.com/gtm.js?id=G-S3GLD591QQ"></script>
        <script>
          window.dataLayer = window.dataLayer || [];
          function gtag(){dataLayer.push(arguments);}
          gtag('js', new Date());
        </script>
    </head>
    <body class="overflow-x-hidden bg-sand-50 text-lagoon-900 font-sans antialiased selection:bg-sunset-amber/30 selection:text-lagoon-950">

        <div class="pointer-events-none fixed inset-0 z-[100] opacity-[0.03] mix-blend-multiply" style="background-image: url('data:image/svg+xml,%3Csvg viewBox=%220 0 200 200%22 xmlns=%22http://www.w3.org/2000/svg%22%3E%3Cfilter id=%22noiseFilter%22%3E%3CfeTurbulence type=%22fractalNoise%22 baseFrequency=%220.75%22 numOctaves=%223%22 stitchTiles=%22stitch%22/%3E%3C/filter%3E%3Crect width=%22100%25%22 height=%22100%25%22 filter=%22url(%23noiseFilter)%22/%3E%3C/svg%3E');"></div>

        <x-preloader />
        <x-page-transition />
        <x-webchat />

        <div id="scroll-progress" class="fixed top-0 left-0 z-50 h-[2px] w-full origin-left scale-x-0 bg-gradient-to-r from-sunset-amber to-sunset-rose transition-transform duration-75 ease-out"></div>

        <a href="#contenu" class="sr-only focus:not-sr-only focus:absolute focus:z-50 focus:bg-white focus:px-4 focus:py-2">Aller au contenu</a>

        <div data-barba="wrapper">

        <header class="fixed inset-x-0 top-0 z-40 text-sand-50" data-site-header>
            @php
                $navLinks = [
                    'presentation' => ['label' => 'Présentation', 'icon' => 'compass'],
                    // Nos Croisières et Privatisation ne sont plus des onglets de
                    // premier niveau : ils vivent dans les sous-onglets de Nos Offres.
                    // La nav passe de 9 à 7 entrées, et le parcours commercial se lit
                    // comme un seul ensemble.
                    'nos-offres' => ['label' => 'Nos Offres', 'icon' => 'sail'],
                    'vie-a-bord' => ['label' => 'Vie à bord', 'icon' => 'wave'],
                    'flotte' => ['label' => 'Flotte', 'icon' => 'boat'],
                    'souvenirs' => ['label' => 'Galerie', 'icon' => 'camera'],
                    'blog' => ['label' => 'Blog', 'icon' => 'blog'],
                    'contact' => ['label' => 'Contact', 'icon' => 'buoy'],
                ];

                // Une page retirée du site public depuis le back-office disparaît du
                // menu, desktop comme mobile, et son adresse renvoie un 404.
                $navLinks = array_diff_key($navLinks, array_flip(\App\Models\Reglage::pagesMasquees()));
            @endphp

            <div class="mx-auto max-w-[90rem] px-4 pt-4 transition-all duration-500 lg:px-6" data-header-shell>
                <div
                    class="nav-bubble relative flex items-center justify-between gap-2 border border-white/10 bg-lagoon-950/25 py-2 pl-4 pr-2 backdrop-blur-xl transition-all duration-500 lg:py-2 lg:pl-6 lg:pr-2.5"
                    data-header-bar
                >

                    <span class="pointer-events-none absolute inset-0 z-0 overflow-hidden rounded-[inherit]" aria-hidden="true">
                        <span class="absolute inset-y-0 left-0 hidden w-[6.5rem] bg-lagoon-950/40 lg:block 2xl:w-[19rem]" style="clip-path: polygon(0 0, 100% 0, calc(100% - 1.6rem) 100%, 0 100%);"></span>
                        <span class="absolute inset-y-1.5 left-[5.9rem] hidden w-px -skew-x-[16deg] bg-gradient-to-b from-transparent via-sunset-amber/50 to-transparent lg:block 2xl:left-[18.4rem]"></span>

                        <span class="absolute inset-x-0 top-0 h-[45%] bg-gradient-to-b from-white/20 to-transparent"></span>
                        <span class="absolute left-[7%] top-[16%] h-1/3 w-[14%] rounded-full bg-white/35 blur-md"></span>
                    </span>

                    <a href="{{ route('accueil') }}" class="group relative z-10 flex shrink-0 items-center gap-3">
                        <img src="{{ asset('media/images/logo.png') }}" alt="Sunset Tour" class="h-11 w-auto drop-shadow-md transition-transform duration-500 group-hover:scale-105 lg:h-12">
                        <span class="hidden border-l border-sand-50/15 pl-3 leading-tight 2xl:block">
                            <span class="block font-serif text-[0.82rem] text-sand-50/90">Croisières lagunaires</span>
                            <span class="block text-[0.58rem] font-semibold uppercase tracking-[0.22em] text-sunset-amber/80">Abidjan · Assinie · Jacqueville</span>
                        </span>
                    </a>

                    <nav class="relative z-10 hidden items-center gap-0.5 lg:flex">
                        @foreach ($navLinks as $routeName => $nav)

                            <a
                                href="{{ route($routeName) }}"
                                data-nav-link
                                @if (request()->routeIs($routeName)) aria-current="page" @endif
                                class="group relative flex items-center whitespace-nowrap rounded-lg px-2.5 py-2 text-[0.8rem] font-medium tracking-wide text-sand-50/70 transition-colors duration-300 hover:text-sand-50 aria-[current=page]:text-sunset-amber xl:px-3 xl:text-[0.82rem]"
                            >
                                <x-nav-icon :name="$nav['icon']" class="h-3.5 w-0 shrink-0 -translate-x-1 text-sunset-amber opacity-0 transition-all duration-300 ease-out group-hover:mr-1.5 group-hover:w-3.5 group-hover:translate-x-0 group-hover:opacity-100 group-aria-[current=page]:mr-1.5 group-aria-[current=page]:w-3.5 group-aria-[current=page]:translate-x-0 group-aria-[current=page]:opacity-100" />
                                <span>{{ $nav['label'] }}</span>
                            </a>
                        @endforeach

                        <span data-nav-wave aria-hidden="true" class="nav-wave pointer-events-none absolute -bottom-0.5 left-0 h-3 w-16 opacity-0"></span>
                    </nav>

                    <div class="relative z-10 flex shrink-0 items-center gap-2">

                        <span class="mr-1 hidden h-7 w-px bg-sand-50/15 lg:block" aria-hidden="true"></span>

                        {{--
                            Solder mon paiement : une icône jusqu'à 2xl, pour ne pas
                            faire passer la nav sur deux lignes à 1024 px (la réserve y
                            était de 123 px, l'icône en prend 40).
                        --}}
                        <a
                            href="{{ route('solder') }}"
                            title="Solder mon paiement"
                            class="hidden h-9 shrink-0 items-center justify-center gap-2 whitespace-nowrap rounded-lg border border-sand-50/25 px-2.5 text-[0.8rem] font-medium text-sand-50/85 transition-colors duration-300 hover:border-sunset-amber/60 hover:bg-sand-50/5 hover:text-sand-50 lg:inline-flex"
                        >
                            <x-nav-icon name="wallet" class="h-4 w-4 text-sunset-amber" />
                            <span class="sr-only 2xl:not-sr-only">Solder mon paiement</span>
                        </a>

                        <a
                            href="{{ route('privatisation') }}#demande-proforma"
                            class="hidden items-center whitespace-nowrap rounded-lg border border-sand-50/25 px-3 py-2 text-[0.8rem] font-medium text-sand-50/85 transition-colors duration-300 hover:border-sunset-amber/60 hover:bg-sand-50/5 hover:text-sand-50 lg:inline-flex xl:px-3.5"
                        >
                            <span class="xl:hidden">Proforma</span>
                            <span class="hidden xl:inline">Demander une proforma</span>
                        </a>

                        <a
                            href="{{ route('reservation') }}"
                            class="gradient-sunset group hidden items-center gap-2 rounded-lg py-1.5 pl-4 pr-1.5 text-sm font-semibold text-lagoon-950 shadow-glow-amber lg:inline-flex"
                        >
                            <span>Réserver</span>
                            <span class="grid h-8 w-8 place-items-center rounded-full bg-lagoon-950 text-sand-50 transition-transform duration-500 group-hover:rotate-45">
                                <span aria-hidden="true" class="text-sm">→</span>
                            </span>
                        </a>

                        <button
                            type="button"
                            data-mobile-menu-toggle
                            class="group relative inline-flex h-11 w-11 items-center justify-center rounded-full border border-sand-50/25 bg-lagoon-950/50 transition-colors duration-300 hover:border-sunset-amber hover:bg-sand-50/5 lg:hidden"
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
                </div>

                <div
                    id="menu-mobile"
                    data-mobile-menu
                    data-open="false"
                    class="grid grid-rows-[0fr] opacity-0 transition-all duration-300 ease-out data-[open=true]:grid-rows-[1fr] data-[open=true]:opacity-100 motion-reduce:transition-none lg:hidden"
                >
                    <div class="overflow-hidden">
                        <nav class="mt-2 flex flex-col gap-1.5 rounded-xl border border-white/12 bg-lagoon-950/90 p-3 shadow-card-lg backdrop-blur-xl">
                            @foreach ($navLinks as $routeName => $nav)
                                <a href="{{ route($routeName) }}" data-nav-link @if (request()->routeIs($routeName)) aria-current="page" @endif class="group flex items-center gap-4 rounded-xl px-4 py-3 text-sm text-sand-50 transition-all duration-300 hover:bg-sand-50/10 aria-[current=page]:bg-sand-50/5 aria-[current=page]:text-sunset-amber">
                                    <div class="flex h-9 w-9 items-center justify-center rounded-full bg-sand-50/5 transition-colors group-hover:bg-sunset-amber/20">
                                        <x-nav-icon :name="$nav['icon']" class="h-4 w-4 text-sunset-amber" />
                                    </div>
                                    <span class="font-medium">{{ $nav['label'] }}</span>
                                    <span class="ml-auto text-sand-50/30 transition-all duration-300 group-hover:translate-x-1 group-hover:text-sunset-amber">→</span>
                                </a>
                            @endforeach
                            <a href="{{ route('reservation') }}" class="gradient-sunset mt-2 flex items-center justify-center gap-2 rounded-xl px-4 py-3.5 text-center text-sm font-bold text-lagoon-950 shadow-glow-amber">
                                Réserver maintenant →
                            </a>
                            <a href="{{ route('privatisation') }}#demande-proforma" class="flex items-center justify-center gap-2 rounded-xl border border-sand-50/25 px-4 py-3.5 text-center text-sm font-semibold text-sand-50 transition-colors hover:border-sunset-amber/60 hover:bg-sand-50/5">
                                Demander une proforma →
                            </a>
                            <a href="{{ route('solder') }}" class="flex items-center justify-center gap-2 rounded-xl border border-sand-50/25 px-4 py-3.5 text-center text-sm font-semibold text-sand-50 transition-colors hover:border-sunset-amber/60 hover:bg-sand-50/5">
                                <x-nav-icon name="wallet" class="h-4 w-4 text-sunset-amber" />
                                Solder mon paiement →
                            </a>
                        </nav>
                    </div>
                </div>
            </div>
        </header>

        <main id="contenu" data-barba="container" data-barba-namespace="{{ Route::currentRouteName() }}">
            @yield('content')
        </main>

        <footer class="gradient-lagoon relative overflow-hidden text-sand-50/80">

            <div class="pointer-events-none absolute -bottom-24 -left-24 h-64 w-64 rounded-full bg-sunset-amber/5 blur-[80px]"></div>
            <p class="pointer-events-none absolute -bottom-10 -right-6 z-0 select-none whitespace-nowrap font-serif text-[9rem] leading-none text-sand-50/[0.03] lg:text-[12rem]" aria-hidden="true">
                Sunset Tour
            </p>

            <div class="relative z-10 mx-auto grid max-w-7xl gap-12 px-6 py-20 lg:grid-cols-4 lg:px-8">
                <div class="space-y-6">
                    <img src="{{ asset('media/images/logo.png') }}" alt="Sunset Tour" class="h-16 w-auto drop-shadow-lg">
                    <p class="text-sm leading-relaxed text-sand-50/70">
                        Croisières lagunaires festives et exclusives sur la lagune Ébrié, Abidjan, Assinie, Jacqueville.
                    </p>
                    {{-- Signature de marque, posée discrètement sous la présentation. --}}
                    <p class="font-script text-2xl leading-none text-sunset-amber">Sunset, ça déstresse</p>
                    <div class="flex items-center gap-2.5">
                        <a href="https://www.facebook.com/sunsettourci" target="_blank" rel="noopener" aria-label="Facebook" class="grid h-9 w-9 place-items-center rounded-full border border-sand-50/15 bg-sand-50/5 text-sand-50/70 transition-colors hover:border-sunset-amber/60 hover:bg-sunset-amber/10 hover:text-sunset-amber">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M9.101 23.691v-7.98H6.627v-3.667h2.474v-1.58c0-4.085 1.848-5.978 5.858-5.978.401 0 .955.042 1.468.103a8.68 8.68 0 0 1 1.141.195v3.325a8.623 8.623 0 0 0-.653-.036 26.805 26.805 0 0 0-.733-.009c-.707 0-1.259.096-1.675.309a1.686 1.686 0 0 0-.679.622c-.258.42-.374.995-.374 1.752v1.297h3.919l-.386 2.103-.287 1.564h-3.246v8.13H9.101z"/></svg>
                        </a>
                        <a href="https://www.instagram.com/sunnsettour_officiel/" target="_blank" rel="noopener" aria-label="Instagram" class="grid h-9 w-9 place-items-center rounded-full border border-sand-50/15 bg-sand-50/5 text-sand-50/70 transition-colors hover:border-sunset-amber/60 hover:bg-sunset-amber/10 hover:text-sunset-amber">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 1 0 0 12.324 6.162 6.162 0 0 0 0-12.324zM12 16a4 4 0 1 1 0-8 4 4 0 0 1 0 8zm6.406-11.845a1.44 1.44 0 1 0 0 2.881 1.44 1.44 0 0 0 0-2.881z"/></svg>
                        </a>
                        <a href="https://www.tiktok.com/@sunsettour.ci" target="_blank" rel="noopener" aria-label="TikTok" class="grid h-9 w-9 place-items-center rounded-full border border-sand-50/15 bg-sand-50/5 text-sand-50/70 transition-colors hover:border-sunset-amber/60 hover:bg-sunset-amber/10 hover:text-sunset-amber">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/></svg>
                        </a>
                        <a href="https://www.linkedin.com/in/tour-sunset-croisi%C3%A8rebateau/" target="_blank" rel="noopener" aria-label="LinkedIn" class="grid h-9 w-9 place-items-center rounded-full border border-sand-50/15 bg-sand-50/5 text-sand-50/70 transition-colors hover:border-sunset-amber/60 hover:bg-sunset-amber/10 hover:text-sunset-amber">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 0 1-2.063-2.065 2.064 2.064 0 1 1 2.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                        </a>
                    </div>
                </div>

                <div>
                    <p class="text-sm font-semibold tracking-wider text-sand-50 uppercase">Explorer</p>
                    <ul class="mt-6 space-y-3 text-sm">
                        @php
                            // Mêmes masquages que dans le menu : un lien de pied de
                            // page vers une 404 serait pire que pas de lien du tout.
                            $liensFooter = array_diff_key([
                                'nos-croisieres' => 'Nos Croisières',
                                'nos-offres' => 'Nos Offres',
                                'privatisation' => 'Privatisation',
                                'flotte' => 'Flotte',
                                'souvenirs' => 'Galerie',
                                'blog' => 'Blog',
                            ], array_flip(\App\Models\Reglage::pagesMasquees()));
                        @endphp
                        @foreach ($liensFooter as $routeName => $label)
                            <li><a href="{{ route($routeName) }}" class="transition-colors duration-300 hover:text-sunset-amber">{{ $label }}</a></li>
                        @endforeach
                        <li><a href="{{ route('solder') }}" class="font-medium text-sunset-amber transition-colors duration-300 hover:text-sand-50">Solder mon paiement</a></li>
                    </ul>
                </div>

                <div>
                    <p class="text-sm font-semibold tracking-wider text-sand-50 uppercase">Contact</p>
                    <ul class="mt-6 space-y-3 text-sm">
                        <li class="flex items-center gap-2"><x-nav-icon name="compass" class="h-4 w-4 opacity-50" /> Riviera Triangle, Cocody - Abidjan</li>
                        <li class="flex items-center gap-2"><x-nav-icon name="buoy" class="h-4 w-4 opacity-50" /> <a href="tel:+2252735957572" class="transition-colors hover:text-sunset-amber">+225 27 35 95 75 72</a></li>
                        <li class="pl-6"><a href="tel:+2250758783093" class="transition-colors hover:text-sunset-amber">+225 07 58 78 30 93</a></li>
                        <li class="pl-6"><a href="tel:+2250789127702" class="transition-colors hover:text-sunset-amber">+225 07 89 12 77 02</a></li>
                        <li class="mt-4 flex items-center gap-2">
                            <x-nav-icon name="buoy" class="h-4 w-4 opacity-50" />
                            <a href="https://wa.me/2250711111626" target="_blank" rel="noopener" class="transition-colors hover:text-sunset-amber">
                                +225 07 11 11 16 26
                                <span class="block text-xs text-sand-50/50">WhatsApp · la réponse la plus rapide</span>
                            </a>
                        </li>
                        <li class="mt-4 text-xs font-medium text-sunset-amber/80">Lun-Ven 08h00-17h30</li>
                    </ul>
                </div>

                <div>
                    <p class="text-sm font-semibold tracking-wider text-sand-50 uppercase">Légal</p>
                    <ul class="mt-6 space-y-3 text-sm">
                        <li><a href="{{ route('mentions-legales') }}" class="transition-colors duration-300 hover:text-sunset-amber">Mentions légales</a></li>
                        <li><a href="{{ route('cgv') }}" class="transition-colors duration-300 hover:text-sunset-amber">CGV</a></li>
                        <li><a href="{{ route('confidentialite') }}" class="transition-colors duration-300 hover:text-sunset-amber">Confidentialité</a></li>
                    </ul>
                </div>
            </div>

        <div class="relative z-10 border-t border-sand-50/10 px-6 py-8 text-center text-xs font-medium tracking-wide text-sand-50/40">
                © {{ date('Y') }} Sunset Tour, GOOD FOR YOU SARL. Tous droits réservés.  
            </div>

        </footer>

        </div>
    </body>
</html>