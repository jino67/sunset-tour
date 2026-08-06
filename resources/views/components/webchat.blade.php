@php
    $whatsappNumber = config('services.whatsapp.number');
    $lien = fn (string $message) => "https://wa.me/{$whatsappNumber}?text=".rawurlencode($message);
@endphp

<div data-webchat class="fixed bottom-5 right-5 z-[80] flex flex-col items-end gap-3 sm:bottom-8 sm:right-8">
    <div
        data-webchat-panel
        class="hidden w-[calc(100vw-2.5rem)] max-w-sm origin-bottom-right flex-col overflow-hidden rounded-[1.5rem] bg-white shadow-2xl shadow-lagoon-950/30 ring-1 ring-lagoon-900/5"
    >
        <div class="flex items-center gap-3 bg-lagoon-950 px-5 py-4 text-sand-50">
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

        <div class="max-h-80 space-y-3 overflow-y-auto bg-sand-100 px-5 py-5">
            <div class="w-fit max-w-[85%] rounded-2xl rounded-tl-sm bg-white px-4 py-3 text-sm text-lagoon-900 shadow-sm">
                Bonjour 👋 Comment pouvons-nous vous aider pour votre prochaine croisière sur la lagune Ébrié ?
            </div>
        </div>

        <div class="space-y-2 border-t border-lagoon-900/5 bg-white p-4">
            <a href="{{ route('nos-croisieres') }}" class="flex items-center justify-between rounded-xl border border-lagoon-900/10 px-4 py-2.5 text-sm text-lagoon-900 transition hover:border-sunset-amber hover:text-sunset-coral">
                Voir les prochaines croisières
                <span aria-hidden="true">→</span>
            </a>
            <a href="{{ $lien('Bonjour, je souhaite connaître vos tarifs et disponibilités pour une croisière.') }}" target="_blank" rel="noopener" class="flex items-center justify-between rounded-xl border border-lagoon-900/10 px-4 py-2.5 text-sm text-lagoon-900 transition hover:border-sunset-amber hover:text-sunset-coral">
                Demander nos tarifs
                <span aria-hidden="true">→</span>
            </a>
            <a href="{{ $lien('Bonjour, je souhaite privatiser une croisière pour un événement.') }}" target="_blank" rel="noopener" class="flex items-center justify-between rounded-xl border border-lagoon-900/10 px-4 py-2.5 text-sm text-lagoon-900 transition hover:border-sunset-amber hover:text-sunset-coral">
                Privatiser un événement
                <span aria-hidden="true">→</span>
            </a>
            <a href="{{ $lien('Bonjour, j\'ai une question sur Sunset Tour.') }}" target="_blank" rel="noopener" class="gradient-sunset mt-1 flex items-center justify-center gap-2 rounded-xl px-4 py-3 text-sm font-medium text-lagoon-950">
                Continuer sur WhatsApp
            </a>
        </div>
    </div>

    <button
        type="button"
        data-webchat-toggle
        class="gradient-sunset flex h-14 w-14 items-center justify-center rounded-full shadow-lg shadow-lagoon-950/30 transition hover:scale-105"
    >
        <span class="sr-only">Ouvrir le chat</span>
        <svg data-webchat-icon-open class="h-6 w-6 text-lagoon-950" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
            <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8-1.06 0-2.077-.163-3.02-.462L3 21l1.5-4.06C3.55 15.6 3 13.86 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8Z" />
        </svg>
        <svg data-webchat-icon-close class="hidden h-6 w-6 text-lagoon-950" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6L6 18" />
        </svg>
    </button>
</div>
