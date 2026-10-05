<!DOCTYPE html>
<html lang="fr" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SINUS TECHVERSE | SHOP. LEARN. BUILD. TRANSFORM.</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    
    <style>
        /* =========================================
           SYSTÈME DE THÈMES DYNAMIQUE
        ========================================= */
        :root {
            --theme-bg: #0a0a0a;
            --theme-text: #ffffff;
            --theme-nav-bg: rgba(10, 10, 10, 0.7);
            --theme-border: rgba(255, 255, 255, 0.1);
            --theme-primary: #C51722;
            --theme-secondary: #9DABAC;
            --theme-footer-bg: #050505;
        }

        [data-theme="light"] {
            --theme-bg: #f8fafc;
            --theme-text: #1e293b;
            --theme-nav-bg: rgba(248, 250, 252, 0.8);
            --theme-border: rgba(0, 0, 0, 0.05);
            --theme-primary: #C51722;
            --theme-secondary: #475569;
            --theme-footer-bg: #f1f5f9;
        }

        [data-theme="professional"] {
            --theme-bg: #0f172a;
            --theme-text: #f1f5f9;
            --theme-nav-bg: rgba(15, 23, 42, 0.9);
            --theme-border: rgba(56, 189, 248, 0.2);
            --theme-primary: #38bdf8; /* Bleu Tech Pro */
            --theme-secondary: #94a3b8;
            --theme-footer-bg: #020617;
        }

        body { 
            background-color: var(--theme-bg); 
            color: var(--theme-text); 
            transition: background-color 0.4s ease, color 0.4s ease; 
            min-height: 100vh;
            cursor: none !important; /* Cache le curseur système */
        }

        /* Désactivation curseur sur les interactifs pour forcer le nôtre */
        a, button, input, select, textarea, .mobile-link, .interact-item { cursor: none !important; }

        /* =========================================
           NAVIGATION & LOGO ANIMÉ
        ========================================= */
        .nav-glass { 
            background: var(--theme-nav-bg); 
            backdrop-filter: blur(12px); 
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--theme-border); 
        }

        @keyframes quantumPulse {
            0% { opacity: 0.5; transform: scale(0.96); }
            100% { opacity: 1; transform: scale(1.02); }
        }
        .logo-path-red { animation: quantumPulse 2s infinite alternate ease-in-out; transform-origin: center; }
        .logo-path-grey { animation: quantumPulse 2s infinite alternate-reverse ease-in-out; transform-origin: center; }

        .dropdown-content {
            display: none;
            position: absolute;
            right: 0;
            top: 100%;
            min-width: 180px;
            z-index: 1000;
            background: var(--theme-bg);
            border: 1px solid var(--theme-border);
            border-radius: 1rem;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(10px);
            padding: 0.5rem;
        }
        .group:hover .dropdown-content { display: block; animation: slideIn 0.2s ease-out; }
        @keyframes slideIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

        /* =========================================
           MENU MOBILE (DRAWER)
        ========================================= */
        .mobile-menu-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.6);
            backdrop-filter: blur(8px);
            z-index: 200;
        }
        .mobile-menu-drawer {
            position: fixed;
            top: 0;
            right: -100%;
            width: 85%;
            max-width: 320px;
            height: 100vh;
            background: var(--theme-bg);    
            border-left: 1px solid var(--theme-border);
            z-index: 201;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            flex-direction: column;
            padding: 2rem 1.5rem;
        }
        .mobile-menu-drawer.active { right: 0; }
        .mobile-menu-overlay.active { display: block; }

        .mobile-link {
            display: flex; align-items: center; justify-content: space-between;
            padding: 1.25rem 1rem; border-radius: 1rem;
            background: rgba(255,255,255,0.03); border: 1px solid var(--theme-border);
            transition: 0.3s; margin-bottom: 0.75rem; text-decoration: none; color: inherit;
        }
        .mobile-link i { color: var(--theme-primary); }

        /* =========================================
           CURSEUR TECH-SCAN PREMIUM (ADAPTATIF)
        ========================================= */
        .cursor-dot {
            position: fixed;
            width: 6px; height: 6px;
            background-color: var(--theme-text);
            border-radius: 50%;
            pointer-events: none;
            z-index: 10001;
            transform: translate(-50%, -50%);
            mix-blend-mode: difference;
        }

        .cursor-frame {
            position: fixed;
            width: 35px; height: 35px;
            border: 1px solid var(--theme-primary);
            pointer-events: none;
            z-index: 10000;
            transform: translate(-50%, -50%) rotate(45deg);
            display: flex; align-items: center; justify-content: center;
            overflow: hidden;
            transition: width 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275), 
                        height 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275), 
                        border-color 0.3s ease, transform 0.4s ease;
        }

        /* Ligne de Scan Interne */
        .cursor-frame::after {
            content: '';
            position: absolute;
            width: 140%; height: 1px;
            background: linear-gradient(90deg, transparent, var(--theme-primary), transparent);
            box-shadow: 0 0 8px var(--theme-primary);
            animation: scan-line 2.5s linear infinite;
        }

        /* Coins (Brackets) de visée */
        .cursor-frame::before {
            content: '';
            position: absolute;
            inset: 0;
            background: 
                linear-gradient(var(--theme-primary), var(--theme-primary)) left top,
                linear-gradient(var(--theme-primary), var(--theme-primary)) left top,
                linear-gradient(var(--theme-primary), var(--theme-primary)) right bottom,
                linear-gradient(var(--theme-primary), var(--theme-primary)) right bottom;
            background-repeat: no-repeat;
            background-size: 8px 1px, 1px 8px;
            opacity: 0.3;
        }

        @keyframes scan-line { 0% { top: -10%; } 100% { top: 110%; } }

        /* Effet ZOOM TECH au survol */
        body.is-hovering .cursor-frame {
            width: 60px;
            height: 60px;
            transform: translate(-50%, -50%) rotate(135deg) scale(1.1);
            border-width: 2px;
            background-color: rgba(var(--theme-primary), 0.05);
        }
        body.is-hovering .cursor-frame::before { opacity: 1; }

        /* =========================================
           WHATSAPP & FOOTER
        ========================================= */
        .whatsapp-float { position: fixed; bottom: 40px; right: 40px; z-index: 9999; }
        .whatsapp-icon {
            width: 60px; height: 60px; background-color: #25d366; color: white;
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            font-size: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.3); position: relative;
        }
        .whatsapp-icon::before {
            content: ''; position: absolute; width: 100%; height: 100%;
            background-color: #25d366; border-radius: 50%; z-index: -1;
            animation: whatsapp-pulse 2s infinite;
        }
        @keyframes whatsapp-pulse { 0% { transform: scale(1); opacity: 0.7; } 100% { transform: scale(1.6); opacity: 0; } }

        @media (max-width: 1024px) {
            .cursor-dot, .cursor-frame { display: none !important; }
            body { cursor: auto !important; }
        }
    </style>

