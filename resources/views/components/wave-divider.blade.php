@props(['color' => 'fill-sand-50', 'flip' => false])

<div class="{{ $flip ? 'rotate-180' : '' }} -mb-px leading-[0]" aria-hidden="true">
    <svg viewBox="0 0 1440 80" class="h-12 w-full sm:h-20" preserveAspectRatio="none">
        <path class="{{ $color }}" d="M0,32 C240,80 480,0 720,24 C960,48 1200,80 1440,32 L1440,80 L0,80 Z" />
    </svg>
</div>
