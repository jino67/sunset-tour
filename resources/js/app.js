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
        color: '#ffd60a',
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
        color: '#ffc300',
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
        color: '#ffc300',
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
            color: '#003566',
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

/*
 * Étiquette « Échangez avec nous » : glisse à côté de la bulle 3 s après
 * l'arrivée. Elle disparaît pour toute la visite dès qu'on la ferme ou qu'on
 * ouvre le chat (sessionStorage). Sur téléphone elle se replie seule après
 * 5 s : elle couvrirait sinon une partie du contenu. Le webchat vit hors du
 * conteneur Barba, donc ce code ne tourne qu'une fois par visite.
 */
const CLE_ETIQUETTE_WEBCHAT = 'sunsetTourWebchatEtiquette';
const webchatEtiquette = document.querySelector('[data-webchat-etiquette]');

function etiquetteWebchatRetiree() {
    try {
        return sessionStorage.getItem(CLE_ETIQUETTE_WEBCHAT) === '1';
    } catch {
        return false;
    }
}

function retirerEtiquetteWebchat() {
    if (!webchatEtiquette) return;
    webchatEtiquette.dataset.visible = 'false';
    webchatEtiquette.setAttribute('aria-hidden', 'true');
    try {
        sessionStorage.setItem(CLE_ETIQUETTE_WEBCHAT, '1');
    } catch {
        /* navigation privée stricte : l'étiquette reviendra, sans gravité */
    }
}

if (webchatEtiquette && !etiquetteWebchatRetiree()) {
    window.setTimeout(() => {
        if (etiquetteWebchatRetiree() || !webchatPanel?.classList.contains('hidden')) return;
        webchatEtiquette.dataset.visible = 'true';
        webchatEtiquette.removeAttribute('aria-hidden');

        if (window.matchMedia('(max-width: 639px)').matches) {
            window.setTimeout(retirerEtiquetteWebchat, 5000);
        }
    }, 3000);

    webchatEtiquette.querySelector('[data-webchat-etiquette-ouvrir]')?.addEventListener('click', () => {
        retirerEtiquetteWebchat();
        openWebchatPanel();
    });
    webchatEtiquette.querySelector('[data-webchat-etiquette-fermer]')?.addEventListener('click', retirerEtiquetteWebchat);
}

