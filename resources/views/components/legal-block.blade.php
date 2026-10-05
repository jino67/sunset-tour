@props(['titre'])

<div>
    <h2 class="flex items-center gap-3 font-serif text-xl text-lagoon-950">
        <span class="h-px w-8 shrink-0 rounded-full bg-gradient-to-r from-sunset-amber to-sunset-coral"></span>
        {{ $titre }}
    </h2>
    <div class="mt-3 pl-11 text-[0.95rem] leading-relaxed text-lagoon-800/75 [&_a]:font-medium [&_a]:text-sunset-coral [&_a]:underline [&_li]:mb-1.5 [&_strong]:font-semibold [&_strong]:text-lagoon-900 [&_ul]:mt-1 [&_ul]:list-disc [&_ul]:space-y-1 [&_ul]:pl-5 [&>p+p]:mt-3">
        {{ $slot }}
    </div>
</div>
