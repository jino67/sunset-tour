@extends('layouts.admin')

@section('title', 'Mon compte')
@section('heading', 'Mon compte')

@section('content')

    @if (session('success'))
        <div class="mb-8 rounded-xl border border-lagoongreen-600/20 bg-lagoongreen-600/5 px-4 py-3 text-sm text-lagoongreen-700">{{ session('success') }}</div>
    @endif

    <div class="grid gap-10 lg:grid-cols-2">

        <section>
            <h2 class="font-serif text-xl text-lagoon-950">Vos informations</h2>
            <p class="mt-2 text-sm text-lagoon-800/60">Le nom apparaît en haut du back-office. L'adresse email sert à vous connecter.</p>

            <form method="POST" action="{{ route('admin.compte.update') }}" class="mt-6 space-y-5">
                @csrf
                @method('PATCH')

                <div>
                    <label for="name" class="text-sm font-medium text-lagoon-900">Nom</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $utilisateur->name) }}" required
                        class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">
                </div>

                <div>
                    <label for="email" class="text-sm font-medium text-lagoon-900">Adresse de connexion</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $utilisateur->email) }}" required autocomplete="username"
                        class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">
                </div>

                <button type="submit" class="gradient-sunset rounded-lg px-6 py-2.5 text-sm font-medium text-lagoon-950">Enregistrer</button>
            </form>
        </section>

        <section>
            <h2 class="font-serif text-xl text-lagoon-950">Changer de mot de passe</h2>
            <p class="mt-2 text-sm text-lagoon-800/60">
                Au moins 10 caractères, avec des lettres et des chiffres.
                Les autres appareils connectés à ce compte seront déconnectés.
            </p>

            <form method="POST" action="{{ route('admin.compte.mot-de-passe') }}" class="mt-6 space-y-5">
                @csrf
                @method('PATCH')

                <div>
                    <label for="mot_de_passe_actuel" class="text-sm font-medium text-lagoon-900">Mot de passe actuel</label>
                    <input type="password" id="mot_de_passe_actuel" name="mot_de_passe_actuel" required autocomplete="current-password"
                        class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">
                </div>

                <div>
                    <label for="password" class="text-sm font-medium text-lagoon-900">Nouveau mot de passe</label>
                    <input type="password" id="password" name="password" required autocomplete="new-password"
                        class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">
                </div>

                <div>
                    <label for="password_confirmation" class="text-sm font-medium text-lagoon-900">Répétez le nouveau mot de passe</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password"
                        class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">
                </div>

                <button type="submit" class="rounded-lg bg-lagoon-950 px-6 py-2.5 text-sm font-medium text-sand-50">Changer le mot de passe</button>
            </form>
        </section>
    </div>

    <section class="mt-14 border-t border-sand-200 pt-10">
        <h2 class="font-serif text-xl text-lagoon-950">Accès au back-office</h2>
        <p class="mt-2 text-sm text-lagoon-800/60">
            Une personne, un accès. Chacun garde son mot de passe, et retirer quelqu'un de l'équipe
            se fait en une ligne plutôt qu'en changeant le mot de passe de tout le monde.
        </p>

        <div class="mt-6 overflow-hidden rounded-xl ring-1 ring-lagoon-900/5">
            <table class="w-full border-collapse bg-white text-sm">
                <tbody>
                    @foreach ($equipe as $membre)
                        <tr class="border-b border-sand-200 last:border-b-0">
                            <td class="px-5 py-3.5">
                                <span class="font-medium text-lagoon-900">{{ $membre->name }}</span>
                                @if ($membre->is(auth()->user()))
                                    <span class="ml-2 rounded-lg bg-sunset-amber px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-lagoon-950">Vous</span>
                                @endif
                                <span class="mt-0.5 block text-xs text-lagoon-800/50">{{ $membre->email }}</span>
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                @unless ($membre->is(auth()->user()))
                                    <form method="POST" action="{{ route('admin.compte.utilisateurs.destroy', $membre) }}"
                                        onsubmit="return confirm('Retirer l\'accès de {{ $membre->name }} ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-sm font-medium text-red-600 hover:underline">Retirer</button>
                                    </form>
                                @endunless
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <form method="POST" action="{{ route('admin.compte.utilisateurs.store') }}" class="mt-8 max-w-2xl space-y-5">
            @csrf

            <p class="text-sm font-semibold text-lagoon-900">Ajouter un accès</p>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="nouveau_nom" class="text-sm font-medium text-lagoon-900">Nom</label>
                    <input type="text" id="nouveau_nom" name="name" value="{{ old('name') }}"
                        class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">
                </div>
                <div>
                    <label for="nouveau_email" class="text-sm font-medium text-lagoon-900">Adresse email</label>
                    <input type="email" id="nouveau_email" name="email" value="{{ old('email') }}"
                        class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">
                </div>
                <div>
                    <label for="nouveau_password" class="text-sm font-medium text-lagoon-900">Mot de passe</label>
                    <input type="password" id="nouveau_password" name="password" autocomplete="new-password"
                        class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">
                </div>
                <div>
                    <label for="nouveau_password_confirmation" class="text-sm font-medium text-lagoon-900">Répétez le mot de passe</label>
                    <input type="password" id="nouveau_password_confirmation" name="password_confirmation" autocomplete="new-password"
                        class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">
                </div>
            </div>

            <p class="text-xs text-lagoon-800/50">
                Communiquez ce mot de passe de vive voix, et demandez à la personne de le changer
                dès sa première connexion depuis cet écran.
            </p>

            <button type="submit" class="rounded-lg border border-lagoon-900/15 px-6 py-2.5 text-sm font-medium text-lagoon-900 transition-colors hover:bg-lagoon-900/5">
                Créer l'accès
            </button>
        </form>
    </section>

@endsection
