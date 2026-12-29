@extends('layouts.admin')

@section('title', 'Modifier le bloc')
@section('heading', 'Modifier le bloc')

@section('content')
    <form method="POST" action="{{ route('admin.contenus.update', $contenu) }}" enctype="multipart/form-data" class="rounded-xl bg-white p-8 shadow-sm ring-1 ring-lagoon-900/5">
        @csrf
        @method('PUT')
        @include('admin.contenus._form')
    </form>
@endsection
