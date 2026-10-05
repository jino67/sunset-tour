@extends('layouts.app')

@section('content')
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<style>
    /* --- CONFIGURATION DU DESIGN SYSTEM --- */
    :root {
        --bubble-bg: rgba(255, 255, 255, 0.05);
        --bubble-border: rgba(255, 255, 255, 0.1);
        --glass-intensity: blur(25px);
        /* Couleurs de texte dynamiques */
        --text-main: #ffffff;
        --text-muted: rgba(255, 255, 255, 0.6);
        --text-dim: rgba(255, 255, 255, 0.4);
        --bg-about-stroke: rgba(255, 255, 255, 0.1);
    }

    [data-theme="light"] {
        --bubble-bg: rgba(0, 0, 0, 0.02);
        --bubble-border: rgba(0, 0, 0, 0.08);
        --text-main: #1a1a1a;
        --text-muted: #4a4a4a;
        --text-dim: #717171;
        --bg-about-stroke: rgba(0, 0, 0, 0.05);
    }

    .hero-bg {
        position: relative;
        background: radial-gradient(circle at 20% 30%, rgba(197, 23, 34, 0.1), transparent 40%),
                    radial-gradient(circle at 80% 70%, rgba(157, 171, 172, 0.1), transparent 40%);
        overflow-x: hidden;
        color: var(--text-main);
    }

    /* --- EFFET BULLE D'EAU --- */
    .water-bubble-card {
        position: relative;
        background: var(--bubble-bg);
        backdrop-filter: var(--glass-intensity);
        -webkit-backdrop-filter: var(--glass-intensity);
        border: 1px solid var(--bubble-border);
        border-radius: 50px;
        overflow: hidden;
        transition: all 0.6s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .bubble-image-container {
        position: absolute;
        inset: 0;
        z-index: 0;
        opacity: 0.15;
        transition: 0.6s;
    }
    .water-bubble-card:hover .bubble-image-container {
        opacity: 0.4;
        transform: scale(1.1);
    }

    .bubble-content {
        position: relative;
        z-index: 10;
        height: 100%;
        display: flex;
        flex-direction: column;
        padding: 2.5rem;
    }

    /* --- SWIPERS CUSTOM --- */
    .header-swiper {
        width: 100%;
        height: 60vh;
        border-radius: 40px;
        margin-bottom: 4rem;
    }
    .header-slide-img {
        width: 100%; height: 100%;
        object-fit: cover;
        filter: brightness(0.4);
    }

    .stacked-swiper {
        width: 100%;
        max-width: 900px;
        padding: 50px 20px;
        margin: 0 auto;
    }
    
    /* Correction pour l'affichage des bullets de pagination */
    .swiper-pagination-bullet {
        background: var(--text-main) !important;
        opacity: 0.3;
    }
    .swiper-pagination-bullet-active {
        background: var(--theme-primary) !important;
        opacity: 1;
        width: 25px;
        border-radius: 10px;
    }

    /* --- NOUVEAUX STYLES POUR LA SECTION ABOUT --- */
    .vertical-text {
        writing-mode: vertical-rl;
        text-orientation: mixed;
    }
    .dots-pattern {
        background-image: radial-gradient(var(--text-muted) 1px, transparent 1px);
        background-size: 15px 15px;
    }

    /* Utilitaires de couleur forcés par variables */
    .dynamic-text { color: var(--text-main); }
    .dynamic-muted { color: var(--text-muted); }
    .dynamic-dim { color: var(--text-dim); }




@keyframes infinite-scroll {
    from { transform: translateX(0); }
    to { transform: translateX(-50%); }
}

.animate-infinite-scroll {
    display: flex;
    animation: infinite-scroll 40s linear infinite;
}

.massive-count {
    transition: color 0.7s ease, filter 0.7s ease;
    will-change: transform, filter;
}












.animate-infinity {
    display: inline-block; /* Nécessaire pour l'animation de transformation */
    animation: pulse-glow 3s infinite ease-in-out;
    will-change: filter, transform;
}

@keyframes pulse-glow {
    0%, 95%, 100% { transform: scale(1); filter: drop-shadow(0 0 10px var(--theme-primary)); }
    96% { transform: scale(1.1) translateX(2px); filter: drop-shadow(0 0 30px var(--theme-primary)); }
    98% { transform: scale(0.9) translateX(-2px); }
}
</style>

<div class="hero-bg min-h-screen pb-20">
    <div class="container mx-auto px-6 pt-16">
        
        <div class="header-swiper swiper">
            <div class="swiper-wrapper">
                <div class="swiper-slide overflow-hidden rounded-[40px]">
                    <img src="https://images.unsplash.com/photo-1518770660439-4636190af475?q=80&w=2070" class="header-slide-img">
                    <div class="absolute inset-0 flex flex-col items-center justify-center text-white p-10 text-center">
                        <span class="text-[10px] font-black uppercase tracking-[0.5em] mb-4 text-red-500">Pôle 01</span>
                        <h2 class="text-5xl font-black uppercase tracking-tighter italic">Tech <span class="text-red-600">Market</span></h2>
                    </div>
                </div>
                <div class="swiper-slide overflow-hidden rounded-[40px]">
                    <img src="https://images.unsplash.com/photo-1550751827-4bd374c3f58b?q=80&w=2070" class="header-slide-img">
                    <div class="absolute inset-0 flex flex-col items-center justify-center text-white p-10 text-center">
                        <span class="text-[10px] font-black uppercase tracking-[0.5em] mb-4 text-blue-400">Pôle 02</span>
                        <h2 class="text-5xl font-black uppercase tracking-tighter italic">Digital <span class="text-blue-500">Factory</span></h2>
                    </div>
                </div>
                <div class="swiper-slide overflow-hidden rounded-[40px]">
                    <img src="https://images.unsplash.com/photo-1523240715639-99a8083f1ffd?q=80&w=2070" class="header-slide-img">
                    <div class="absolute inset-0 flex flex-col items-center justify-center text-white p-10 text-center">
                        <span class="text-[10px] font-black uppercase tracking-[0.5em] mb-4 text-emerald-400">Pôle 03</span>
                        <h2 class="text-5xl font-black uppercase tracking-tighter italic">Tech <span class="text-emerald-500">Academy</span></h2>
                    </div>
                </div>
                <div class="swiper-slide overflow-hidden rounded-[40px]">
                    <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?q=80&w=2070" class="header-slide-img">
                    <div class="absolute inset-0 flex flex-col items-center justify-center text-white p-10 text-center">
                        <span class="text-[10px] font-black uppercase tracking-[0.5em] mb-4 text-purple-400">Pôle 04</span>
                        <h2 class="text-5xl font-black uppercase tracking-tighter italic">Sinus <span class="text-purple-500">Community</span></h2>
                    </div>
                </div>
            </div>
            <div class="swiper-pagination header-pagination"></div>
        </div>

        <header class="text-center mb-20">
            <h1 class="text-6xl md:text-8xl font-black tracking-tighter uppercase mb-6 dynamic-text" data-aos="fade-up">
                Sinus <span style="color: var(--theme-primary)">Techverse</span>
            </h1>
            <p class="text-xl max-w-2xl mx-auto uppercase tracking-widest text-[10px] font-bold dynamic-dim">La plateforme ou l'on Achete • Apprends • et Construit des technologies locales </p>
        </header>

        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6 mb-32">
            <div class="water-bubble-card h-[400px]" data-aos="fade-up" data-aos-delay="100">
                <div class="bubble-image-container"><img src="https://images.unsplash.com/photo-1555664424-778a1e5e1b48?q=80&w=1000" class="w-full h-full object-cover"></div>
                <div class="bubble-content">
                    <i class="fa-solid fa-cart-shopping text-4xl mb-6 text-red-500"></i>
                    <h3 class="text-2xl font-black uppercase mb-4 dynamic-text">Tech Market</h3>
                    <p class="text-[11px] leading-relaxed mb-auto uppercase tracking-wider dynamic-muted">Composants & Prototypage.</p>
                    <p class="text-[14px] font-black italic leading-tight mb-auto uppercase tracking-tight text-red-400 mt-2">Je veux acheter du matériel/outil. </p>
                    <a href="#" class="font-bold uppercase tracking-widest text-[9px] flex items-center gap-2 group text-red-500">Explorer <i class="fa-solid fa-arrow-right group-hover:translate-x-2 transition"></i></a>
                </div>
            </div>

            <div class="water-bubble-card h-[400px]" data-aos="fade-up" data-aos-delay="200">
                <div class="bubble-image-container"><img src="https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?q=80&w=1000" class="w-full h-full object-cover"></div>
                <div class="bubble-content">
                    <i class="fa-solid fa-microchip text-4xl mb-6 text-blue-400"></i>
                    <h3 class="text-2xl font-black uppercase mb-4 text-blue-400">Digit Factory</h3>
                    <p class="text-[11px] leading-relaxed mb-auto uppercase tracking-wider dynamic-muted">Software & IA Engineering.</p>
                    <p class="text-[14px] font-black italic leading-tight mb-auto uppercase tracking-tight text-red-400 mt-2">Je veux créer ou digitaliser mon activité . </p>
                    <a href="#" class="font-bold uppercase tracking-widest text-[9px] flex items-center gap-2 group text-blue-400">Concevoir <i class="fa-solid fa-arrow-right group-hover:translate-x-2 transition"></i></a>
                </div>
            </div>

            <div class="water-bubble-card h-[400px]" data-aos="fade-up" data-aos-delay="300">
                <div class="bubble-image-container"><img src="https://images.unsplash.com/photo-1523240715639-99a8083f1ffd?q=80&w=1000" class="w-full h-full object-cover"></div>
                <div class="bubble-content">
                    <i class="fa-solid fa-graduation-cap text-4xl mb-6 text-emerald-400"></i>
                    <h3 class="text-2xl font-black uppercase mb-4 text-emerald-400">Tech Academy</h3>
                    <p class="text-[11px] leading-relaxed mb-auto uppercase tracking-wider dynamic-muted">Formations Pratiques Elite.</p>
                     <p class="text-[14px] font-black italic leading-tight mb-auto uppercase tracking-tight text-red-400 mt-2">Je veux apprendre une compétence tech. </p>
                    <a href="#" class="font-bold uppercase tracking-widest text-[9px] flex items-center gap-2 group text-emerald-400">Apprendre <i class="fa-solid fa-arrow-right group-hover:translate-x-2 transition"></i></a>
                </div>
            </div>

            <div class="water-bubble-card h-[400px]" data-aos="fade-up" data-aos-delay="400">
                <div class="bubble-image-container"><img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?q=80&w=1000" class="w-full h-full object-cover"></div>
                <div class="bubble-content">
                    <i class="fa-solid fa-users-rays text-4xl mb-6 text-purple-400"></i>
                    <h3 class="text-2xl font-black uppercase mb-4 text-purple-400">Community</h3>
                    <p class="text-[11px] leading-relaxed mb-auto uppercase tracking-wider dynamic-muted">Collaboration & Réseau Tech.</p>
                    <p class="text-[14px] font-black italic leading-tight mb-auto uppercase tracking-tight text-red-400 mt-2">Je veux rejoindre la communauté techverse. </p>
                    <a href="#" class="font-bold uppercase tracking-widest text-[9px] flex items-center gap-2 group text-purple-400">Rejoindre <i class="fa-solid fa-arrow-right group-hover:translate-x-2 transition"></i></a>
                </div>
            </div>
        </div>

        <div class="text-center mb-10" data-aos="fade-up">
            <h2 class="text-4xl font-black uppercase italic dynamic-text">Détails des Pôles</h2>
            <div class="h-1 w-20 bg-[var(--theme-primary)] mx-auto mt-4"></div>
        </div>

        <div class="swiper stacked-swiper mb-32">
            <div class="swiper-wrapper">
                <div class="swiper-slide water-bubble-card p-12">
                    <div class="flex flex-col md:flex-row gap-8 items-center h-full">
                        <div class="w-48 h-48 shrink-0 rounded-full overflow-hidden border-4 border-red-600">
                            <img src="https://images.unsplash.com/photo-1518770660439-4636190af475?q=80&w=500" class="w-full h-full object-cover">
                        </div>
                        <div class="text-left">
                            <h4 class="text-3xl font-black mb-2 uppercase text-red-600">Tech Market</h4>
                            <p class="text-[10px] font-bold tracking-[0.3em] mb-4 uppercase text-red-400/60">Composant Tech</p>
                            <p class="mb-6 text-sm dynamic-muted">Approvisionnement en composants électroniques rares et promotion des prototypes innovants conçus localement pour Jeunes, Makers et Entreprise.</p>
                            <span class="px-4 py-2 bg-red-600/20 text-red-500 rounded-full text-[9px] font-black uppercase italic tracking-widest">Pôle Approvisionnement</span>
                        </div>
                    </div>
                </div>

                <div class="swiper-slide water-bubble-card p-12">
                    <div class="flex flex-col md:flex-row gap-8 items-center h-full">
                        <div class="w-48 h-48 shrink-0 rounded-full overflow-hidden border-4 border-blue-400">
                            <img src="https://images.unsplash.com/photo-1551434678-e076c223a692?q=80&w=500" class="w-full h-full object-cover">
                        </div>
                        <div class="text-left">
                            <h4 class="text-3xl font-black mb-2 uppercase text-blue-400">Digital Factory</h4>
                            <p class="text-[10px] font-bold tracking-[0.3em] mb-4 uppercase text-blue-400/60">Production Logicielle</p>
                            <p class="mb-6 text-sm dynamic-muted">Développement agile de plateformes SaaS, d'agents intelligents et automatisation des processus métier.</p>
                            <span class="px-4 py-2 bg-blue-400/20 text-blue-400 rounded-full text-[9px] font-black uppercase italic tracking-widest">Pôle Ingénierie</span>
                        </div>
                    </div>
                </div>

                <div class="swiper-slide water-bubble-card p-12">
                    <div class="flex flex-col md:flex-row gap-8 items-center h-full">
                        <div class="w-48 h-48 shrink-0 rounded-full overflow-hidden border-4 border-emerald-400">
                            <img src="https://images.unsplash.com/photo-1509062522246-3755977927d7?q=80&w=500" class="w-full h-full object-cover">
                        </div>
                        <div class="text-left">
                            <h4 class="text-3xl font-black mb-2 uppercase text-emerald-400">Tech Academy</h4>
                            <p class="text-[10px] font-bold tracking-[0.3em] mb-4 uppercase text-emerald-400/60">Transfert de Savoir</p>
                            <p class="mb-6 text-sm dynamic-muted">Formations intensives sur les technologies émergentes pour créer une nouvelle génération d'ingénieurs.</p>
                            <span class="px-4 py-2 bg-emerald-400/20 text-emerald-400 rounded-full text-[9px] font-black uppercase italic tracking-widest">Pôle Éducation</span>
                        </div>
                    </div>
                </div>

                <div class="swiper-slide water-bubble-card p-12">
                    <div class="flex flex-col md:flex-row gap-8 items-center h-full">
                        <div class="w-48 h-48 shrink-0 rounded-full overflow-hidden border-4 border-purple-400">
                            <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?q=80&w=500" class="w-full h-full object-cover">
                        </div>
                        <div class="text-left">
                            <h4 class="text-3xl font-black mb-2 uppercase text-purple-400">Community</h4>
                            <p class="text-[10px] font-bold tracking-[0.3em] mb-4 uppercase text-purple-400/60">Synergie & Réseau</p>
                            <p class="mb-6 text-sm dynamic-muted">L'endroit où les idées rencontrent les ressources. Réseau de mentors, investisseurs et passionnés.</p>
                            <span class="px-4 py-2 bg-purple-400/20 text-purple-400 rounded-full text-[9px] font-black uppercase italic tracking-widest">Pôle Écosystème</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="swiper-pagination stacked-pagination"></div>
        </div>


        



        <section id="convergence-trigger" class="relative min-h-screen overflow-hidden flex items-center justify-center transition-colors duration-700" style="background-color: var(--theme-nav-bg);">
            
            <div id="convergence-bg" class="absolute inset-0 opacity-10 pointer-events-none" 
                style="background: radial-gradient(circle at center, var(--theme-primary), transparent 70%);"></div>

            <div id="central-hub" class="relative z-10 text-center select-none pointer-events-none">
                <h2 class="text-7xl md:text-[12rem] font-black uppercase tracking-tighter leading-none" style="color: var(--theme-text); opacity: 0.15;">
                    SINUS<br>TECHVERSE
                </h2>
                <div id="convergence-line" class="h-[2px] w-0 bg-[var(--theme-primary)] mx-auto mt-4 transition-all duration-700"></div>
            </div>

            <div class="absolute inset-0 z-20 pointer-events-none flex items-center justify-center">
                
                <div class="floating-pôle absolute opacity-0" style="--pôle-color: #ef4444; --start-x: -150%; --start-y: -100%;">
                    <div class="w-72 md:w-96 p-1 bg-[var(--theme-bg)] rounded-[2.5rem] shadow-2xl border border-[var(--theme-border)]">
                        <div class="p-8 rounded-[2.3rem] border-2 border-[var(--pôle-color)] bg-[var(--pôle-color)]/5 backdrop-blur-3xl">
                            <div class="flex justify-between items-start mb-6">
                                <i class="fa-solid fa-cart-shopping text-[var(--pôle-color)] text-5xl"></i>
                                <span class="text-sm font-black opacity-40 uppercase tracking-widest" style="color: var(--theme-text)">Unit-01</span>
                            </div>
                            <h3 class="text-3xl font-black uppercase tracking-tighter mb-1" style="color: var(--theme-text)">Tech Market</h3>
                            <p class="text-[10px] font-bold uppercase tracking-[0.4em]" style="color: var(--pôle-color)">Un Flux Logistique Général Pour Vos Solutions</p>
                        </div>
                    </div>
                </div>

                <div class="floating-pôle absolute opacity-0" style="--pôle-color: #3b82f6; --start-x: 150%; --start-y: -80%;">
                    <div class="w-72 md:w-96 p-1 bg-[var(--theme-bg)] rounded-[2.5rem] shadow-2xl border border-[var(--theme-border)]">
                        <div class="p-8 rounded-[2.3rem] border-2 border-[var(--pôle-color)] bg-[var(--pôle-color)]/5 backdrop-blur-3xl">
                            <div class="flex justify-between items-start mb-6">
                                <i class="fa-solid fa-microchip text-[var(--pôle-color)] text-5xl"></i>
                                <span class="text-sm font-black opacity-40 uppercase tracking-widest" style="color: var(--theme-text)">Unit-02</span>
                            </div>
                            <h3 class="text-3xl font-black uppercase tracking-tighter mb-1" style="color: var(--theme-text)">Digital Factory</h3>
                            <p class="text-[10px] font-bold uppercase tracking-[0.4em]" style="color: var(--pôle-color)">AI & Engineering</p>
                        </div>
                    </div>
                </div>

                <div class="floating-pôle absolute opacity-0" style="--pôle-color: #10b981; --start-x: -160%; --start-y: 80%;">
                    <div class="w-72 md:w-96 p-1 bg-[var(--theme-bg)] rounded-[2.5rem] shadow-2xl border border-[var(--theme-border)]">
                        <div class="p-8 rounded-[2.3rem] border-2 border-[var(--pôle-color)] bg-[var(--pôle-color)]/5 backdrop-blur-3xl">
                            <div class="flex justify-between items-start mb-6">
                                <i class="fa-solid fa-graduation-cap text-[var(--pôle-color)] text-5xl"></i>
                                <span class="text-sm font-black opacity-40 uppercase tracking-widest" style="color: var(--theme-text)">Unit-03</span>
                            </div>
                            <h3 class="text-3xl font-black uppercase tracking-tighter mb-1" style="color: var(--theme-text)">Academy</h3>
                            <p class="text-[10px] font-bold uppercase tracking-[0.4em]" style="color: var(--pôle-color)">Incubateur de Talent</p>
                        </div>
                    </div>
                </div>

                <div class="floating-pôle absolute opacity-0" style="--pôle-color: #a855f7; --start-x: 160%; --start-y: 90%;">
                    <div class="w-72 md:w-96 p-1 bg-[var(--theme-bg)] rounded-[2.5rem] shadow-2xl border border-[var(--theme-border)]">
                        <div class="p-8 rounded-[2.3rem] border-2 border-[var(--pôle-color)] bg-[var(--pôle-color)]/5 backdrop-blur-3xl">
                            <div class="flex justify-between items-start mb-6">
                                <i class="fa-solid fa-flask text-[var(--pôle-color)] text-5xl"></i>
                                <span class="text-sm font-black opacity-40 uppercase tracking-widest" style="color: var(--theme-text)">Unit-04</span>
                            </div>
                            <h3 class="text-3xl font-black uppercase tracking-tighter mb-1" style="color: var(--theme-text)">Innovation</h3>
                            <p class="text-[10px] font-bold uppercase tracking-[0.4em]" style="color: var(--pôle-color)">Architecture du Futur</p>
                        </div>
                    </div>
                </div>

                <div class="floating-pôle absolute opacity-0" style="--pôle-color: #f59e0b; --start-x: 0%; --start-y: 160%;">
                    <div class="w-72 md:w-96 p-1 bg-[var(--theme-bg)] rounded-[2.5rem] shadow-2xl border border-[var(--theme-border)]">
                        <div class="p-8 rounded-[2.3rem] border-2 border-[var(--pôle-color)] bg-[var(--pôle-color)]/5 backdrop-blur-3xl">
                            <div class="flex justify-between items-start mb-6">
                                <i class="fa-solid fa-shield-halved text-[var(--pôle-color)] text-5xl"></i>
                                <span class="text-sm font-black opacity-40 uppercase tracking-widest" style="color: var(--theme-text)">Unit-05</span>
                            </div>
                            <h3 class="text-3xl font-black uppercase tracking-tighter mb-1" style="color: var(--theme-text)">Security</h3>
                            <p class="text-[10px] font-bold uppercase tracking-[0.4em]" style="color: var(--pôle-color)">Protocol Cyber-Défense</p>
                        </div>
                    </div>
                </div>

            </div>

            <div id="tech-interface" class="absolute bottom-10 z-30 opacity-0 translate-y-10 flex gap-6">
                <button class="interact-item px-8 py-4 border border-[var(--theme-border)] rounded-full bg-white/5 font-black uppercase text-xs tracking-[0.3em] hover:bg-[var(--theme-primary)] hover:text-white transition-all duration-500">Explorer l'univers</button>
            </div>
        </section>


        


        <section class="py-24 relative overflow-hidden">
            <div class="absolute right-[-2%] top-1/2 -translate-y-1/2 pointer-events-none select-none hidden lg:block">
                <h2 class="text-[10rem] font-black uppercase tracking-tighter vertical-text" 
                    style="-webkit-text-stroke: 1px var(--bg-about-stroke); color: transparent;">
                    ABOUT SINUS
                </h2>
            </div>

            <div class="flex flex-col lg:flex-row items-center gap-16 relative z-10">
                <div class="w-full lg:w-1/2 relative" data-aos="fade-right">
                    <div class="absolute -top-20 -left-8 w-32 h-32 dots-pattern opacity-30"></div>
                    
                    <div class="rounded-[40px] overflow-hidden border border-white/10 shadow-2xl relative bg-black">
                        <img src="https://images.unsplash.com/photo-1581092160562-40aa08e78837?q=80&w=1000" 
                             class="w-full h-[550px] object-cover filter grayscale hover:grayscale-0 transition-all duration-700">
                    </div>

                    <div class="absolute -bottom-10 -right-5 md:-right-10 w-56 h-56 bg-black rounded-full border-4 border-red-600 shadow-2xl flex flex-col items-center justify-center text-center p-4 transform hover:scale-105 transition duration-500" 
                         data-aos="zoom-in" data-aos-delay="400">
                        <span class="text-4xl font-black text-white italic">05 ANS</span>
                        <p class="text-[9px] font-black uppercase tracking-widest text-red-600">D'Expertise Tech</p>
                        <div class="w-10 h-[1px] bg-white/20 my-2"></div>
                        <p class="text-[8px] uppercase text-gray-400 tracking-tighter">Propulser l'innovation <br> locale</p>
                    </div>
                </div>

                <div class="w-full lg:w-1/2 space-y-8" data-aos="fade-left">
                    <div class="space-y-4">
                        <h3 class="text-4xl md:text-5xl font-black uppercase tracking-tighter leading-none dynamic-text">
                            Pourquoi Nous Sommes <br>
                            <span style="color: var(--theme-primary)">Vos Partenaires</span>
                        </h3>
                        <div class="h-1 w-20 bg-[var(--theme-primary)]"></div>
                    </div>

                    <p class="text-xl font-bold italic tracking-tight" style="color: var(--theme-primary)">
                        Nous transformons la complexité technologique en une expérience fluide et performante.
                    </p>

                    <div class="space-y-6 text-[12px] uppercase tracking-widest font-medium leading-relaxed dynamic-muted">
                        <p>Grâce à l'écosystème <span class="dynamic-text">Sinus Techverse</span>, nous brisons les barrières entre le hardware et le software. Là où d'autres voient des obstacles, nous concevons des ponts numériques robustes.</p>
                        <p>Chaque solution est le fruit d'une rigueur constante, alliant innovation agile et maîtrise technique pour garantir votre croissance dans l'ère digitale.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 pt-8 border-t border-white/5">
                        <div class="flex items-center gap-4 group cursor-pointer">
                            <div class="w-12 h-12 rounded-full flex items-center justify-center border border-red-600/30 bg-red-600/5 group-hover:bg-red-600 transition-all duration-300">
                                <i class="fa-solid fa-phone text-red-600 group-hover:text-white transition-colors"></i>
                            </div>
                            <div>
                                <p class="text-[8px] font-black tracking-[0.2em] uppercase dynamic-dim">Ligne Directe</p>
                                <p class="text-sm font-bold tracking-tighter dynamic-text">+226  04 73 38 38</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-4 group cursor-pointer">
                            <div class="w-12 h-12 rounded-full flex items-center justify-center border border-red-600/30 bg-red-600/5 group-hover:bg-red-600 transition-all duration-300">
                                <i class="fa-solid fa-envelope text-red-600 group-hover:text-white transition-colors"></i>
                            </div>
                            <div>
                                <p class="text-[8px] font-black tracking-[0.2em] uppercase dynamic-dim">Email Liaison</p>
                                <p class="text-sm font-bold tracking-tighter dynamic-text">contact@sinus-it.com</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>




        <section id="clients-universe" class="relative py-12 bg-[var(--theme-bg)] transition-colors duration-700 overflow-hidden">
            
            <div class="flags-wrapper flex gap-6 mb-10 opacity-30 pointer-events-none">
                <div class="flex gap-8 animate-infinite-scroll">
                    <div class="w-16 h-16 rounded-full border-2 border-[var(--theme-primary)] bg-[var(--theme-primary)]/10"></div>
                    <div class="w-16 h-16 rounded-full border-2 border-blue-500 bg-blue-500/10"></div>
                    <div class="w-16 h-16 rounded-full border-2 border-emerald-500 bg-emerald-500/10"></div>
                    <div class="w-16 h-16 rounded-full border-2 border-purple-500 bg-purple-500/10"></div>
                    <div class="w-16 h-16 rounded-full border-2 border-red-500 bg-red-500/10"></div>
                    <div class="w-16 h-16 rounded-full border-2 border-[var(--theme-primary)] bg-[var(--theme-primary)]/10"></div>
                    <div class="w-16 h-16 rounded-full border-2 border-blue-500 bg-blue-500/10"></div>
                </div>
            </div>

            <div class="container mx-auto px-6 flex flex-col lg:flex-row gap-16">
                
                <div class="lg:w-1/2 lg:h-screen lg:sticky lg:top-0 flex flex-col justify-center">
                    <h2 class="text-[12vw] md:text-8xl font-black uppercase tracking-tighter leading-[0.85]" style="color: var(--theme-text)">
                        ILS FONT <br> 
                        <span style="color: var(--theme-primary)">L'ÉCOSYSTÈME</span>
                    </h2>
                    <p class="mt-8 text-lg opacity-60 max-w-sm" style="color: var(--theme-text)">
                        La confiance de nos partenaires alimente chaque jour l'innovation technologique de Sinus.
                    </p>
                </div>

                <div class="lg:w-1/2 space-y-12 lg:py-[10vh] testimonials-stack">
                    
                    <div class="testimonial-card interact-item p-6 rounded-[3rem] bg-[var(--theme-bg)] border border-[var(--theme-border)] shadow-2xl backdrop-blur-xl">
                        <span class="text-emerald-500 font-black text-xs uppercase tracking-widest mb-6 block">Expertise Factory</span>
                        <p class="text-2xl font-medium leading-snug mb-8" style="color: var(--theme-text)">
                            "Sinus a transformé notre vision produit. Leur approche du développement IA est sans équivalent."
                        </p>
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-full bg-emerald-500/20 flex items-center justify-center text-emerald-500 font-bold">MK</div>
                            <div>
                                <h4 class="font-black uppercase text-sm" style="color: var(--theme-text)">Moussa Koné</h4>
                                <p class="text-[10px] opacity-50 uppercase tracking-tighter">Directeur Innovation</p>
                            </div>
                        </div>
                    </div>

                    <div class="testimonial-card interact-item p-10 rounded-[3rem] bg-[var(--theme-bg)] border border-[var(--theme-border)] shadow-2xl backdrop-blur-xl">
                        <span class="text-red-500 font-black text-xs uppercase tracking-widest mb-6 block">Fiabilité Market</span>
                        <p class="text-2xl font-medium leading-snug mb-8" style="color: var(--theme-text)">
                            "Le hardware Sinus est d'une robustesse incroyable. C'est le partenaire idéal pour nos infrastructures."
                        </p>
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-full bg-red-500/20 flex items-center justify-center text-red-500 font-bold">SD</div>
                            <div>
                                <h4 class="font-black uppercase text-sm" style="color: var(--theme-text)">Sarah Diallo</h4>
                                <p class="text-[10px] opacity-50 uppercase tracking-tighter">Architecte Réseau</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <section id="cta-sinus-section" class="relative min-h-screen flex items-center justify-center overflow-hidden transition-colors duration-700" style="background-color: var(--theme-bg);">
            
            <div class="absolute inset-0 opacity-10 pointer-events-none" 
                style="background: radial-gradient(circle at center, var(--theme-primary), transparent 70%);"></div>

            <div class="text-center relative z-10 px-6">
                <h2 class="massive-count text-[15vw] font-black leading-none tracking-tighter select-none" 
                    style="color: var(--theme-text); filter: drop-shadow(0 0 25px var(--theme-primary));">
                    SINUS <span style="color: var(--theme-primary)" class="animate-infinity">∞</span>
                </h2>
                
                <div class="overflow-hidden">
                    <p class="plus-you-text text-3xl md:text-6xl font-black uppercase tracking-tighter mt-4" style="color: var(--theme-text)">
                        L'infini des esprits <span style="color: var(--theme-primary)">connectés.</span>
                    </p>
                </div>
                
                <div class="mt-16 flex flex-col md:flex-row justify-center gap-6 opacity-0 translate-y-10" id="final-actions">
                    <button class="interact-item px-12 py-5 rounded-full font-black uppercase text-xs tracking-widest transition-all duration-500"
                            style="background-color: var(--theme-primary); color: #fff;">
                        Rejoindre le mouvement
                    </button>
                    
                    <div class="flex items-center gap-6 justify-center opacity-60">
                        <div class="flex flex-col items-center gap-1">
                            <i class="fa-solid fa-shield-halved text-xl" style="color: var(--theme-text)"></i>
                            <span class="text-[8px] font-black uppercase tracking-tighter" style="color: var(--theme-text)">Secure Core</span>
                        </div>
                        <div class="h-8 w-[1px] bg-[var(--theme-border)]"></div>
                        <div class="flex flex-col items-center gap-1">
                            <i class="fa-solid fa-award text-xl" style="color: var(--theme-text)"></i>
                            <span class="text-[8px] font-black uppercase tracking-tighter" style="color: var(--theme-text)">Certified Tech</span>
                        </div>
                        <div class="h-8 w-[1px] bg-[var(--theme-border)]"></div>
                        <div class="flex flex-col items-center gap-1">
                            <i class="fa-solid fa-globe text-xl" style="color: var(--theme-text)"></i>
                            <span class="text-[8px] font-black uppercase tracking-tighter" style="color: var(--theme-text)">Global Network</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>




    </div>
</div>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>

<script>
    window.onload = function() {
        
        // 1. Initialisation AOS
        AOS.init({
            duration: 1000,
            once: true,
            mirror: false
        });

        // 2. Initialisation Header Swiper
        const headerSwiper = new Swiper(".header-swiper", {
            effect: "fade",
            fadeEffect: { crossFade: true },
            loop: true,
            speed: 1000,
            autoplay: {
                delay: 4000,
                disableOnInteraction: false,
            },
            pagination: {
                el: ".header-pagination",
                clickable: true,
            },
        });

        // 3. Initialisation Stacked Cards Swiper
        const stackedSwiper = new Swiper(".stacked-swiper", {
            effect: "cards",
            grabCursor: true,
            loop: true,
            speed: 600,
            rotate: true,
            cardsEffect: {
                slideShadows: false,
                perSlideOffset: 10,
                perSlideRotate: 4,
            },
            pagination: {
                el: ".stacked-pagination",
                clickable: true,
            },
        });
        
        window.addEventListener('scroll', function() {
            AOS.refresh();
        });
    };







gsap.registerPlugin(ScrollTrigger);

// Initialisation des positions hors-écran
gsap.set(".floating-pôle", {
    x: (i, target) => target.style.getPropertyValue('--start-x'),
    y: (i, target) => target.style.getPropertyValue('--start-y'),
    rotateY: (i) => i % 2 === 0 ? 45 : -45,
    z: -1000
});

const convergenceTL = gsap.timeline({
    scrollTrigger: {
        trigger: "#convergence-trigger",
        start: "top top",
        end: "+=5000", 
        scrub: 1,
        pin: true,
    }
});

// 1. Entrée majestueuse au premier plan
convergenceTL.to(".floating-pôle", {
    opacity: 1,
    x: 0,
    y: 0,
    z: 100, // Passe devant le texte
    rotateY: 0,
    stagger: 0.2,
    ease: "power2.out"
});

// 2. Le texte en arrière-plan s'éclaire légèrement
convergenceTL.to("#central-hub h2", {
    opacity: 0.8,
    scale: 0.9,
    duration: 1
}, "-=1");

convergenceTL.to("#convergence-line", {
    width: "100%",
    duration: 1
}, "-=1");

// 3. Convergence ultime (les cartes se regroupent et fusionnent)
convergenceTL.to(".floating-pôle", {
    scale: 0.2,
    opacity: 0,
    filter: "blur(20px)",
    stagger: 0.1,
    duration: 1.5
});

// 4. Révélation de l'interface et mise en avant du texte final
convergenceTL.to("#central-hub h2", {
    scale: 1.1,
    color: "var(--theme-primary)",
    opacity: 1,
    duration: 1
});

convergenceTL.to("#tech-interface", {
    opacity: 1,
    y: 0,
    duration: 0.5
});










gsap.registerPlugin(ScrollTrigger);

// 1. Défilement des drapeaux
gsap.to(".flags-wrapper", {
    scrollTrigger: {
        trigger: "#clients-universe",
        start: "top bottom",
        end: "bottom top",
        scrub: 1
    },
    xPercent: -20,
    ease: "none"
});

// 2. Animation des témoignages (Parallaxe pro)
gsap.utils.toArray(".testimonial-card").forEach((card, i) => {
    gsap.fromTo(card, 
        { y: 200, opacity: 0, scale: 0.9 },
        { 
            y: -100, 
            opacity: 1, 
            scale: 1,
            scrollTrigger: {
                trigger: card,
                start: "top bottom",
                end: "bottom center",
                scrub: 1.5,
            }
        }
    );
});

// 3. Animation de la section finale +1M
const finalCTA = gsap.timeline({
    scrollTrigger: {
        trigger: "#cta-sinus-section",
        start: "top 70%", 
        toggleActions: "play none none reverse",
    }
});

finalCTA.from(".massive-count", {
    scale: 2,
    opacity: 0,
    filter: "blur(30px)",
    duration: 1.2,
    ease: "expo.out"
})
.from(".plus-you-text", {
    y: 80,
    opacity: 0,
    duration: 0.8,
    ease: "power4.out"
}, "-=0.8")
.to("#final-actions", {
    opacity: 1,
    y: 0,
    duration: 0.6,
    ease: "back.out(1.7)"
}, "-=0.4");
</script>
@endsection