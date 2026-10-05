@extends('layouts.admin')

@section('title', 'Éditer la catégorie')
@section('heading', 'Catégorie · '.$categorie->nom)

@section('content')
    <form method="POST" action="{{ route('admin.categories.update', $categorie) }}" class="rounded-2xl bg-white p-8 shadow-sm ring-1 ring-lagoon-900/5">
        @csrf
        @method('PUT')
        @include('admin.categories._form')
        <div class="mt-8 flex gap-3">
            <button type="submit" class="gradient-sunset rounded-full px-6 py-2.5 text-sm font-medium text-lagoon-950">Enregistrer</button>
            <a href="{{ route('admin.categories.index') }}" class="rounded-full px-6 py-2.5 text-sm font-medium text-lagoon-800/70 hover:bg-lagoon-900/5">Annuler</a>
        </div>
    </form>
@endsection
