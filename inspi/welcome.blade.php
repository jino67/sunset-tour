<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SINUS | CARTES INVITATION.</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    <style>
        html {
            scroll-behavior: smooth; /* Ajoute ceci pour que les liens du menu glissent */
        }
        .perspective-2000 { perspective: 2000px; }
        .preserve-3d { transform-style: preserve-3d; }
        .backface-hidden { backface-visibility: hidden; }
        .text-stroke { -webkit-text-stroke: 1px rgba(158, 172, 172, 0.5); color: transparent; }
        /* Animation fluide pour le défilement */
        @keyframes subtle-drift {
            0% { transform: translate(0, 0); }
            50% { transform: translate(-10px, -10px); }
            100% { transform: translate(0, 0); }
        }
        .animate-drift { animation: subtle-drift 8s infinite ease-in-out; }
        /* Animation des lignes digitales */
        .digital-wave-1 {
            stroke-dasharray: 1000;
            stroke-dashoffset: 1000;
            animation: dash-flow 20s linear infinite;
        }

        .digital-wave-2 {
            animation: horizontal-flow 15s linear infinite;
        }

        @keyframes dash-flow {
            from { stroke-dashoffset: 1000; }
            to { stroke-dashoffset: 0; }
        }

        @keyframes horizontal-flow {
            from { transform: translateX(0); }
            to { transform: translateX(-180px); } /* Déplace la vague vers la gauche */
        }


        /* --- MARQUEE TECH OBLIQUE --- */
        .marquee-section-wrapper {
            /* C'est ici que se fait l'effet oblique */
            transform: rotate(-1.5deg) scale(1.05); 
            background: #f8fafc; /* bg-slate-50, très clair */
            position: relative;
            z-index: 20;
            padding: 4rem 0;
            border-top: 1px solid rgba(0,0,0,0.05);
            border-bottom: 1px solid rgba(0,0,0,0.05);
            overflow: hidden;
        }

        /* Conteneur pour les SVGs d'arrière-plan */
        .marquee-tech-bg {
            position: absolute;
            inset: 0;
            pointer-events: none;
            overflow: hidden;
            opacity: 0.4; /* Subtil */
        }

        .tech-svg-deco {
            position: absolute;
            fill: none;
            stroke: #cbd5e1; /* slate-300 */
            stroke-width: 1;
        }

        .marquee-track {
            display: flex;
            align-items: center;
            gap: 4rem; /* Espace entre les éléments */
            white-space: nowrap;
            animation: scrollText 25s linear infinite; /* Défilement un peu plus lent et majestueux */
        }

        .marquee-text {
            /* Utilisation d'une police system stack robuste ou Inter si disponible */
            font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            font-weight: 900;
            font-size: 3.5rem; /* Très grand */
            text-transform: uppercase;
            letter-spacing: -1px;
            /* Couleur foncée très transparente pour l'effet filigrane sur fond clair */
            color: rgba(15, 23, 42, 0.07); /* slate-900 à 7% */
        }

        .marquee-text.highlight {
            /* Le rouge Sinus en transparence */
            color: rgba(199, 0, 23, 0.12); 
        }

        .marquee-dot {
            width: 8px;
            height: 8px;
            background: rgba(15, 23, 42, 0.1);
            border-radius: 50%;
        }

        @keyframes scrollText {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }


        /* --- MARQUEE TECH OBLIQUE --- */
        .marquee-section-wrapper {
            /* Effet oblique et légère augmentation de taille */
            transform: rotate(-1.5deg) scale(1.05); 
            background: #f8fafc; /* Fond très clair (slate-50) */
            position: relative;
            z-index: 20;
            padding: 4rem 0;
            border-top: 1px solid rgba(0,0,0,0.05);
            border-bottom: 1px solid rgba(0,0,0,0.05);
            overflow: hidden;
        }

        /* Animation du défilement */
        .marquee-track {
            display: flex;
            align-items: center;
            gap: 4rem; 
            white-space: nowrap;
            /* Animation continue de 25s */
            animation: scrollText 25s linear infinite; 
        }

        @keyframes scrollText {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }

        /* Style du texte */
        .marquee-text {
            font-family: system-ui, -apple-system, sans-serif;
            font-weight: 900;
            font-size: 3.5rem;
            text-transform: uppercase;
            letter-spacing: -1px;
            /* Gris très pâle pour effet filigrane */
            color: rgba(15, 23, 42, 0.07); 
        }

        .marquee-text.highlight {
            /* Rouge Sinus très pâle */
            color: rgba(199, 0, 23, 0.12); 
        }

        .marquee-dot {
            width: 8px;
            height: 8px;
            background: rgba(15, 23, 42, 0.1);
            border-radius: 50%;
        }

        /* Animation des ondes "Sinus" */
        .sine-wave-1 {
            stroke-dasharray: 2000;
            stroke-dashoffset: 2000;
            animation: waveDraw 15s linear infinite alternate;
        }

        .sine-wave-2 {
            stroke-dasharray: 50;
            animation: dashMove 20s linear infinite;
        }

        @keyframes waveDraw {
            0% { stroke-dashoffset: 2000; opacity: 0.1; }
            50% { stroke-dashoffset: 0; opacity: 0.5; }
            100% { stroke-dashoffset: -2000; opacity: 0.1; }
        }

        @keyframes dashMove {
            to { stroke-dashoffset: -1000; }
        }
    </style>
