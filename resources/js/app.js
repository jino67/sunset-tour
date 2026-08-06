import './bootstrap';
import Lenis from 'lenis';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import barba from '@barba/core';
import Zdog from 'zdog';

gsap.registerPlugin(ScrollTrigger);

const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

/* ---------- Petit voilier pseudo-3D (Zdog) pour le preloader ---------- */

function renderZdogBoat(canvas) {
    const illo = new Zdog.Illustration({ element: canvas, zoom: 2.6 });

    const boat = new Zdog.Group({ addTo: illo });

    new Zdog.Shape({
        addTo: boat,
        path: [
            { x: -26, y: 18 },
            { x: 26, y: 18 },
            { x: 18, y: 30 },
            { x: -18, y: 30 },
        ],
        closed: true,
        stroke: 8,
        color: '#173d54',
        fill: true,
    });

    new Zdog.Shape({
        addTo: boat,
        path: [
            { x: 0, y: 18 },
            { x: 0, y: -32 },
        ],
        stroke: 2,
        color: '#f5a35d',
    });

    new Zdog.Shape({
        addTo: boat,
        path: [
            { x: 0, y: -30 },
            { x: 24, y: 14 },
            { x: 0, y: 14 },
        ],
        closed: true,
        stroke: 1,
        color: '#ff6b4a',
        fill: true,
        translate: { z: 7 },
    });

    new Zdog.Shape({
        addTo: boat,
        path: [
            { x: 0, y: -18 },
            { x: -16, y: 14 },
            { x: 0, y: 14 },
        ],
        closed: true,
        stroke: 1,
        color: '#f2a9b3',
        fill: true,
        translate: { z: -7 },
    });

    let t = 0;

    (function animate() {
        t += 0.02;
        boat.rotate.y = Math.sin(t) * 0.35;
        boat.rotate.z = Math.sin(t * 0.7) * 0.05;
        illo.updateRenderGraph();
        if (document.body.contains(canvas)) {
            requestAnimationFrame(animate);
        }
    })();
}

/* ---------- Preloader (une seule fois par session) ---------- */

const preloader = document.querySelector('[data-preloader]');

if (preloader) {
    const alreadySeen = sessionStorage.getItem('sunsetTourPreloaderSeen');

    if (alreadySeen || prefersReducedMotion) {
        preloader.remove();
    } else {
        sessionStorage.setItem('sunsetTourPreloaderSeen', '1');
        document.documentElement.classList.add('overflow-hidden');

        const boatCanvas = preloader.querySelector('[data-zdog-boat]');
        if (boatCanvas) renderZdogBoat(boatCanvas);

        const dismiss = () => {
            document.documentElement.classList.remove('overflow-hidden');
            preloader.classList.add('opacity-0', 'pointer-events-none');
            window.setTimeout(() => preloader.remove(), 500);
        };

        const autoTimer = window.setTimeout(dismiss, 1700);

        preloader.querySelector('[data-preloader-skip]')?.addEventListener('click', () => {
            window.clearTimeout(autoTimer);
            dismiss();
        });
    }
}

/* ---------- Smooth scroll (persiste à travers les transitions Barba) ---------- */

let lenis = null;

if (!prefersReducedMotion) {
    lenis = new Lenis({ duration: 1.1 });
    lenis.on('scroll', ScrollTrigger.update);
    gsap.ticker.add((time) => lenis.raf(time * 1000));
    gsap.ticker.lagSmoothing(0);
}

/* ---------- Menu mobile ---------- */

const mobileMenuToggle = document.querySelector('[data-mobile-menu-toggle]');

const closeMobileMenu = () => {
    const menu = document.querySelector('[data-mobile-menu]');
    mobileMenuToggle?.setAttribute('aria-expanded', 'false');
    menu?.classList.add('hidden');
    menu?.classList.remove('flex');
};

mobileMenuToggle?.addEventListener('click', () => {
    const menu = document.querySelector('[data-mobile-menu]');
    const expanded = mobileMenuToggle.getAttribute('aria-expanded') === 'true';
    mobileMenuToggle.setAttribute('aria-expanded', String(!expanded));
    menu?.classList.toggle('hidden');
    menu?.classList.toggle('flex');
});

/* ---------- Webchat (persiste à travers les transitions Barba) ---------- */

const webchatToggle = document.querySelector('[data-webchat-toggle]');
const webchatPanel = document.querySelector('[data-webchat-panel]');

let onlineIndicatorLoaded = false;

