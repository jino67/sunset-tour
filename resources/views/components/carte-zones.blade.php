@props(['zones'])

<div data-zone-map class="grid gap-10 lg:grid-cols-[1.2fr_1fr] lg:items-center">
    <div class="relative" data-reveal>
        <svg viewBox="0 0 800 420" class="w-full" aria-hidden="true">
            <defs>
                <linearGradient id="carteEau" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0%" stop-color="#173d54" />
                    <stop offset="100%" stop-color="#081620" />
                </linearGradient>
            </defs>
            <rect x="0" y="0" width="800" height="420" rx="32" fill="url(#carteEau)" />
            <path
                d="M0,300 C120,260 180,340 280,300 C380,260 420,320 520,290 C620,260 680,320 800,280 L800,420 L0,420 Z"
                fill="#0f2b3d"
                opacity="0.7"
            />
            <path
                d="M0,340 C140,300 220,360 320,330 C420,300 480,350 580,320 C660,300 720,340 800,310 L800,420 L0,420 Z"
                fill="#f8f0e3"
                opacity="0.06"
            />

            <path
                data-zone-route
                d="M144,286 Q264,238 384,252"
                fill="none"
                stroke="#f5a35d"
                stroke-width="2"
                stroke-linecap="round"
                stroke-dasharray="6 10"
                opacity="0.55"
            />
            <path
                data-zone-route
                d="M384,252 Q510,246 624,302"
                fill="none"
                stroke="#f5a35d"
                stroke-width="2"
                stroke-linecap="round"
                stroke-dasharray="6 10"
                opacity="0.55"
            />
        </svg>

        @foreach ($zones as $zone)
            <button
                type="button"
                data-zone-pin="{{ $zone['slug'] }}"
                class="group absolute -translate-x-1/2 -translate-y-1/2 focus:outline-none"
                style="left: {{ $zone['x'] }}%; top: {{ $zone['y'] }}%;"
                aria-pressed="{{ $loop->first ? 'true' : 'false' }}"
            >

                <span class="absolute inset-0 -m-3 animate-ping rounded-full bg-sunset-amber/40 opacity-30 group-aria-pressed:opacity-100"></span>
                <span class="absolute inset-0 -m-1.5 rounded-full border border-sunset-amber/40 opacity-0 transition duration-500 group-aria-pressed:opacity-100"></span>
                <span class="relative flex h-4 w-4 items-center justify-center rounded-full border-2 border-sand-50 bg-sunset-coral shadow-lg transition group-hover:scale-125 group-aria-pressed:scale-125 group-aria-pressed:bg-sunset-amber"></span>
                <span class="absolute left-1/2 top-full mt-2 -translate-x-1/2 whitespace-nowrap text-xs font-medium text-sand-50/70 transition group-hover:text-sand-50 group-aria-pressed:text-sand-50">
                    {{ $zone['nom'] }}
                </span>
            </button>
        @endforeach
    </div>

    <div data-reveal>
        @foreach ($zones as $zone)
            <div data-zone-panel="{{ $zone['slug'] }}" class="{{ $loop->first ? '' : 'hidden' }}">
                <p class="text-xs font-medium uppercase tracking-[0.2em] text-sunset-coral">Zone desservie</p>
                <h3 class="mt-2 font-serif text-3xl text-lagoon-950">{{ $zone['nom'] }}</h3>
                <p class="mt-4 text-lagoon-800/70">{{ $zone['description'] }}</p>
                <a href="{{ route('nos-croisieres', ['zone' => $zone['nom']]) }}" class="mt-6 inline-flex items-center gap-2 text-sm font-medium text-lagoon-900 border-b border-lagoon-900/20 pb-1 transition hover:border-sunset-coral hover:text-sunset-coral">
                    Voir les croisières à {{ $zone['nom'] }}
                    <span aria-hidden="true">→</span>
                </a>
            </div>
        @endforeach
    </div>
</div>
