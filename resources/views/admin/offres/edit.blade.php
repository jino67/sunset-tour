@extends('layouts.admin')

@section('title', 'Modifier l\'offre')
@section('heading', 'Modifier « '.$offre->titre.' »')

@section('content')
    <form method="POST" action="{{ route('admin.offres.update', $offre) }}" enctype="multipart/form-data"
        class="rounded-2xl bg-white p-8 shadow-sm ring-1 ring-lagoon-900/5">
        @csrf
        @method('PUT')
        @include('admin.offres._form')
    </form>
@endsection