webchatToggle?.addEventListener('click', () => {
    const isOpen = !webchatPanel?.classList.contains('hidden');
    if (isOpen) {
        closeWebchatPanel();
    } else {
        retirerEtiquetteWebchat();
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

    // Réponse d'un conseiller, écrite depuis le back-office : texte brut,
    // signé, pour que le visiteur sache qu'une personne lui parle.
    if (role === 'conseiller') {
        bubble.className = 'w-fit max-w-[90%] space-y-1 rounded-2xl rounded-tl-sm bg-sunset-amber/20 px-4 py-3 text-sm leading-relaxed text-lagoon-900 shadow-sm ring-1 ring-sunset-amber/40';
        const etiquette = document.createElement('p');
        etiquette.className = 'text-[10px] font-semibold uppercase tracking-wider text-lagoon-800/60';
        etiquette.textContent = 'Conseiller Sunset Tour';
        const corps = document.createElement('p');
        corps.className = 'whitespace-pre-line';
        corps.textContent = text;
        bubble.append(etiquette, corps);
        thread.appendChild(bubble);
        thread.scrollTop = thread.scrollHeight;
        return bubble;
    }

    // Mention discrète (« transmis au conseiller »), hors de l'historique.
    if (role === 'note') {
        bubble.className = 'mx-auto w-fit max-w-[90%] text-center text-xs text-lagoon-800/60';
        bubble.textContent = text;
        thread.appendChild(bubble);
        thread.scrollTop = thread.scrollHeight;
        return bubble;
    }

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
        messages: webchatEl?.getAttribute('data-url-messages') ?? '/webchat/messages',
    };

    const HISTORY_KEY = 'sunsetTourWebchatHistory';
    const CONVERSATION_KEY = 'sunsetTourWebchatId';

    /**
     * Identifiant de fil, garde dans le navigateur.
     *
     * Il regroupe les echanges d'un meme visiteur d'une visite a l'autre, ce
     * que la session du serveur ne saurait pas faire. En navigation privee ou
     * si le stockage est bloque, il retombe sur une valeur ephemere : le fil
     * sera simplement reparti a neuf, ce qui vaut mieux qu'une erreur.
     */
    function identifiantConversation() {
        try {
            let id = localStorage.getItem(CONVERSATION_KEY);
            if (!id) {
                id = 'web-' + Date.now().toString(36) + '-' + Math.random().toString(36).slice(2, 10);
                localStorage.setItem(CONVERSATION_KEY, id);
            }
            return id;
        } catch (e) {
            return 'web-' + Math.random().toString(36).slice(2, 12);
        }
    }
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

    // ─── Réponses d'un conseiller ────────────────────────────────────────────
    // Un conseiller peut prendre la main depuis le back-office : ses messages
    // attendent au fil, la fenêtre vient les chercher. Seulement pour un
    // visiteur qui a écrit, et surtout pas en continu pour tout le monde.
    const DERNIER_CONSEILLER_KEY = 'sunsetTourWebchatConseiller';
    const DERNIER_ENVOI_KEY = 'sunsetTourWebchatDernierEnvoi';
    const lire = (cle) => {
        try {
            return localStorage.getItem(cle);
        } catch {
            return null;
        }
    };
    const ecrire = (cle, valeur) => {
        try {
            localStorage.setItem(cle, valeur);
        } catch {
            /* stockage bloqué : la relève repartira de zéro */
        }
    };

    let modeConseiller = false;
    let releveEnCours = false;

    async function releverConseiller() {
        const id = lire(CONVERSATION_KEY);
        if (!id || releveEnCours) return;
        releveEnCours = true;

        try {
            const params = new URLSearchParams({ conversation_id: id, apres: lire(DERNIER_CONSEILLER_KEY) || '0' });
            const response = await fetch(`${urls.messages}?${params}`, { headers: { Accept: 'application/json' } });
            if (!response.ok) return;

            const data = await response.json();
            modeConseiller = Boolean(data.conseiller);
            const nouveaux = Array.isArray(data.messages) ? data.messages : [];

            nouveaux.forEach((m) => {
                clearSuggestions();
                addWebchatBubble(m.contenu, 'conseiller');
                history.push({ role: 'conseiller', content: m.contenu });
                ecrire(DERNIER_CONSEILLER_KEY, String(m.id));
            });

            if (nouveaux.length) {
                saveHistory();
                if (webchatPanel?.classList.contains('hidden')) {
                    retirerEtiquetteWebchat();
                    openWebchatPanel();
                }
            }
        } catch {
            /* réseau coupé : on réessaie au tour suivant */
        } finally {
            releveEnCours = false;
        }
    }

    // Relève régulière pendant 24 h après le dernier message du visiteur.
    const releveActive = () => {
        const dernier = Number(lire(DERNIER_ENVOI_KEY) || 0);
        return dernier > 0 && Date.now() - dernier < 24 * 3600 * 1000;
    };

    function planifierReleve() {
        const ouvert = webchatPanel && !webchatPanel.classList.contains('hidden');
        window.setTimeout(async () => {
            if (document.visibilityState === 'visible' && releveActive()) await releverConseiller();
            planifierReleve();
        }, ouvert ? 6000 : 20000);
    }

    // Au chargement, une relève : une réponse a pu arriver depuis la dernière visite.
    if (history.length && lire(CONVERSATION_KEY)) releverConseiller();
    planifierReleve();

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
        // Le serveur ne connaît que « user » et « assistant » : un message de
        // conseiller lui parvient comme une réponse, signée.
        const historyToSend = history.slice(-10)
            .filter((m) => ['user', 'assistant', 'conseiller'].includes(m.role))
            .map((m) => (m.role === 'conseiller'
                ? { role: 'assistant', content: `Conseiller Sunset Tour : ${m.content}` }
                : m));
        history.push({ role: 'user', content: message });
        saveHistory();
        ecrire(DERNIER_ENVOI_KEY, String(Date.now()));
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
                body: JSON.stringify({ message, history: historyToSend, conversation_id: identifiantConversation() }),
            });

            const data = await response.json();
            typing?.remove();

            if (response.ok && data.conseiller) {
                // Un conseiller a la main : l'assistant se tait.
                modeConseiller = true;
                addWebchatBubble(data.reply, 'note');
            } else if (response.ok && data.reply) {
                modeConseiller = false;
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
            // Pas de raccourcis vers l'assistant quand un conseiller écrit.
            if (!modeConseiller) appendSuggestions(dernierReponseTexte);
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
    const retryUrl = wizard.getAttribute('data-retry-url');
    const statusUrl = wizard.getAttribute('data-status-url');
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content ?? '';

    let tarifs = { passes: {}, prix_enfant: null };
    try {
        tarifs = JSON.parse(wizard.getAttribute('data-tarifs') || '{}');
    } catch (e) {
        // Un apercu de prix indisponible ne doit pas empecher de reserver :
        // le montant facture est de toute facon recalcule cote serveur.
    }

    const pourcentageAcompte = parseInt(wizard.getAttribute('data-acompte-pourcentage') || '0', 10) || 0;
    const fixeAcompte = parseInt(wizard.getAttribute('data-acompte-fixe') || '0', 10) || 0;
    let current = 0;
    let suivi = null;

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

    function nombre(name, defaut) {
        const brut = parseInt(fieldValue(name) || '', 10);
        return Number.isFinite(brut) && brut >= 0 ? brut : defaut;
    }

    function croisiereLibelle() {
        const select = field('croisiere');
        if (!select || select.selectedIndex < 0) return '';
        return select.options[select.selectedIndex]?.textContent.trim() ?? '';
    }

    const elements = {
        erreur: wizard.querySelector('[data-reservation-error]'),
        actions: wizard.querySelector('[data-reservation-actions]'),
        formPaiement: wizard.querySelector('[data-paiement-form]'),
        attente: wizard.querySelector('[data-paiement-attente]'),
        attenteMessage: wizard.querySelector('[data-paiement-message]'),
        succesPaiement: wizard.querySelector('[data-paiement-succes]'),
        succesDemande: wizard.querySelector('[data-reservation-success]'),
        billet: wizard.querySelector('[data-paiement-billet]'),
        total: wizard.querySelector('[data-total-personnes]'),
        otpBloc: wizard.querySelector('[data-otp-bloc]'),
        otpMontant: wizard.querySelector('[data-otp-montant]'),
        acompteBloc: wizard.querySelector('[data-acompte-bloc]'),
        acompteChamp: wizard.querySelector('[data-acompte-champ]'),
        acompteTotal: wizard.querySelector('[data-acompte-total]'),
        acompteDetail: wizard.querySelector('[data-acompte-detail]'),
        lienPaiement: wizard.querySelector('[data-paiement-lien]'),
        lienPaiementLibelle: wizard.querySelector('[data-paiement-lien-libelle]'),
        submit: wizard.querySelector('[data-reservation-submit]'),
    };

    function erreur(message) {
        if (!elements.erreur) return;
        if (!message) {
            elements.erreur.classList.add('hidden');
            return;
        }
        elements.erreur.textContent = message;
        elements.erreur.classList.remove('hidden');
    }

    // ─── Composition et apercu du montant ────────────────────────────────────

    function composition() {
        const adultes = Math.max(1, nombre('adultes', 1));
        const enfants = Math.max(0, nombre('enfants', 0));
        return { adultes, enfants, total: adultes + enfants };
    }

    function majTotal() {
        const { total } = composition();
        if (elements.total) elements.total.textContent = String(total);
    }

    /**
     * Apercu du montant, calque sur la regle appliquee cote serveur : les
     * adultes au pass choisi, chaque enfant au tarif enfant. Ce n'est qu'un
     * apercu, le montant facture est celui que le serveur recalcule.
     */
    function lignesTarif() {
        const { adultes, enfants } = composition();
        const choisi = wizard.querySelector('[data-field="offre"]:checked');
        const lignes = [];

        if (choisi && adultes > 0) {
            const prix = parseInt(choisi.dataset.fieldPrix || '0', 10) || 0;
            const libelle = choisi.closest('label')?.querySelector('span')?.textContent.trim() ?? 'Pass';
            lignes.push({ libelle, quantite: adultes, total: prix * adultes });
        }

        if (enfants > 0) {
            const prixEnfant = tarifs.prix_enfant
                ?? (choisi ? parseInt(choisi.dataset.fieldPrix || '0', 10) || 0 : 0);
            lignes.push({ libelle: 'Pass Enfant', quantite: enfants, total: prixEnfant * enfants });
        }

        return lignes;
    }

    // ─── Code promo ──────────────────────────────────────────────────────────
    //
    // Le navigateur ne connaît pas les règles de réduction : « Appliquer »
    // demande au serveur le détail du prix pour le pass et la composition du
    // moment. Si l'un des deux change, le code est revérifié, puisqu'un code
    // peut ne couvrir que certaines formules.

    const promoBloc = wizard.querySelector('[data-promo]');
    const promoChamp = promoBloc?.querySelector('[data-promo-champ]');
    const promoMessage = promoBloc?.querySelector('[data-promo-message]');
    const promoRetirer = promoBloc?.querySelector('[data-promo-retirer]');
    let promo = null;
    let promoMinuteur = null;

    function clePromo() {
        const { adultes, enfants } = composition();
        return `${fieldValue('offre')}|${adultes}|${enfants}`;
    }

    function messagePromo(texte, succes) {
        if (!promoMessage) return;
        promoMessage.textContent = texte || '';
        promoMessage.classList.toggle('hidden', !texte);
        promoMessage.classList.toggle('text-lagoongreen-700', Boolean(succes));
        promoMessage.classList.toggle('text-red-600', !succes);
    }

    async function appliquerPromo(silencieux = false) {
        const code = (promoChamp?.value || '').trim();
        if (!code) {
            if (!silencieux) messagePromo('Saisissez votre code promo.', false);
            return;
        }
        const { adultes, enfants } = composition();
        const cle = clePromo();

        try {
            const reponse = await fetch(promoBloc.dataset.url, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': csrf },
                body: JSON.stringify({ code, offre_id: fieldValue('offre') || null, nombre_adultes: adultes, nombre_enfants: enfants }),
            });
            if (reponse.status === 429) {
                messagePromo('Trop d’essais en peu de temps. Patientez une minute.', false);
                return;
            }
            const data = await reponse.json();
            if (data.ok) {
                promo = { ...data, cle };
                promoChamp.value = data.code;
                messagePromo(data.message, true);
                promoRetirer?.classList.remove('hidden');
            } else {
                promo = null;
                messagePromo(data.message || (data.errors ? Object.values(data.errors)[0][0] : 'Code inconnu.'), false);
                promoRetirer?.classList.add('hidden');
            }
        } catch {
            messagePromo('Vérification impossible pour le moment. Réessayez, ou continuez sans code.', false);
        }
        updateRecap();
    }

    function retirerPromo() {
        promo = null;
        if (promoChamp) promoChamp.value = '';
        messagePromo('', true);
        promoRetirer?.classList.add('hidden');
        updateRecap();
    }

    /** Pass ou composition changés : le code appliqué est revérifié. */
    function revaliderPromo() {
        if (!promo) return;
        clearTimeout(promoMinuteur);
        promoMinuteur = setTimeout(() => appliquerPromo(true), 350);
    }

    if (promoBloc) {
        promoBloc.querySelectorAll('[data-promo-choix]').forEach((radio) => {
            radio.addEventListener('change', () => {
                const oui = radio.value === 'oui' && radio.checked;
                promoBloc.querySelector('[data-promo-zone]')?.classList.toggle('hidden', !oui);
                if (oui) {
                    promoChamp?.focus();
                } else {
                    retirerPromo();
                }
            });
        });
        promoBloc.querySelector('[data-promo-appliquer]')?.addEventListener('click', () => appliquerPromo());
        promoChamp?.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') {
                e.preventDefault();
                appliquerPromo();
            }
        });
        promoRetirer?.addEventListener('click', retirerPromo);
        // Arrivée par un lien personnalisé ?promo=CODE : appliqué d'office.
        if (promoBloc.dataset.initial) appliquerPromo(true);
    }

    function updateRecap() {
        const { adultes, enfants, total } = composition();
        const lignes = lignesTarif();
        const base = lignes.reduce((somme, l) => somme + l.total, 0);
        const promoValide = promo && promo.cle === clePromo() ? promo : null;
        const montant = promoValide ? promoValide.montant : base;

        const recapPromo = wizard.querySelector('[data-recap-promo]');
        if (recapPromo) {
            recapPromo.innerHTML = '';
            if (promoValide) {
                [
                    `Prix initial : ${promoValide.montant_initial.toLocaleString('fr-FR')} FCFA`,
                    `Réduction (code ${promoValide.code}) : -${promoValide.reduction.toLocaleString('fr-FR')} FCFA`,
                ].forEach((texte) => {
                    const p = document.createElement('p');
                    p.textContent = texte;
                    recapPromo.appendChild(p);
                });
            }
            recapPromo.classList.toggle('hidden', !promoValide);
        }

        const recapCroisiere = wizard.querySelector('[data-recap-croisiere]');
        const recapPersonnes = wizard.querySelector('[data-recap-personnes]');
        const recapLignes = wizard.querySelector('[data-recap-lignes]');
        const recapMontant = wizard.querySelector('[data-recap-montant]');

        if (recapCroisiere) recapCroisiere.textContent = croisiereLibelle() || 'Croisière non sélectionnée';

        if (recapPersonnes) {
            const detail = [];
            if (adultes) detail.push(`${adultes} adulte${adultes > 1 ? 's' : ''}`);
            if (enfants) detail.push(`${enfants} enfant${enfants > 1 ? 's' : ''}`);
            recapPersonnes.textContent = `${total} personne${total > 1 ? 's' : ''} · ${detail.join(' et ')}`;
        }

        if (recapLignes) {
            recapLignes.innerHTML = '';
            lignes.forEach((l) => {
                const p = document.createElement('p');
                p.textContent = `${l.quantite} × ${l.libelle} : ${l.total.toLocaleString('fr-FR')} FCFA`;
                recapLignes.appendChild(p);
            });
        }

        if (recapMontant) {
            recapMontant.textContent = montant > 0 || promoValide
                ? `${promoValide ? 'Total à payer' : 'Total'} : ${montant.toLocaleString('fr-FR')} FCFA`
                : '';
        }

        majAcompte(montant);

        if (elements.otpMontant) {
            elements.otpMontant.textContent = montant > 0
                ? ` pour un montant de ${montant.toLocaleString('fr-FR')} FCFA`
                : '';
        }
    }

    /**
     * Minimum d'acompte, aligne sur la regle du serveur : un pourcentage du
     * total, arrondi aux 500 F superieurs. Le serveur refait le calcul de son
     * cote, celui-ci n'est qu'un affichage.
     */
    function minimumAcompte(total) {
        if (total <= 0) return 0;
        let brut = 0;
        if (fixeAcompte) {
            brut = fixeAcompte * Math.max(1, composition().total);
        } else if (pourcentageAcompte) {
            brut = Math.ceil(total * pourcentageAcompte / 100);
        } else {
            return 0;
        }
        return Math.min(total, Math.ceil(brut / 500) * 500);
    }

    function majAcompte(total) {
        if (!elements.acompteBloc) return;

        const champ = field('montant_acompte');
        const minimum = minimumAcompte(total);
        const enAcompte = fieldValue('type_paiement') === 'acompte';

        if (elements.acompteTotal) {
            elements.acompteTotal.textContent = total > 0 ? `${total.toLocaleString('fr-FR')} FCFA` : '';
        }

        elements.acompteChamp?.classList.toggle('hidden', !enAcompte);

        if (champ) {
            champ.min = String(minimum);
            champ.max = String(total);
            const saisi = parseInt(champ.value || '0', 10) || 0;
            if (!enAcompte || saisi < minimum || saisi > total) {
                champ.value = String(minimum);
            }
        }

        if (elements.acompteDetail) {
            const verse = parseInt(champ?.value || '0', 10) || 0;
            const reste = Math.max(0, total - verse);
            elements.acompteDetail.textContent = total > 0
                ? `Minimum ${minimum.toLocaleString('fr-FR')} FCFA. Vous réglez ${verse.toLocaleString('fr-FR')} FCFA maintenant, et ${reste.toLocaleString('fr-FR')} FCFA le jour du départ.`
                : '';
        }
    }

    wizard.querySelectorAll('[data-field="type_paiement"]').forEach((radio) => {
        radio.addEventListener('change', updateRecap);
    });
    field('montant_acompte')?.addEventListener('input', updateRecap);

    ['adultes', 'enfants'].forEach((nom) => {
        field(nom)?.addEventListener('input', () => {
            majTotal();
            updateRecap();
            revaliderPromo();
        });
    });

    wizard.querySelectorAll('[data-field="offre"]').forEach((radio) => {
        radio.addEventListener('change', () => {
            updateRecap();
            revaliderPromo();
        });
    });

    // ─── Opérateur Mobile Money et code de validation ────────────────────────

    /**
     * Seul Orange demande un code à usage unique. Afficher le champ pour tous
     * les opérateurs ferait croire aux autres qu'il leur manque quelque chose,
     * et le laisser visible après un changement d'opérateur enverrait un code
     * inutile à la passerelle.
     */
    function majOtp() {
        if (!elements.otpBloc) return;
        const choisi = wizard.querySelector('[data-field="paiement_reseau"]:checked');
        const exige = choisi?.dataset.exigeOtp === '1';
        elements.otpBloc.classList.toggle('hidden', !exige);
        if (!exige) {
            const champ = field('otp');
            if (champ) champ.value = '';
        }
    }

    wizard.querySelectorAll('[data-field="paiement_reseau"]').forEach((radio) => {
        radio.addEventListener('change', () => {
            majOtp();
            updateRecap();
        });
    });
    majOtp();

    // ─── Compte à rebours de la date choisie ─────────────────────────────────

    const rebours = wizard.querySelector('[data-countdown]');

    function majRebours() {
        const select = field('croisiere');
        const option = select && select.selectedIndex >= 0 ? select.options[select.selectedIndex] : null;
        viserCompteARebours(rebours, option?.dataset.depart || '');
    }

    field('croisiere')?.addEventListener('change', () => {
        majRebours();
        updateRecap();
    });
    majRebours();

    // ─── Navigation entre les étapes ─────────────────────────────────────────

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

    /** Contrôle de l'étape des coordonnées, avant de laisser avancer. */
    function coordonneesValides() {
        const manques = [];
        if (!fieldValue('nom').trim()) manques.push('votre nom');
        if (!fieldValue('prenom').trim()) manques.push('vos prénoms');
        if (!fieldValue('telephone').trim()) manques.push('votre numéro');

        const email = fieldValue('email').trim();
        if (!email) {
            manques.push('votre e-mail');
        } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            erreur('Cette adresse e-mail ne semble pas valide.');
            return false;
        }

        if (manques.length > 0) {
            erreur(`Merci d’indiquer ${manques.join(', ')}.`);
            return false;
        }

        erreur(null);
        return true;
    }

    wizard.querySelectorAll('[data-step-next]').forEach((btn) => {
        btn.addEventListener('click', () => {
            if (current === 1 && !coordonneesValides()) return;
            if (current < steps.length - 1) showStep(current + 1);
        });
    });

    wizard.querySelectorAll('[data-step-prev]').forEach((btn) => {
        btn.addEventListener('click', () => {
            erreur(null);
            if (current > 0) showStep(current - 1);
        });
    });

    // ─── Paiement ────────────────────────────────────────────────────────────

    function corpsPaiement() {
        return {
            paiement_reseau: fieldValue('paiement_reseau') || null,
            // Vide : le serveur reprend le numéro du client, s'il est ivoirien
            // (Mobile Money). Le numéro seul, sans son indicatif, ne dit pas
            // de quel pays il est.
            paiement_telephone: fieldValue('paiement_telephone').trim() || null,
            otp: fieldValue('otp').trim() || null,
            type_paiement: fieldValue('type_paiement') || 'total',
            montant_acompte: parseInt(fieldValue('montant_acompte') || '0', 10) || null,
        };
    }

    async function envoyer(url, corps) {
        const response = await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
                'X-CSRF-TOKEN': csrf,
            },
            body: JSON.stringify(corps),
        });

        const data = await response.json().catch(() => ({}));

        // 422 : erreurs de validation Laravel. On montre le premier message
        // plutôt qu'un échec générique, sinon le visiteur ne sait pas quoi
        // corriger.
        if (response.status === 422 && data.errors) {
            const premier = Object.values(data.errors)[0];
            throw new Error(Array.isArray(premier) ? premier[0] : String(premier));
        }

        // 429 : la limite de tentatives par minute. Le message generique
        // laissait croire a une panne, alors qu'il suffit d'attendre.
        if (response.status === 429) {
            throw new Error('Trop de tentatives en peu de temps. Patientez une minute, puis réessayez.');
        }

        if (!response.ok || !data.ok) {
            throw new Error(data.erreur || 'Le service de paiement ne répond pas. Réessayez dans un instant, ou finalisez sur WhatsApp.');
        }

        return data;
    }

    function arreterSuivi() {
        if (suivi) {
            clearInterval(suivi);
            suivi = null;
        }
    }

    function afficherAttente(message, lien = null, libelleLien = null) {
        elements.actions?.classList.add('hidden');
        elements.formPaiement?.classList.add('hidden');
        if (elements.attenteMessage) elements.attenteMessage.textContent = message || '';

        if (elements.lienPaiement) {
            if (lien) {
                elements.lienPaiement.href = lien;
                if (elements.lienPaiementLibelle && libelleLien) {
                    elements.lienPaiementLibelle.textContent = libelleLien;
                }
                elements.lienPaiement.classList.remove('hidden');
                elements.lienPaiement.classList.add('flex');
            } else {
                elements.lienPaiement.classList.add('hidden');
                elements.lienPaiement.classList.remove('flex');
            }
        }

        elements.attente?.classList.remove('hidden');
    }

    function afficherSuccesPaiement(data) {
        arreterSuivi();
        elements.attente?.classList.add('hidden');
        wizard.querySelectorAll('[data-reservation-reference]').forEach((el) => {
            el.textContent = data.reference || '';
        });
        if (elements.billet && data.billet) {
            elements.billet.href = data.billet;
        } else {
            elements.billet?.classList.add('hidden');
        }
        const blocCode = wizard.querySelector('[data-paiement-code]');
        if (blocCode && data.code) {
            blocCode.querySelector('[data-paiement-code-valeur]').textContent = data.code;
            blocCode.querySelector('[data-paiement-code-reste]').textContent = `${(data.reste ?? 0).toLocaleString('fr-FR')} FCFA`;
            blocCode.classList.remove('hidden');
        }
        elements.succesPaiement?.classList.remove('hidden');
    }

    /** Le paiement a échoué : on rend la main pour une nouvelle tentative. */
    function rendreLaMain(message) {
        arreterSuivi();
        elements.attente?.classList.add('hidden');
        elements.formPaiement?.classList.remove('hidden');
        elements.actions?.classList.remove('hidden');
        if (elements.submit) {
            elements.submit.disabled = false;
            elements.submit.textContent = 'Réessayer le paiement';
        }
        erreur(message);
    }

    function afficherDemandeEnregistree(data) {
        arreterSuivi();
        elements.actions?.classList.add('hidden');
        elements.formPaiement?.classList.add('hidden');
        elements.attente?.classList.add('hidden');
        wizard.querySelectorAll('[data-reservation-reference]').forEach((el) => {
            el.textContent = data.reference || '';
        });
        const lien = wizard.querySelector('[data-reservation-whatsapp]');
        if (lien && data.whatsapp_url) {
            lien.href = data.whatsapp_url;
        } else {
            lien?.classList.add('hidden');
        }
        elements.succesDemande?.classList.remove('hidden');
    }

    /**
     * Suit l'issue du paiement pendant que le client valide sur son téléphone.
     *
     * Le serveur interroge la passerelle à chaque appel : l'intervalle reste
     * large et le nombre de tentatives borné, pour ne pas transformer une page
     * ouverte et oubliée en interrogation sans fin.
     */
    function suivrePaiement(data) {
        arreterSuivi();
        let tentatives = 0;
        const maximum = 40; // ~3 minutes à 4,5 s

        suivi = setInterval(async () => {
            tentatives += 1;

            if (tentatives > maximum) {
                rendreLaMain('Nous n’avons pas reçu la validation du paiement. Vous pouvez réessayer, ou finaliser avec un conseiller sur WhatsApp.');
                return;
            }

            try {
                const reponse = await fetch(statusUrl, { headers: { Accept: 'application/json' } });
                const etat = await reponse.json().catch(() => ({}));

                if (etat.statut === 'payee') {
                    afficherSuccesPaiement({ reference: etat.reference || data.reference, billet: etat.billet, code: etat.code_paiement, reste: etat.reste });
                } else if (etat.statut === 'echec') {
                    rendreLaMain('Le paiement n’a pas abouti. Vérifiez votre numéro et réessayez.');
                }
            } catch (e) {
                // Une coupure réseau passagère ne doit pas interrompre le suivi :
                // la tentative suivante reprendra.
            }
        }, 4500);
    }

    function traiterPaiement(data) {
        const paiement = data.paiement || {};

        if (paiement.mode === 'payee') {
            afficherSuccesPaiement(data);
            return;
        }

        if (paiement.mode === 'invite') {
            afficherAttente(paiement.message, null);
            suivrePaiement(data);
            return;
        }

        // Certains opérateurs, Wave en tête, n'envoient pas d'invite sur le
        // téléphone : ils rendent un lien qui ouvre leur application.
        //
        // Ce lien est posé en bouton, et non ouvert par le script. Une ouverture
        // déclenchée après un appel réseau n'est plus rattachée au geste du
        // visiteur : les navigateurs mobiles la bloquent sans rien dire, le
        // client n'atteint jamais l'application, et le paiement reste en attente
        // jusqu'à expiration. C'est exactement ce qui se passait.
        if (paiement.mode === 'lien' && paiement.url) {
            const operateur = wizard.querySelector('[data-field="paiement_reseau"]:checked')
                ?.closest('label')?.querySelector('span')?.textContent.trim() || 'l’application';

            afficherAttente(
                `Touchez le bouton pour terminer le paiement dans ${operateur}, puis revenez sur cette page.`,
                paiement.url,
                `Ouvrir ${operateur} pour payer`,
            );
            suivrePaiement(data);
            return;
        }

        if (paiement.mode === 'echec') {
            if (paiement.rejouable) {
                rendreLaMain(paiement.erreur);
            } else {
                // Cause durable : inutile de faire réessayer, on bascule sur le
                // relais humain avec la demande déjà enregistrée.
                erreur(paiement.erreur);
                afficherDemandeEnregistree(data);
            }
            return;
        }

        // Paiement en ligne indisponible : la demande est enregistrée, le
        // relais WhatsApp prend le relais. C'est le repli prévu de bout en bout.
        afficherDemandeEnregistree(data);
    }

    let reservationCreee = false;

    elements.submit?.addEventListener('click', async () => {
        if (!coordonneesValides()) {
            showStep(1);
            return;
        }

        erreur(null);
        const libelleOrigine = elements.submit.textContent;
        elements.submit.disabled = true;
        elements.submit.textContent = reservationCreee ? 'Nouvelle tentative…' : 'Enregistrement…';

        try {
            const { adultes, enfants, total } = composition();

            // Une fois la réservation créée, une nouvelle tentative passe par la
            // route de relance : réenvoyer le formulaire créerait une seconde
            // réservation pour la même sortie, ce qui arrive vite avec un code
            // de validation erroné.
            const data = reservationCreee
                ? await envoyer(retryUrl, corpsPaiement())
                : await envoyer(storeUrl, {
                    croisiere_id: fieldValue('croisiere') || null,
                    croisiere_libelle: croisiereLibelle(),
                    offre_id: fieldValue('offre') || null,
                    nom: fieldValue('nom').trim(),
                    prenom: fieldValue('prenom').trim(),
                    telephone: fieldValue('telephone').trim(),
                    // Réuni au numéro côté serveur (FusionnerIndicatifs).
                    telephone_indicatif: fieldValue('telephone_indicatif') || null,
                    email: fieldValue('email').trim(),
                    nombre_personnes: total,
                    nombre_adultes: adultes,
                    nombre_enfants: enfants,
                    commentaire: fieldValue('commentaire').trim() || null,
                    code_promo: promo && promo.cle === clePromo() ? promo.code : null,
                    ...corpsPaiement(),
                });

            reservationCreee = true;
            traiterPaiement(data);
        } catch (error) {
            erreur(error.message);
            elements.submit.disabled = false;
            elements.submit.textContent = libelleOrigine;
        }
    });

    majTotal();
    showStep(0);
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

