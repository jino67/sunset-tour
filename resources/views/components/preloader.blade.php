<div
    data-preloader
    class="gradient-lagoon fixed inset-0 z-[100] flex flex-col items-center justify-center overflow-hidden opacity-100 transition-opacity duration-500"
    role="status"
    aria-label="Chargement de Sunset Tour"
>
    <div class="relative flex h-44 w-56 items-end justify-center sm:h-56 sm:w-72">
        <div data-preloader-boat class="relative z-10 mb-10 h-20 w-20 drop-shadow-[0_8px_16px_rgba(0,0,0,0.45)] sm:h-24 sm:w-24">
            <canvas data-zdog-boat width="160" height="160" class="h-full w-full"></canvas>
        </div>

        <div class="absolute inset-x-[-50%] bottom-6 h-12 overflow-hidden sm:h-16">
            <svg data-preloader-wave="1" viewBox="0 0 2880 80" preserveAspectRatio="none" class="absolute bottom-0 h-full w-[200%]">
                <path class="fill-lagoon-600/70" d="M0,32 C240,80 480,0 720,24 C960,48 1200,80 1440,32 C1680,80 1920,0 2160,24 C2400,48 2640,80 2880,32 L2880,80 L0,80 Z" />
            </svg>
            <svg data-preloader-wave="2" viewBox="0 0 2880 80" preserveAspectRatio="none" class="absolute bottom-0 h-full w-[200%] opacity-60">
                <path class="fill-lagoongreen-600/60" d="M0,48 C240,10 480,70 720,40 C960,10 1200,70 1440,48 C1680,10 1920,70 2160,40 C2400,10 2640,70 2880,48 L2880,80 L0,80 Z" />
            </svg>
        </div>
    </div>

    <p class="mt-6 font-serif text-xs uppercase tracking-[0.35em] text-sand-50/50">Sunset Tour</p>

    <button
        type="button"
        data-preloader-skip
        class="absolute bottom-6 right-6 text-xs text-sand-50/40 transition hover:text-sand-50/80"
    >
        Passer →
    </button>
</div>
