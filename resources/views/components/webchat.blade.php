<div
    data-webchat
    data-url-croisieres="{{ route('nos-croisieres') }}"
    data-url-offres="{{ route('nos-offres') }}"
    data-url-flotte="{{ route('flotte') }}"
    data-url-reservation="{{ route('reservation') }}"
    data-url-contact="{{ route('contact') }}"
    data-url-souvenirs="{{ route('souvenirs') }}"
    data-url-blog="{{ route('blog') }}"
    data-url-message="{{ route('webchat.message') }}"
    data-url-messages="{{ route('webchat.messages') }}"
    class="fixed bottom-5 right-5 z-[80] flex flex-col items-end gap-3 sm:bottom-8 sm:right-8"
>
    @php $waNumber = config('services.whatsapp.number'); @endphp
    <div
        data-webchat-panel
        data-lenis-prevent
        class="elevation-4 hidden h-[32rem] max-h-[calc(100dvh-6.5rem)] w-[calc(100vw-2.5rem)] max-w-sm origin-bottom-right flex-col overflow-hidden rounded-xl bg-white ring-1 ring-lagoon-900/5"
        style="opacity: 0;"
    >
        <div class="gradient-lagoon flex shrink-0 items-center gap-3 px-5 py-4 text-sand-50">
            <img src="{{ asset('media/images/logo.png') }}" alt="" class="h-9 w-9 rounded-full bg-sand-50/10 object-contain p-1">
            <div>
                <p class="text-sm font-medium">Sunset Tour</p>
                <p class="flex items-center gap-1.5 text-xs text-sand-50/50">
                    <span data-lottie-online class="h-3.5 w-3.5"></span>
                    Généralement en ligne
                </p>
            </div>
            <button type="button" data-webchat-close class="ml-auto text-sand-50/50 transition hover:text-sand-50">
                <span class="sr-only">Fermer</span>
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
        </div>

        <a
            href="https://wa.me/{{ $waNumber }}?text={{ rawurlencode('Bonjour Sunset Tour !') }}"
            target="_blank" rel="noopener"
            class="group flex shrink-0 items-center gap-2.5 border-b border-lagoongreen-600/15 bg-lagoongreen-600/10 px-5 py-2.5 text-xs font-medium text-lagoongreen-700 transition hover:bg-lagoongreen-600/15"
        >
            <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 2.1.55 4.06 1.6 5.83L2 22l4.4-1.15a9.9 9.9 0 0 0 4.74 1.21h.01c5.46 0 9.9-4.45 9.9-9.91 0-2.65-1.03-5.14-2.9-7.01A9.82 9.82 0 0 0 12.04 2Zm5.8 14.13c-.24.68-1.42 1.3-1.95 1.35-.5.05-1.13.07-1.82-.11-.42-.13-.96-.31-1.65-.61-2.9-1.25-4.8-4.17-4.94-4.36-.15-.19-1.2-1.6-1.2-3.05 0-1.45.76-2.16 1.03-2.46.27-.3.59-.37.79-.37h.57c.18 0 .43-.07.67.51.24.59.83 2.04.9 2.19.07.15.12.32.02.51-.42.83-.87 1-.13.6.17.29.76 1.25 1.63 2.03 1.12 1 2.07 1.31 2.36 1.46.29.15.46.13.63-.08.17-.2.72-.84.91-1.13.19-.29.39-.24.65-.15.26.1 1.66.78 1.95.93.29.15.48.22.55.34.07.12.07.71-.17 1.39Z"/></svg>
            Continuer sur WhatsApp avec l'agent
            <span class="ml-auto transition-transform group-hover:translate-x-0.5" aria-hidden="true">→</span>
        </a>

        <div data-webchat-thread class="flex-1 space-y-3 overflow-y-auto overscroll-contain bg-sand-100 px-5 py-5">
            <div class="w-fit max-w-[85%] rounded-xl rounded-tl-sm bg-white px-4 py-3 text-sm text-lagoon-900 shadow-sm">
                Bonjour 👋 Comment pouvons-nous vous aider pour votre prochaine croisière sur la lagune Ébrié ?
            </div>
        </div>

        <form data-webchat-form class="flex shrink-0 items-center gap-2 border-t border-lagoon-900/5 bg-white p-3">
            <input
                type="text"
                data-webchat-input
                placeholder="Écrivez votre message..."
                autocomplete="off"
                maxlength="1000"
                class="min-w-0 flex-1 rounded-lg border border-lagoon-900/10 bg-sand-100 px-4 py-2.5 text-sm text-lagoon-900 placeholder:text-lagoon-800/40 focus:border-sunset-amber focus:outline-none"
            >
            <button
                type="submit"
                data-webchat-send
                class="gradient-sunset flex h-10 w-10 shrink-0 items-center justify-center rounded-full text-lagoon-950 transition disabled:cursor-not-allowed disabled:opacity-50"
            >
                <span class="sr-only">Envoyer</span>
                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path d="M2.5 2.5l15 7.5-15 7.5 3.5-7.5-3.5-7.5Z"/></svg>
            </button>
        </form>
    </div>

    @php $etiquette = \App\Models\Reglage::etiquetteWebchat(); @endphp
    <div class="flex items-center gap-3">
    @if ($etiquette)
        {{-- Étiquette d'invitation : cachée au rendu, le script la fait glisser
             après 3 s puis la retire pour la visite dès qu'on la ferme ou qu'on
             ouvre le chat. Sans JS elle ne s'affiche jamais, la bulle suffit. --}}
        <div
            data-webchat-etiquette
            class="pointer-events-none flex translate-x-4 items-center rounded-lg bg-lagoon-950 text-sm font-semibold text-sand-50 opacity-0 shadow-card ring-1 ring-sunset-coral/50 transition duration-500 ease-out data-[visible=true]:pointer-events-auto data-[visible=true]:translate-x-0 data-[visible=true]:opacity-100"
            aria-hidden="true"
        >
            <button type="button" data-webchat-etiquette-ouvrir class="whitespace-nowrap py-2.5 pl-4 pr-2">{{ $etiquette }}</button>
            <button type="button" data-webchat-etiquette-fermer class="mr-1.5 grid h-6 w-6 place-items-center rounded-full text-sand-50/60 transition hover:bg-sand-50/10 hover:text-sand-50">
                <span class="sr-only">Masquer l'invitation</span>
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
        </div>
    @endif

    <button
        type="button"
        data-webchat-toggle
        class="gradient-sunset shadow-glow-amber group relative isolate flex h-14 w-14 shrink-0 items-center justify-center rounded-full transition-transform duration-300 hover:scale-110"
    >
        <span class="sr-only">Ouvrir le chat</span>
        {{-- Halo : une onde toutes les 7 s, coupée si l'utilisateur réduit les animations. --}}
        <span class="webchat-halo pointer-events-none absolute inset-0 -z-10 rounded-full bg-sunset-coral" aria-hidden="true"></span>

        <span class="absolute right-0 top-0 flex h-3.5 w-3.5">
            <span class="absolute inline-flex h-full w-full rounded-full bg-lagoongreen-600/70 motion-safe:animate-ping" style="animation-duration:2.2s"></span>
            <span class="relative inline-flex h-3.5 w-3.5 rounded-full border-2 border-white bg-lagoongreen-600"></span>
        </span>
        <svg data-webchat-icon-open class="h-6 w-6 text-lagoon-950" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
            <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8-1.06 0-2.077-.163-3.02-.462L3 21l1.5-4.06C3.55 15.6 3 13.86 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8Z" />
        </svg>
        <svg data-webchat-icon-close class="hidden h-6 w-6 text-lagoon-950" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6L6 18" />
        </svg>
    </button>
    </div>
</div>
