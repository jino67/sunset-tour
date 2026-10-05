import './bootstrap';
import Lenis from 'lenis';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import barba from '@barba/core';
import Zdog from 'zdog';

gsap.registerPlugin(ScrollTrigger);

const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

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

    const grandVoile = new Zdog.Shape({
        addTo: boat,
        path: [
            { x: 0, y: -30 },
            { bezier: [{ x: 16, y: -16 }, { x: 22, y: 0 }, { x: 24, y: 14 }] },
            { x: 0, y: 14 },
        ],
        closed: true,
        stroke: 1,
        color: '#ff6b4a',
        fill: true,
        translate: { z: 7 },
    });

    const foc = new Zdog.Shape({
        addTo: boat,
        path: [
            { x: 0, y: -18 },
            { bezier: [{ x: -10, y: -8 }, { x: -14, y: 3 }, { x: -16, y: 14 }] },
            { x: 0, y: 14 },
        ],
        closed: true,
        stroke: 1,
        color: '#f2a9b3',
        fill: true,
        translate: { z: -7 },
    });

    const eau = new Zdog.Group({ addTo: illo, translate: { y: 34 } });

    const vagues = [
        new Zdog.Shape({
            addTo: eau,
            path: [
                { x: -46, y: 0 },
                { bezier: [{ x: -20, y: -5 }, { x: 20, y: 5 }, { x: 46, y: 0 }] },
            ],
            closed: false,
            stroke: 3,
            color: '#23577a',
        }),
        new Zdog.Shape({
            addTo: eau,
            path: [
                { x: -38, y: 9 },
                { bezier: [{ x: -14, y: 4 }, { x: 16, y: 14 }, { x: 40, y: 9 }] },
            ],
            closed: false,
            stroke: 2,
            color: '#173d54',
        }),
    ];

    let t = 0;
    let frameId = null;

    const etat = { evasion: 0 };

    (function animate() {
        if (!document.body.contains(canvas)) {
            frameId = null;

            return;
        }

        t += 0.02;
        boat.rotate.y = Math.sin(t) * 0.35;
        boat.rotate.z = Math.sin(t * 0.7) * 0.05;
        boat.translate.y = Math.sin(t * 0.9) * 2 + etat.evasion;

        grandVoile.translate.z = 7 + Math.sin(t * 1.3) * 2.5;
        foc.translate.z = -7 + Math.sin(t * 1.3 + 0.6) * 1.8;

        vagues[0].translate.x = Math.sin(t * 0.8) * 5;
        vagues[1].translate.x = Math.sin(t * 0.8 + 1.2) * -6;

        illo.updateRenderGraph();
        frameId = requestAnimationFrame(animate);
    })();

    return {
        boat,
        eau,
        etat,
        stop() {
            if (frameId) cancelAnimationFrame(frameId);
            frameId = null;
        },
    };
}

const preloader = document.querySelector('[data-preloader]');

if (preloader) {
    const alreadySeen = sessionStorage.getItem('sunsetTourPreloaderSeen');

    if (alreadySeen || prefersReducedMotion) {
        preloader.remove();
    } else {
        sessionStorage.setItem('sunsetTourPreloaderSeen', '1');
        document.documentElement.classList.add('overflow-hidden');

        const boatCanvas = preloader.querySelector('[data-zdog-boat]');
        const voilier = boatCanvas ? renderZdogBoat(boatCanvas) : null;

        let dismissed = false;

        const dismiss = () => {
            if (dismissed) return;
            dismissed = true;

            document.documentElement.classList.remove('overflow-hidden');

            if (voilier) {
                gsap.to(voilier.etat, { evasion: -190, duration: 0.75, ease: 'power2.in' });
                gsap.to(voilier.eau.translate, { y: 90, duration: 0.75, ease: 'power2.in' });
            }

            gsap.to(preloader, {
                opacity: 0,
                duration: 0.55,
                delay: 0.35,
                ease: 'power2.inOut',
                onComplete: () => {
                    voilier?.stop();
                    preloader.remove();
                    ScrollTrigger.refresh();
                },
            });
        };

        const autoTimer = window.setTimeout(dismiss, 1900);

        preloader.querySelector('[data-preloader-skip]')?.addEventListener('click', () => {
            window.clearTimeout(autoTimer);
            dismiss();
        });
    }
}

let lenis = null;
let navWave = null;

if (!prefersReducedMotion) {
    lenis = new Lenis({
        lerp: 0.085,
        smoothWheel: true,
        wheelMultiplier: 1,
        touchMultiplier: 1.5,
        autoRaf: false,
    });
    lenis.on('scroll', ScrollTrigger.update);
    gsap.ticker.add((time) => lenis.raf(time * 1000));
    gsap.ticker.lagSmoothing(0);
}

