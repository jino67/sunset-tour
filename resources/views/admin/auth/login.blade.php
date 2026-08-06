<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Connexion | Back-office Sunset Tour</title>
        <meta name="robots" content="noindex, nofollow">

        <link rel="icon" type="image/png" href="{{ asset('media/images/favicon.png') }}">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=fraunces:600,700|instrument-sans:400,500,600" rel="stylesheet" />

        @vite(['resources/css/app.css'])
    </head>
    <body class="flex min-h-screen items-center justify-center bg-lagoon-950 px-6 font-sans antialiased">
        <div class="w-full max-w-sm">
            <img src="{{ asset('media/images/logo.png') }}" alt="Sunset Tour" class="mx-auto h-20 w-auto">
            <p class="mt-1 text-center text-xs uppercase tracking-[0.2em] text-sand-50/50">Back-office</p>

            <form method="POST" action="{{ route('admin.login') }}" class="mt-8 space-y-5 rounded-2xl bg-sand-50 p-8 shadow-lg">
                @csrf

                @if ($errors->any())
                    <div class="rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700">
                        {{ $errors->first() }}
                    </div>
                @endif

                <div>
                    <label for="email" class="text-sm font-medium text-lagoon-900">Email</label>
                    <input
                        type="email" id="email" name="email" value="{{ old('email') }}" autofocus required
                        class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm"
                    >
                </div>

                <div>
                    <label for="password" class="text-sm font-medium text-lagoon-900">Mot de passe</label>
                    <input
                        type="password" id="password" name="password" required
                        class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm"
                    >
                </div>

                <label class="flex items-center gap-2 text-sm text-lagoon-800/70">
                    <input type="checkbox" name="remember" class="rounded border-lagoon-900/20">
                    Rester connecté
                </label>

                <button type="submit" class="gradient-sunset w-full rounded-full px-6 py-3 text-sm font-medium text-lagoon-950">
                    Se connecter
                </button>
            </form>
        </div>
    </body>
</html>
