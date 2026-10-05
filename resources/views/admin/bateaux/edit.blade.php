@extends('layouts.admin')

@section('title', 'Modifier l\'embarcation')
@section('heading', 'Modifier l\'embarcation')

@section('content')
    <form method="POST" action="{{ route('admin.bateaux.update', $bateau) }}" enctype="multipart/form-data"
        class="rounded-2xl bg-white p-8 shadow-sm ring-1 ring-lagoon-900/5">
        @csrf
        @method('PUT')
        @include('admin.bateaux._form')
    </form>
@endsection