const siteHeader = document.querySelector('[data-site-header]');

if (siteHeader) {
    const syncHeaderScrolled = () => {
        siteHeader.setAttribute('data-scrolled', window.scrollY > 24 ? 'true' : 'false');
    };
    syncHeaderScrolled();
    window.addEventListener('scroll', syncHeaderScrolled, { passive: true });
}

const mobileMenuToggle = document.querySelector('[data-mobile-menu-toggle]');

const setMobileMenu = (open) => {
    const menu = document.querySelector('[data-mobile-menu]');
    if (menu) menu.dataset.open = open ? 'true' : 'false';
};

const closeMobileMenu = () => {
    mobileMenuToggle?.setAttribute('aria-expanded', 'false');
    setMobileMenu(false);
};

mobileMenuToggle?.addEventListener('click', () => {
    const expanded = mobileMenuToggle.getAttribute('aria-expanded') === 'true';
    mobileMenuToggle.setAttribute('aria-expanded', String(!expanded));
    setMobileMenu(!expanded);
});

const webchatToggle = document.querySelector('[data-webchat-toggle]');
const webchatPanel = document.querySelector('[data-webchat-panel]');

let onlineIndicatorLoaded = false;

function loadOnlineIndicator() {
    if (onlineIndicatorLoaded || prefersReducedMotion) return;
    const container = document.querySelector('[data-lottie-online]');
    if (!container) return;

    onlineIndicatorLoaded = true;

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

function openWebchatPanel() {
    if (!webchatPanel) return;
    webchatPanel.classList.remove('hidden');
    webchatPanel.classList.add('flex');
    webchatToggle?.querySelector('[data-webchat-icon-open]')?.classList.add('hidden');
    webchatToggle?.querySelector('[data-webchat-icon-close]')?.classList.remove('hidden');

    if (prefersReducedMotion) {
        webchatPanel.style.opacity = '1';
    } else {
        gsap.fromTo(
            webchatPanel,
            { autoAlpha: 0, y: 18, scale: 0.94 },
            { autoAlpha: 1, y: 0, scale: 1, duration: 0.45, ease: 'back.out(1.6)', overwrite: 'auto' }
        );
    }

    loadOnlineIndicator();
}

function closeWebchatPanel() {
    if (!webchatPanel) return;
    webchatToggle?.querySelector('[data-webchat-icon-open]')?.classList.remove('hidden');
    webchatToggle?.querySelector('[data-webchat-icon-close]')?.classList.add('hidden');

    const finish = () => {
        webchatPanel.classList.add('hidden');
        webchatPanel.classList.remove('flex');
    };

    if (prefersReducedMotion) {
        webchatPanel.style.opacity = '0';
        finish();
    } else {
        gsap.to(webchatPanel, {
            autoAlpha: 0,
            y: 18,
            scale: 0.94,
            duration: 0.25,
            ease: 'power2.in',
            overwrite: 'auto',
            onComplete: finish,
        });
    }
}

webchatToggle?.addEventListener('click', () => {
    const isOpen = !webchatPanel?.classList.contains('hidden');
    if (isOpen) {
        closeWebchatPanel();
    } else {
        openWebchatPanel();
    }
});

document.querySelector('[data-webchat-close]')?.addEventListener('click', () => closeWebchatPanel());

function webchatMarkdown(raw) {
    const esc = (s) => s.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    const inline = (s) =>
        esc(s)
            .replace(/\[([^\]]+)\]\((https?:\/\/[^\s)]+)\)/g, '<a href="$2" target="_blank" rel="noopener" class="font-medium text-sunset-coral underline underline-offset-2">$1</a>')
            .replace(/\*\*([^*]+)\*\*/g, '<strong class="font-semibold text-lagoon-950">$1</strong>')
            .replace(/(^|[^*])\*(?!\s)([^*\n]+?)\*/g, '$1<em>$2</em>');

    let html = '';
    let items = [];
    let listType = null;
    const flushList = () => {
        if (items.length) {
            const cls = listType === 'ol'
                ? 'my-1 list-decimal space-y-1 pl-5 marker:font-semibold marker:text-sunset-coral'
                : 'my-1 list-disc space-y-1 pl-5 marker:text-sunset-coral';
            html += `<${listType} class="${cls}">${items.map((i) => `<li>${i}</li>`).join('')}</${listType}>`;
        }
        items = [];
        listType = null;
    };
    let para = [];
    const flushPara = () => {
        if (para.length) html += `<p>${para.join('<br>')}</p>`;
        para = [];
    };

    for (const line of raw.replace(/\r/g, '').split('\n')) {
        const t = line.trim();
        const bullet = t.match(/^[-*•]\s+(.*)$/);
        const numbered = t.match(/^\d+[.)]\s+(.*)$/);
        const heading = t.match(/^#{1,6}\s+(.*)$/);
        if (bullet) {
            flushPara();
            if (listType && listType !== 'ul') flushList();
            listType = 'ul';
            items.push(inline(bullet[1]));
        } else if (numbered) {
            flushPara();
            if (listType && listType !== 'ol') flushList();
            listType = 'ol';
            items.push(inline(numbered[1]));
        } else if (heading) {
            flushList();
            flushPara();
            html += `<p class="font-semibold text-lagoon-950">${inline(heading[1])}</p>`;
        } else if (t === '') {
            flushList();
            flushPara();
        } else {
            flushList();
            para.push(inline(t));
        }
    }
    flushList();
    flushPara();
    return html || `<p>${inline(raw.trim())}</p>`;
}

