@extends('layouts.admin')

@section('title', 'Éditer l\'article')
@section('heading', 'Article · '.$article->titre)

@section('content')
    <form method="POST" action="{{ route('admin.articles.update', $article) }}" enctype="multipart/form-data" class="rounded-2xl bg-white p-8 shadow-sm ring-1 ring-lagoon-900/5">
        @csrf
        @method('PUT')
        @include('admin.articles._form')
        <div class="mt-8 flex flex-wrap items-center gap-3">
            <button type="submit" class="gradient-sunset rounded-full px-6 py-2.5 text-sm font-medium text-lagoon-950">Enregistrer</button>
            <a href="{{ route('admin.articles.index') }}" class="rounded-full px-6 py-2.5 text-sm font-medium text-lagoon-800/70 hover:bg-lagoon-900/5">Retour</a>
            @if ($article->publie)
                <a href="{{ route('blog.article', $article) }}" target="_blank" class="ml-auto text-sm font-medium text-sunset-coral hover:underline">Voir sur le site ↗</a>
            @endif
        </div>
    </form>
@endsection
