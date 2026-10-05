@extends('layouts.app')

@section('title', ($categorieActive ? $categorieActive->nom.' · ' : '').'Blog | Sunset Tour')
@section('description', 'Le blog Sunset Tour : destinations, conseils, culture lagunaire et coulisses de nos croisières festives sur la lagune Ébrié à Abidjan.')

@section('content')

    <section class="gradient-lagoon relative overflow-hidden pb-16 pt-36 text-sand-50">
        <div class="relative z-10 mx-auto max-w-7xl px-6 lg:px-8">
            <p class="text-sm font-medium uppercase tracking-[0.2em] text-sunset-amber">Le magazine</p>
            <h1 class="mt-3 font-serif text-4xl lg:text-5xl">Le <span class="font-script text-[1.3em] leading-none text-sunset-amber">Blog</span></h1>
            <p class="mt-4 max-w-xl text-sand-50/70">Destinations, conseils, culture lagunaire et coulisses de nos croisières. De quoi préparer votre prochaine sortie sur l'eau.</p>

            <form method="GET" action="{{ route('blog') }}" class="glass mt-8 flex max-w-xl items-center gap-2 rounded-full p-1.5">
                <input type="search" name="q" value="{{ $recherche }}" placeholder="Rechercher un article…"
                    class="w-full bg-transparent px-4 py-2 text-sm text-sand-50 placeholder:text-sand-50/50 focus:outline-none">
                <button type="submit" class="gradient-sunset shrink-0 rounded-full px-5 py-2 text-sm font-semibold text-lagoon-950">Rechercher</button>
            </form>
        </div>
    </section>

    <section class="gradient-sand relative overflow-hidden py-16">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">

            {{-- Catégories --}}
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('blog') }}"
                    class="rounded-full border px-4 py-1.5 text-sm font-medium transition {{ ! $categorieActive && $recherche === '' ? 'border-transparent bg-lagoon-950 text-sand-50' : 'border-lagoon-900/15 text-lagoon-800/70 hover:border-lagoon-900/30' }}">
                    Tous
                </a>
                @foreach ($categories as $cat)
                    @if ($cat->articles_count > 0)
                        <a href="{{ route('blog', ['categorie' => $cat->slug]) }}"
                            class="rounded-full border px-4 py-1.5 text-sm font-medium transition"
                            @if ($categorieActive?->id === $cat->id)
                                style="background-color: {{ $cat->couleur }}; border-color: {{ $cat->couleur }}; color: #fff;"
                            @else
                                style="border-color: {{ $cat->couleur }}66; color: #26333b;"
                            @endif>
                            {{ $cat->nom }}
                        </a>
                    @endif
                @endforeach
            </div>

            @if ($recherche !== '' || $categorieActive)
                <p class="mt-6 text-sm text-lagoon-800/60">
                    {{ $articles->total() }} article{{ $articles->total() > 1 ? 's' : '' }}
                    @if ($categorieActive) dans « <span class="font-medium text-lagoon-900">{{ $categorieActive->nom }}</span> » @endif
                    @if ($recherche !== '') pour « <span class="font-medium text-lagoon-900">{{ $recherche }}</span> » @endif
                    · <a href="{{ route('blog') }}" class="font-medium text-sunset-coral hover:underline">réinitialiser</a>
                </p>
            @endif

            {{-- Article à la une --}}
            @if ($aLaUne)
                <a href="{{ route('blog.article', $aLaUne) }}" data-reveal data-card-float
                    class="group mt-8 grid overflow-hidden rounded-[2rem] bg-white shadow-card-lg lg:grid-cols-2">
                    <div class="relative aspect-[16/10] overflow-hidden lg:aspect-auto">
                        @if ($aLaUne->image)
                            <img src="{{ asset('media/images/'.$aLaUne->image) }}" alt="{{ $aLaUne->titre }}"
                                class="h-full w-full object-cover transition duration-700 group-hover:scale-105">
                        @endif
                        <span class="absolute left-5 top-5 z-20 rounded-full bg-sunset-amber px-3 py-1 text-[11px] font-bold text-lagoon-950">À la une</span>
                    </div>
                    <div class="flex flex-col justify-center p-8 lg:p-12">
                        @if ($aLaUne->categorie)
                            <span class="w-fit rounded-full px-3 py-1 text-[11px] font-semibold text-white" style="background-color: {{ $aLaUne->categorie->couleur }}">{{ $aLaUne->categorie->nom }}</span>
                        @endif
                        <h2 class="mt-4 font-serif text-3xl leading-tight text-lagoon-950 lg:text-4xl">{{ $aLaUne->titre }}</h2>
                        <p class="mt-4 text-base leading-relaxed text-lagoon-800/65">{{ $aLaUne->extrait(200) }}</p>
                        <div class="mt-6 flex flex-wrap items-center gap-4 text-sm text-lagoon-800/55">
                            <span class="inline-flex items-center gap-1.5"><x-nav-icon name="calendar" class="h-4 w-4 text-sunset-coral/70" />{{ $aLaUne->date_publication?->translatedFormat('d F Y') }}</span>
                            <span class="inline-flex items-center gap-1.5"><x-nav-icon name="clock" class="h-4 w-4 text-sunset-coral/70" />{{ $aLaUne->temps_lecture }} min de lecture</span>
                        </div>
                        <span class="mt-7 inline-flex w-fit items-center gap-2.5 rounded-full bg-lagoon-950 py-2.5 pl-6 pr-2 text-sm font-semibold text-sand-50 transition-colors duration-300 group-hover:bg-sunset-coral">
                            Lire l'article
                            <span class="grid h-8 w-8 place-items-center rounded-full bg-sand-50/15 transition-transform duration-500 group-hover:translate-x-0.5">→</span>
                        </span>
                    </div>
                </a>
            @endif

            {{-- Grille des derniers articles --}}
            @if ($articles->isEmpty() && ! $aLaUne)
                <p class="mt-12 text-center text-lagoon-800/50">Aucun article {{ $recherche !== '' ? 'ne correspond à votre recherche' : "n'est encore publié" }}.</p>
            @elseif ($articles->isNotEmpty())
                @unless ($recherche !== '' || $categorieActive)
                    <h2 class="mt-14 font-serif text-2xl text-lagoon-950">Derniers articles</h2>
                @endunless
                <div class="mt-8 grid gap-8 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($articles as $article)
                        <x-article-card :article="$article" data-reveal />
                    @endforeach
                </div>

                <div class="mt-12 flex justify-center">
                    {{ $articles->links() }}
                </div>
            @endif
        </div>
    </section>

@endsection
