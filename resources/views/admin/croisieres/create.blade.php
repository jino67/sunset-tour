@extends('layouts.admin')

@section('title', 'Nouvelle croisière')
@section('heading', 'Nouvelle croisière')

@section('content')
    <form method="POST" action="{{ route('admin.croisieres.store') }}" enctype="multipart/form-data"
        class="rounded-2xl bg-white p-8 shadow-sm ring-1 ring-lagoon-900/5">
        @csrf
        @include('admin.croisieres._form')
    </form>
@endsection
