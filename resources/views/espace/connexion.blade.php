@extends('layouts.espace')

@section('title', 'Connexion')

@section('content')
    <div class="mx-auto max-w-md">
        <h1 class="font-serif text-3xl text-lagoon-950">Espace commercial</h1>
        <p class="mt-2 text-sm text-lagoon-800/70">Connectez-vous avec l'identifiant et le code d'accès remis par la direction.</p>

        <form method="POST" action="{{ route('espace.se-connecter') }}" class="mt-8 space-y-5 rounded-xl bg-white p-6 shadow-sm ring-1 ring-lagoon-900/5">
            @csrf
            <div>
                <label for="identifiant" class="text-sm font-medium text-lagoon-900">Identifiant</label>
                <input type="text" id="identifiant" name="identifiant" value="{{ old('identifiant') }}" required autocomplete="username" autocapitalize="none"
                    class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-3 text-base">
            </div>
            <div>
                <label for="code" class="text-sm font-medium text-lagoon-900">Code d'accès</label>
                <input type="password" id="code" name="code" required autocomplete="current-password"
                    class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-3 text-base tracking-widest">
            </div>
            @error('code')<p class="rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700">{{ $message }}</p>@enderror
            @error('identifiant')<p class="rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700">{{ $message }}</p>@enderror
            <button type="submit" class="gradient-sunset w-full rounded-lg px-5 py-3 text-sm font-semibold text-lagoon-950">Se connecter</button>
        </form>
        <p class="mt-4 text-xs text-lagoon-800/50">Code oublié ? La direction peut le réinitialiser depuis le back-office.</p>
    </div>
@endsection