<style>
    /* Ondes de scan */
    .ripple-tech {
        width: 100%;
        height: 100%;
        animation: ripple-out 4s infinite cubic-bezier(0.165, 0.84, 0.44, 1);
    }

    @keyframes ripple-out {
        0% { transform: scale(0.6); opacity: 0; }
        20% { opacity: 0.3; }
        100% { transform: scale(2.2); opacity: 0; }
    }

    /* Pulsation du cœur (Partie Rouge/Primaire) */
    .animate-quantum-red {
        animation: quantumPulse 2s infinite alternate ease-in-out;
        transform-origin: center;
    }

    /* Pulsation du contour (Partie Grise/Texte) */
    .animate-quantum-grey {
        animation: quantumPulse 2s infinite alternate-reverse ease-in-out;
        transform-origin: center;
    }

    @keyframes quantumPulse {
        0% { opacity: 0.4; transform: scale(0.98); filter: blur(1px); }
        100% { opacity: 1; transform: scale(1.02); filter: blur(0px); }
    }

    /* Optionnel : Rotation très lente pour donner du volume */
    .logo-container svg {
        animation: slow-rotate 20s linear infinite;
    }
    @keyframes slow-rotate {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
</style>

</head>
<body class="font-sans antialiased">

    <div id="preloader" class="fixed inset-0 z-[9999] flex items-center justify-center bg-[var(--theme-bg)] transition-all duration-1000 ease-in-out">
        <div class="relative w-80 h-80 flex flex-col items-center justify-center">
            
            <div class="absolute inset-0 flex items-center justify-center">
                <div class="ripple-tech border border-[var(--theme-primary)] rounded-full absolute opacity-0"></div>
                <div class="ripple-tech border border-[var(--theme-primary)] rounded-full absolute opacity-0" style="animation-delay: 1s"></div>
                <div class="ripple-tech border border-[var(--theme-primary)] rounded-full absolute opacity-0" style="animation-delay: 2s"></div>
            </div>

            <div class="logo-container relative w-48 h-48 z-10 scale-90">
                <svg viewBox="0 0 772 724" class="w-full h-full drop-shadow-[0_0_20px_var(--theme-primary)]">
                    <g transform="translate(0,724) scale(0.1,-0.1)" stroke="none">
                        <path class="animate-quantum-red" fill="var(--theme-primary)" d="M3603 6540 c-40 -4 -94 -13 -120 -18 -27 -6 -66 -14 -87 -17 -22 -4 -49 -13 -60 -21 -11 -8 -32 -14 -46 -14 -21 0 -109 -38 -160 -69 -8 -5 -26 -14 -40 -20 -55 -26 -90 -48 -130 -81 -127 -106 -167 -143 -190 -175 -14 -20 -41 -53 -61 -74 -39 -41 -40 -43 -103 -166 -21 -41 -42 -78 -46 -80 -5 -3 -11 -24 -15 -48 -4 -23 -13 -53 -20 -67 -19 -35 -52 -201 -59 -290 -8 -119 27 -377 58 -425 9 -14 16 -37 16 -53 0 -27 11 -51 81 -177 16 -27 35 -63 43 -80 16 -34 192 -235 205 -235 5 0 26 -17 47 -37 49 -47 112 -90 184 -123 14 -7 32 -16 40 -21 8 -5 26 -14 40 -20 14 -6 39 -17 55 -25 17 -8 46 -17 65 -20 19 -4 45 -13 58 -21 12 -8 60 -18 105 -23 45 -5 117 -14 160 -21 107 -18 171 2 239 75 27 28 48 60 48 71 1 11 7 38 15 59 12 34 12 43 -1 67 -8 15 -14 38 -14 50 0 25 -48 83 -99 117 -30 21 -54 27 -141 34 -58 4 -116 12 -130 17 -14 5 -41 13 -60 16 -67 12 -168 62 -235 117 -80 65 -172 169 -204 233 -19 36 -37 68 -42 70 -4 3 -10 24 -14 48 -4 23 -14 56 -23 72 -11 23 -15 62 -15 160 0 98 4 137 15 160 9 17 19 50 23 75 4 25 13 52 20 60 8 8 19 26 25 40 44 99 184 248 285 303 64 35 143 67 164 67 12 0 32 6 44 12 12 7 67 15 122 18 76 4 111 11 147 28 45 22 118 98 118 122 0 7 7 27 16 46 15 31 15 37 0 81 -9 25 -16 55 -16 64 0 10 -6 22 -13 26 -8 4 -22 21 -32 36 -38 59 -143 90 -262 77z"/>
                        <path class="animate-quantum-red" fill="var(--theme-primary)" d="M2569 3560 c-69 -43 -109 -117 -109 -204 0 -54 4 -69 20 -83 11 -10 20 -22 20 -27 0 -14 51 -66 65 -66 6 0 18 -9 28 -20 29 -34 142 -28 210 10 83 47 110 95 111 201 0 79 -2 88 -27 118 -15 18 -27 36 -27 41 0 5 -20 21 -43 35 -66 38 -183 36 -248 -5z"/>
                        
                        <path class="animate-quantum-grey" fill="var(--theme-text)" opacity="0.4" d="M4850 6533 c-14 -10 -37 -24 -52 -30 -53 -23 -98 -111 -98 -191 0 -151 115 -240 282 -217 46 7 128 56 128 77 0 5 9 21 20 35 33 42 28 163 -9 228 -48 87 -209 145 -271 98z"/>
                        <path class="animate-quantum-grey" fill="var(--theme-text)" opacity="0.4" d="M3874 5556 c-70 -14 -104 -37 -146 -101 -44 -66 -45 -194 -3 -255 34 -49 106 -100 141 -100 113 0 362 -58 404 -95 8 -7 26 -16 40 -20 14 -4 33 -16 43 -26 10 -10 42 -37 72 -60 30 -23 55 -44 55 -48 0 -4 13 -21 29 -39 28 -30 41 -50 73 -112 7 -14 18 -29 24 -35 7 -5 15 -28 19 -50 3 -22 14 -51 23 -65 28 -42 31 -315 4 -372 -11 -24 -23 -59 -26 -79 -4 -21 -13 -42 -21 -49 -8 -7 -15 -19 -15 -27 0 -8 -9 -27 -20 -41 -12 -15 -40 -52 -63 -83 -38 -51 -128 -133 -182 -166 -42 -26 -145 -73 -160 -73 -9 0 -26 -5 -37 -11 -12 -6 -73 -15 -136 -20 -123 -10 -179 -29 -222 -74 -14 -14 -36 -37 -49 -50 -37 -39 -36 -200 3 -245 14 -17 26 -35 26 -40 0 -25 92 -69 157 -75 70 -7 220 7 276 24 18 6 55 17 82 26 28 9 70 20 94 26 24 5 49 13 55 18 6 5 56 32 111 61 55 29 118 69 140 89 22 20 55 48 73 61 30 22 138 140 184 202 10 13 27 35 38 50 11 14 20 30 20 36 0 5 8 20 19 33 10 13 22 35 26 49 4 14 14 32 22 41 7 9 17 34 20 55 3 22 12 48 19 59 7 11 16 38 20 60 3 22 12 51 19 65 18 35 27 255 16 385 -8 99 -16 137 -52 240 -6 17 -15 48 -20 70 -6 21 -15 45 -21 52 -6 7 -26 44 -44 83 -19 38 -38 70 -43 70 -5 0 -11 10 -15 23 -8 34 -208 254 -255 281 -10 6 -39 25 -63 43 -24 17 -72 46 -106 63 -34 17 -62 35 -62 40 0 5 -15 11 -32 15 -18 4 -42 13 -53 20 -11 6 -42 15 -70 19 -27 4 -61 15 -74 23 -14 9 -54 17 -95 19 -39 3 -93 9 -119 14 -57 12 -64 12 -143 -4z"/>
                    </g>
                </svg>
            </div>

            <div class="mt-10 font-mono text-[9px] tracking-[0.5em] uppercase opacity-40" style="color: var(--theme-text)">
                <span id="load-status">System.init()</span>
                <span class="animate-ping">.</span>
            </div>
        </div>
    </div>




    <div class="cursor-dot"></div>
    <div class="cursor-frame"></div>

    <a href="https://wa.me/04733838" class="whatsapp-float" target="_blank">
        <div class="whatsapp-icon"><i class="fa-brands fa-whatsapp"></i></div>
    </a>
    
    <nav class="nav-glass sticky top-0 z-50 p-4">
        <div class="container mx-auto flex justify-between items-center">
            <div class="flex items-center space-x-3">
            <a href="/" class="flex items-center gap-3 interactive group">
                <div class="relative w-14 h-14 md:w-16 md:h-16 transition-all duration-500 ease-out group-hover:scale-110 group-hover:rotate-3">
                    <div class="absolute inset-0 bg-[var(--theme-primary)] opacity-0 group-hover:opacity-20 blur-xl transition-opacity duration-500"></div>
                    
                    <svg viewBox="0 0 772 724" xmlns="http://www.w3.org/2000/svg" class="w-full h-full relative z-10 filter drop-shadow-[0_0_5px_rgba(197,23,34,0.2)] group-hover:drop-shadow-[0_0_12px_rgba(197,23,34,0.5)] transition-all">
                        <g transform="translate(0,724) scale(0.1,-0.1)" stroke="none">
                            <path class="logo-path-red fill-[var(--theme-primary)]" d="M3603 6540 c-40 -4 -94 -13 -120 -18 -27 -6 -66 -14 -87 -17 -22 -4 -49 -13 -60 -21 -11 -8 -32 -14 -46 -14 -21 0 -109 -38 -160 -69 -8 -5 -26 -14 -40 -20 -55 -26 -90 -48 -130 -81 -127 -106 -167 -143 -190 -175 -14 -20 -41 -53 -61 -74 -39 -41 -40 -43 -103 -166 -21 -41 -42 -78 -46 -80 -5 -3 -11 -24 -15 -48 -4 -23 -13 -53 -20 -67 -19 -35 -52 -201 -59 -290 -8 -119 27 -377 58 -425 9 -14 16 -37 16 -53 0 -27 11 -51 81 -177 16 -27 35 -63 43 -80 16 -34 192 -235 205 -235 5 0 26 -17 47 -37 49 -47 112 -90 184 -123 14 -7 32 -16 -40 -21 -8 -5 -26 -14 -40 -20 14 -6 39 -17 55 -25 17 -8 46 -17 65 -20 19 -4 45 -13 58 -21 12 -8 60 -18 105 -23 45 -5 117 -14 160 -21 107 -18 171 2 239 75 27 28 48 60 48 71 1 11 7 38 15 59 12 34 12 43 -1 67 -8 15 -14 38 -14 50 0 25 -48 83 -99 117 -30 21 -54 27 -141 34 -58 4 -116 12 -130 17 -14 5 -41 13 -60 16 -67 12 -168 62 -235 117 -80 65 -172 169 -204 233 -19 36 -37 68 -42 70 -4 3 -10 24 -14 48 -4 23 -14 56 -23 72 -11 23 -15 62 -15 160 0 98 4 137 15 160 9 17 19 50 23 75 4 25 13 52 20 60 8 8 19 26 25 40 44 99 184 248 285 303 64 35 143 67 164 67 12 0 32 6 44 12 12 7 67 15 122 18 76 4 111 11 147 28 45 22 118 98 118 122 0 7 7 27 16 46 15 31 15 37 0 81 -9 25 -16 55 -16 64 0 10 -6 22 -13 26 -8 4 -22 21 -32 36 -38 59 -143 90 -262 77z"/>
                            <path class="logo-path-red fill-[var(--theme-primary)]" d="M2569 3560 c-69 -43 -109 -117 -109 -204 0 -54 4 -69 20 -83 11 -10 20 -22 20 -27 0 -14 51 -66 65 -66 6 0 18 -9 28 -20 29 -34 142 -28 210 10 83 47 110 95 111 201 0 79 -2 88 -27 118 -15 18 -27 36 -27 41 0 5 -20 21 -43 35 -66 38 -183 36 -248 -5z"/>
                            <path class="logo-path-grey fill-[var(--theme-secondary)]" d="M4850 6533 c-14 -10 -37 -24 -52 -30 -53 -23 -98 -111 -98 -191 0 -151 115 -240 282 -217 46 7 128 56 128 77 0 5 9 21 20 35 33 42 28 163 -9 228 -48 87 -209 145 -271 98z"/>
                            <path class="logo-path-grey fill-[var(--theme-secondary)]" d="M3874 5556 c-70 -14 -104 -37 -146 -101 -44 -66 -45 -194 -3 -255 34 -49 106 -100 141 -100 113 0 362 -58 404 -95 8 -7 26 -16 40 -20 14 -4 33 -16 43 -26 10 -10 42 -37 72 -60 30 -23 55 -44 55 -48 0 -4 13 -21 29 -39 28 -30 41 -50 73 -112 7 -14 18 -29 24 -35 7 -5 15 -28 19 -50 3 -22 14 -51 23 -65 28 -42 31 -315 4 -372 -11 -24 -23 -59 -26 -79 -4 -21 -13 -42 -21 -49 -8 -7 -15 -19 -15 -27 0 -8 -9 -27 -20 -41 -12 -15 -40 -52 -63 -83 -38 -51 -128 -133 -182 -166 -42 -26 -145 -73 -160 -73 -9 0 -26 -5 -37 -11 -12 -6 -73 -15 -136 -20 -123 -10 -179 -29 -222 -74 -14 -14 -36 -37 -49 -50 -37 -39 -36 -200 3 -245 14 -17 26 -35 26 -40 0 -25 92 -69 157 -75 70 -7 220 7 276 24 18 6 55 17 82 26 28 9 70 20 94 26 24 5 49 13 55 18 6 5 56 32 111 61 55 29 118 69 140 89 22 20 55 48 73 61 30 22 138 140 184 202 10 13 27 35 38 50 11 14 20 30 20 36 0 5 8 20 19 33 10 13 22 35 26 49 4 14 14 32 22 41 7 9 17 34 20 55 3 22 12 48 19 59 7 11 16 38 20 60 3 22 12 51 19 65 18 35 27 255 16 385 -8 99 -16 137 -52 240 -6 17 -15 48 -20 70 -6 21 -15 45 -21 52 -6 7 -26 44 -44 83 -19 38 -38 70 -43 70 -5 0 -11 10 -15 23 -8 34 -208 254 -255 281 -10 6 -39 25 -63 43 -24 17 -72 46 -106 63 -34 17 -62 35 -62 40 0 5 -15 11 -32 15 -18 4 -42 13 -53 20 -11 6 -42 15 -70 19 -27 4 -61 15 -74 23 -14 9 -54 17 -95 19 -39 3 -93 9 -119 14 -57 12 -64 12 -143 -4z"/>
                        </g>
                    </svg>
                </div>

                <div class="flex flex-col">
                    <span class="font-black text-xl md:text-2xl uppercase tracking-tighter leading-none transition-colors duration-300 group-hover:text-white" style="color: var(--theme-primary)">
                        Sinus
                    </span>
                    <span class="text-[9px] md:text-[10px] uppercase tracking-[0.3em] font-bold opacity-50 group-hover:opacity-100 transition-opacity duration-300" style="color: var(--theme-secondary)">
                        Techverse
                    </span>
                </div>
            </a>
            </div>
            
            <div class="flex items-center space-x-4">
                <div class="hidden md:flex space-x-8 font-bold text-sm uppercase tracking-widest">
                    <a href="{{ route('public.market') }}" class="hover:opacity-70 transition">Market</a>
                    <a href="{{ route('public.academy') }}" class="hover:opacity-70 transition">Academy</a>
                    <a href="{{ route('public.factory') }}" class="hover:opacity-70 transition">Factory</a>
                    <a href="{{ route('public.community') }}" class="hover:opacity-70 transition">Community</a>
                </div>
                
                <div class="relative group">
                    <button class="p-2.5 rounded-2xl border border-gray-500/20 bg-white/5 flex items-center transition-all">
                        <i class="fa-solid fa-palette text-lg" style="color: var(--theme-primary)"></i>
                        <span class="ml-2 text-[10px] font-black hidden lg:inline tracking-widest uppercase">Thème</span>
                    </button>
                    <div class="dropdown-content p-2">
                        <button onclick="changeTheme('light')" class="w-full text-left px-4 py-3 hover:bg-white/5 rounded-lg transition flex items-center space-x-3">
                            <span class="w-4 h-4 rounded-full bg-orange-400"></span>
                            <span class="text-xs font-bold uppercase">Clair</span>
                        </button>
                        <button onclick="changeTheme('dark')" class="w-full text-left px-4 py-3 hover:bg-white/5 rounded-lg transition flex items-center space-x-3">
                            <span class="w-4 h-4 rounded-full bg-indigo-600"></span>
                            <span class="text-xs font-bold uppercase">Sombre</span>
                        </button>
                        <button onclick="changeTheme('professional')" class="w-full text-left px-4 py-3 hover:bg-white/5 rounded-lg transition flex items-center space-x-3">
                            <span class="w-4 h-4 rounded-full bg-emerald-500"></span>
                            <span class="text-xs font-bold uppercase">Pro</span>
                        </button>
                    </div>
                </div>

                <a href="{{ route('login') }}" class="hidden sm:block px-6 py-2.5 rounded-full text-white font-black text-xs uppercase tracking-widest transition" style="background-color: var(--theme-primary); box-shadow: 0 4px 15px -5px var(--theme-primary);">
                    Connexion
                </a>

                <button onclick="toggleMobileMenu()" class="md:hidden p-2.5 rounded-2xl border border-gray-500/20 bg-white/5 text-xl" style="color: var(--theme-primary) !important;">
                    <i class="fa-solid fa-bars-staggered"></i>
                </button>
            </div>
        </div>
    </nav>

    <div id="mobileMenuOverlay" class="mobile-menu-overlay" onclick="toggleMobileMenu()"></div>
    <div id="mobileMenuDrawer" class="mobile-menu-drawer">
        <div class="flex justify-between items-center mb-10">
            <span class="font-black uppercase tracking-[0.3em] text-[10px] opacity-40">Menu</span>
            <button onclick="toggleMobileMenu()" class="w-10 h-10 flex items-center justify-center rounded-full bg-white/5 border border-white/10">&times;</button>
        </div>
        <div class="flex flex-col flex-1">
            <a href="{{ route('public.market') }}" class="mobile-link"><span>Tech Market</span><i class="fa-solid fa-cart-shopping"></i></a>
            <a href="{{ route('public.academy') }}" class="mobile-link"><span>Academy</span><i class="fa-solid fa-graduation-cap"></i></a>
            <a href="{{ route('public.factory') }}" class="mobile-link"><span>Digital Factory</span><i class="fa-solid fa-microchip"></i></a>
            <a href="{{ route('public.community') }}" class="mobile-link"><span>Community</span><i class="fa-solid fa-users-rays"></i></a>
            <div class="mt-8 pt-8 border-t border-white/5">
                <a href="{{ route('login') }}" class="w-full py-4 rounded-2xl text-white text-center font-black uppercase tracking-widest text-xs flex items-center justify-center gap-3" style="background: var(--theme-primary)">Connexion <i class="fa-solid fa-arrow-right"></i></a>
            </div>
        </div>
        <div class="mt-auto grid grid-cols-3 gap-2">
            <button onclick="changeTheme('light')" class="p-3 rounded-xl bg-white/5 flex flex-col items-center"><span class="w-2 h-2 rounded-full bg-orange-400 mb-1"></span><span class="text-[8px] font-bold">CLAIR</span></button>
            <button onclick="changeTheme('dark')" class="p-3 rounded-xl bg-white/5 flex flex-col items-center"><span class="w-2 h-2 rounded-full bg-indigo-600 mb-1"></span><span class="text-[8px] font-bold">DARK</span></button>
            <button onclick="changeTheme('professional')" class="p-3 rounded-xl bg-white/5 flex flex-col items-center"><span class="w-2 h-2 rounded-full bg-emerald-500 mb-1"></span><span class="text-[8px] font-bold">PRO</span></button>
        </div>
    </div>

    <main>@yield('content')</main>

    <footer class="py-16 mt-20 border-t" style="background: var(--theme-footer-bg); border-color: var(--theme-border);">
        <div class="container mx-auto px-6 grid grid-cols-1 md:grid-cols-3 gap-12 text-center md:text-left">
            <div class="space-y-4">
                <p class="font-black text-2xl tracking-tighter" style="color: var(--theme-primary)">SINUS GROUP SARL</p>
                <p class="opacity-60 text-sm leading-relaxed">Innovation technologique au service de la transformation numérique en Afrique.</p>
            </div>
            <div class="flex flex-col items-center justify-center space-y-2">
                <p class="italic text-lg font-light opacity-80 uppercase tracking-[0.2em]">SHOP. LEARN. BUILD. TRANSFORM.</p>
            </div>
            <div class="md:text-right space-y-2 text-sm">
                <p class="font-black uppercase tracking-widest mb-4">Contact</p>
                <p class="opacity-70 font-bold">(+226) 04 73 38 38</p>
                <p class="opacity-50">Ouagadougou, Burkina Faso</p>
            </div>
        </div>
        <div class="mt-20 py-8 border-t border-[var(--theme-border)] bg-[var(--theme-bg)] transition-colors duration-700">
            <div class="container mx-auto px-6 flex flex-col md:flex-row items-center justify-between gap-6">
                
                <div class="flex items-center gap-4 order-2 md:order-1">
                    <div class="flex items-center gap-2 px-3 py-1 rounded-full bg-[var(--theme-primary)]/10 border border-[var(--theme-primary)]/20">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-[var(--theme-primary)] opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-[var(--theme-primary)]"></span>
                        </span>
                        <span class="text-[10px] font-black uppercase tracking-[0.2em]" style="color: var(--theme-primary)">System Active</span>
                    </div>
                    <p class="text-[10px] font-medium opacity-40 uppercase tracking-widest" style="color: var(--theme-text)">
                        ©2025 Sinus Techverse / All Units Reserved
                    </p>
                </div>

                <div class="flex items-center gap-2 font-mono text-[11px] order-1 md:order-2" style="color: var(--theme-text)">
                    <span class="opacity-40">&lt;compiled_by&gt;</span>
                    <a href="card-mariage.html" class="interact-item group relative px-2 py-1 overflow-hidden">
                        <span class="relative z-10 font-black uppercase tracking-tighter group-hover:text-white transition-colors duration-300" style="color: var(--theme-primary);">
                            zoldyck
                        </span>

                        <div class="absolute inset-0 z-0 bg-[var(--theme-primary)] translate-y-full group-hover:translate-y-0 transition-transform duration-300 ease-out"></div>
                    </a>
                    <span class="opacity-40">&lt;/&gt;</span>
                </div>

            </div>
        </div>
        
    </footer>

    <script>
        // Gestion Thème
        function changeTheme(themeName) {
            document.documentElement.setAttribute('data-theme', themeName);
            localStorage.setItem('theme', themeName);
            refreshHoverEffect(); // Relance la détection pour les nouveaux éléments
        }

        document.addEventListener('DOMContentLoaded', () => {
            changeTheme(localStorage.getItem('theme') || 'dark');
            initCursor();
        });

        function toggleMobileMenu() {
            document.getElementById('mobileMenuDrawer').classList.toggle('active');
            document.getElementById('mobileMenuOverlay').classList.toggle('active');
            document.body.style.overflow = document.getElementById('mobileMenuDrawer').classList.contains('active') ? 'hidden' : '';
        }

        // --- Logique Curseur Tech-Scan ---
        function initCursor() {
            const dot = document.querySelector('.cursor-dot');
            const frame = document.querySelector('.cursor-frame');
            let mX = 0, mY = 0, fX = 0, fY = 0;

            window.addEventListener('mousemove', (e) => {
                mX = e.clientX; mY = e.clientY;
                dot.style.left = mX + 'px'; dot.style.top = mY + 'px';
            });

            function animate() {
                // Suivi avec inertie (Lerp)
                fX += (mX - fX) * 0.15; fY += (mY - fY) * 0.15;
                frame.style.left = fX + 'px'; frame.style.top = fY + 'px';
                requestAnimationFrame(animate);
            }
            animate();
            refreshHoverEffect();
        }

        function refreshHoverEffect() {
            const interactives = document.querySelectorAll('a, button, .mobile-link, .interact-item');
            interactives.forEach(el => {
                el.addEventListener('mouseenter', () => document.body.classList.add('is-hovering'));
                el.addEventListener('mouseleave', () => document.body.classList.remove('is-hovering'));
            });
        }




window.addEventListener('load', () => {
    const preloader = document.getElementById('preloader');
    const status = document.getElementById('load-status');
    
    // Séquence de fin
    setTimeout(() => {
        status.innerText = "CORE CONNECTED";
        status.style.color = "var(--theme-primary)";
        status.style.opacity = "1";
    }, 1200);

    setTimeout(() => {
        preloader.style.transform = "translateY(-100%)"; // Sortie par le haut style "volet"
        preloader.style.opacity = "0";
        
        // Nettoyage
        setTimeout(() => preloader.remove(), 1000);
    }, 2200);
});
    </script>
</body>
</html>