@extends('layouts.app')

@section('title', 'Session expirée | Sunset Tour')

@section('robots')
    <meta name="robots" content="noindex, nofollow">
@endsection

@section('content')
    {{-- 419 = jeton de formulaire périmé, typiquement un onglet laissé ouvert
         trop longtemps. Le message doit dire quoi faire, pas nommer l'erreur. --}}
    <x-page-erreur
        code="419"
        titre="Votre page avait expiré"
        message="Par sécurité, les formulaires expirent après un long moment d'inactivité. Revenez en arrière et renvoyez votre demande, elle n'a pas été perdue."
    />
@endsection