function loadOnlineIndicator() {
    if (onlineIndicatorLoaded || prefersReducedMotion) return;
    const container = document.querySelector('[data-lottie-online]');
    if (!container) return;

    onlineIndicatorLoaded = true;

    // Build "light" (pas de moteur d'expressions, ~168K vs ~305K) + chargé à la demande
    // seulement à la première ouverture du webchat, pour ne pas alourdir le chargement initial
    // d'une page pour une micro-animation décorative que la plupart des visiteurs ne verront pas.
    Promise.all([
        import('lottie-web/build/player/lottie_light'),
        import('./lottie/pulse-online.json'),
    ]).then(([{ default: lottie }, { default: animationData }]) => {
        lottie.loadAnimation({
            container,
            renderer: 'svg',
            loop: true,
            autoplay: true,
            animationData,
        });
    });
}

webchatToggle?.addEventListener('click', () => {
    const isOpen = !webchatPanel?.classList.contains('hidden');
    webchatPanel?.classList.toggle('hidden', isOpen);
    webchatPanel?.classList.toggle('flex', !isOpen);
    webchatToggle.querySelector('[data-webchat-icon-open]')?.classList.toggle('hidden', !isOpen);
    webchatToggle.querySelector('[data-webchat-icon-close]')?.classList.toggle('hidden', isOpen);

    if (!isOpen) loadOnlineIndicator();
});

document.querySelector('[data-webchat-close]')?.addEventListener('click', () => webchatToggle?.click());

/* ---------- Curseur personnalisé, sillage de bateau (persiste à travers Barba) ---------- */

function initCustomCursor() {
    if (prefersReducedMotion) return;
    if (!window.matchMedia('(hover: hover) and (pointer: fine)').matches) return;

    const cursor = document.querySelector('[data-cursor]');
    if (!cursor) return;

    document.documentElement.classList.add('custom-cursor-active');
    cursor.classList.remove('hidden');

    const dot = cursor.querySelector('[data-cursor-dot]');
    const wakes = Array.from(cursor.querySelectorAll('[data-cursor-wake]'));
    const movers = [dot, ...wakes].map((el, index) => ({
        x: gsap.quickTo(el, 'x', { duration: 0.15 + index * 0.09, ease: 'power3' }),
        y: gsap.quickTo(el, 'y', { duration: 0.15 + index * 0.09, ease: 'power3' }),
    }));

    let revealed = false;

    window.addEventListener('pointermove', (event) => {
        if (!revealed) {
            revealed = true;
            gsap.to(cursor, { opacity: 1, duration: 0.3 });
        }
        movers.forEach(({ x, y }) => {
            x(event.clientX);
            y(event.clientY);
        });
    });

    document.addEventListener('pointerdown', () => gsap.to(dot, { scale: 0.7, duration: 0.2, overwrite: 'auto' }));
    document.addEventListener('pointerup', () => gsap.to(dot, { scale: 1, duration: 0.2, overwrite: 'auto' }));

    document.addEventListener('pointerover', (event) => {
        if (event.target.closest('a, button')) {
            gsap.to(dot, { scale: 1.8, duration: 0.3, overwrite: 'auto' });
        }
    });
    document.addEventListener('pointerout', (event) => {
        if (event.target.closest('a, button')) {
            gsap.to(dot, { scale: 1, duration: 0.3, overwrite: 'auto' });
        }
    });
}

initCustomCursor();

/* ---------- Scripts à réexécuter à chaque page (chargement initial + après Barba) ---------- */

function initParallax(container) {
    if (prefersReducedMotion) return;

    container.querySelectorAll('[data-parallax]').forEach((el) => {
        const speed = Number(el.getAttribute('data-parallax')) || 0.15;
        const wrap = el.closest('[data-parallax-wrap]') || el.parentElement;

        gsap.fromTo(
            el,
            { yPercent: -speed * 50 },
            {
                yPercent: speed * 50,
                ease: 'none',
                scrollTrigger: {
                    trigger: wrap,
                    start: 'top bottom',
                    end: 'bottom top',
                    scrub: true,
                },
            }
        );
    });
}

function initReveals(container) {
    const elements = Array.from(container.querySelectorAll('[data-reveal]'));

    if (elements.length === 0) return;

    ScrollTrigger.batch(elements, {
        start: 'top 85%',
        once: true,
        onEnter: (batch) => {
            gsap.from(batch, {
                opacity: 0,
                y: prefersReducedMotion ? 0 : 32,
                duration: prefersReducedMotion ? 0 : 0.9,
                ease: 'power2.out',
                stagger: prefersReducedMotion ? 0 : 0.12,
            });
        },
    });

    ScrollTrigger.refresh();
}

