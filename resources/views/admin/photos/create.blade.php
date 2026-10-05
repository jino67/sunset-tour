@extends('layouts.admin')

@section('title', 'Ajouter une photo')
@section('heading', 'Ajouter une photo')

@section('content')
    <form method="POST" action="{{ route('admin.photos.store') }}" enctype="multipart/form-data"
        class="rounded-2xl bg-white p-8 shadow-sm ring-1 ring-lagoon-900/5">
        @csrf
        @include('admin.photos._form')
    </form>
@endsection
