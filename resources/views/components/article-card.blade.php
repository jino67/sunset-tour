@props(['article'])

<article {{ $attributes->class(['group flex flex-col overflow-hidden rounded-3xl bg-white shadow-card']) }} data-card-float>
    <a href="{{ route('blog.article', $article) }}" class="relative block aspect-[3/2] overflow-hidden">
        @if ($article->image)
            <img src="{{ asset('media/images/'.$article->image) }}" alt="{{ $article->titre }}" loading="lazy"
                class="h-full w-full object-cover transition duration-700 group-hover:scale-105">
        @else
            <span class="grid h-full w-full place-items-center bg-lagoon-900/5 text-lagoon-800/25">
                <x-nav-icon name="blog" class="h-10 w-10" />
            </span>
        @endif
        @if ($article->categorie)
            <span class="absolute left-4 top-4 z-20 rounded-full px-3 py-1 text-[11px] font-semibold text-white shadow-sm" style="background-color: {{ $article->categorie->couleur }}">{{ $article->categorie->nom }}</span>
        @endif
    </a>
    <div class="flex flex-1 flex-col p-6">
        <h3 class="font-serif text-xl leading-snug text-lagoon-950 transition-colors group-hover:text-sunset-coral">
            <a href="{{ route('blog.article', $article) }}">{{ $article->titre }}</a>
        </h3>
        <p class="mt-2 line-clamp-2 text-sm leading-relaxed text-lagoon-800/60">{{ $article->extrait(120) }}</p>
        <div class="mt-4 flex items-center justify-between border-t border-lagoon-900/5 pt-4 text-xs text-lagoon-800/50">
            <span class="inline-flex items-center gap-3">
                <span class="inline-flex items-center gap-1.5"><x-nav-icon name="calendar" class="h-3.5 w-3.5 text-sunset-coral/70" />{{ $article->date_publication?->translatedFormat('d M Y') }}</span>
                <span class="inline-flex items-center gap-1.5"><x-nav-icon name="clock" class="h-3.5 w-3.5 text-sunset-coral/70" />{{ $article->temps_lecture }} min</span>
            </span>
            <a href="{{ route('blog.article', $article) }}" aria-label="Lire l'article" class="grid h-8 w-8 place-items-center rounded-full bg-sunset-coral/10 text-sunset-coral transition-all duration-300 group-hover:bg-sunset-coral group-hover:text-white">
                <span class="transition-transform duration-300 group-hover:translate-x-0.5">→</span>
            </a>
        </div>
    </div>
</article>