/**
 * Formulaire de privatisation : le nom de la structure n'a de sens que pour
 * une entreprise. Le bloc apparait au choix du statut, plutot que de demander
 * a un particulier de quelle societe il vient.
 */
function initFormulairePrivatisation(container) {
    const select = container.querySelector('[data-statut-demandeur]');
    const bloc = container.querySelector('[data-bloc-organisation]');
    if (!select || !bloc) return;

    const majBloc = () => {
        const entreprise = select.value === 'entreprise';
        bloc.classList.toggle('hidden', !entreprise);
        if (!entreprise) {
            const champ = bloc.querySelector('input');
            if (champ) champ.value = '';
        }
    };

    select.addEventListener('change', majBloc);
    majBloc();
}

/**
 * Page Découvrir : champs enfants (cahier des charges du 9 décembre 2026).
 *
 * Le nombre d'enfants et le nombre de champs restent toujours égaux : taper 3
 * affiche 3 champs, ajouter ou retirer un champ met le chiffre à jour. Repasser
 * sur « Non » vide et cache tout, et désactive le nombre pour qu'il ne parte
 * pas avec le formulaire. Les champs sont `required` : le navigateur refuse
 * l'envoi et désigne le champ vide.
 */
function initFormulaireEnfants(container) {
    const bloc = container.querySelector('[data-enfants]');
    if (!bloc) return;

    const zone = bloc.querySelector('[data-enfants-bloc]');
    const liste = bloc.querySelector('[data-enfants-liste]');
    const nombre = bloc.querySelector('[data-enfants-nombre]');
    const ajouter = bloc.querySelector('[data-enfants-ajouter]');
    const modele = bloc.querySelector('[data-enfants-modele]');
    const MAX = 10;

    const lignes = () => [...liste.querySelectorAll('[data-enfant]')];

    const renumeroter = () => {
        const toutes = lignes();
        toutes.forEach((ligne, i) => {
            const libelle = ligne.querySelector('[data-enfant-libelle]');
            if (libelle) libelle.firstChild.textContent = `Nom et prénom de l'enfant ${i + 1} `;
            const champ = ligne.querySelector('input');
            champ.dataset.numero = String(i + 1);
            // Le premier champ n'a pas de croix : « Non » sert à tout retirer.
            ligne.querySelector('[data-enfant-retirer]')?.classList.toggle('invisible', toutes.length === 1);
        });
        ajouter.classList.toggle('hidden', toutes.length >= MAX);
    };

    const ajouterLigne = () => {
        const html = modele.innerHTML.replaceAll('__N__', String(lignes().length + 1));
        liste.insertAdjacentHTML('beforeend', html.trim());
    };

    const ajuster = (cible) => {
        const n = Math.max(1, Math.min(MAX, cible));
        while (lignes().length < n) ajouterLigne();
        while (lignes().length > n) lignes().at(-1).remove();
        renumeroter();
    };

    const basculer = (oui) => {
        zone.classList.toggle('hidden', !oui);
        nombre.disabled = !oui;
        if (oui) {
            ajuster(lignes().length || 1);
            nombre.value = String(lignes().length);
        } else {
            liste.innerHTML = '';
            nombre.value = '1';
        }
    };

    bloc.querySelectorAll('[data-enfants-choix]').forEach((radio) => {
        radio.addEventListener('change', () => basculer(radio.value === '1' && radio.checked));
    });

    nombre.addEventListener('input', () => {
        const n = parseInt(nombre.value, 10);
        if (Number.isNaN(n)) return; // champ vidé pendant la frappe
        ajuster(n);
        if (n > MAX || n < 1) nombre.value = String(lignes().length);
    });
    nombre.addEventListener('blur', () => {
        nombre.value = String(Math.max(1, lignes().length));
    });

    ajouter.addEventListener('click', () => {
        if (lignes().length >= MAX) return;
        ajouterLigne();
        renumeroter();
        nombre.value = String(lignes().length);
        lignes().at(-1).querySelector('input')?.focus();
    });

    liste.addEventListener('click', (e) => {
        const bouton = e.target.closest('[data-enfant-retirer]');
        if (!bouton || lignes().length <= 1) return;
        bouton.closest('[data-enfant]').remove();
        renumeroter();
        nombre.value = String(lignes().length);
    });

    // Message du navigateur remplacé par un texte qui nomme l'enfant concerné.
    liste.addEventListener('invalid', (e) => {
        const champ = e.target;
        if (champ.validity.valueMissing) {
            champ.setCustomValidity(`Indiquez le nom et le prénom de l'enfant ${champ.dataset.numero ?? ''}.`);
        }
    }, true);
    liste.addEventListener('input', (e) => e.target.setCustomValidity?.(''));

    if (bloc.querySelector('[data-enfants-choix][value="1"]')?.checked) {
        basculer(true);
    }
}

