@extends('layouts.admin')

@section('title', 'Nouvelle référence')
@section('heading', 'Nouvelle référence')

@section('content')
    <form method="POST" action="{{ route('admin.references.store') }}" enctype="multipart/form-data" class="max-w-3xl">
        @include('admin.references._form')
    </form>
@endsection
