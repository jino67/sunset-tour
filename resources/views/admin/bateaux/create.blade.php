@extends('layouts.admin')

@section('title', 'Nouvelle embarcation')
@section('heading', 'Nouvelle embarcation')

@section('content')
    <form method="POST" action="{{ route('admin.bateaux.store') }}" enctype="multipart/form-data"
        class="rounded-2xl bg-white p-8 shadow-sm ring-1 ring-lagoon-900/5">
        @csrf
        @include('admin.bateaux._form')
    </form>
@endsection