function initWaterCards(container) {
    if (prefersReducedMotion) return;

    container.querySelectorAll('[data-water-card]').forEach((card) => {
        const shine = card.querySelector('[data-water-shine]');
        if (!shine) return;

        const moveX = gsap.quickTo(shine, 'x', { duration: 0.5, ease: 'power3' });
        const moveY = gsap.quickTo(shine, 'y', { duration: 0.5, ease: 'power3' });

        card.addEventListener('pointermove', (event) => {
            const rect = card.getBoundingClientRect();
            moveX(event.clientX - rect.left);
            moveY(event.clientY - rect.top);
        });

        card.addEventListener('pointerenter', (event) => {
            const rect = card.getBoundingClientRect();
            gsap.set(shine, { x: event.clientX - rect.left, y: event.clientY - rect.top });
            gsap.to(shine, { opacity: 1, duration: 0.4, overwrite: 'auto' });
        });

        card.addEventListener('pointerleave', () => {
            gsap.to(shine, { opacity: 0, duration: 0.6, overwrite: 'auto' });
        });
    });
}

function initReservationWizard(container) {
    const wizard = container.querySelector('[data-reservation-wizard]');
    if (!wizard) return;

    const steps = Array.from(wizard.querySelectorAll('[data-step]'));
    const indicators = Array.from(wizard.querySelectorAll('[data-step-indicator]'));
    const whatsappNumber = wizard.getAttribute('data-whatsapp-number');
    let current = 0;

    function fieldValue(name) {
        const field = wizard.querySelector(`[data-field="${name}"]`);
        if (!field) return '';
        if (field.type === 'radio') {
            return wizard.querySelector(`[data-field="${name}"]:checked`)?.value ?? '';
        }
        return field.value;
    }

    function updateRecap() {
        const croisiere = fieldValue('croisiere');
        const personnes = fieldValue('personnes') || '1';

        const recapCroisiere = wizard.querySelector('[data-recap-croisiere]');
        const recapPersonnes = wizard.querySelector('[data-recap-personnes]');
        if (recapCroisiere) recapCroisiere.textContent = croisiere || 'Croisière non sélectionnée';
        if (recapPersonnes) recapPersonnes.textContent = `${personnes} personne(s)`;

        const message = [
            'Bonjour, je souhaite réserver une croisière Sunset Tour.',
            `Croisière : ${croisiere}`,
            `Nom : ${fieldValue('nom')}`,
            `Téléphone : ${fieldValue('telephone')}`,
            `Nombre de personnes : ${personnes}`,
            `Moyen de paiement souhaité : ${fieldValue('moyen_paiement')}`,
        ].join('\n');

        const submitLink = wizard.querySelector('[data-reservation-submit]');
        if (submitLink && whatsappNumber) {
            submitLink.href = `https://wa.me/${whatsappNumber}?text=${encodeURIComponent(message)}`;
        }
    }

    function showStep(index) {
        current = index;

        steps.forEach((step) => {
            step.classList.toggle('hidden', Number(step.getAttribute('data-step')) !== index);
        });

        indicators.forEach((indicator) => {
            const i = Number(indicator.getAttribute('data-step-indicator'));
            const active = i === index;
            indicator.classList.toggle('gradient-sunset', active);
            indicator.classList.toggle('text-lagoon-950', active);
            indicator.classList.toggle('bg-lagoon-900/5', !active);
            indicator.classList.toggle('text-lagoon-800/40', !active);
            indicator.querySelector('[data-step-number]')?.classList.toggle('hidden', active);
            indicator.querySelector('[data-step-icon]')?.classList.toggle('hidden', !active);
        });

        if (index === steps.length - 1) updateRecap();
    }

    wizard.querySelectorAll('[data-step-next]').forEach((btn) => {
        btn.addEventListener('click', () => {
            if (current < steps.length - 1) showStep(current + 1);
        });
    });

    wizard.querySelectorAll('[data-step-prev]').forEach((btn) => {
        btn.addEventListener('click', () => {
            if (current > 0) showStep(current - 1);
        });
    });

    showStep(0);
}

function initZoneMap(container) {
    container.querySelectorAll('[data-zone-map]').forEach((map) => {
        const pins = Array.from(map.querySelectorAll('[data-zone-pin]'));
        const panels = Array.from(map.querySelectorAll('[data-zone-panel]'));

        pins.forEach((pin) => {
            pin.addEventListener('click', () => {
                const slug = pin.getAttribute('data-zone-pin');

                pins.forEach((p) => p.setAttribute('aria-pressed', String(p === pin)));
                panels.forEach((panel) => {
                    panel.classList.toggle('hidden', panel.getAttribute('data-zone-panel') !== slug);
                });
            });
        });
    });
}

