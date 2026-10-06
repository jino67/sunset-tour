@extends('layouts.app')

@section('title', 'Accès refusé | Sunset Tour')

@section('robots')
    <meta name="robots" content="noindex, nofollow">
@endsection

@section('content')
    <x-page-erreur
        code="403"
        titre="Accès réservé"
        message="Cette page n'est pas accessible publiquement. Si vous pensez qu'il s'agit d'une erreur, écrivez-nous."
    />
@endsection