function addWebchatBubble(text, role) {
    const thread = document.querySelector('[data-webchat-thread]');
    if (!thread) return null;

    const bubble = document.createElement('div');
    const isUser = role === 'user';
    bubble.className = isUser
        ? 'ml-auto w-fit max-w-[85%] rounded-2xl rounded-tr-sm gradient-sunset px-4 py-3 text-sm text-lagoon-950 shadow-sm'
        : 'w-fit max-w-[90%] space-y-2 rounded-2xl rounded-tl-sm bg-white px-4 py-3 text-sm leading-relaxed text-lagoon-900 shadow-sm';
    if (isUser) {
        bubble.textContent = text;
    } else {
        bubble.innerHTML = webchatMarkdown(text);
    }
    thread.appendChild(bubble);
    thread.scrollTop = thread.scrollHeight;
    return bubble;
}

function addWebchatTypingIndicator() {
    const thread = document.querySelector('[data-webchat-thread]');
    if (!thread) return null;

    const bubble = document.createElement('div');
    bubble.setAttribute('data-webchat-typing', '');
    bubble.className = 'flex w-fit items-center gap-1 rounded-2xl rounded-tl-sm bg-white px-4 py-3 shadow-sm';
    bubble.innerHTML = '<span class="h-1.5 w-1.5 animate-bounce rounded-full bg-lagoon-900/30" style="animation-delay:0ms"></span><span class="h-1.5 w-1.5 animate-bounce rounded-full bg-lagoon-900/30" style="animation-delay:120ms"></span><span class="h-1.5 w-1.5 animate-bounce rounded-full bg-lagoon-900/30" style="animation-delay:240ms"></span>';
    thread.appendChild(bubble);
    thread.scrollTop = thread.scrollHeight;
    return bubble;
}

