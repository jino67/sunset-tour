@extends('layouts.app')

@section('title', $article->titre.' | Blog Sunset Tour')
@section('description', $article->extrait(160))

@section('head')
    <meta property="og:type" content="article">
    <meta property="og:title" content="{{ $article->titre }}">
    <meta property="og:description" content="{{ $article->extrait(160) }}">
    <meta property="og:url" content="{{ route('blog.article', $article) }}">
    @if ($article->image)
        <meta property="og:image" content="{{ asset('media/images/'.$article->image) }}">
        <meta name="twitter:card" content="summary_large_image">
    @endif
@endsection

@section('content')

    <style>
        .article-body { color: color-mix(in srgb, var(--color-lagoon-950) 86%, #ffffff); line-height: 1.8; font-size: 1.075rem; }
        .article-body > * + * { margin-top: 1.3rem; }
        .article-body h1, .article-body h2, .article-body h3 { font-family: var(--font-serif); color: var(--color-lagoon-950); line-height: 1.25; font-weight: 700; }
        .article-body h1 { font-size: 1.9rem; margin-top: 2.5rem; }
        .article-body h2 { font-size: 1.55rem; margin-top: 2.25rem; }
        .article-body h3 { font-size: 1.25rem; margin-top: 1.9rem; }
        .article-body a { color: var(--color-sunset-coral); text-decoration: underline; text-underline-offset: 3px; }
        .article-body ul { list-style: disc; padding-left: 1.4rem; }
        .article-body ol { list-style: decimal; padding-left: 1.4rem; }
        .article-body li + li { margin-top: .4rem; }
        .article-body blockquote { border-left: 3px solid var(--color-sunset-amber); padding-left: 1.25rem; font-style: italic; color: var(--color-lagoon-950); font-size: 1.15rem; }
        .article-body strong { color: var(--color-lagoon-950); font-weight: 700; }
        .article-body img { border-radius: 1rem; margin: 2rem auto; box-shadow: 0 18px 40px -20px rgba(8, 22, 32, .4); max-width: 100%; height: auto; }
        .article-body figure { margin: 2rem 0; }
        .article-body figcaption { text-align: center; font-size: .85rem; color: color-mix(in srgb, var(--color-lagoon-950) 55%, #fff); margin-top: .5rem; }
    </style>

    <article>
        <header class="relative overflow-hidden pb-14 pt-36 text-sand-50">
            @if ($article->image)
                <div class="absolute inset-0">
                    <img src="{{ asset('media/images/'.$article->image) }}" alt="" class="h-full w-full object-cover">
                    <span class="absolute inset-0 bg-gradient-to-t from-lagoon-950 via-lagoon-950/75 to-lagoon-950/40"></span>
                </div>
            @else
                <div class="gradient-lagoon absolute inset-0"></div>
            @endif

            <div class="relative z-10 mx-auto max-w-3xl px-6 lg:px-8">
                <a href="{{ route('blog') }}" class="inline-flex items-center gap-2 text-sm text-sand-50/70 transition hover:text-sunset-amber">← Retour au blog</a>

                @if ($article->categorie)
                    <div class="mt-6">
                        <a href="{{ route('blog', ['categorie' => $article->categorie->slug]) }}" class="rounded-full px-3 py-1 text-[11px] font-semibold text-white" style="background-color: {{ $article->categorie->couleur }}">{{ $article->categorie->nom }}</a>
                    </div>
                @endif

                <h1 class="mt-4 font-serif text-3xl leading-tight lg:text-5xl">{{ $article->titre }}</h1>

                @if ($article->chapo)
                    <p class="mt-4 max-w-2xl text-lg text-sand-50/80">{{ $article->chapo }}</p>
                @endif

                <div class="mt-6 flex flex-wrap items-center gap-x-5 gap-y-2 text-sm text-sand-50/70">
                    <span class="inline-flex items-center gap-1.5"><x-nav-icon name="calendar" class="h-4 w-4 text-sunset-amber" />{{ $article->date_publication?->translatedFormat('d F Y') }}</span>
                    <span class="inline-flex items-center gap-1.5"><x-nav-icon name="clock" class="h-4 w-4 text-sunset-amber" />{{ $article->temps_lecture }} min de lecture</span>
                    @if ($article->auteur)
                        <span>Par {{ $article->auteur }}</span>
                    @endif
                </div>
            </div>
        </header>

        <section class="bg-sand-50 py-14 lg:py-20">
            <div class="mx-auto max-w-3xl px-6 lg:px-8">
                <div class="article-body">
                    {!! $article->contenu !!}
                </div>

                @php
                    $url = urlencode(route('blog.article', $article));
                    $txt = urlencode($article->titre);
                    $rond = 'grid h-11 w-11 place-items-center rounded-full border border-lagoon-900/10 bg-white text-lagoon-800/70 shadow-card transition-all duration-300 hover:-translate-y-0.5 hover:border-transparent hover:text-white';
                @endphp
                <div class="mt-12 flex flex-wrap items-center gap-4 border-t border-lagoon-900/10 pt-8">
                    <span class="text-sm font-medium text-lagoon-800/60">Partager cet article</span>
                    <div class="flex items-center gap-2.5">
                        <a href="https://wa.me/?text={{ $txt }}%20{{ $url }}" target="_blank" rel="noopener" aria-label="Partager sur WhatsApp" class="{{ $rond }} hover:bg-[#25D366]">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.149-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51l-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.71.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.002-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>
                        </a>
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ $url }}" target="_blank" rel="noopener" aria-label="Partager sur Facebook" class="{{ $rond }} hover:bg-[#1877F2]">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M9.101 23.691v-7.98H6.627v-3.667h2.474v-1.58c0-4.085 1.848-5.978 5.858-5.978.401 0 .955.042 1.468.103a8.68 8.68 0 0 1 1.141.195v3.325a8.623 8.623 0 0 0-.653-.036 26.805 26.805 0 0 0-.733-.009c-.707 0-1.259.096-1.675.309a1.686 1.686 0 0 0-.679.622c-.258.42-.374.995-.374 1.752v1.297h3.919l-.386 2.103-.287 1.564h-3.246v8.13H9.101z"/></svg>
                        </a>
                        <a href="https://twitter.com/intent/tweet?text={{ $txt }}&url={{ $url }}" target="_blank" rel="noopener" aria-label="Partager sur X" class="{{ $rond }} hover:bg-lagoon-950">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </article>

    @if ($similaires->isNotEmpty())
        <section class="gradient-sand relative overflow-hidden py-16">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <h2 class="font-serif text-2xl text-lagoon-950">À lire aussi</h2>
                <div class="mt-8 grid gap-8 md:grid-cols-3">
                    @foreach ($similaires as $a)
                        <x-article-card :article="$a" data-reveal />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

@endsection
