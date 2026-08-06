<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', 'Back-office') | Sunset Tour</title>
        <meta name="robots" content="noindex, nofollow">

        <link rel="icon" type="image/png" href="{{ asset('media/images/favicon.png') }}">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=fraunces:600,700|instrument-sans:400,500,600" rel="stylesheet" />

        @vite(['resources/css/app.css'])
    </head>
    <body class="min-h-screen bg-sand-100 text-lagoon-900 font-sans antialiased lg:flex">
        <aside class="flex items-center justify-between bg-lagoon-950 px-6 py-4 text-sand-50 lg:w-64 lg:flex-col lg:items-stretch lg:justify-start lg:py-8">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                <img src="{{ asset('media/images/logo.png') }}" alt="Sunset Tour" class="h-10 w-auto">
                <span class="text-xs font-sans font-normal uppercase tracking-[0.2em] text-sand-50/50">Back-office</span>
            </a>

            <nav class="hidden gap-1 text-sm lg:mt-10 lg:flex lg:flex-col">
                @php
                    $adminLinks = [
                        'admin.dashboard' => 'Tableau de bord',
                        'admin.croisieres.index' => 'Croisières',
                        'admin.offres.index' => 'Offres',
                    ];
                @endphp
                @foreach ($adminLinks as $routeName => $label)
                    <a
                        href="{{ route($routeName) }}"
                        class="rounded-lg px-3 py-2 transition hover:bg-sand-50/10 {{ request()->routeIs($routeName.'*') ? 'bg-sand-50/10 text-sunset-amber' : '' }}"
                    >
                        {{ $label }}
                    </a>
                @endforeach

                <a href="{{ route('accueil') }}" target="_blank" class="mt-6 rounded-lg px-3 py-2 text-sand-50/60 transition hover:bg-sand-50/10 hover:text-sand-50">
                    Voir le site ↗
                </a>

                <form method="POST" action="{{ route('admin.logout') }}" class="mt-2">
                    @csrf
                    <button type="submit" class="w-full rounded-lg px-3 py-2 text-left text-sand-50/60 transition hover:bg-sand-50/10 hover:text-sand-50">
                        Déconnexion
                    </button>
                </form>
            </nav>
        </aside>

        <div class="flex-1">
            <main class="mx-auto max-w-5xl px-6 py-10 lg:px-10">
                @if (session('status'))
                    <div class="mb-6 rounded-xl bg-lagoongreen-600/10 px-4 py-3 text-sm text-lagoongreen-700">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 rounded-xl bg-red-50 px-4 py-3 text-sm text-red-700">
                        <ul class="list-inside list-disc space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <h1 class="font-serif text-2xl text-lagoon-950">@yield('heading')</h1>

                <div class="mt-8">
                    @yield('content')
                </div>
            </main>
        </div>
    </body>
</html>
