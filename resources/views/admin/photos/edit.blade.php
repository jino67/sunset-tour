@extends('layouts.admin')

@section('title', 'Modifier la photo')
@section('heading', 'Modifier la photo')

@section('content')
    <form method="POST" action="{{ route('admin.photos.update', $photo) }}" enctype="multipart/form-data"
        class="rounded-2xl bg-white p-8 shadow-sm ring-1 ring-lagoon-900/5">
        @csrf
        @method('PUT')
        @include('admin.photos._form')
    </form>
@endsection
