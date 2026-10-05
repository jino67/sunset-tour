@props(['title', 'accent' => null, 'maj' => 'Août 2026', 'intro' => null])

<section class="gradient-lagoon relative overflow-hidden pb-16 pt-36 text-sand-50">
    <div class="relative z-10 mx-auto max-w-4xl px-6 lg:px-8">
        <p class="text-sm font-medium uppercase tracking-[0.2em] text-sunset-amber">Informations légales</p>
        <h1 class="mt-3 font-serif text-4xl lg:text-5xl">{{ $title }}@if ($accent) <span class="font-script text-[1.2em] leading-none text-sunset-amber">{{ $accent }}</span>@endif</h1>
        @if ($intro)
            <p class="mt-4 max-w-2xl text-sand-50/70">{{ $intro }}</p>
        @endif
        <p class="mt-4 text-xs uppercase tracking-[0.15em] text-sand-50/45">Dernière mise à jour · {{ $maj }}</p>
    </div>
</section>

<section class="gradient-sand py-20">
    <div class="mx-auto max-w-4xl px-6 lg:px-8">
        <div class="space-y-9 rounded-[2rem] border border-sand-100 bg-white p-8 shadow-card lg:p-12" data-reveal>
            {{ $slot }}
        </div>
    </div>
</section>