function initCounters(container) {
    const counters = Array.from(container.querySelectorAll('[data-counter]'));

    if (counters.length === 0) return;

    ScrollTrigger.batch(counters, {
        start: 'top 90%',
        once: true,
        onEnter: (batch) => {
            batch.forEach((el) => {
                const target = Number(el.getAttribute('data-counter'));
                const proxy = { value: 0 };

                gsap.to(proxy, {
                    value: target,
                    duration: prefersReducedMotion ? 0 : 1.6,
                    ease: 'power2.out',
                    onUpdate: () => {
                        el.textContent = Math.round(proxy.value).toLocaleString('fr-FR');
                    },
                });
            });
        },
    });
}

function initLightbox(container) {
    container.querySelectorAll('[data-lightbox]').forEach((trigger) => {
        trigger.addEventListener('click', () => {
            const src = trigger.getAttribute('data-lightbox');
            const overlay = document.createElement('div');
            overlay.className =
                'fixed inset-0 z-[90] flex items-center justify-center bg-lagoon-950/95 p-6 opacity-0 transition-opacity duration-300';
            overlay.innerHTML = `
                <button type="button" class="absolute right-6 top-6 text-sand-50/70 transition hover:text-sand-50" data-lightbox-close>
                    <span class="sr-only">Fermer</span>
                    <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/></svg>
                </button>
                <img src="${src}" alt="" class="max-h-[85vh] max-w-full rounded-xl object-contain shadow-2xl">
            `;
            document.body.appendChild(overlay);
            document.documentElement.classList.add('overflow-hidden');
            requestAnimationFrame(() => overlay.classList.remove('opacity-0'));

            const close = () => {
                overlay.classList.add('opacity-0');
                document.documentElement.classList.remove('overflow-hidden');
                window.setTimeout(() => overlay.remove(), 300);
                document.removeEventListener('keydown', onKey);
            };

            function onKey(event) {
                if (event.key === 'Escape') close();
            }

            overlay.addEventListener('click', (event) => {
                if (event.target === overlay || event.target.closest('[data-lightbox-close]')) close();
            });
            document.addEventListener('keydown', onKey);
        });
    });
}

let activeWaterShaders = [];

function initWaterShaderSections(container) {
    if (prefersReducedMotion) return;

    container.querySelectorAll('[data-water-shader]').forEach((canvas) => {
        let instance = null;
        let loading = false;

        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        if (instance) {
                            instance.start();
                        } else if (!loading) {
                            loading = true;
                            import('./water-shader.js').then(({ initWaterShader }) => {
                                instance = initWaterShader(canvas);
                                instance.start();
                                activeWaterShaders.push(instance);
                            });
                        }
                    } else {
                        instance?.stop();
                    }
                });
            },
            { threshold: 0.1 }
        );

        observer.observe(canvas);
    });
}

function updateActiveNav(pathname) {
    document.querySelectorAll('[data-nav-link]').forEach((link) => {
        link.classList.toggle('text-sunset-amber', link.pathname === pathname);
    });
}

function initPage(container) {
    initReveals(container);
    initLightbox(container);
    initWaterCards(container);
    initCounters(container);
    initParallax(container);
    initZoneMap(container);
    initWaterShaderSections(container);
    initReservationWizard(container);
    updateActiveNav(window.location.pathname);
}

initPage(document.querySelector('#contenu') ?? document);

/* ---------- Transitions de page (Barba + voile vague) ---------- */

if (!prefersReducedMotion) {
    const overlay = document.querySelector('[data-transition-overlay]');
    gsap.set(overlay, { yPercent: 100 });

    const animate = (vars) => new Promise((resolve) => gsap.to(overlay, { ...vars, onComplete: resolve }));

    barba.init({
        preventRunning: true,
        transitions: [
            {
                name: 'wave-fade',
                leave() {
                    closeMobileMenu();
                    ScrollTrigger.getAll().forEach((trigger) => trigger.kill());
                    activeWaterShaders.forEach((instance) => instance.destroy());
                    activeWaterShaders = [];

                    return animate({ yPercent: 0, duration: 0.55, ease: 'power2.inOut' });
                },
                enter({ next }) {
                    lenis?.scrollTo(0, { immediate: true });
                    window.scrollTo(0, 0);

                    document.title = new DOMParser().parseFromString(next.html, 'text/html').title;

                    initPage(next.container);

                    return animate({ yPercent: 100, duration: 0.6, ease: 'power2.inOut', delay: 0.15 });
                },
            },
        ],
    });
}
