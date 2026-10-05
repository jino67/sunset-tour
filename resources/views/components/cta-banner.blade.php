@props([
    'eyebrow' => null,
    'title' => '',
    'accent' => null,      // mot d'accent rendu en script, accolé au titre
    'text' => null,
    'href' => '#',
    'label' => 'En savoir plus',
    'tone' => 'dark',      // 'dark' = gradient-lagoon · 'light' = gradient-sand-deep
])

@php
    $uid = 'cta'.substr(md5($title.uniqid('', true)), 0, 6);
    $dark = $tone === 'dark';

    $bg        = $dark ? 'gradient-lagoon' : 'gradient-sand-deep';
    $titleCol  = $dark ? 'text-sand-50' : 'text-lagoon-950';
    $textCol   = $dark ? 'text-sand-50/70' : 'text-lagoon-800/70';
    $eyebrowCol= $dark ? 'text-sunset-amber' : 'text-sunset-coral';
    $rule      = $dark ? 'bg-sunset-amber/40' : 'bg-sunset-coral/40';
    $dotsCol   = $dark ? 'text-sand-50/15' : 'text-lagoon-900/10';
    $btn       = $dark
        ? 'gradient-sunset text-lagoon-950 shadow-glow-amber'
        : 'gradient-lagoon text-sand-50 shadow-card';
    $ring      = $dark ? 'border-sand-50/25' : 'border-lagoon-900/15';
    $disc      = $dark ? 'bg-sand-50 text-lagoon-950' : 'bg-lagoon-950 text-sand-50';
@endphp

<section {{ $attributes->class(['relative']) }}>
    <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <div class="{{ $bg }} elevation-3 relative isolate overflow-hidden rounded-[2.5rem]" data-card-float data-reveal>

            <div class="pointer-events-none absolute -right-24 -top-24 h-72 w-72 rounded-full bg-sunset-amber/15 blur-3xl"></div>

            <div class="dot-grid pointer-events-none absolute bottom-8 left-8 h-24 w-32 {{ $dotsCol }}" aria-hidden="true"></div>

            <div class="relative grid items-center gap-10 p-10 sm:p-12 lg:grid-cols-[1.5fr_1fr] lg:gap-8 lg:p-16">

                <div>
                    @if ($eyebrow)
                        <div class="flex items-center gap-3">
                            <span class="h-px w-10 {{ $rule }}"></span>
                            <p class="text-xs font-semibold uppercase tracking-[0.25em] {{ $eyebrowCol }}">{{ $eyebrow }}</p>
                        </div>
                    @endif

                    <h2 class="mt-5 font-serif text-4xl leading-[1.05] {{ $titleCol }} lg:text-5xl">
                        {{ $title }}@if ($accent)<span class="font-script {{ $eyebrowCol }} ml-2 text-[1.35em] leading-none">{{ $accent }}</span>@endif
                    </h2>

                    @if ($text)
                        <p class="mt-6 max-w-md text-base leading-relaxed {{ $textCol }}">{{ $text }}</p>
                    @endif

                    <a href="{{ $href }}" class="{{ $btn }} group mt-9 inline-flex items-center gap-2.5 rounded-full px-8 py-3.5 text-sm font-semibold">
                        {{ $label }}
                        <span aria-hidden="true" class="transition-transform duration-300 group-hover:translate-x-1">→</span>
                    </a>
                </div>

                <a href="{{ $href }}" aria-label="{{ $label }}" class="group relative mx-auto hidden aspect-square w-44 shrink-0 place-items-center lg:grid">
                    <span class="pointer-events-none absolute inset-0 rounded-full border border-dashed {{ $ring }}"></span>
                    <span class="pointer-events-none absolute inset-4 rounded-full border {{ $ring }} opacity-60"></span>
                    <span class="{{ $disc }} relative grid h-24 w-24 place-items-center rounded-full text-2xl shadow-card-lg transition-transform duration-500 group-hover:scale-105">
                        <span class="transition-transform duration-500 group-hover:translate-x-1">→</span>
                    </span>
                </a>
            </div>
        </div>
    </div>
</section>