</head>
<body class="antialiased overflow-x-hidden bg-white selection:bg-sinus-red selection:text-white">

    <nav class="fixed w-full z-50 transition-all duration-300" id="navbar">
        <div class="glass-panel mx-4 mt-4 rounded-2xl shadow-sm px-6 py-4 relative max-w-7xl backdrop-blur-md bg-white/80 border border-white/40">
            
            <div class="flex justify-between items-center">
                <a href="/" class="flex items-center gap-3 group">
                    <div class="w-10 h-10 relative">
                        <img src="{{ asset('images/sinus-logo.png') }}" alt="Sinus Logo" class="w-full h-full object-contain" />
                    </div>

                    <div class="flex flex-col leading-none">
                        <span class="font-sans font-bold text-2xl tracking-wide text-sinus-red">SINUS</span>
                        <span class="font-sans font-medium text-[10px] tracking-[0.2em] text-sinus-grey">GROUP</span>
                    </div>
                </a>

                <div class="hidden md:flex items-center gap-8 font-body text-sm font-medium text-slate-600">
                    <a href="#live-feed" class="hover:text-sinus-red transition-colors">Le Live</a>
                    <a href="{{ route('cards.demos') }}" class="hover:text-sinus-red transition-colors">Catalogue</a>
                    <a href="#custom-order" class="hover:text-sinus-red transition-colors">L'Atelier</a>
                </div>

                <div class="flex items-center gap-4">
                    
                    <div class="hidden md:flex items-center gap-4">
                        @if (Route::has('login'))
                            @auth
                                <a href="{{ url('/dashboard') }}" class="font-bold text-sinus-red hover:underline text-sm">Dashboard</a>
                            @else
                                <a href="{{ route('login') }}" class="text-sm font-semibold hover:text-sinus-red">Connexion</a>
                                <a href="{{ route('register') }}" class="bg-sinus-red text-white px-6 py-2.5 rounded-full text-sm font-bold shadow-lg shadow-sinus-red/30 hover:shadow-sinus-red/50 hover:-translate-y-0.5 transition-all">
                                    Espace Créateur
                                </a>
                            @endif
                        @endauth
                    </div>

                    <button id="mobile-menu-btn" class="md:hidden text-slate-800 p-2 focus:outline-none">
                        <svg id="icon-open" class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
                        </svg>
                        <svg id="icon-close" class="w-8 h-8 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>

            <div id="mobile-menu" class="hidden md:hidden pt-6 pb-2 border-t border-slate-100 mt-4 overflow-hidden">
                <div class="flex flex-col space-y-4 font-medium text-slate-600">
                    <a href="#live-feed" class="mobile-link block px-4 py-2 hover:bg-slate-50 hover:text-sinus-red rounded-lg transition-colors">Le Live</a>
                    <a href="{{ route('cards.demos') }}" class="mobile-link block px-4 py-2 hover:bg-slate-50 hover:text-sinus-red rounded-lg transition-colors">Catalogue</a>
                    <a href="#custom-order" class="mobile-link block px-4 py-2 hover:bg-slate-50 hover:text-sinus-red rounded-lg transition-colors">L'Atelier</a>
                    
                    <div class="border-t border-slate-100 my-2 pt-2 flex flex-col gap-3">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="block px-4 py-2 text-sinus-red font-bold">Mon Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="block px-4 py-2 hover:text-sinus-red">Connexion</a>
                            <a href="{{ route('register') }}" class="block px-4 py-3 bg-sinus-red text-white text-center rounded-xl font-bold shadow-md mx-4">
                                Espace Créateur
                            </a>
                        @endif
                    </div>
                </div>
            </div>

        </div>
    </nav>

    <header class="relative min-h-screen flex items-center pt-20 overflow-hidden bg-[#fafafa]">
        
        <div class="absolute inset-0 z-0 overflow-hidden" id="hero-background">
            <div class="absolute inset-0 bg-grid-pattern opacity-[0.10]"></div>

            <div data-speed="0.05" class="parallax-layer absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[1000px] h-[1000px] border border-slate-200 rounded-full opacity-20 pointer-events-none"></div>
            <div data-speed="0.08" class="parallax-layer absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[700px] h-[700px] border border-slate-200 rounded-full opacity-40 pointer-events-none"></div>
            
            <div data-speed="0.03" class="parallax-layer absolute top-[-10%] right-[-5%] w-[600px] h-[600px] bg-sinus-red/10 rounded-full blur-[120px]"></div>
            <div data-speed="0.04" class="parallax-layer absolute bottom-[-10%] left-[-5%] w-[500px] h-[500px] bg-slate-300/20 rounded-full blur-[100px]"></div>

            <svg class="absolute inset-0 w-full h-full pointer-events-none opacity-30" preserveAspectRatio="none">
                <path class="sine-wave-1" d="M0,300 Q360,100 720,300 T1440,300" fill="none" stroke="#C70017" stroke-width="1" />
                <path class="sine-wave-2" d="M0,600 Q200,500 400,600 T800,600 T1200,600 T1600,600" fill="none" stroke="#94a3b8" stroke-width="1.5" stroke-dasharray="10 20" />
            </svg>

            <div class="parallax-layer absolute top-[20%] left-[10%] w-2 h-2 bg-sinus-red rounded-full opacity-40 animate-pulse" data-speed="0.1"></div>
            <div class="parallax-layer absolute top-[40%] right-[20%] w-3 h-3 bg-slate-400 rounded-full opacity-30" data-speed="0.06"></div>
            <div class="parallax-layer absolute bottom-[30%] left-[30%] w-1 h-1 bg-slate-800 rounded-full opacity-50" data-speed="0.12"></div>
        </div>

        <div class="absolute inset-0 flex items-center justify-center pointer-events-none opacity-40">
            <svg class="w-full h-full" viewBox="0 0 1440 800" preserveAspectRatio="none">
                <path id="hero-wave-main" d="M0,400 Q360,200 720,400 T1440,400" fill="none" stroke="url(#gradHero)" stroke-width="1.5" />
                <defs>
                    <linearGradient id="gradHero" x1="0%" y1="0%" x2="100%" y2="0%">
                        <stop offset="0%" stop-color="#C70017" stop-opacity="0" />
                        <stop offset="50%" stop-color="#C70017" stop-opacity="0.8" />
                        <stop offset="100%" stop-color="#C70017" stop-opacity="0" />
                    </linearGradient>
                </defs>
            </svg>
        </div>

        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-2 gap-16 items-center w-full relative z-10">
            
            <div class="space-y-10">
                <div class="inline-flex items-center gap-3 px-5 py-2 rounded-full bg-white border border-slate-200 shadow-sm text-sinus-red text-[10px] font-bold uppercase tracking-[0.3em] reveal-up">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-sinus-red opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-sinus-red"></span>
                    </span>
                    Studio d'Innovation Digitale
                </div>
                
                <h1 class="text-7xl md:text-[9rem] font-sans font-[1000] leading-[0.8] text-slate-900 tracking-tighter uppercase">
                    <span class="block reveal-stagger">THINK.</span>
                    <span class="block text-transparent bg-clip-text bg-gradient-to-r from-sinus-red to-red-600 reveal-stagger">CREATE.</span>
                    <span class="block text-stroke opacity-80 reveal-stagger">TRANSFORM.</span>
                </h1>
                
                <p class="text-xl text-slate-500 font-light max-w-lg leading-relaxed reveal-up">
                    La première architecture d'invitation immersive propulsée par <span class="font-bold text-slate-900">SINUS GROUP</span>.
                </p>

                <div class="flex flex-wrap gap-6 pt-4 reveal-up">
                    <a href="{{ route('register') }}" class="group relative px-10 py-5 bg-slate-900 text-white rounded-2xl font-bold overflow-hidden transition-all duration-500 shadow-2xl hover:shadow-sinus-red/30">
                        <div class="absolute inset-0 bg-sinus-red translate-y-full group-hover:translate-y-0 transition-transform duration-500"></div>
                        <span class="relative z-10 flex items-center gap-3 text-xs uppercase tracking-widest">
                            Initier un projet
                            <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </span>
                    </a>
                    <a href="{{ route('cards.demos') }}" class="px-10 py-5 bg-white border border-slate-200 text-slate-700 rounded-2xl font-bold text-xs uppercase tracking-widest hover:border-sinus-red hover:text-sinus-red transition-all duration-300 shadow-sm">
                        Catalogue
                    </a>
                </div>
            </div>

            <div class="relative h-[700px] w-full flex items-center justify-center perspective-2000" id="card-trigger">
                
                <div id="card-aura" class="absolute inset-0 bg-gradient-to-tr from-sinus-red/20 to-transparent rounded-[4rem] blur-3xl opacity-0 scale-50"></div>
                
                @php $featured = $publicEvents->first(); @endphp

                <div id="hero-card" class="relative w-80 md:w-[28rem] aspect-[3/4.5] bg-white rounded-[3rem] shadow-[0_50px_100px_rgba(0,0,0,0.12)] overflow-hidden border border-white/60 preserve-3d">
                    
                    <div class="h-[60%] relative overflow-hidden group">
                        <img src="{{ $featured && $featured->image_path ? asset('storage/'.$featured->image_path) : 'https://images.unsplash.com/photo-1542744173-8e7e53415bb0?q=80&w=1000' }}" 
                            class="w-full h-full object-cover transition-transform duration-[3s] ease-out group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-transparent to-transparent opacity-60"></div>
                        
                        <div class="absolute top-6 left-6 flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full border border-white/40 backdrop-blur-md flex items-center justify-center text-white">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                            </div>
                        </div>

                        <div class="absolute bottom-8 left-8 right-8 text-white">
                            <div class="flex items-center gap-2 mb-2">
                                <div class="w-1.5 h-1.5 bg-sinus-red rounded-full animate-ping"></div>
                                <span class="text-[9px] font-bold uppercase tracking-[0.4em]">Live Now</span>
                            </div>
                            <h2 class="text-4xl font-black leading-none uppercase mb-2">
                                {{ $featured ? $featured->title : 'GALA SINUS' }}
                            </h2>
                            <div class="h-px w-12 bg-sinus-red"></div>
                        </div>
                    </div>

                    <div class="h-[40%] p-10 flex flex-col justify-between items-center bg-white">
                        <div class="text-center">
                            <h3 class="font-sans font-black text-2xl text-slate-900 mb-1">M. Jures KABORE</h3>
                            <p class="text-[10px] text-slate-400 uppercase tracking-[0.3em] font-bold">Digital Solutions & Applied Ai</p>
                        </div>

                        @if($featured)
                        <a href="{{ route('event.public', $featured->slug) }}" class="inline-block px-8 py-3 bg-slate-50 border border-slate-200 rounded-full text-[10px] font-black uppercase tracking-widest text-sinus-red hover:bg-sinus-red hover:text-white transition-all duration-500">
                            Accès à l'événement
                        </a>
                        @endif

                        <div class="flex items-center gap-4 text-[9px] font-bold text-slate-300 uppercase tracking-widest">
                            <span>Sinus</span>
                            <div class="w-1 h-1 bg-slate-200 rounded-full"></div>
                            <span>Excellence</span>
                        </div>
                    </div>
                </div>

                <div class="absolute bottom-4 right-[-20px] md:right-[-40px] bg-white p-4 pr-6 rounded-2xl shadow-xl border border-slate-100 flex items-center gap-4 reveal-up z-20">
                    <div class="w-10 h-10 rounded-xl bg-green-50 flex items-center justify-center text-green-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    </div>
                    <div>
                        <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest leading-none">Statut</p>
                        <p class="text-xs font-black text-slate-800 uppercase mt-1">Live & Sécurisé</p>
                    </div>
                </div>

            </div>
        </div>
    </header>
    @if($publicEvents->count() > 0)
    <section id="live-feed" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex flex-col md:flex-row justify-between items-end mb-12 gap-6">
                <div>
                    <span class="text-sinus-red font-bold tracking-[0.3em] uppercase text-xs">Live Feed</span>
                    <h2 class="text-3xl font-sans font-bold text-slate-900 mt-2">Événements en cours</h2>
                </div>
                <div class="h-px flex-1 bg-slate-100 hidden md:block mx-8 mb-4"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($publicEvents as $event)
                <div class="group bg-slate-50 rounded-3xl p-4 border border-slate-100 hover:border-sinus-red/20 transition-all hover:shadow-xl reveal-section">
                    <div class="relative aspect-video rounded-2xl overflow-hidden mb-6">
                        <img src="{{ $event->image_path ? asset('storage/'.$event->image_path) : 'https://images.unsplash.com/photo-1511795409834-ef04bbd61622?q=80&w=1000' }}" 
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        <div class="absolute top-4 left-4 px-3 py-1 bg-white/90 backdrop-blur rounded-full text-[10px] font-bold text-sinus-red uppercase">
                            {{ $event->event_date->format('d M') }}
                        </div>
                    </div>
                    <h3 class="font-bold text-slate-900 mb-2 group-hover:text-sinus-red transition-colors">{{ $event->title }}</h3>
                    <p class="text-slate-500 text-sm mb-6 line-clamp-2">{{ $event->description ?? 'Une expérience unique signée Sinus.' }}</p>
                    
                    <a href="{{ route('event.public', $event->slug) }}" class="flex items-center justify-between w-full p-4 bg-white rounded-xl border border-slate-200 group-hover:bg-slate-900 group-hover:text-white transition-all">
                        <span class="text-xs font-bold uppercase tracking-widest">S'enregistrer</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif
    <section id="collections" class="py-32 bg-slate-50 relative overflow-hidden">
        
        <div class="absolute top-1/2 left-0 w-full -translate-y-1/2 pointer-events-none opacity-40">
            <svg class="w-full h-auto" viewBox="0 0 1440 320" preserveAspectRatio="none">
                <path id="catalog-wave" fill="none" stroke="#D4AF37" stroke-width="2" stroke-opacity="0.3"
                      d="M0,160 C320,300, 420,300, 720,160 C1020,20, 1120,20, 1440,160" />
            </svg>
        </div>
        
        <div class="absolute inset-0 bg-grid-pattern opacity-30 pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-6 relative z-10">
            <div class="text-center mb-20 reveal-section">
                <span class="text-sinus-red font-bold tracking-[0.3em] uppercase text-xs">Le Catalogue</span>
                <h2 class="text-4xl md:text-5xl font-sans font-bold text-slate-900 mt-4 mb-6">Une Signature pour Chaque Instant</h2>
                <p class="text-slate-500 max-w-2xl mx-auto text-lg font-light leading-relaxed">
                    Explorez nos collections dédiées. Du mariage princier au sommet technologique, 
                    nous avons codé l'excellence pour chaque typologie d'événement.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                
                <div class="group relative rounded-[2rem] overflow-hidden shadow-lg h-[500px] cursor-pointer feature-card bg-white">
                    <div class="absolute inset-0 bg-slate-900">
                        <img src="https://images.unsplash.com/photo-1519741497674-611481863552?q=80&w=1000" class="w-full h-full object-cover opacity-60 group-hover:scale-110 group-hover:opacity-40 transition-all duration-1000">
                    </div>
                    <div class="absolute inset-0 p-10 flex flex-col justify-between">
                        <div class="flex justify-between items-start">
                            <div class="w-12 h-12 bg-white/10 backdrop-blur rounded-full flex items-center justify-center text-white border border-white/20">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                            </div>
                            <span class="px-3 py-1 bg-sinus-red text-white text-[10px] font-bold uppercase tracking-widest rounded-full">
                                {{ $counts['mariage'] }} {{ $counts['mariage'] > 1 ? 'Modèles' : 'Modèle' }}
                            </span>
                        </div>
                        <div>
                            <h3 class="text-3xl font-sans font-bold text-white mb-2 translate-y-4 group-hover:translate-y-0 transition-transform duration-500">Mariage & Noces</h3>
                            <p class="text-slate-300 text-sm mb-6 opacity-0 group-hover:opacity-100 transition-opacity duration-500 delay-100">
                                Des invitations romantiques et épurées, intégrant galerie photo, timeline de la cérémonie et livre d'or digital.
                            </p>
                            <a href="{{ route('cards.demo', 'themes.mariage.cinematic') }}" target="_blank" class="inline-flex items-center gap-2 text-white font-bold uppercase tracking-widest text-xs border-b border-white/30 pb-1 hover:border-white transition-colors">
                                Voir la démo live
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="group relative rounded-[2rem] overflow-hidden shadow-lg h-[500px] cursor-pointer feature-card bg-white" style="transition-delay: 100ms;">
                    <div class="absolute inset-0 bg-slate-900">
                        <img src="https://images.unsplash.com/photo-1515187029135-18ee286d815b?q=80&w=1000" class="w-full h-full object-cover opacity-60 group-hover:scale-110 group-hover:opacity-40 transition-all duration-1000">
                    </div>
                    <div class="absolute inset-0 p-10 flex flex-col justify-between">
                        <div class="flex justify-between items-start">
                            <div class="w-12 h-12 bg-white/10 backdrop-blur rounded-full flex items-center justify-center text-white border border-white/20">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                            </div>
                            <span class="px-3 py-1 bg-white/20 backdrop-blur text-white text-[10px] font-bold uppercase tracking-widest rounded-full">
                                {{ $counts['corporate'] }} {{ $counts['corporate'] > 1 ? 'Modèles' : 'Modèle' }}
                            </span>
                        </div>
                        <div>
                            <h3 class="text-3xl font-sans font-bold text-white mb-2 translate-y-4 group-hover:translate-y-0 transition-transform duration-500">Corporate & Tech</h3>
                            <p class="text-slate-300 text-sm mb-6 opacity-0 group-hover:opacity-100 transition-opacity duration-500 delay-100">
                                Séminaires, lancements de produits ou conférences. Design minimaliste axé sur l'image de marque et le programme.
                            </p>
                            <a href="{{ route('cards.demo', 'themes.corporate.masterclass') }}" target="_blank" class="inline-flex items-center gap-2 text-white font-bold uppercase tracking-widest text-xs border-b border-white/30 pb-1 hover:border-white transition-colors">
                                Voir la démo live
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="group relative rounded-[2rem] overflow-hidden shadow-lg h-[500px] cursor-pointer feature-card bg-white" style="transition-delay: 200ms;">
                    <div class="absolute inset-0 bg-slate-900">
                        <img src="https://images.unsplash.com/photo-1560523160-754a9e25c68f?q=80&w=1000" class="w-full h-full object-cover opacity-60 group-hover:scale-110 group-hover:opacity-40 transition-all duration-1000">
                    </div>
                    <div class="absolute inset-0 p-10 flex flex-col justify-between">
                        <div class="flex justify-between items-start">
                            <div class="w-12 h-12 bg-white/10 backdrop-blur rounded-full flex items-center justify-center text-white border border-white/20">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            </div>
                            <span class="px-3 py-1 bg-white/20 backdrop-blur text-white text-[10px] font-bold uppercase tracking-widest rounded-full">
                                {{ $counts['gala'] }} {{ $counts['gala'] > 1 ? 'Modèles' : 'Modèle' }}
                            </span>
                        </div>
                        <div>
                            <h3 class="text-3xl font-sans font-bold text-white mb-2 translate-y-4 group-hover:translate-y-0 transition-transform duration-500">Gala & Prestige</h3>
                            <p class="text-slate-300 text-sm mb-6 opacity-0 group-hover:opacity-100 transition-opacity duration-500 delay-100">
                                Pour les soirées exclusives. Effets dorés, typographie luxueuse et système de QR Code VIP intégré.
                            </p>
                            <a href="{{ route('cards.demo', 'themes.corporate.cinematicDark') }}" target="_blank" class="inline-flex items-center gap-2 text-white font-bold uppercase tracking-widest text-xs border-b border-white/30 pb-1 hover:border-white transition-colors">
                                Voir la démo live
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                            </a>
                        </div>
                    </div>
                </div>

            </div>

            {{-- CARTE SUR MESURE (ex. Sunset Tour) --}}
            <div class="mt-12 rounded-[2rem] overflow-hidden border border-[#E9C46A]/30 bg-gradient-to-br from-[#1a1208] to-black p-8 md:p-12 flex flex-col md:flex-row items-center justify-between gap-8">
                <div>
                    <span class="inline-block text-[10px] tracking-[0.3em] uppercase text-[#E9C46A] font-bold mb-3">Sur mesure</span>
                    <h3 class="text-2xl md:text-3xl font-bold text-white mb-2">Une expérience 100% personnalisée</h3>
                    <p class="text-slate-400 text-sm max-w-xl">Landing dédiée, design et contenu sur mesure — comme Sunset Tour. Vous demandez, on conçoit, et vous gérez le contenu vous-même depuis votre tableau de bord.</p>
                </div>
                <a href="{{ route('sunset.show') }}" target="_blank" class="shrink-0 inline-flex items-center gap-3 bg-[#E9C46A] hover:bg-white text-[#1a1208] font-bold uppercase tracking-widest text-xs px-8 py-4 rounded-2xl transition-all">
                    Voir un exemple (Sunset Tour)
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                </a>
            </div>

            <div class="text-center mt-16">
                <a href="{{ route('cards.demos') }}" class="inline-flex items-center gap-3 bg-sinus-red hover:bg-red-700 text-white font-bold uppercase tracking-widest text-xs px-10 py-5 rounded-2xl transition-all shadow-lg hover:-translate-y-1">
                    Voir les {{ $counts['total'] ?? '' }} modèles & palettes
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                </a>
            </div>
        </div>
    </section>

    <section id="custom-order" class="py-24 bg-black relative overflow-hidden text-white">
        <div class="absolute inset-0 w-full h-full pointer-events-none opacity-20">
            <svg class="w-full h-full" preserveAspectRatio="none" viewBox="0 0 1440 800">
                <path class="digital-wave-1" fill="none" stroke="#C70017" stroke-width="2"
                    d="M0,400 C180,500 360,300 540,400 C720,500 900,300 1080,400 C1260,500 1440,300 1620,400" />
                <path class="digital-wave-2" fill="none" stroke="#9EACAC" stroke-width="1" stroke-dasharray="10 15"
                    d="M0,400 C180,300 360,500 540,400 C720,300 900,500 1080,400 C1260,300 1440,500 1620,400" />
            </svg>
        </div>

        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[800px] bg-sinus-red/10 rounded-full blur-[120px] pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-2 gap-20 items-center relative z-10">
            
            <div class="space-y-8 reveal-section">
                <span class="text-sinus-red font-bold tracking-[0.3em] uppercase text-xs border border-sinus-red/30 px-3 py-1 rounded-full">L'Atelier Sur Mesure</span>
                <h2 class="text-4xl md:text-6xl font-sans font-black leading-tight tracking-tight">
                    IMAGINE.<br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-sinus-grey to-white">WE CODE.</span>
                </h2>
                <p class="text-slate-400 text-lg font-light leading-relaxed">
                    Votre événement mérite une identité propre. Confiez-nous votre vision. 
                    Nos développeurs et designers conçoivent une architecture digitale unique.
                </p>
                
                <div class="pt-6 grid grid-cols-1 gap-4">
                    <div class="flex items-center gap-4 text-slate-300 group">
                        <div class="w-8 h-8 rounded-full bg-slate-900 border border-slate-800 flex items-center justify-center text-sinus-red group-hover:border-sinus-red transition-colors">⚡</div>
                        <span class="font-medium">Design & UX 100% personnalisés</span>
                    </div>
                    <div class="flex items-center gap-4 text-slate-300 group">
                        <div class="w-8 h-8 rounded-full bg-slate-900 border border-slate-800 flex items-center justify-center text-sinus-red group-hover:border-sinus-red transition-colors">🌐</div>
                        <span class="font-medium">Architecture Cloud Dédiée</span>
                    </div>
                </div>
            </div>

            <div id="atelier-container" class="bg-slate-900/50 backdrop-blur-md border border-white/10 p-8 md:p-12 rounded-[2rem] shadow-2xl reveal-img relative overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-sinus-red via-sinus-grey to-transparent"></div>

                <form id="atelier-form" class="space-y-6" enctype="multipart/form-data">
                    @csrf
                    <div class="space-y-2">
                        <label class="text-[10px] uppercase tracking-widest text-sinus-grey font-bold">Titre du projet</label>
                        <input type="text" name="title" class="w-full bg-black/50 border border-slate-700 rounded-lg px-4 py-4 text-white placeholder-slate-600 focus:border-sinus-red focus:ring-0 transition-colors" placeholder="Ex : Faire-part mariage doré">
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="text-[10px] uppercase tracking-widest text-sinus-grey font-bold">Identité</label>
                            <input type="text" name="name" required class="w-full bg-black/50 border border-slate-700 rounded-lg px-4 py-4 text-white placeholder-slate-600 focus:border-sinus-red focus:ring-0 transition-colors" placeholder="Nom complet">
                        </div>
                        <div class="space-y-2">
                            <label class="text-[10px] uppercase tracking-widest text-sinus-grey font-bold">Contact</label>
                            <input type="email" name="email" required class="w-full bg-black/50 border border-slate-700 rounded-lg px-4 py-4 text-white placeholder-slate-600 focus:border-sinus-red focus:ring-0 transition-colors" placeholder="Email professionnel">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="text-[10px] uppercase tracking-widest text-sinus-grey font-bold">Contexte</label>
                            <select name="context" class="w-full bg-black/50 border border-slate-700 rounded-lg px-4 py-4 text-white focus:border-sinus-red focus:ring-0 transition-colors appearance-none">
                                <option value="Mariage">Mariage / Privé</option>
                                <option value="Gala">Gala / Corporate</option>
                                <option value="Tech">Hackathon / Tech</option>
                                <option value="Produit">Lancement Produit</option>
                            </select>
                        </div>
                        <div class="space-y-2">
                            <label class="text-[10px] uppercase tracking-widest text-sinus-grey font-bold">Date souhaitée</label>
                            <input type="date" name="event_date" class="w-full bg-black/50 border border-slate-700 rounded-lg px-4 py-4 text-white focus:border-sinus-red focus:ring-0 transition-colors">
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="text-[10px] uppercase tracking-widest text-sinus-grey font-bold">Cahier des Charges</label>
                        <textarea name="specifications" required rows="4" class="w-full bg-black/50 border border-slate-700 rounded-lg px-4 py-3 text-white placeholder-slate-600 focus:border-sinus-red focus:ring-0 transition-colors" placeholder="Racontez-nous l'expérience que vous souhaitez créer..."></textarea>
                    </div>

                    <div class="space-y-2">
                        <label class="text-[10px] uppercase tracking-widest text-sinus-grey font-bold">Liens d'inspiration / ressources (un par ligne)</label>
                        <textarea name="links" rows="2" class="w-full bg-black/50 border border-slate-700 rounded-lg px-4 py-3 text-white placeholder-slate-600 focus:border-sinus-red focus:ring-0 transition-colors" placeholder="https://pinterest.com/...&#10;https://drive.google.com/..."></textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="text-[10px] uppercase tracking-widest text-sinus-grey font-bold">Budget indicatif</label>
                            <input type="text" name="budget" class="w-full bg-black/50 border border-slate-700 rounded-lg px-4 py-4 text-white placeholder-slate-600 focus:border-sinus-red focus:ring-0 transition-colors" placeholder="Ex : 50 000 FCFA">
                        </div>
                        <div class="space-y-2">
                            <label class="text-[10px] uppercase tracking-widest text-sinus-grey font-bold">Pièce jointe (ZIP / image / PDF)</label>
                            <input type="file" name="attachment" accept=".zip,.rar,.7z,.jpg,.jpeg,.png,.pdf" class="w-full text-sm text-slate-400 file:mr-3 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:bg-sinus-red file:text-white file:font-bold file:uppercase file:text-[10px] file:tracking-widest hover:file:bg-red-700 file:cursor-pointer bg-black/50 border border-slate-700 rounded-lg">
                        </div>
                    </div>

                    <button type="submit" id="atelier-submit" class="w-full bg-white text-black hover:bg-sinus-red hover:text-white font-bold uppercase tracking-widest py-4 rounded-lg transition-all duration-300 shadow-lg transform hover:-translate-y-1">
                        Initier le projet
                    </button>
                </form>
            </div>
        </div>
    </section>

    <div class="overflow-hidden relative z-20 bg-white py-10">
        <div class="marquee-section-wrapper relative">
            
            <div class="marquee-tech-bg absolute inset-0 w-full h-full pointer-events-none overflow-hidden">
                
                <svg class="absolute top-[-10%] left-[-5%] w-[300px] h-[300px] opacity-20" viewBox="0 0 200 200">
                    <defs>
                        <pattern id="hex-grid" x="0" y="0" width="50" height="43.3" patternUnits="userSpaceOnUse">
                            <path d="M25 0 L50 12.5 L50 37.5 L25 50 L0 37.5 L0 12.5 Z" fill="none" stroke="#94a3b8" stroke-width="1"/>
                        </pattern>
                    </defs>
                    <rect width="100%" height="100%" fill="url(#hex-grid)" />
                </svg>

                <svg class="absolute top-[10%] left-[20%] w-[400px] h-[100px] opacity-30" viewBox="0 0 400 100">
                    <text x="0" y="20" class="font-mono text-[10px] fill-slate-400">1 0 0 1 0 1 1 0</text>
                    <text x="40" y="50" class="font-mono text-[10px] fill-slate-300">0 1 1 0 1</text>
                    <text x="10" y="80" class="font-mono text-[10px] fill-sinus-red/40">1 1 0 1 0 0</text>
                </svg>

                <svg class="absolute top-[30%] left-0 w-full h-[200px] opacity-40" preserveAspectRatio="none" viewBox="0 0 1200 200">
                    <path d="M0 100 Q 150 50 300 100 T 600 100 T 900 100 T 1200 100" 
                          fill="none" stroke="#cbd5e1" stroke-width="1.5" stroke-dasharray="10,10"/>
                    <circle r="4" fill="#ef4444">
                        <animateMotion dur="10s" repeatCount="indefinite" path="M0 100 Q 150 50 300 100 T 600 100 T 900 100 T 1200 100" />
                    </circle>
                </svg>

                <svg class="absolute bottom-[-20%] right-[5%] w-[400px] h-[400px] opacity-30" viewBox="0 0 200 200">
                    <circle cx="100" cy="100" r="80" fill="none" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="20,10" />
                    <circle cx="100" cy="100" r="60" fill="none" stroke="#94a3b8" stroke-width="0.5" />
                    <circle cx="100" cy="100" r="40" fill="none" stroke="#ef4444" stroke-width="0.5" stroke-opacity="0.5" />
                    <line x1="100" y1="20" x2="100" y2="180" stroke="#cbd5e1" stroke-width="0.5" />
                    <line x1="20" y1="100" x2="180" y2="100" stroke="#cbd5e1" stroke-width="0.5" />
                </svg>

                <div class="absolute inset-0 w-full h-full">
                    <svg class="absolute top-[20%] right-[30%] w-6 h-6 opacity-40 text-slate-400" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 2L15 8L21 9L17 14L18 20L12 17L6 20L7 14L3 9L9 8L12 2Z" /> </svg>
                    <svg class="absolute bottom-[20%] left-[10%] w-4 h-4 opacity-60 text-sinus-red" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                        <path d="M12 5v14M5 12h14" /> </svg>
                    <svg class="absolute top-[40%] left-[40%] w-3 h-3 opacity-30 text-slate-500" viewBox="0 0 24 24" fill="currentColor">
                        <circle cx="12" cy="12" r="10" /> </svg>
                </div>

                <svg class="absolute bottom-[-10%] left-[-5%] w-[500px] h-[150px] opacity-20" viewBox="0 0 500 150">
                    <path d="M0 150 L50 150 L100 100 L200 100 L250 50 L350 50" fill="none" stroke="#64748b" stroke-width="2" />
                    <circle cx="350" cy="50" r="4" fill="#64748b" />
                    <circle cx="100" cy="100" r="3" fill="#ef4444" />
                </svg>
            </div>

            <div class="marquee-track relative z-10">
                <span class="marquee-text">SINUS GROUP</span>
                <span class="marquee-dot"></span>
                <span class="marquee-text highlight">THINK CREATE TRANSFORM</span>
                <span class="marquee-dot"></span>
                <span class="marquee-text">DIGITAL EXCELLENCE</span>
                <span class="marquee-dot"></span>
                <span class="marquee-text highlight">APPLIED AI</span>
                <span class="marquee-dot"></span>
                
                <span class="marquee-text">SINUS GROUP</span>
                <span class="marquee-dot"></span>
                <span class="marquee-text highlight">THINK CREATE TRANSFORM</span>
                <span class="marquee-dot"></span>
                <span class="marquee-text">DIGITAL EXCELLENCE</span>
                <span class="marquee-dot"></span>
                <span class="marquee-text highlight">APPLIED AI</span>
                <span class="marquee-dot"></span>
            </div>
        </div>
    </div>

    <footer class="bg-slate-900 text-white pt-24 pb-10 relative overflow-hidden">
        <div class="absolute top-0 right-0 -translate-y-1/2 translate-x-1/4 text-[20rem] font-sans font-black text-white/5 pointer-events-none select-none">SINUS</div>
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-4 gap-12 mb-20 relative z-10">
            <div class="col-span-1 md:col-span-2 space-y-6">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-sinus-red"></div>
                    <span class="font-sans font-bold text-2xl tracking-wide">SINUS GROUP</span>
                </div>
                <p class="text-slate-400 max-w-sm font-body font-light leading-relaxed">Hub panafricain d'innovation stratégique, créative et humaine.<br><span class="text-sinus-grey italic">Shaping the future, revealing potential.</span></p>
            </div>
            <div>
                <h4 class="font-sans font-bold text-sinus-grey mb-6 uppercase tracking-widest text-xs">Produit</h4>
                <ul class="space-y-4 text-sm text-slate-400">
                    <li><a href="{{ route('cards.demos') }}" class="hover:text-sinus-red transition-colors">Catalogue</a></li>
                    <li><a href="#" class="coming-soon hover:text-sinus-red transition-colors">Pour les Agences</a></li>
                    <li><a href="#" class="coming-soon hover:text-sinus-red transition-colors">Sécurité</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-sans font-bold text-sinus-grey mb-6 uppercase tracking-widest text-xs">Contact</h4>
                <ul class="space-y-4 text-sm text-slate-400">
                    <li>Ouagadougou, BF</li>
                    <li>contact@sinusgroup.com</li>
                    <li>+226 70 20 61 01</li>
                </ul>
            </div>
        </div>
        <div class="max-w-7xl mx-auto px-6 pt-8 border-t border-slate-800 flex flex-col md:flex-row justify-between items-center text-xs text-slate-500 uppercase tracking-widest">
            <p>© {{ date('Y') }} SINUS GROUP. Tous droits réservés. Crafted with ❤️ by <span class="text-[#DBC5E8]"><a href="https://wa.me/qr/DDFFE4TVX5GEB1">Zoldyck</a></span>  </p>
            <p>Think. Create. Transform.</p>
        </div>
    </footer>

    <script>
        // =================================================================
        // 0. INITIALISATION & CONFIGURATION
        // =================================================================
        gsap.registerPlugin(ScrollTrigger);

        // =================================================================
        // 1. SÉQUENCE D'INTRODUCTION (TIMELINE MAÎTRE)
        // =================================================================
        const masterTL = gsap.timeline({ defaults: { ease: "power4.out" } });

        // A. La Navbar descend
        if (document.getElementById('navbar')) {
            masterTL.from("#navbar", {
                y: -100,
                opacity: 0,
                duration: 1,
                ease: "back.out(1.7)"
            });
        }

        // B. Les Textes "THINK. CREATE. TRANSFORM." (Nouveau HTML)
        if (document.querySelectorAll('.reveal-stagger').length > 0) {
            masterTL.from(".reveal-stagger", {
                y: 100,
                opacity: 0,
                rotateX: -20,
                duration: 1.5,
                stagger: 0.2,
                ease: "power3.out"
            }, "-=0.5");
        } 

        // C. La Hero Card 3D (Apparition)
        // IMPORTANT : On cible le nouvel ID 'card-trigger'
        const actualCard = document.getElementById('hero-card');

        if (actualCard) {
            masterTL.from(actualCard, {
                x: 50,
                y: 50,
                opacity: 0, // Elle passe de 0 à 1 ici
                rotationY: -30,
                duration: 1.5,
                ease: "expo.out"
            }, "-=1.2")
            
            .to("#card-aura", {
                opacity: 1,
                scale: 1,
                duration: 1.5
            }, "-=1");
        }

        // D. Les éléments secondaires (Boutons, Badges...)
        if (document.querySelectorAll('.reveal-up').length > 0) {
            masterTL.from(".reveal-up", {
                y: 40,
                opacity: 0,
                duration: 1,
                stagger: 0.1,
                ease: "power2.out"
            }, "-=1");
        }

        // =================================================================
        // 2. INTERACTION 3D AVANCÉE (PARALLAXE SOURIS)
        // =================================================================
        // C'est ici que ça bloquait : on utilise 'card-trigger' maintenant
        const cardTrigger = document.getElementById('card-trigger'); 

        if (cardTrigger && actualCard) {
            cardTrigger.addEventListener('mousemove', (e) => {
                const rect = cardTrigger.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                
                const centerX = rect.width / 2;
                const centerY = rect.height / 2;
                
                const rotateX = ((y - centerY) / centerY) * -10; // Axe X inversé
                const rotateY = ((x - centerX) / centerX) * 10;  // Axe Y normal

                gsap.to(actualCard, {
                    rotationX: rotateX,
                    rotationY: rotateY,
                    duration: 0.5,
                    ease: "power2.out",
                    transformPerspective: 1000
                });
            });

            cardTrigger.addEventListener('mouseleave', () => {
                gsap.to(actualCard, {
                    rotationX: 0,
                    rotationY: 0,
                    duration: 1.5,
                    ease: "elastic.out(1, 0.5)"
                });
            });
        }

        // =================================================================
        // 3. ANIMATIONS AU SCROLL (CATALOGUE & SECTIONS)
        // =================================================================
        const scrollTargets = gsap.utils.toArray('.feature-card, .reveal-section');
        
        scrollTargets.forEach((el, index) => {
            gsap.from(el, {
                scrollTrigger: {
                    trigger: el,
                    start: "top 85%",
                    toggleActions: "play none none reverse"
                },
                y: 60,
                opacity: 0,
                duration: 0.8,
                delay: (index % 3) * 0.15,
                ease: "power2.out"
            });
        });

        // =================================================================
        // 4. ANIMATIONS D'AMBIANCE (BOUCLES INFINIES)
        // =================================================================
        
        // A. Blobs d'arrière-plan
        gsap.to(".animate-float, .animate-float-slow", {
            y: -40,
            x: 30,
            rotation: 10,
            duration: 8,
            repeat: -1,
            yoyo: true,
            ease: "sine.inOut"
        });

        // B. L'Onde du Header
        const heroWave = document.getElementById('hero-wave-main') || document.getElementById('hero-wave-path');
        if (heroWave) {
            gsap.to(heroWave, {
                attr: { d: "M0,400 Q360,600 720,400 T1440,400" },
                duration: 6,
                repeat: -1,
                yoyo: true,
                ease: "sine.inOut"
            });
        }

        // C. Les Vagues Digitales de l'Atelier
        if (document.querySelector('.digital-wave-1')) {
            gsap.to(".digital-wave-1", {
                strokeDashoffset: 0, 
                duration: 20,
                repeat: -1,
                ease: "none"
            });
            gsap.to(".digital-wave-1", {
                y: 20,
                duration: 4,
                repeat: -1,
                yoyo: true,
                ease: "sine.inOut"
            });
            gsap.to(".digital-wave-2", {
                x: -50,
                y: -20,
                duration: 5,
                repeat: -1,
                yoyo: true,
                ease: "sine.inOut",
                delay: 1
            });
        }

        // =================================================================
        // 5. SYSTÈME "COMING SOON" (TOAST)
        // =================================================================
        const toast = document.getElementById('coming-soon-toast');
        let toastTimer;

        document.querySelectorAll('.coming-soon').forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                if (!toast) return;
                
                clearTimeout(toastTimer);
                
                gsap.to(toast, { 
                    opacity: 1, 
                    y: -20, 
                    duration: 0.5, 
                    ease: "back.out(1.7)", 
                    pointerEvents: "auto" 
                });
                
                toastTimer = setTimeout(() => {
                    gsap.to(toast, { 
                        opacity: 0, 
                        y: 0, 
                        duration: 0.5, 
                        ease: "power2.in", 
                        pointerEvents: "none" 
                    });
                }, 3000);
            });
        });

        // =================================================================
        // 6. GESTION DU FORMULAIRE "L'ATELIER" (AJAX)
        // =================================================================
        const atelierForm = document.getElementById('atelier-form');
        const atelierBtn = document.getElementById('atelier-submit');
        const atelierContainer = document.getElementById('atelier-container');

        if (atelierForm) {
            atelierForm.addEventListener('submit', function(e) {
                e.preventDefault();

                // Feedback Visuel Immédiat
                const originalText = atelierBtn.innerText;
                atelierBtn.innerText = "TRANSMISSION EN COURS...";
                atelierBtn.disabled = true;
                atelierBtn.style.opacity = "0.7";

                const formData = new FormData(this);

                fetch("{{ route('contact.atelier') }}", {
                    method: "POST",
                    body: formData,
                    headers: {
                        "X-Requested-With": "XMLHttpRequest",
                        "X-CSRF-TOKEN": this.querySelector('input[name="_token"]').value
                    }
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        gsap.to(atelierForm, {
                            opacity: 0,
                            y: -30,
                            duration: 0.6,
                            ease: "power3.in",
                            onComplete: () => {
                                atelierContainer.innerHTML = `
                                    <div class="flex flex-col items-center justify-center py-12 text-center space-y-6 h-full">
                                        <div id="success-icon" class="w-24 h-24 bg-sinus-red/20 rounded-full flex items-center justify-center text-sinus-red border border-sinus-red/30 shadow-[0_0_30px_rgba(199,0,23,0.3)]">
                                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                        </div>
                                        <div class="space-y-2">
                                            <h3 class="text-3xl font-bold text-white uppercase tracking-tighter">Transmission Réussie</h3>
                                            <p class="text-slate-400 max-w-sm mx-auto leading-relaxed">
                                                Votre cahier des charges est entre les mains de l'Atelier. 
                                                Un stratège Sinus Group analysera votre vision et vous contactera sous 24h.
                                            </p>
                                        </div>
                                        <button onclick="window.location.reload()" class="mt-6 px-6 py-3 border border-white/20 rounded-lg text-xs font-bold uppercase tracking-widest text-slate-300 hover:text-white hover:border-white transition-colors">
                                            Nouvelle demande
                                        </button>
                                    </div>
                                `;
                                
                                gsap.from("#success-icon", { 
                                    scale: 0, 
                                    rotation: -180, 
                                    duration: 1, 
                                    ease: "elastic.out(1, 0.5)" 
                                });
                                
                                gsap.from(atelierContainer.querySelectorAll('h3, p, button'), {
                                    opacity: 0,
                                    y: 20,
                                    stagger: 0.15,
                                    duration: 0.8,
                                    ease: "power2.out",
                                    delay: 0.2
                                });
                            }
                        });
                    }
                })
                .catch(err => {
                    console.error("Erreur Atelier:", err);
                    atelierBtn.innerText = "ERREUR DE CONNEXION";
                    atelierBtn.style.backgroundColor = "#ef4444";
                    atelierBtn.disabled = false;
                    
                    setTimeout(() => {
                        atelierBtn.innerText = originalText;
                        atelierBtn.style.backgroundColor = "";
                    }, 3000);
                });
            });
        }


        // =================================================================
        // 7. MENU MOBILE RESPONSIVE
        // =================================================================
        const mobileBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        const iconOpen = document.getElementById('icon-open');
        const iconClose = document.getElementById('icon-close');
        let isMenuOpen = false;

        if (mobileBtn && mobileMenu) {
            mobileBtn.addEventListener('click', () => {
                isMenuOpen = !isMenuOpen;

                if (isMenuOpen) {
                    // Ouverture
                    mobileMenu.classList.remove('hidden');
                    iconOpen.classList.add('hidden');
                    iconClose.classList.remove('hidden');
                    
                    // Animation GSAP d'ouverture
                    gsap.fromTo(mobileMenu, 
                        { height: 0, opacity: 0 }, 
                        { height: 'auto', opacity: 1, duration: 0.4, ease: "power2.out" }
                    );
                    
                    // Animation des liens en cascade
                    gsap.from(".mobile-link", {
                        x: -20,
                        opacity: 0,
                        duration: 0.3,
                        stagger: 0.1,
                        delay: 0.1
                    });

                } else {
                    // Fermeture
                    iconOpen.classList.remove('hidden');
                    iconClose.classList.add('hidden');
                    
                    gsap.to(mobileMenu, {
                        height: 0,
                        opacity: 0,
                        duration: 0.3,
                        ease: "power2.in",
                        onComplete: () => mobileMenu.classList.add('hidden')
                    });
                }
            });

            // Fermer le menu quand on clique sur un lien
            document.querySelectorAll('.mobile-link').forEach(link => {
                link.addEventListener('click', () => {
                    isMenuOpen = false;
                    iconOpen.classList.remove('hidden');
                    iconClose.classList.add('hidden');
                    gsap.to(mobileMenu, { height: 0, opacity: 0, duration: 0.3, onComplete: () => mobileMenu.classList.add('hidden') });
                });
            });
        }

        // =================================================================
        // EFFET PARALLAXE SOURIS SUR LE HEADER
        // =================================================================
        const heroSection = document.querySelector('header');
        // On cible tous les éléments qui ont la classe .parallax-layer
        const layers = document.querySelectorAll('.parallax-layer');

        if (heroSection && layers.length > 0) {
            heroSection.addEventListener('mousemove', (e) => {
                // Calcul de la position de la souris par rapport au centre
                const x = (e.clientX - window.innerWidth / 2);
                const y = (e.clientY - window.innerHeight / 2);

                layers.forEach(layer => {
                    // On récupère la vitesse définie dans le HTML (data-speed)
                    const speed = layer.getAttribute('data-speed') || 0.05;
                    
                    // On bouge l'élément avec GSAP pour que ce soit fluide
                    gsap.to(layer, {
                        x: x * speed, 
                        y: y * speed, 
                        duration: 1, 
                        ease: "power2.out"
                    });
                });
            });
        }

        // Animation continue douce de l'onde principale
        gsap.to(".sine-wave-1", {
            attr: { d: "M0,300 Q360,400 720,300 T1440,300" }, 
            duration: 5,
            repeat: -1,
            yoyo: true,
            ease: "sine.inOut"
        });
    </script>

    <div id="coming-soon-toast" class="fixed bottom-10 left-1/2 -translate-x-1/2 z-[100] opacity-0 pointer-events-none">
        <div class="bg-slate-900 text-white px-8 py-4 rounded-2xl shadow-2xl border border-white/10 flex items-center gap-4 backdrop-blur-xl">
            <div class="w-10 h-10 rounded-full bg-sinus-red/20 flex items-center justify-center text-sinus-red">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
            </div>
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-sinus-red">Sinus Excellence</p>
                <p class="text-sm text-slate-300">Cette fonctionnalité arrive très bientôt.</p>
            </div>
        </div>
    </div>
</body>
</html>