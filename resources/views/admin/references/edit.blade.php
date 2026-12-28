@extends('layouts.admin')

@section('title', 'Modifier '.$reference->nom)
@section('heading', 'Modifier '.$reference->nom)

@section('content')
    <form method="POST" action="{{ route('admin.references.update', $reference) }}" enctype="multipart/form-data" class="max-w-3xl">
        @include('admin.references._form')
    </form>
@endsection
