<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('meta_description', 'SINUS GROUP accompagne les entrepreneurs, dirigeants et organisations à passer au niveau supérieur — Think. Create. Transform.')">
    <title>@yield('title', 'SINUS GROUP') — Think. Create. Transform.</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- GSAP -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>

    <style>
        :root {
            --rouge: #C70017;
            --bleu: #164194;
            --teal: #00948C;
            --gris: #9EACAC;
            --mauve: #A6607F;
            --orange: #B76200;
            --corail: #E94F35;
            --blanc: #FFFFFF;
            --fond: #FAFAFA;
            --texte: #1a1a1a;
            --texte-light: #555;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'DM Sans', sans-serif;
            font-size: 16px;
            line-height: 1.65;
            color: var(--texte);
            background: var(--blanc);
            overflow-x: hidden;
        }

        h1, h2, h3, h4 {
            font-family: 'Playfair Display', serif;
            line-height: 1.2;
        }

        a { text-decoration: none; color: inherit; }

        /* ===== HEADER ===== */
        #header {
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 1000;
            background: rgba(255,255,255,0.97);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(0,0,0,0.06);
            transition: box-shadow 0.3s ease;
        }
        #header.scrolled { box-shadow: 0 4px 24px rgba(0,0,0,0.08); }

        .header-inner {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 2rem;
            height: 72px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 2rem;
        }

        .logo {
            display: flex;
            flex-direction: column;
            line-height: 1;
        }
        .logo-main {
            font-family: 'Playfair Display', serif;
            font-weight: 900;
            font-size: 1.4rem;
            color: var(--bleu);
            letter-spacing: -0.5px;
        }
        .logo-main span { color: var(--rouge); }
        .logo-sub {
            font-size: 0.6rem;
            letter-spacing: 0.15em;
            color: var(--gris);
            text-transform: uppercase;
        }

        nav { display: flex; align-items: center; gap: 0.25rem; }
        nav a {
            padding: 0.5rem 0.9rem;
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--texte);
            border-radius: 6px;
            transition: all 0.2s;
            white-space: nowrap;
        }
        nav a:hover { background: #f0f0f0; color: var(--bleu); }
        nav a.active { color: var(--bleu); font-weight: 600; }

        /* Dropdown offres */
        .nav-dropdown { position: relative; }
        .nav-dropdown > a { display: flex; align-items: center; gap: 0.3rem; }
        .nav-dropdown > a::after {
            content: '▾';
            font-size: 0.7rem;
            opacity: 0.5;
        }
        .dropdown-menu {
            display: none;
            position: absolute;
            top: calc(100% + 8px);
            left: 0;
            background: white;
            border: 1px solid rgba(0,0,0,0.08);
            border-radius: 12px;
            padding: 0.5rem;
            min-width: 220px;
            box-shadow: 0 16px 48px rgba(0,0,0,0.12);
            z-index: 100;
        }
        .nav-dropdown:hover .dropdown-menu { display: block; }
        .dropdown-menu a {
            display: block;
            padding: 0.6rem 1rem;
            font-size: 0.85rem;
            border-radius: 8px;
        }
        .dropdown-menu a:hover { background: #f5f5f5; color: var(--rouge); }

        .btn-cta {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            background: var(--rouge);
            color: white !important;
            padding: 0.65rem 1.4rem;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.875rem;
            white-space: nowrap;
            transition: all 0.2s;
            border: none;
            cursor: pointer;
            font-family: 'DM Sans', sans-serif;
        }
        .btn-cta:hover { background: #a8001a; transform: translateY(-1px); box-shadow: 0 8px 24px rgba(199,0,23,0.3); }
        .btn-cta:hover { background: #a8001a !important; }

        .btn-outline {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            border: 2px solid var(--bleu);
            color: var(--bleu) !important;
            padding: 0.65rem 1.4rem;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.875rem;
            transition: all 0.2s;
            background: transparent;
            cursor: pointer;
            font-family: 'DM Sans', sans-serif;
        }
        .btn-outline:hover { background: var(--bleu); color: white !important; }

        /* Hamburger mobile */
        .hamburger {
            display: none;
            flex-direction: column;
            gap: 5px;
            background: none;
            border: none;
            cursor: pointer;
            padding: 4px;
        }
        .hamburger span {
            display: block;
            width: 24px;
            height: 2px;
            background: var(--texte);
            border-radius: 2px;
            transition: all 0.3s;
        }

        /* Mobile nav */
        #mobile-nav {
            display: none;
            position: fixed;
            top: 72px; left: 0; right: 0; bottom: 0;
            background: white;
            z-index: 999;
            overflow-y: auto;
            padding: 1.5rem 2rem 3rem;
        }
        #mobile-nav.open { display: block; }
        #mobile-nav a {
            display: block;
            padding: 1rem 0;
            font-size: 1.1rem;
            font-weight: 500;
            border-bottom: 1px solid #f0f0f0;
        }
        #mobile-nav .mobile-cta {
            margin-top: 2rem;
        }
        #mobile-nav .btn-cta {
            width: 100%;
            justify-content: center;
            font-size: 1rem;
            padding: 1rem;
        }

        /* ===== MAIN ===== */
        main { padding-top: 72px; }

        /* ===== SECTIONS UTILITAIRES ===== */
        .section { padding: 6rem 2rem; }
        .section-sm { padding: 4rem 2rem; }
        .container { max-width: 1200px; margin: 0 auto; }
        .container-narrow { max-width: 860px; margin: 0 auto; }

        .section-label {
            display: inline-block;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: var(--rouge);
            margin-bottom: 1rem;
        }
        .section-title {
            font-size: clamp(2rem, 4vw, 3rem);
            color: var(--bleu);
            margin-bottom: 1.5rem;
        }
        .section-sub {
            font-size: 1.1rem;
            color: var(--texte-light);
            max-width: 680px;
        }

        /* ===== BANDEAUX COLORÉS ===== */
        .bg-bleu { background: var(--bleu); color: white; }
        .bg-bleu .section-title { color: white; }
        .bg-rouge { background: var(--rouge); color: white; }
        .bg-light { background: #f8f8f8; }

        /* ===== GRILLE ===== */
        .grid-2 { display: grid; grid-template-columns: repeat(2, 1fr); gap: 2rem; }
        .grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 2rem; }
        .grid-4 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.5rem; }

        /* ===== CARDS ===== */
        .card {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            border: 1px solid rgba(0,0,0,0.06);
            transition: all 0.3s ease;
        }
        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 24px 48px rgba(0,0,0,0.08);
        }
        .card-accent {
            border-left: 4px solid var(--rouge);
        }

        /* ===== CHIFFRES ===== */
        .stat-number {
            font-family: 'Playfair Display', serif;
            font-size: 3.5rem;
            font-weight: 900;
            line-height: 1;
        }
        .stat-label {
            font-size: 0.9rem;
            opacity: 0.8;
            margin-top: 0.5rem;
        }

        /* ===== FOOTER ===== */
        footer {
            background: #0d0d0d;
            color: rgba(255,255,255,0.8);
            padding: 5rem 2rem 2rem;
        }
        .footer-grid {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1.5fr;
            gap: 3rem;
            padding-bottom: 3rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .footer-logo {
            font-family: 'Playfair Display', serif;
            font-weight: 900;
            font-size: 1.5rem;
            color: white;
            margin-bottom: 1rem;
        }
        .footer-logo span { color: var(--rouge); }
        .footer-desc {
            font-size: 0.9rem;
            line-height: 1.7;
            margin-bottom: 1.5rem;
            opacity: 0.7;
        }
        .footer-social { display: flex; gap: 0.75rem; }
        .footer-social a {
            width: 36px; height: 36px;
            background: rgba(255,255,255,0.08);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 0.8rem;
            transition: background 0.2s;
        }
        .footer-social a:hover { background: var(--rouge); }
        .footer-col-title {
            font-weight: 700;
            font-size: 0.85rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: white;
            margin-bottom: 1.2rem;
        }
        .footer-col a, .footer-col p {
            display: block;
            font-size: 0.875rem;
            opacity: 0.65;
            margin-bottom: 0.6rem;
            transition: opacity 0.2s;
        }
        .footer-col a:hover { opacity: 1; color: var(--rouge); }
        .footer-bottom {
            max-width: 1200px;
            margin: 2rem auto 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.8rem;
            opacity: 0.45;
        }

        /* ===== ANIMATIONS ===== */
        .fade-up {
            opacity: 0;
            transform: translateY(30px);
        }
        .fade-up.visible {
            opacity: 1;
            transform: translateY(0);
            transition: all 0.7s ease;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 1024px) {
            .grid-4 { grid-template-columns: repeat(2, 1fr); }
            .footer-grid { grid-template-columns: 1fr 1fr; gap: 2rem; }
        }

        @media (max-width: 768px) {
            nav, .header-cta { display: none; }
            .hamburger { display: flex; }
            .grid-2, .grid-3, .grid-4 { grid-template-columns: 1fr; }
            .section { padding: 4rem 1.5rem; }
            .footer-grid { grid-template-columns: 1fr; }
            .footer-bottom { flex-direction: column; gap: 0.5rem; text-align: center; }
        }

        /* ===== ALERTS ===== */
        .alert {
            padding: 1rem 1.5rem;
            border-radius: 10px;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
        }
        .alert-success { background: #e8f5e9; color: #2e7d32; border: 1px solid #c8e6c9; }
        .alert-error { background: #fce4ec; color: #c62828; border: 1px solid #f8bbd9; }

        /* ===== FORMS ===== */
        .form-group { margin-bottom: 1.25rem; }
        .form-group label {
            display: block;
            font-size: 0.875rem;
            font-weight: 600;
            margin-bottom: 0.4rem;
            color: var(--texte);
        }
        .form-group label .req { color: var(--rouge); }
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 0.85rem 1rem;
            border: 1.5px solid #e0e0e0;
            border-radius: 10px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.95rem;
            color: var(--texte);
            background: white;
            transition: border-color 0.2s, box-shadow 0.2s;
            outline: none;
        }
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: var(--bleu);
            box-shadow: 0 0 0 3px rgba(22,65,148,0.08);
        }
        .form-group textarea { resize: vertical; min-height: 120px; }
        .form-error { color: var(--rouge); font-size: 0.8rem; margin-top: 0.25rem; }

        @yield('styles')
    </style>

    @stack('head')
</head>
<body>

<!-- HEADER -->
<header id="header">
    <div class="header-inner">
        <a href="{{ route('home') }}" class="logo">
            <div class="logo-main">SINUS <span>GROUP</span></div>
            <div class="logo-sub">Think · Create · Transform</div>
        </a>

        <nav>
            <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">Qui nous sommes</a>

            <div class="nav-dropdown">
                <a href="{{ route('offres') }}" class="{{ request()->routeIs('offres*') ? 'active' : '' }}">Nos offres</a>
                <div class="dropdown-menu">
                    @foreach([
                        ['cap-clarte-360', 'CAP CLARTÉ 360°'],
                        ['sinus-direction', 'SINUS DIRECTION'],
                        ['sinus-business', 'SINUS BUSINESS'],
                        ['sinus-sales', 'SINUS SALES'],
                        ['sinus-access', 'SINUS ACCESS'],
                        ['sinus-impact', 'SINUS IMPACT'],
                        ['sinus-leadership', 'SINUS LEADERSHIP'],
                        ['sinus-backoffice', 'SINUS BACKOFFICE'],
                        ['sinus-ai-scale', 'SINUS AI SCALE'],
                    ] as [$slug, $nom])
                        <a href="{{ route('offre.detail', $slug) }}">{{ $nom }}</a>
                    @endforeach
                </div>
            </div>

            <a href="{{ route('formations') }}" class="{{ request()->routeIs('formations') ? 'active' : '' }}">Formations</a>
            <a href="{{ route('references') }}" class="{{ request()->routeIs('references') ? 'active' : '' }}">Références</a>
        </nav>

        <div class="header-cta">
            <a href="{{ route('commencer') }}" class="btn-cta">COMMENCER →</a>
        </div>

        <button class="hamburger" id="hamburger" aria-label="Menu">
            <span></span><span></span><span></span>
        </button>
    </div>
</header>

<!-- MOBILE NAV -->
<div id="mobile-nav">
    <a href="{{ route('about') }}">Qui nous sommes</a>
    <a href="{{ route('offres') }}">Nos offres</a>
    <a href="{{ route('formations') }}">Formations</a>
    <a href="{{ route('references') }}">Références</a>
    <div class="mobile-cta">
        <a href="{{ route('commencer') }}" class="btn-cta">COMMENCER →</a>
    </div>
</div>

<!-- MAIN -->
<main>
    @if(session('success'))
        <div style="max-width:1200px;margin:1rem auto;padding:0 2rem;">
            <div class="alert alert-success">✓ {{ session('success') }}</div>
        </div>
    @endif

    @yield('content')
</main>

<!-- FOOTER -->
<footer>
    <div class="footer-grid">
        <div>
            <div class="footer-logo">SINUS <span>GROUP</span></div>
            <p class="footer-desc">Nous accompagnons les entrepreneurs, créateurs, talents, dirigeants et organisations à passer au niveau supérieur — avec des méthodes et outils construits pour nos réalités.</p>
            <p style="font-size:0.85rem;opacity:0.55;margin-bottom:1rem;">Ouagadougou, Burkina Faso</p>
            <div class="footer-social">
                <a href="#">in</a>
                <a href="#">f</a>
                <a href="#">ig</a>
            </div>
        </div>
        <div class="footer-col">
            <div class="footer-col-title">Nos offres</div>
            @foreach(['cap-clarte-360'=>'CAP CLARTÉ 360°','sinus-direction'=>'SINUS DIRECTION','sinus-business'=>'SINUS BUSINESS','sinus-sales'=>'SINUS SALES','sinus-access'=>'SINUS ACCESS','sinus-impact'=>'SINUS IMPACT','sinus-leadership'=>'SINUS LEADERSHIP','sinus-backoffice'=>'SINUS BACKOFFICE','sinus-ai-scale'=>'SINUS AI SCALE'] as $slug => $nom)
                <a href="{{ route('offre.detail', $slug) }}">{{ $nom }}</a>
            @endforeach
        </div>
        <div class="footer-col">
            <div class="footer-col-title">Formations</div>
            <p>52 formations · 6 segments</p>
            <p>Jeunes · Femmes · PME</p>
            <p>Professionnels · Créatifs</p>
            <p>Transition & Impact</p>
            <p>Intra-entreprise</p>
            <a href="{{ route('formations') }}" style="color:var(--rouge);opacity:1;margin-top:0.5rem;">Voir le catalogue →</a>
        </div>
        <div class="footer-col">
            <div class="footer-col-title">Contact</div>
            <p>Derrière le CHU de Bogodogo</p>
            <p>Ouagadougou, Burkina Faso</p>
            <a href="mailto:contact@sinusgroupbf.com">contact@sinusgroupbf.com</a>
            <a href="tel:+22604733838">+226 04 73 38 38</a>
            <div style="margin-top:1rem;">
                <a href="{{ route('commencer') }}" class="btn-cta" style="font-size:0.85rem;padding:0.6rem 1.2rem;">Démarrer →</a>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <span>© 2026 SINUS GROUP — Think. Create. Transform. · Ouagadougou, Burkina Faso</span>
        <span>Tous droits réservés</span>
    </div>
</footer>

<script>
// Header scroll
const header = document.getElementById('header');
window.addEventListener('scroll', () => {
    header.classList.toggle('scrolled', window.scrollY > 20);
});

// Mobile nav
const hamburger = document.getElementById('hamburger');
const mobileNav = document.getElementById('mobile-nav');
hamburger.addEventListener('click', () => {
    mobileNav.classList.toggle('open');
    document.body.style.overflow = mobileNav.classList.contains('open') ? 'hidden' : '';
});

// Fade up animations
if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
    gsap.registerPlugin(ScrollTrigger);
    gsap.utils.toArray('.fade-up').forEach(el => {
        gsap.fromTo(el,
            { opacity: 0, y: 40 },
            {
                opacity: 1, y: 0, duration: 0.8, ease: 'power3.out',
                scrollTrigger: {
                    trigger: el,
                    start: 'top 88%',
                    toggleActions: 'play none none none'
                }
            }
        );
    });
}
</script>

@stack('scripts')

</body>
</html>
