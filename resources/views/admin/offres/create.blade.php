@extends('layouts.admin')

@section('title', 'Nouvelle offre')
@section('heading', 'Nouvelle offre')

@section('content')
    <form method="POST" action="{{ route('admin.offres.store') }}" enctype="multipart/form-data"
        class="rounded-2xl bg-white p-8 shadow-sm ring-1 ring-lagoon-900/5">
        @csrf
        @include('admin.offres._form')
    </form>
@endsection
