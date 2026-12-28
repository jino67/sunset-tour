@extends('layouts.admin')

@section('title', 'Réglages')
@section('heading', 'Visibilité des pages')

@section('content')

    <h2 class="font-serif text-xl text-lagoon-950">Visibilité des pages</h2>
    <p class="mt-2 text-sm text-lagoon-800/60">Décochez une page pour la retirer du site public : elle disparaît du menu et son adresse renvoie une erreur 404. Le contenu reste intact en back-office et réapparaît dès que vous la recochez.</p>

    @if (session('success'))
        <div class="mt-5 rounded-xl bg-lagoongreen-600/10 px-4 py-3 text-sm text-lagoongreen-700 ring-1 ring-lagoongreen-600/15">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('admin.reglages.update') }}" class="mt-6">
        @csrf
        @method('PATCH')

        <div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-lagoon-900/5">
            @foreach ($pages as $route => $label)
                {{-- `group-has-checked:` et non `peer-checked:` : le curseur est imbriqué
                     dans la piste, et un peer ne s'applique qu'aux frères suivants. --}}
                <label class="group flex cursor-pointer items-center gap-4 border-b border-sand-100 px-5 py-4 transition last:border-b-0 hover:bg-sand-50">
                    <input
                        type="checkbox"
                        name="pages[{{ $route }}]"
                        value="1"
                        @checked($visibles[$route])
                        class="sr-only"
                    >

                    <span class="relative h-6 w-11 shrink-0 rounded-full bg-lagoon-900/20 transition-colors duration-300 group-has-checked:bg-lagoongreen-600">
                        <span class="absolute top-0.5 left-0.5 h-5 w-5 rounded-full bg-white shadow-sm transition-transform duration-300 group-has-checked:translate-x-5"></span>
                    </span>

                    <span class="flex-1">
                        <span class="block text-sm font-medium text-lagoon-900">{{ $label }}</span>
                        <span class="block text-xs text-lagoon-800/50">/{{ $route }}</span>
                    </span>

                    <span class="text-xs font-medium text-lagoon-800/40 group-has-checked:hidden">Masquée</span>
                    <span class="hidden text-xs font-medium text-lagoongreen-700 group-has-checked:inline">Visible</span>
                </label>
            @endforeach
        </div>

        <button type="submit" class="gradient-sunset mt-6 rounded-lg px-6 py-2.5 text-sm font-medium text-lagoon-950">Enregistrer</button>
    </form>

    <section class="mt-14 border-t border-sand-100 pt-10">
        <h2 class="font-serif text-xl text-lagoon-950">Acompte</h2>
        <p class="mt-2 max-w-2xl text-sm text-lagoon-800/60">
            Avec l'acompte, le client ne règle qu'une partie en ligne et solde le jour du départ.
            L'acompte réserve sa place immédiatement, et le reste à encaisser apparaît sur sa fiche
            comme à l'embarquement.
        </p>

        <form method="POST" action="{{ route('admin.reglages.acompte') }}" class="mt-6 max-w-2xl space-y-5">
            @csrf
            @method('PATCH')

            <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-sand-100 bg-white p-4">
                <input type="checkbox" name="actif" value="1" @checked(\App\Models\Reglage::acompteActif())
                    class="mt-0.5 h-4 w-4 shrink-0 rounded border-lagoon-900/25 text-sunset-coral focus:ring-sunset-amber">
                <span class="text-sm text-lagoon-800/80">
                    <span class="font-medium text-lagoon-900">Autoriser le paiement d'un acompte</span>
                    <span class="mt-0.5 block text-xs text-lagoon-800/55">Décoché, le client règle la totalité en ligne, comme aujourd'hui.</span>
                </span>
            </label>

            @php $modeAcompte = old('mode', \App\Models\Reglage::acompteMode()); @endphp
            <fieldset>
                <legend class="text-sm font-medium text-lagoon-900">Acompte minimum</legend>
                <div class="mt-3 space-y-3">
                    <label class="flex cursor-pointer flex-wrap items-center gap-3 rounded-xl border border-sand-100 bg-white p-4">
                        <input type="radio" name="mode" value="pourcentage" @checked($modeAcompte === 'pourcentage') class="h-4 w-4 accent-lagoon-900">
                        <span class="text-sm text-lagoon-900">Un pourcentage du total :</span>
                        <input type="number" name="pourcentage" min="5" max="100" step="5"
                            value="{{ old('pourcentage', \App\Models\Reglage::acomptePourcentage()) }}"
                            class="w-24 rounded-lg border border-lagoon-900/10 px-3 py-2 text-sm text-lagoon-900">
                        <span class="text-sm text-lagoon-800/60">%</span>
                    </label>
                    <label class="flex cursor-pointer flex-wrap items-center gap-3 rounded-xl border border-sand-100 bg-white p-4">
                        <input type="radio" name="mode" value="fixe" @checked($modeAcompte === 'fixe') class="h-4 w-4 accent-lagoon-900">
                        <span class="text-sm text-lagoon-900">Un montant fixe :</span>
                        <input type="number" name="fixe" min="500" step="500"
                            value="{{ old('fixe', \App\Models\Reglage::acompteFixeParPersonne()) }}"
                            class="w-32 rounded-lg border border-lagoon-900/10 px-3 py-2 text-sm text-lagoon-900">
                        <span class="text-sm text-lagoon-800/60">FCFA par personne</span>
                    </label>
                </div>
                @error('pourcentage')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
                @error('fixe')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
                {{--
                    Un plancher est indispensable : un acompte symbolique
                    bloquerait une place sans rien garantir.
                --}}
                <p class="mt-3 text-xs text-lagoon-800/55">
                    Réglage actuel : {{ \App\Models\Reglage::acompteDescription() }}. Pour 2 Standard et 3 enfants
                    (115 000 FCFA), le minimum est de
                    <span class="font-semibold text-lagoon-900">{{ number_format(\App\Models\Reglage::acompteMinimum(115000, 5), 0, ',', ' ') }} FCFA</span>.
                    Le client peut toujours verser plus.
                </p>
            </fieldset>

            <button type="submit" class="gradient-sunset rounded-lg px-6 py-2.5 text-sm font-medium text-lagoon-950">Enregistrer</button>
        </form>
    </section>

    <section class="mt-14 border-t border-sand-100 pt-10">
        <h2 class="font-serif text-xl text-lagoon-950">Récapitulatifs de réservation</h2>
        <p class="mt-2 text-sm text-lagoon-800/60">
            À chaque réservation, le client reçoit son récapitulatif avec son QR code d'embarquement.
            Les adresses ci-dessous reçoivent la copie interne, avec les coordonnées du client.
        </p>

        <form method="POST" action="{{ route('admin.reglages.emails') }}" class="mt-6 max-w-2xl space-y-6">
            @csrf
            @method('PATCH')

            <div>
                <label for="email_principal" class="text-sm font-medium text-lagoon-900">Adresse principale</label>
                <p class="mt-1 text-xs text-lagoon-800/50">L'adresse professionnelle de Sunset Tour. Laissez vide pour n'envoyer qu'aux copies.</p>
                <input
                    type="email"
                    id="email_principal"
                    name="email_principal"
                    value="{{ old('email_principal', $emailPrincipal) }}"
                    placeholder="{{ \App\Models\Reglage::EMAIL_PRINCIPAL_DEFAUT }}"
                    class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm"
                >
            </div>

            <div>
                <label for="email_copies" class="text-sm font-medium text-lagoon-900">Copies</label>
                <p class="mt-1 text-xs text-lagoon-800/50">Une adresse par ligne, ou séparées par des virgules. Les adresses mal formées sont ignorées.</p>
                <textarea
                    id="email_copies"
                    name="email_copies"
                    rows="4"
                    placeholder="compta@sunset-tour.com&#10;reservations@sunset-tour.com"
                    class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm"
                >{{ old('email_copies', $emailCopies) }}</textarea>
            </div>

            <div class="rounded-xl bg-sand-50 px-4 py-3 text-sm ring-1 ring-lagoon-900/5">
                <p class="text-xs font-semibold uppercase tracking-wider text-lagoon-800/45">Destinataires actuels</p>
                @if (count($destinataires) > 0)
                    <ul class="mt-2 space-y-1 text-lagoon-900">
                        @foreach ($destinataires as $destinataire)
                            <li class="flex items-center gap-2">
                                <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-lagoongreen-600"></span>
                                {{ $destinataire }}
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="mt-2 text-lagoon-800/60">Aucune : personne ne recevra la copie interne.</p>
                @endif
            </div>

            <button type="submit" class="gradient-sunset rounded-lg px-6 py-2.5 text-sm font-medium text-lagoon-950">Enregistrer les adresses</button>
        </form>
    </section>

    <section class="mt-14 border-t border-sand-200 pt-10">
        <h2 class="font-serif text-xl text-lagoon-950">Habillage du site</h2>
        <p class="mt-2 text-sm text-lagoon-800/60">
            Trois déclinaisons des mêmes couleurs de marque. Le choix s'applique
            immédiatement au site public et à ce back-office.
        </p>

        <form method="POST" action="{{ route('admin.reglages.theme') }}" class="mt-6">
            @csrf
            @method('PATCH')

            <div class="grid gap-4 sm:grid-cols-3">
                @foreach ($themes as $cle => $theme)
                    <label class="group relative flex cursor-pointer flex-col overflow-hidden rounded-xl border-2 transition {{ $themeActif === $cle ? 'border-sunset-coral' : 'border-lagoon-900/10 hover:border-lagoon-900/25' }}">
                        <input type="radio" name="theme" value="{{ $cle }}" @checked($themeActif === $cle) class="sr-only">

                        {{-- Aperçu : fond, les deux accents, puis le ton sombre. --}}
                        <span class="flex h-16" aria-hidden="true">
                            @foreach ($theme['apercu'] as $teinte)
                                <span class="flex-1" style="background-color: {{ $teinte }}"></span>
                            @endforeach
                        </span>

                        <span class="flex-1 bg-white px-4 py-3.5">
                            <span class="flex items-center justify-between gap-2">
                                <span class="text-sm font-semibold text-lagoon-950">{{ $theme['nom'] }}</span>
                                @if ($themeActif === $cle)
                                    <span class="rounded-lg bg-sunset-amber px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-lagoon-950">Actif</span>
                                @endif
                            </span>
                            <span class="mt-1.5 block text-xs leading-relaxed text-lagoon-800/55">{{ $theme['detail'] }}</span>
                        </span>
                    </label>
                @endforeach
            </div>

            <button type="submit" class="gradient-sunset mt-6 rounded-lg px-6 py-2.5 text-sm font-medium text-lagoon-950">Appliquer ce thème</button>
        </form>
    </section>

    <section class="mt-14 border-t border-sand-200 pt-10">
        <h2 class="font-serif text-xl text-lagoon-950">Bulle de chat</h2>
        <p class="mt-2 max-w-2xl text-sm text-lagoon-800/60">
            Une étiquette apparaît à côté de la bulle 3 secondes après l'arrivée du visiteur.
            Elle disparaît pour toute sa visite dès qu'il la ferme ou ouvre le chat, et se replie
            d'elle-même après 5 secondes sur téléphone.
        </p>

        @php $choixEtiquette = \App\Models\Reglage::choixEtiquetteWebchat(); @endphp
        <form method="POST" action="{{ route('admin.reglages.webchat') }}" class="mt-6 max-w-2xl space-y-3">
            @csrf
            @method('PATCH')

            @foreach (\App\Models\Reglage::WEBCHAT_ETIQUETTES as $cle => $texte)
                <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-lagoon-900/10 bg-white px-4 py-3 text-sm transition hover:border-lagoon-900/25">
                    <input type="radio" name="etiquette" value="{{ $cle }}" @checked($choixEtiquette === $cle) class="h-4 w-4 accent-lagoon-900">
                    @if ($texte)
                        <span class="rounded-lg bg-lagoon-950 px-3 py-1.5 font-semibold text-sand-50">{{ $texte }}</span>
                    @else
                        <span class="text-lagoon-800/70">Pas d'étiquette, la bulle seule</span>
                    @endif
                </label>
            @endforeach

            <button type="submit" class="gradient-sunset mt-3 rounded-lg px-6 py-2.5 text-sm font-medium text-lagoon-950">Enregistrer</button>
        </form>
    </section>

@endsection
