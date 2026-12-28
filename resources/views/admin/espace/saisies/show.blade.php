@extends('layouts.admin')

@section('title', $saisie->formulaire->titre)
@section('heading', $saisie->formulaire->titre)

@section('content')

    @include('admin.espace._onglets')

    <p class="mt-6 text-sm text-lagoon-800/70">
        Par <strong class="text-lagoon-900">{{ $saisie->commercial?->nom }}</strong>
        · créée le {{ $saisie->created_at->format('d/m/Y à H:i') }}
        · {{ $saisie->estBrouillon() ? 'brouillon' : 'envoyée le '.$saisie->envoyee_le?->format('d/m/Y à H:i') }}
        @if ($saisie->updated_at->ne($saisie->created_at)) · modifiée le {{ $saisie->updated_at->format('d/m/Y à H:i') }} @endif
    </p>

    <dl class="mt-6 max-w-3xl divide-y divide-sand-100 rounded-xl border border-sand-100 bg-white px-6 shadow-card">
        @foreach ($champs as $c)
            @if ($c->estSection())
                <dt class="pb-2 pt-5 font-serif text-lg text-lagoon-950">{{ $c->libelle }}</dt>
            @else
                <div class="grid gap-1 py-3 sm:grid-cols-[14rem_1fr]">
                    <dt class="text-sm text-lagoon-800/55">{{ $c->libelle }}@unless ($c->actif) <span class="text-xs">(désactivé)</span>@endunless</dt>
                    <dd class="whitespace-pre-line text-sm text-lagoon-900">{{ $c->lisible($saisie->valeur($c->cle)) ?: '·' }}</dd>
                </div>
            @endif
        @endforeach
        @foreach ($orphelines as $cle => $v)
            <div class="grid gap-1 py-3 sm:grid-cols-[14rem_1fr]">
                <dt class="text-sm text-lagoon-800/55">{{ $cle }} <span class="text-xs">(champ supprimé)</span></dt>
                <dd class="whitespace-pre-line text-sm text-lagoon-900">{{ is_array($v) ? implode(', ', $v) : $v }}</dd>
            </div>
        @endforeach
    </dl>

    <a href="{{ url()->previous() }}" class="mt-6 inline-block text-sm font-medium text-lagoon-800 hover:underline">← Retour</a>

@endsection
