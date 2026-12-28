@extends('layouts.admin')

@php $edition = $commercial->exists; @endphp

@section('title', $edition ? $commercial->nom : 'Nouveau commercial')
@section('heading', $edition ? $commercial->nom : 'Nouveau commercial')

@section('content')

    @include('admin.espace._onglets')

    @if (session('code_affiche'))
        {{-- Le code n'est montré qu'ici, une fois : il est haché en base. --}}
        <div class="mt-6 max-w-3xl rounded-xl border-2 border-sunset-amber bg-sunset-amber/10 p-5">
            <p class="text-sm font-semibold text-lagoon-950">Code d'accès à transmettre à {{ $commercial->nom }}</p>
            <p class="mt-2 font-mono text-3xl font-bold tracking-[0.25em] text-lagoon-950">{{ session('code_affiche') }}</p>
            <p class="mt-2 text-sm text-lagoon-800/80">
                Identifiant : <strong class="font-mono">{{ $commercial->identifiant }}</strong> · adresse : {{ route('espace.connexion') }}<br>
                Notez-le maintenant : il n'est plus affiché ensuite. En cas d'oubli, réinitialisez-le.
            </p>
        </div>
    @endif

    <form method="POST" action="{{ $edition ? route('admin.espace.commerciaux.update', $commercial) : route('admin.espace.commerciaux.store') }}" class="mt-8 grid max-w-3xl gap-6 sm:grid-cols-2">
        @csrf
        @if ($edition) @method('PUT') @endif

        <div>
            <label for="nom" class="text-sm font-medium text-lagoon-900">Nom</label>
            <input type="text" id="nom" name="nom" required maxlength="120" value="{{ old('nom', $commercial->nom) }}" class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">
        </div>
        <div>
            <label for="identifiant" class="text-sm font-medium text-lagoon-900">Identifiant de connexion</label>
            <input type="text" id="identifiant" name="identifiant" maxlength="60" value="{{ old('identifiant', $commercial->identifiant) }}" placeholder="{{ $edition ? '' : 'Vide = tiré du nom (ex. fati.kone)' }}"
                class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 font-mono text-sm lowercase">
        </div>
        <div>
            <label for="telephone" class="text-sm font-medium text-lagoon-900">Téléphone</label>
            <input type="text" id="telephone" name="telephone" maxlength="40" value="{{ old('telephone', $commercial->telephone) }}" class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">
        </div>
        <div>
            <label for="email" class="text-sm font-medium text-lagoon-900">E-mail</label>
            <input type="email" id="email" name="email" maxlength="150" value="{{ old('email', $commercial->email) }}" class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">
        </div>
        <div>
            <label for="code_promo_id" class="text-sm font-medium text-lagoon-900">Son code promo</label>
            <select id="code_promo_id" name="code_promo_id" class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">
                <option value="">Aucun</option>
                @foreach ($codes as $code)
                    <option value="{{ $code->id }}" @selected((int) old('code_promo_id', $commercial->code_promo_id) === $code->id)>{{ $code->code }} · {{ $code->beneficiaire }}</option>
                @endforeach
            </select>
            <p class="mt-1.5 text-xs text-lagoon-800/55">Le commercial en voit les résultats (réservations, places vendues) dans son espace.</p>
        </div>
        @unless ($edition)
            <div>
                <label for="code_acces" class="text-sm font-medium text-lagoon-900">Code d'accès</label>
                <input type="text" id="code_acces" name="code_acces" maxlength="40" value="" placeholder="Vide = généré (recommandé)" autocomplete="off"
                    class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 font-mono text-sm uppercase">
            </div>
        @endunless

        <div class="flex flex-wrap gap-3 sm:col-span-2">
            <button type="submit" class="gradient-sunset rounded-lg px-6 py-2.5 text-sm font-semibold text-lagoon-950">{{ $edition ? 'Enregistrer' : 'Créer le compte' }}</button>
            <a href="{{ route('admin.espace.commerciaux.index') }}" class="rounded-lg border border-lagoon-900/15 px-6 py-2.5 text-sm font-medium text-lagoon-900">Retour</a>
        </div>
    </form>

    @if ($edition)
        <div class="mt-10 grid max-w-3xl gap-4 sm:grid-cols-2">
            <form method="POST" action="{{ route('admin.espace.commerciaux.code', $commercial) }}" class="rounded-xl border border-sand-100 bg-sand-50 p-5"
                onsubmit="return confirm('Remplacer le code d\'accès de {{ addslashes($commercial->nom) }} ? L\'ancien ne fonctionnera plus.');">
                @csrf
                <p class="text-sm font-medium text-lagoon-900">Réinitialiser le code d'accès</p>
                <p class="mt-1 text-xs text-lagoon-800/60">Le nouveau code s'affiche une fois. Les sessions ouvertes avec l'ancien se ferment.</p>
                <input type="text" name="code_acces" maxlength="40" placeholder="Vide = généré" autocomplete="off" class="mt-3 w-full rounded-lg border border-lagoon-900/10 bg-white px-4 py-2 font-mono text-sm uppercase">
                <button type="submit" class="mt-3 rounded-lg bg-lagoon-950 px-4 py-2 text-sm font-medium text-sand-50">Nouveau code</button>
            </form>
            <form method="POST" action="{{ route('admin.espace.commerciaux.basculer', $commercial) }}" class="rounded-xl border border-sand-100 bg-sand-50 p-5">
                @csrf @method('PATCH')
                <p class="text-sm font-medium text-lagoon-900">{{ $commercial->actif ? 'Désactiver le compte' : 'Réactiver le compte' }}</p>
                <p class="mt-1 text-xs text-lagoon-800/60">{{ $commercial->actif ? 'Par exemple au départ du commercial : la connexion est coupée, les saisies sont conservées.' : 'Le commercial pourra de nouveau se connecter avec son code.' }}</p>
                <button type="submit" class="mt-3 rounded-lg border border-lagoon-900/15 bg-white px-4 py-2 text-sm font-medium text-lagoon-900">{{ $commercial->actif ? 'Désactiver' : 'Réactiver' }}</button>
            </form>
        </div>
    @endif

@endsection
