@extends('layouts.app')

@section('title', 'Page introuvable | Sunset Tour')

@section('robots')
    <meta name="robots" content="noindex, follow">
@endsection

@section('content')
    <x-page-erreur
        code="404"
        titre="Cette page a largué les amarres"
        message="L'adresse demandée n'existe pas, ou la page a été retirée du site. Rien de grave : voici par où repartir."
    />
@endsection