/**
 * Page Découvrir : « Événement du jour » pilote le reste du formulaire, en
 * direct (demande du client, 2026-12-29).
 *
 *   - billetterie : sortie (billetterie seulement), pass, enfants ;
 *   - événement privé : sortie de ce type et enfants, sans pass ;
 *   - aucun événement ouvert de ce type : ni sortie, ni pass, ni enfants,
 *     un message et, pour un événement privé, le lien vers la proforma.
 *
 * Une zone cachée est un <fieldset> désactivé : ses champs ne sont ni validés
 * par le navigateur ni envoyés. Le serveur applique la même règle de son côté.
 */
function initFormulaireVenue(container) {
    const bloc = container.querySelector('[data-venue]');
    if (!bloc) return;

    const type = bloc.querySelector('[data-venue-type]');
    const zoneSortie = bloc.querySelector('[data-venue-sortie]');
    const select = bloc.querySelector('[data-venue-sorties]');
    const zonePass = bloc.querySelector('[data-venue-pass]');
    const aucune = bloc.querySelector('[data-venue-aucune]');
    const proforma = bloc.querySelector('[data-venue-proforma]');
    const invite = select.querySelector('option[value=""]');
    const toutes = [...bloc.querySelector('[data-venue-modele]').content.querySelectorAll('option')];

    const montrer = (zone, visible) => {
        zone.classList.toggle('hidden', !visible);
        zone.disabled = !visible;
    };

    const appliquer = () => {
        const cle = type.value;
        const retenue = select.value;
        const options = toutes.filter((o) => o.dataset.type === cle);

        // Le menu est reconstruit plutôt que filtré : Safari iPhone ignore une
        // <option> masquée et la proposerait quand même.
        select.replaceChildren(invite, ...options.map((o) => o.cloneNode(true)));
        if (options.some((o) => o.value === retenue)) {
            select.value = retenue;
        } else {
            // Une seule sortie possible : autant la choisir pour la personne.
            select.value = options.length === 1 ? options[0].value : '';
        }

        const avecSortie = cle !== '' && options.length > 0;
        montrer(zoneSortie, avecSortie);
        montrer(zonePass, avecSortie && cle === 'billetterie');
        aucune.classList.toggle('hidden', !(cle !== '' && options.length === 0));
        proforma?.classList.toggle('hidden', cle === 'billetterie');
    };

    type.addEventListener('change', appliquer);
    // Le navigateur peut restaurer un choix au retour arrière : on s'y aligne.
    appliquer();

    // « S'inscrire » dans Prochaines sorties : règle l'événement et la sortie,
    // puis remonte au formulaire sans recharger la page.
    container.querySelectorAll('[data-choisir-sortie]').forEach((lien) => {
        lien.addEventListener('click', (e) => {
            e.preventDefault();
            if (lien.dataset.choisirType) type.value = lien.dataset.choisirType;
            appliquer();
            select.value = lien.dataset.choisirSortie;

            const formulaire = container.querySelector('#rester-informe');
            if (lenis) {
                lenis.scrollTo(formulaire, { offset: -20 });
            } else {
                formulaire?.scrollIntoView({ behavior: prefersReducedMotion ? 'auto' : 'smooth' });
            }
            const suivant = zonePass.disabled
                ? bloc.querySelector('[data-enfants-choix]')
                : bloc.querySelector('#pass');
            window.setTimeout(() => suivant?.focus({ preventScroll: true }), 600);
        });
    });
}

