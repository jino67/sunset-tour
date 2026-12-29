@extends('layouts.admin')

@section('title', 'Nouveau bloc')
@section('heading', 'Nouveau bloc de contenu')

@section('content')
    <form method="POST" action="{{ route('admin.contenus.store') }}" enctype="multipart/form-data" class="rounded-xl bg-white p-8 shadow-sm ring-1 ring-lagoon-900/5">
        @csrf
        @include('admin.contenus._form')
    </form>
@endsection
