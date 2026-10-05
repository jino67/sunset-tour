<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Connexion | Back-office Sunset Tour</title>
        <meta name="robots" content="noindex, nofollow">

        <link rel="icon" type="image/png" href="{{ asset('media/images/favicon.png') }}">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=ephesis:400|fraunces:600,700|instrument-sans:400,500,600" rel="stylesheet" />

        @vite(['resources/css/app.css'])
    </head>
    <body class="relative flex min-h-screen items-center justify-center overflow-hidden gradient-lagoon px-6 font-sans antialiased">
        <div class="pointer-events-none absolute -left-32 -top-32 h-96 w-96 rounded-full bg-sunset-amber/10 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-40 -right-24 h-96 w-96 rounded-full bg-sunset-coral/10 blur-3xl"></div>
        <div class="dot-grid pointer-events-none absolute inset-0 text-sand-50/[0.04]" aria-hidden="true"></div>

        <div class="relative w-full max-w-sm">
            <div class="text-center">
                <img src="{{ asset('media/images/logo.png') }}" alt="Sunset Tour" class="mx-auto h-20 w-auto drop-shadow-lg">
                <p class="mt-2 font-script text-3xl leading-none text-sunset-amber">Ravi de vous revoir</p>
                <p class="mt-1 text-xs uppercase tracking-[0.2em] text-sand-50/50">Back-office</p>
            </div>

            <form method="POST" action="{{ route('admin.login') }}" class="glass mt-8 space-y-5 rounded-[1.75rem] p-8">
                @csrf

                @if ($errors->any())
                    <div class="rounded-xl border border-red-400/30 bg-red-500/10 px-4 py-3 text-sm text-red-100">
                        {{ $errors->first() }}
                    </div>
                @endif

                <div>
                    <label for="email" class="text-xs font-semibold uppercase tracking-wide text-sand-50/70">Email</label>
                    <input
                        type="email" id="email" name="email" value="{{ old('email') }}" autofocus required
                        placeholder="admin@sunset-tour.com"
                        class="mt-2 w-full rounded-xl border border-sand-50/15 bg-sand-50/5 px-4 py-3 text-sm text-sand-50 placeholder-sand-50/30 outline-none transition focus:border-sunset-amber focus:bg-sand-50/10 focus:ring-2 focus:ring-sunset-amber/25"
                    >
                </div>

                <div>
                    <label for="password" class="text-xs font-semibold uppercase tracking-wide text-sand-50/70">Mot de passe</label>
                    <input
                        type="password" id="password" name="password" required
                        class="mt-2 w-full rounded-xl border border-sand-50/15 bg-sand-50/5 px-4 py-3 text-sm text-sand-50 outline-none transition focus:border-sunset-amber focus:bg-sand-50/10 focus:ring-2 focus:ring-sunset-amber/25"
                    >
                </div>

                <label class="flex items-center gap-2 text-sm text-sand-50/70">
                    <input type="checkbox" name="remember" class="rounded border-sand-50/30 bg-transparent text-sunset-amber focus:ring-sunset-amber/30">
                    Rester connecté
                </label>

                <button type="submit" class="gradient-sunset shadow-glow-amber flex w-full items-center justify-center gap-2 rounded-full px-6 py-3.5 text-sm font-semibold text-lagoon-950">
                    Se connecter <span aria-hidden="true">→</span>
                </button>
            </form>

            <p class="mt-6 text-center text-xs text-sand-50/40">
                <a href="{{ route('accueil') }}" class="transition hover:text-sand-50/70">← Retour au site</a>
            </p>
        </div>
    </body>
</html>
