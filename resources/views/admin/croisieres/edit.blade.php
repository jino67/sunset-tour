@extends('layouts.admin')

@section('title', 'Modifier la croisière')
@section('heading', 'Modifier « '.$croisiere->titre.' »')

@section('content')
    <form method="POST" action="{{ route('admin.croisieres.update', $croisiere) }}" enctype="multipart/form-data"
        class="rounded-2xl bg-white p-8 shadow-sm ring-1 ring-lagoon-900/5">
        @csrf
        @method('PUT')
        @include('admin.croisieres._form')
    </form>
@endsection