/**
 * Confettis du solde réussi : un canvas posé le temps de l'animation, sans
 * librairie. Coupés si l'utilisateur réduit les animations.
 */
function lancerConfettis() {
    if (prefersReducedMotion) return;

    const canvas = document.createElement('canvas');
    canvas.setAttribute('aria-hidden', 'true');
    Object.assign(canvas.style, { position: 'fixed', inset: '0', width: '100%', height: '100%', pointerEvents: 'none', zIndex: '120' });
    document.body.appendChild(canvas);

    const ctx = canvas.getContext('2d');
    const ratio = window.devicePixelRatio || 1;
    canvas.width = window.innerWidth * ratio;
    canvas.height = window.innerHeight * ratio;
    ctx.scale(ratio, ratio);

    const couleurs = ['#ffc300', '#ffd60a', '#ffffff', '#121212', '#f4a261'];
    const pieces = Array.from({ length: 140 }, () => ({
        x: window.innerWidth / 2 + (Math.random() - 0.5) * 120,
        y: window.innerHeight * 0.35,
        vx: (Math.random() - 0.5) * 14,
        vy: -Math.random() * 13 - 4,
        taille: Math.random() * 7 + 4,
        angle: Math.random() * Math.PI,
        rotation: (Math.random() - 0.5) * 0.3,
        couleur: couleurs[Math.floor(Math.random() * couleurs.length)],
    }));

    const debut = performance.now();
    const dessiner = (maintenant) => {
        const ecoule = maintenant - debut;
        ctx.clearRect(0, 0, window.innerWidth, window.innerHeight);
        ctx.globalAlpha = Math.max(0, 1 - ecoule / 3200);
        pieces.forEach((p) => {
            p.vy += 0.32;
            p.vx *= 0.99;
            p.x += p.vx;
            p.y += p.vy;
            p.angle += p.rotation;
            ctx.save();
            ctx.translate(p.x, p.y);
            ctx.rotate(p.angle);
            ctx.fillStyle = p.couleur;
            ctx.fillRect(-p.taille / 2, -p.taille / 4, p.taille, p.taille / 2);
            ctx.restore();
        });
        if (ecoule < 3200) {
            requestAnimationFrame(dessiner);
        } else {
            canvas.remove();
        }
    };
    requestAnimationFrame(dessiner);
}

