@extends('layouts.espace')

@section('title', $formulaire->titre)

@section('content')
    <a href="{{ route('espace.saisies', ['formulaire' => $formulaire->cle]) }}" class="text-sm text-lagoon-800/70 hover:text-lagoon-900">← Mes saisies</a>
    <h1 class="mt-2 font-serif text-3xl text-lagoon-950">{{ $formulaire->titre }}</h1>
    @if ($saisie)
        <p class="mt-1 text-xs text-lagoon-800/60">
            {{ $saisie->estBrouillon() ? 'Brouillon' : 'Envoyée le '.$saisie->envoyee_le?->format('d/m/Y à H:i') }}
            · modifiée le {{ $saisie->updated_at->format('d/m/Y à H:i') }}
        </p>
    @elseif ($formulaire->description)
        <p class="mt-2 max-w-3xl text-sm text-lagoon-800/70">{{ $formulaire->description }}</p>
    @endif

    @if ($errors->any())
        <div class="mt-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <p class="font-medium">Il manque quelque chose :</p>
            <ul class="mt-1 list-inside list-disc">
                @foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ $saisie ? route('espace.mettre-a-jour', $saisie) : route('espace.enregistrer', $formulaire) }}" class="mt-6 space-y-5 rounded-xl bg-white p-5 shadow-sm ring-1 ring-lagoon-900/5 sm:p-7">
        @csrf
        @if ($saisie) @method('PUT') @endif

        <div class="grid gap-5 sm:grid-cols-2">
            @foreach ($champs as $champ)
                @include('espace._champ', ['champ' => $champ, 'valeur' => old('r.'.$champ->cle, $saisie ? $saisie->valeur($champ->cle) : ($prefill[$champ->cle] ?? ($champ->type === 'date' && $champ->obligatoire ? now()->toDateString() : null)))])
            @endforeach
        </div>

        <div class="flex flex-wrap gap-3 border-t border-sand-100 pt-5">
            <button type="submit" name="action" value="envoyer" class="gradient-sunset rounded-lg px-6 py-3 text-sm font-semibold text-lagoon-950">
                {{ $saisie && ! $saisie->estBrouillon() ? 'Enregistrer les modifications' : 'Enregistrer et envoyer' }}
            </button>
            @if (! $saisie || $saisie->estBrouillon())
                <button type="submit" name="action" value="brouillon" formnovalidate class="rounded-lg border border-lagoon-900/15 px-6 py-3 text-sm font-medium text-lagoon-900">Enregistrer en brouillon</button>
            @endif
        </div>
        <p class="text-xs text-lagoon-800/50">Le brouillon n'exige pas les champs obligatoires (*) : vous le compléterez plus tard.</p>
    </form>
@endsection