function initWebchatConversation() {
    const form = document.querySelector('[data-webchat-form]');
    const input = document.querySelector('[data-webchat-input]');
    const sendBtn = document.querySelector('[data-webchat-send]');
    const webchatEl = document.querySelector('[data-webchat]');
    const thread = document.querySelector('[data-webchat-thread]');
    if (!form || !input || !thread) return;

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
    const urls = {
        croisieres: webchatEl?.getAttribute('data-url-croisieres') ?? '/nos-croisieres',
        offres: webchatEl?.getAttribute('data-url-offres') ?? '/nos-offres',
        flotte: webchatEl?.getAttribute('data-url-flotte') ?? '/flotte',
        reservation: webchatEl?.getAttribute('data-url-reservation') ?? '/reservation',
        contact: webchatEl?.getAttribute('data-url-contact') ?? '/contact',
        souvenirs: webchatEl?.getAttribute('data-url-souvenirs') ?? '/souvenirs',
        blog: webchatEl?.getAttribute('data-url-blog') ?? '/blog',
        message: webchatEl?.getAttribute('data-url-message') ?? '/webchat/message',
    };

    const HISTORY_KEY = 'sunsetTourWebchatHistory';
    const loadHistory = () => {
        try {
            const raw = JSON.parse(localStorage.getItem(HISTORY_KEY));
            return Array.isArray(raw) ? raw : [];
        } catch {
            return [];
        }
    };
    const history = loadHistory();
    const saveHistory = () => {
        try {
            localStorage.setItem(HISTORY_KEY, JSON.stringify(history.slice(-20)));
        } catch {

        }
    };
    history.forEach((m) => addWebchatBubble(m.content, m.role));

    const suggestionsParDefaut = [
        { type: 'link', label: 'Voir les croisières', href: urls.croisieres },
        { type: 'reply', label: 'Nos tarifs', message: 'Bonjour, je souhaite connaître vos tarifs et disponibilités pour une croisière.' },
        { type: 'reply', label: 'Privatiser un événement', message: 'Bonjour, je souhaite privatiser une croisière pour un événement.' },
    ];

    // Les suggestions suivent le SENS de la réponse : la 1re règle qui matche
    // gagne, donc l'ordre va du plus spécifique au plus générique (Souvenirs et
    // Blog passent avant la règle croisière, pour ne pas proposer « Réserver »
    // sur une réponse qui parle de photos ou d'articles).
    const reglesSuggestions = [
        {
            motifs: /souvenir|photo|album|téléchar/i,
            items: [
                { type: 'link', label: 'Ouvrir la page Souvenirs', href: urls.souvenirs },
                { type: 'link', label: 'Voir les croisières', href: urls.croisieres },
            ],
        },
        {
            motifs: /blog|article|magazine|à lire/i,
            items: [
                { type: 'link', label: 'Lire le blog', href: urls.blog },
                { type: 'link', label: 'Voir les croisières', href: urls.croisieres },
            ],
        },
        {
            motifs: /privatis/i,
            items: [
                { type: 'reply', label: 'Quel est le tarif ?', message: 'Quel est le tarif pour une privatisation ?' },
                { type: 'link', label: 'Nous contacter', href: urls.contact },
            ],
        },
        {
            motifs: /réserv|paiement|mobile money|wave|orange money|mtn/i,
            items: [
                { type: 'link', label: 'Réserver ma place', href: urls.reservation },
                { type: 'link', label: 'Voir le calendrier', href: urls.croisieres },
            ],
        },
        {
            motifs: /tarif|prix|fcfa|pass/i,
            items: [
                { type: 'reply', label: 'Comment réserver ?', message: 'Comment puis-je réserver et quels moyens de paiement acceptez-vous ?' },
                { type: 'link', label: 'Voir toutes les offres', href: urls.offres },
            ],
        },
        {
            motifs: /flotte|bateau|embarcation|pont/i,
            items: [
                { type: 'link', label: 'Découvrir la flotte', href: urls.flotte },
                { type: 'reply', label: 'Nos tarifs', message: 'Bonjour, je souhaite connaître vos tarifs et disponibilités pour une croisière.' },
            ],
        },
        {
            motifs: /croisière|dimanche|place|disponib|embarqu/i,
            items: [
                { type: 'link', label: 'Réserver ma place', href: urls.reservation },
                { type: 'link', label: 'Voir le calendrier complet', href: urls.croisieres },
            ],
        },
    ];

    function suggestionsPourReponse(texteReponse) {
        if (!texteReponse) return suggestionsParDefaut;

        const regle = reglesSuggestions.find((r) => r.motifs.test(texteReponse));
        return regle ? regle.items : suggestionsParDefaut;
    }

    let currentSuggestionRow = null;

    function clearSuggestions() {
        currentSuggestionRow?.remove();
        currentSuggestionRow = null;
    }

    function buildSuggestionChip(item) {
        const chipClass =
            'rounded-full border border-sunset-coral/30 bg-white px-3.5 py-1.5 text-xs font-medium text-sunset-coral shadow-sm transition hover:bg-sunset-coral hover:text-white';

        if (item.type === 'link') {
            const a = document.createElement('a');
            a.href = item.href;
            a.className = chipClass;
            a.textContent = item.label;
            return a;
        }

        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = chipClass;
        btn.textContent = item.label;
        btn.addEventListener('click', () => sendMessage(item.message));
        return btn;
    }

    function appendSuggestions(texteReponse) {
        clearSuggestions();
        const row = document.createElement('div');
        row.className = 'flex flex-wrap gap-2';
        suggestionsPourReponse(texteReponse).forEach((item) => row.appendChild(buildSuggestionChip(item)));
        thread.appendChild(row);
        currentSuggestionRow = row;
        thread.scrollTop = thread.scrollHeight;
    }

    async function sendMessage(message) {
        clearSuggestions();
        let dernierReponseTexte = null;
        addWebchatBubble(message, 'user');
        const historyToSend = history.slice(-10);
        history.push({ role: 'user', content: message });
        saveHistory();
        input.disabled = true;
        if (sendBtn) sendBtn.disabled = true;

        const typing = addWebchatTypingIndicator();

        try {
            const response = await fetch(urls.message, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken ?? '',
                },
                body: JSON.stringify({ message, history: historyToSend }),
            });

            const data = await response.json();
            typing?.remove();

            if (response.ok && data.reply) {
                addWebchatBubble(data.reply, 'assistant');
                dernierReponseTexte = data.reply;
                history.push({ role: 'assistant', content: data.reply });
                saveHistory();
            } else {
                addWebchatBubble("Désolé, je n'ai pas pu traiter votre message. Réessayez dans un instant.", 'assistant');
            }
        } catch (error) {
            typing?.remove();
            addWebchatBubble('Connexion impossible pour le moment. Réessayez dans un instant.', 'assistant');
        } finally {
            appendSuggestions(dernierReponseTexte);
            input.disabled = false;
            if (sendBtn) sendBtn.disabled = false;
            input.focus();
        }
    }

    form.addEventListener('submit', (event) => {
        event.preventDefault();
        const message = input.value.trim();
        if (!message) return;
        input.value = '';
        sendMessage(message);
    });

    appendSuggestions();
}

