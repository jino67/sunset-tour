@extends('layouts.admin')

@section('title', 'Blog')
@section('heading', 'Articles du blog')

@section('content')

    <div class="flex flex-wrap items-center justify-between gap-3">
        <p class="max-w-xl text-sm text-lagoon-800/60">Rédigez et publiez les articles. Un seul article peut être « à la une » (mis en avant en haut du blog).</p>
        <a href="{{ route('admin.articles.create') }}" class="gradient-sunset shrink-0 rounded-full px-5 py-2.5 text-sm font-medium text-lagoon-950">+ Nouvel article</a>
    </div>

    @if ($articles->isEmpty())
        <p class="mt-10 text-center text-sm text-lagoon-800/50">Aucun article. Rédigez le premier.</p>
    @else
        <div class="mt-6 space-y-3">
            @foreach ($articles as $article)
                <div class="flex items-center gap-4 rounded-2xl bg-white p-3 shadow-sm ring-1 ring-lagoon-900/5">
                    <div class="h-16 w-24 shrink-0 overflow-hidden rounded-lg bg-lagoon-900/5">
                        @if ($article->image)
                            <img src="{{ asset('media/images/'.$article->image) }}" alt="" class="h-full w-full object-cover">
                        @endif
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-1.5">
                            @if ($article->categorie)
                                <span class="rounded-full px-2 py-0.5 text-[10px] font-semibold text-white" style="background-color: {{ $article->categorie->couleur }}">{{ $article->categorie->nom }}</span>
                            @endif
                            @if ($article->a_la_une)
                                <span class="rounded-full bg-sunset-amber/20 px-2 py-0.5 text-[10px] font-semibold text-sunset-coral">À la une</span>
                            @endif
                            <span class="rounded-full px-2 py-0.5 text-[10px] font-medium {{ $article->publie ? 'bg-lagoongreen-600/15 text-lagoongreen-700' : 'bg-lagoon-900/10 text-lagoon-800/60' }}">{{ $article->publie ? 'Publié' : 'Brouillon' }}</span>
                        </div>
                        <p class="mt-1 truncate font-medium text-lagoon-900">{{ $article->titre }}</p>
                        <p class="text-xs text-lagoon-800/50">{{ $article->date_publication?->translatedFormat('d F Y') ?? 'Sans date' }} · {{ $article->temps_lecture }} min de lecture</p>
                    </div>
                    <div class="flex shrink-0 items-center gap-3 text-xs">
                        <a href="{{ route('admin.articles.edit', $article) }}" class="text-sunset-coral hover:underline">Éditer</a>
                        <form method="POST" action="{{ route('admin.articles.destroy', $article) }}" onsubmit="return confirm('Supprimer cet article ?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:underline">Suppr.</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $articles->links() }}
        </div>
    @endif

@endsection