/**
 * Page « Solder mon paiement » : choix de l'opérateur, lancement du paiement
 * du reste, puis suivi jusqu'à la confirmation. La réservation visée est
 * celle que le code a ouverte en session : rien ne voyage dans l'URL.
 */
function initSolder(container) {
    if (container.querySelector('[data-confettis]')) {
        window.setTimeout(lancerConfettis, 300);
    }

    const bloc = container.querySelector('[data-solder]');
    const formulaire = bloc?.querySelector('[data-solder-form]');
    if (!bloc || !formulaire) return;

    const attente = bloc.querySelector('[data-solder-attente]');
    const message = bloc.querySelector('[data-solder-message]');
    const lien = bloc.querySelector('[data-solder-lien]');
    const erreur = bloc.querySelector('[data-solder-erreur]');
    const bouton = bloc.querySelector('[data-solder-payer]');
    const blocOtp = bloc.querySelector('[data-otp-bloc]');
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content ?? '';
    let minuteur = null;
    let debutSuivi = 0;

    const reseau = () => bloc.querySelector('input[name="paiement_reseau"]:checked');
    const majOtp = () => blocOtp?.classList.toggle('hidden', reseau()?.dataset.exigeOtp !== '1');
    bloc.querySelectorAll('input[name="paiement_reseau"]').forEach((r) => r.addEventListener('change', majOtp));
    majOtp();

    const montrerErreur = (texte) => {
        erreur.textContent = texte;
        erreur.classList.toggle('hidden', !texte);
    };

    const rendreLaMain = (texte) => {
        window.clearInterval(minuteur);
        attente.classList.add('hidden');
        formulaire.classList.remove('hidden');
        bouton.disabled = false;
        bouton.textContent = 'Réessayer';
        montrerErreur(texte);
    };

    const reussite = () => {
        window.clearInterval(minuteur);
        attente.classList.add('hidden');
        formulaire.classList.add('hidden');
        bloc.querySelector('[data-solder-reste]').textContent = '0 FCFA';
        bloc.querySelector('[data-solder-succes]')?.classList.remove('hidden');
        bloc.querySelector('[data-solder-succes]')?.scrollIntoView({ behavior: prefersReducedMotion ? 'auto' : 'smooth', block: 'center' });
        lancerConfettis();
    };

    const suivre = () => {
        debutSuivi = Date.now();
        window.clearInterval(minuteur);
        minuteur = window.setInterval(async () => {
            // Après dix minutes sans réponse, on cesse d'interroger : le
            // paiement sera rattrapé par le serveur, et la page le montrera au
            // prochain passage.
            if (Date.now() - debutSuivi > 600000) {
                rendreLaMain("Nous n'avons pas encore reçu la confirmation. Si vous avez validé, rechargez la page dans quelques minutes.");
                return;
            }
            try {
                const reponse = await fetch(bloc.dataset.urlStatut, { headers: { Accept: 'application/json' } });
                const etat = await reponse.json();
                if (etat.solde) {
                    reussite();
                } else if (etat.statut === 'echec') {
                    rendreLaMain("Le paiement n'a pas abouti. Vous pouvez réessayer.");
                }
            } catch {
                /* réseau coupé à bord : on réessaie au tour suivant */
            }
        }, 4000);
    };

    bouton.addEventListener('click', async () => {
        montrerErreur('');
        bouton.disabled = true;
        bouton.textContent = 'Envoi en cours…';

        try {
            const reponse = await fetch(bloc.dataset.urlPayer, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': csrf },
                body: JSON.stringify({
                    paiement_reseau: reseau()?.value,
                    paiement_telephone: bloc.querySelector('#paiement_telephone')?.value,
                    otp: bloc.querySelector('#otp')?.value,
                }),
            });
            const data = await reponse.json();

            if (reponse.status === 422) {
                const premiere = Object.values(data.errors ?? {})[0];
                rendreLaMain(Array.isArray(premiere) ? premiere[0] : (data.message ?? 'Vérifiez les informations saisies.'));
                return;
            }
            if (!reponse.ok) {
                rendreLaMain(data.erreur ?? "Le paiement n'a pas abouti. Vous pouvez réessayer.");
                return;
            }

            const paiement = data.paiement ?? {};
            if (paiement.mode === 'payee') {
                window.location.reload();
                return;
            }
            if (paiement.mode === 'echec') {
                rendreLaMain(paiement.erreur ?? "Le paiement n'a pas abouti. Vous pouvez réessayer.");
                return;
            }

            formulaire.classList.add('hidden');
            attente.classList.remove('hidden');
            message.textContent = paiement.mode === 'lien'
                ? "Ouvrez l'application pour valider le paiement, puis revenez sur cette page."
                : (paiement.message ?? 'Une demande de paiement vient d\'être envoyée sur votre téléphone.');
            if (paiement.mode === 'lien' && paiement.url) {
                lien.href = paiement.url;
                lien.classList.remove('hidden');
                lien.classList.add('flex');
            }
            suivre();
        } catch {
            rendreLaMain('Connexion impossible. Vérifiez votre réseau et réessayez.');
        }
    });
}

function initPage(container) {
    initReveals(container);
    initTextReveal(container);
    initMaskReveals(container);
    initLightbox(container);
    initCounters(container);
    initCountdowns(container);
    initParallax(container);
    initHorizontalGallery(container);
    initReservationWizard(container);
    initFormulairePrivatisation(container);
    initFormulaireEnfants(container);
    initFormulaireVenue(container);
    initSolder(container);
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