initWebchatConversation();

navWave = setupNavWave();
navWave?.initActive();
document.fonts?.ready.then(() => navWave?.initActive());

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
        start: 'top 88%',
        once: true,
        onEnter: (batch) => {
            gsap.from(batch, {
                opacity: 0,
                y: prefersReducedMotion ? 0 : 44,
                filter: prefersReducedMotion ? 'none' : 'blur(8px)',
                duration: prefersReducedMotion ? 0 : 1.2,
                ease: 'power3.out',
                stagger: prefersReducedMotion ? 0 : 0.11,
                clearProps: prefersReducedMotion ? '' : 'filter',
            });
        },
    });

    ScrollTrigger.refresh();
}

function initTextReveal(container) {
    const elements = Array.from(container.querySelectorAll('[data-reveal-text]'));
    if (elements.length === 0) return;

    gsap.set(elements, { yPercent: prefersReducedMotion ? 0 : 100 });

    ScrollTrigger.batch(elements, {
        start: 'top 90%',
        once: true,
        onEnter: (batch) => {
            gsap.to(batch, {
                yPercent: 0,
                duration: prefersReducedMotion ? 0 : 1.1,
                ease: 'expo.out',
                stagger: prefersReducedMotion ? 0 : 0.08,
            });
        },
    });
}

function initMaskReveals(container) {
    const elements = Array.from(container.querySelectorAll('[data-reveal-mask]'));
    if (elements.length === 0) return;

    elements.forEach((el) => {
        if (prefersReducedMotion) return;

        el.style.opacity = '0';
        el.style.transition = 'opacity 1.1s ease';

        const reveler = () => {
            el.style.opacity = '1';
        };

        const io = new IntersectionObserver(
            (entries, obs) => {
                entries.forEach((entry) => {
                    if (! entry.isIntersecting) return;
                    reveler();
                    obs.unobserve(el);
                });
            },
            { threshold: 0.1, rootMargin: '0px 0px -6% 0px' }
        );
        io.observe(el);

        window.setTimeout(reveler, 1600);
    });
}

function initScrollProgress() {
    const bar = document.getElementById('scroll-progress');
    if (!bar || prefersReducedMotion) return;

    ScrollTrigger.create({
        start: 0,
        end: 'max',
        onUpdate: (self) => gsap.set(bar, { scaleX: self.progress }),
    });
}

function initCountdowns(container) {
    container.querySelectorAll('[data-countdown]').forEach(enregistrerCompteARebours);
}

// Un seul minuteur pour toute la page : un setInterval par bloc redessinerait
// exactement la même seconde plusieurs fois.
const comptesARebours = new Set();
let minuteurCompteARebours = null;

const UNITES_REBOURS = [
    ['jours', 86400],
    ['heures', 3600],
    ['minutes', 60],
    ['secondes', 1],
];

/** Repeint un bloc. Renvoie false quand il n'y a plus rien à décompter. */
function peindreCompteARebours(bloc) {
    const cible = Date.parse(bloc.getAttribute('data-countdown') ?? '');
    const grille = bloc.querySelector('[data-countdown-grille]');
    const fini = bloc.querySelector('[data-countdown-fini]');

    if (Number.isNaN(cible)) {
        bloc.classList.add('hidden');
        return false;
    }

    let restant = Math.max(0, Math.floor((cible - Date.now()) / 1000));

    UNITES_REBOURS.forEach(([cle, secondes]) => {
        const valeur = Math.floor(restant / secondes);
        restant -= valeur * secondes;

        const champ = bloc.querySelector(`[data-countdown-valeur="${cle}"]`);
        if (!champ) return;

        const texte = String(valeur).padStart(2, '0');
        // N'écrire que si la valeur change : les secondes seules bougent
        // chaque tick, les trois autres unités restent intactes.
        if (champ.textContent !== texte) champ.textContent = texte;
    });

    const termine = cible - Date.now() <= 0;
    grille?.classList.toggle('hidden', termine);
    fini?.classList.toggle('hidden', !termine);

    return !termine;
}

