@extends('layouts.admin')

@section('title', 'Nouvelle catégorie')
@section('heading', 'Nouvelle catégorie')

@section('content')
    <form method="POST" action="{{ route('admin.categories.store') }}" class="rounded-2xl bg-white p-8 shadow-sm ring-1 ring-lagoon-900/5">
        @csrf
        @include('admin.categories._form')
        <div class="mt-8 flex gap-3">
            <button type="submit" class="gradient-sunset rounded-full px-6 py-2.5 text-sm font-medium text-lagoon-950">Créer la catégorie</button>
            <a href="{{ route('admin.categories.index') }}" class="rounded-full px-6 py-2.5 text-sm font-medium text-lagoon-800/70 hover:bg-lagoon-900/5">Annuler</a>
        </div>
    </form>
@endsection