function enregistrerCompteARebours(bloc) {
    if (!peindreCompteARebours(bloc)) {
        comptesARebours.delete(bloc);
        return;
    }

    comptesARebours.add(bloc);
    if (minuteurCompteARebours) return;

    minuteurCompteARebours = setInterval(() => {
        comptesARebours.forEach((element) => {
            // Un bloc emporté par une transition Barba ne doit pas retenir le minuteur.
            if (!element.isConnected || !peindreCompteARebours(element)) {
                comptesARebours.delete(element);
            }
        });

        if (comptesARebours.size === 0) {
            clearInterval(minuteurCompteARebours);
            minuteurCompteARebours = null;
        }
    }, 1000);
}

/** Rebranche un bloc sur une nouvelle date (choix de croisière dans le wizard). */
function viserCompteARebours(bloc, iso) {
    if (!bloc) return;

    if (!iso) {
        bloc.classList.add('hidden');
        comptesARebours.delete(bloc);
        return;
    }

    bloc.setAttribute('data-countdown', iso);
    bloc.classList.remove('hidden');
    enregistrerCompteARebours(bloc);
}

function initReservationWizard(container) {
    const wizard = container.querySelector('[data-reservation-wizard]');
    if (!wizard) return;

    const steps = Array.from(wizard.querySelectorAll('[data-step]'));
    const indicators = Array.from(wizard.querySelectorAll('[data-step-indicator]'));
    const storeUrl = wizard.getAttribute('data-store-url');
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content ?? '';
    let current = 0;

    function field(name) {
        return wizard.querySelector(`[data-field="${name}"]`);
    }

    function fieldValue(name) {
        const el = field(name);
        if (!el) return '';
        if (el.type === 'radio') {
            return wizard.querySelector(`[data-field="${name}"]:checked`)?.value ?? '';
        }
        return el.value;
    }

    function croisiereLibelle() {
        const select = field('croisiere');
        if (!select || select.selectedIndex < 0) return '';
        return select.options[select.selectedIndex]?.textContent.trim() ?? '';
    }

    function offreprix() {
        const el = wizard.querySelector('[data-field="offre"]:checked');
        return el ? parseFloat(el.dataset.fieldPrix || '0') : 0;
    }

    function updateRecap() {
        const libelle = croisiereLibelle();
        const personnes = parseInt(fieldValue('personnes') || '1', 10);
        const prix = offreprix();
        const montant = prix * personnes;
        const recapCroisiere = wizard.querySelector('[data-recap-croisiere]');
        const recapPersonnes = wizard.querySelector('[data-recap-personnes]');
        const recapMontant   = wizard.querySelector('[data-recap-montant]');
        if (recapCroisiere) recapCroisiere.textContent = libelle || 'Croisière non sélectionnée';
        if (recapPersonnes) recapPersonnes.textContent = `${personnes} personne(s)`;
        if (recapMontant) {
            recapMontant.textContent = montant > 0
                ? `Total : ${montant.toLocaleString('fr-FR')} FCFA`
                : '';
        }
    }

    // Compte à rebours de la croisière choisie : la date voyage dans
    // `data-depart` sur chaque <option>, donc aucun aller-retour serveur.
    const rebours = wizard.querySelector('[data-countdown]');

    function majRebours() {
        const select = field('croisiere');
        const option = select && select.selectedIndex >= 0 ? select.options[select.selectedIndex] : null;
        viserCompteARebours(rebours, option?.dataset.depart || '');
    }

    field('croisiere')?.addEventListener('change', majRebours);
    majRebours();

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

    const submitBtn = wizard.querySelector('[data-reservation-submit]');
    const errorEl = wizard.querySelector('[data-reservation-error]');

    submitBtn?.addEventListener('click', async () => {
        const nom = fieldValue('nom').trim();
        const telephone = fieldValue('telephone').trim();

        if (!nom || !telephone) {
            if (errorEl) {
                errorEl.textContent = 'Merci d’indiquer votre nom et votre téléphone.';
                errorEl.classList.remove('hidden');
            }
            showStep(1);
            return;
        }

        errorEl?.classList.add('hidden');
        const original = submitBtn.textContent;
        submitBtn.disabled = true;
        submitBtn.textContent = 'Enregistrement…';

        try {
            const response = await fetch(storeUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrf,
                },
                body: JSON.stringify({
                    croisiere_id: fieldValue('croisiere') || null,
                    croisiere_libelle: croisiereLibelle(),
                    offre_id: fieldValue('offre') || null,
                    nom,
                    telephone,
                    nombre_personnes: Number(fieldValue('personnes') || 1),
                    moyen_paiement: fieldValue('moyen_paiement'),
                }),
            });

            const data = await response.json();
            if (!response.ok || !data.ok) throw new Error('save failed');

            // Paiement en ligne : rediriger vers la page Ray Plus Money
            if (data.payment_url) {
                submitBtn.textContent = 'Redirection vers le paiement…';
                window.location.href = data.payment_url;
                return;
            }

            // Fallback WhatsApp
            wizard.querySelector('[data-reservation-actions]')?.classList.add('hidden');
            const success = wizard.querySelector('[data-reservation-success]');
            const refEl = wizard.querySelector('[data-reservation-reference]');
            const waLink = wizard.querySelector('[data-reservation-whatsapp]');
            if (refEl) refEl.textContent = data.reference;
            if (waLink && data.whatsapp_url) {
                waLink.href = data.whatsapp_url;
            } else {
                waLink?.classList.add('hidden');
            }
            success?.classList.remove('hidden');
        } catch (error) {
            if (errorEl) {
                errorEl.textContent = 'Envoi impossible pour le moment. Réessayez dans un instant.';
                errorEl.classList.remove('hidden');
            }
            submitBtn.disabled = false;
            submitBtn.textContent = original;
        }
    });

    showStep(0);
}

function initZoneMap(container) {
    container.querySelectorAll('[data-zone-map]').forEach((map) => {
        const pins = Array.from(map.querySelectorAll('[data-zone-pin]'));
        const panels = Array.from(map.querySelectorAll('[data-zone-panel]'));

        const routes = Array.from(map.querySelectorAll('[data-zone-route]'));
        routes.forEach((route, index) => {
            const longueur = route.getTotalLength();
            gsap.set(route, { strokeDasharray: longueur, strokeDashoffset: prefersReducedMotion ? 0 : longueur });

            if (prefersReducedMotion) return;

            gsap.to(route, {
                strokeDashoffset: 0,
                duration: 1.6,
                delay: index * 0.5,
                ease: 'power2.inOut',
                scrollTrigger: { trigger: map, start: 'top 75%', once: true },
                onComplete: () => gsap.set(route, { strokeDasharray: '6 10' }),
            });
        });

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

function initHorizontalGallery(container) {
    if (prefersReducedMotion) return;
    if (!window.matchMedia('(min-width: 1024px)').matches) return;

    container.querySelectorAll('[data-horizontal-gallery]').forEach((section) => {
        const pin = section.querySelector('[data-horizontal-pin]');
        const track = section.querySelector('[data-horizontal-track]');
        if (!pin || !track) return;

        ScrollTrigger.getAll().forEach((t) => {
            if (t.trigger === section) t.kill(true);
        });

        pin.scrollLeft = 0;
        pin.style.overflow = 'hidden';

        const distance = () => Math.max(0, track.scrollWidth - window.innerWidth);

        const progress = section.querySelector('[data-horizontal-progress]');
        const images = Array.from(section.querySelectorAll('[data-gallery-image]'));
        const setters = images.map((img) => gsap.quickSetter(img, 'x', 'px'));

        gsap.to(track, {
            x: () => -distance(),
            ease: 'none',
            scrollTrigger: {
                trigger: section,
                start: 'top top',
                end: () => '+=' + distance(),
                pin,
                pinType: 'fixed',
                anticipatePin: 1,
                scrub: 1,
                invalidateOnRefresh: true,
                onUpdate: (self) => {
                    if (progress) gsap.set(progress, { scaleX: self.progress });

                    const milieu = window.innerWidth / 2;
                    const decalages = images.map((img) => {
                        const rect = img.parentElement.getBoundingClientRect();

                        return ((rect.left + rect.width / 2 - milieu) / window.innerWidth) * -70;
                    });

                    decalages.forEach((valeur, i) => setters[i](valeur));
                },
            },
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

function setupNavWave() {
    const wave = document.querySelector('[data-nav-wave]');
    if (!wave) return null;
    const nav = wave.closest('nav');
    if (!nav) return null;

    const xTo = gsap.quickTo(wave, 'x', { duration: 0.75, ease: 'elastic.out(1, 0.7)' });
    const wTo = gsap.quickTo(wave, 'width', { duration: 0.55, ease: 'power3.out' });

    const activeLink = () => nav.querySelector('[data-nav-link][aria-current="page"]');

    function moveTo(link, immediate = false) {
        if (!link) {
            gsap.to(wave, { opacity: 0, duration: 0.3, overwrite: 'auto' });
            return;
        }
        const navRect = nav.getBoundingClientRect();
        const rect = link.getBoundingClientRect();
        const inset = 9;
        const left = rect.left - navRect.left + inset;
        const width = Math.max(rect.width - inset * 2, 14);

        if (immediate || prefersReducedMotion) {
            gsap.set(wave, { x: left, width, opacity: 1 });
        } else {
            gsap.to(wave, { opacity: 1, duration: 0.2, overwrite: 'auto' });
            xTo(left);
            wTo(width);
        }
    }

    if (!prefersReducedMotion) {
        nav.addEventListener('pointermove', (event) => {
            const link = event.target.closest('[data-nav-link]');
            if (link) moveTo(link);
        });
        nav.addEventListener('pointerleave', () => moveTo(activeLink()));
    }

    let resizeTimer;
    window.addEventListener('resize', () => {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(() => moveTo(activeLink(), true), 150);
    });

    return {
        moveToActive: () => moveTo(activeLink()),
        initActive: () => moveTo(activeLink(), true),
    };
}

function updateActiveNav(pathname) {
    document.querySelectorAll('[data-nav-link]').forEach((link) => {
        if (link.pathname === pathname) {
            link.setAttribute('aria-current', 'page');
        } else {
            link.removeAttribute('aria-current');
        }
    });

    navWave?.moveToActive();
}

function initPage(container) {
    initReveals(container);
    initTextReveal(container);
    initMaskReveals(container);
    initLightbox(container);
    initCounters(container);
    initCountdowns(container);
    initParallax(container);
    initZoneMap(container);
    initHorizontalGallery(container);
    initWaterShaderSections(container);
    initReservationWizard(container);
    initScrollProgress();
    updateActiveNav(window.location.pathname);
}

initPage(document.querySelector('#contenu') ?? document);

if (!prefersReducedMotion) {
    const refreshTriggers = () => ScrollTrigger.refresh();
    window.addEventListener('load', refreshTriggers);
    document.fonts?.ready.then(refreshTriggers);
    setTimeout(refreshTriggers, 1200);
}

if (!prefersReducedMotion) {
    const overlay = document.querySelector('[data-transition-overlay]');
    gsap.set(overlay, { yPercent: 100 });

    barba.init({
        preventRunning: true,
        timeout: 8000,
        // Flotte force un chargement pleine page : sa galerie horizontale pinnée ne
        // se réinitialise pas de façon fiable à travers une transition SPA (le pin se
        // crée pendant le transform d'entrée du conteneur). Un chargement direct, lui,
        // fonctionne toujours — c'est le compromis « reload intelligent ».
        prevent: ({ href, el }) => {
            const cible = href || el?.getAttribute?.('href') || '';
            return /\/flotte\/?($|[?#])/.test(cible);
        },
        transitions: [
            {
                name: 'wave-fade',
                leave({ current }) {
                    closeMobileMenu();
                    ScrollTrigger.getAll().forEach((trigger) => trigger.kill());
                    activeWaterShaders.forEach((instance) => instance.destroy());
                    activeWaterShaders = [];

                    const tl = gsap.timeline();
                    tl.to(current.container, { opacity: 0.3, y: -20, duration: 0.4, ease: 'power2.in' }, 0);
                    tl.to(overlay, { yPercent: 0, duration: 0.5, ease: 'power3.inOut' }, 0);

                    return tl;
                },
                enter({ next }) {
                    lenis?.scrollTo(0, { immediate: true });
                    window.scrollTo(0, 0);

                    document.title = new DOMParser().parseFromString(next.html, 'text/html').title;

                    gsap.set(next.container, { opacity: 0, y: 24 });

                    initPage(next.container);

                    const tl = gsap.timeline({
                        onComplete: () => {
                            gsap.set(next.container, { clearProps: 'opacity,transform' });
                            initHorizontalGallery(next.container);
                            gsap.set(overlay, { yPercent: 100, y: 0 });
                            ScrollTrigger.refresh();
                            lenis?.resize();
                        },
                    });

                    tl.to(overlay, { yPercent: -100, y: -100, duration: 0.55, ease: 'power3.inOut' });
                    tl.to(next.container, { opacity: 1, y: 0, duration: 0.55, ease: 'power2.out' }, '<0.12');

                    return tl;
                },
            },
        ],
    });
}
