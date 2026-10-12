@extends('layouts.admin')

@section('title', 'Demande '.$demande->reference)
@section('heading', 'Demande '.$demande->reference)

@section('content')

    @if (session('status'))
        <div class="mb-6 rounded-xl border border-lagoongreen-600/20 bg-lagoongreen-600/5 px-4 py-3 text-sm text-lagoongreen-700">{{ session('status') }}</div>
    @endif

    <a href="{{ route('admin.privatisations.index') }}" class="text-sm text-lagoon-800/60 hover:underline">← Toutes les demandes</a>

    <div class="mt-6 grid gap-6 lg:grid-cols-[1.2fr_1fr]">

        <div class="rounded-xl border border-sand-100 bg-white p-6 shadow-card">
            <div class="flex items-center justify-between gap-4">
                <h2 class="font-serif text-lg text-lagoon-950">La demande</h2>
                <span class="rounded-lg px-3 py-1 text-xs font-medium {{ $demande->statutBadge() }}">{{ $demande->statutLibelle() }}</span>
            </div>

            <dl class="mt-5 space-y-3 text-sm">
                <div class="flex justify-between gap-4">
                    <dt class="text-lagoon-800/50">Demandeur</dt>
                    <dd class="text-right font-medium text-lagoon-900">
                        {{ $demande->nomComplet() }}
                        <span class="block text-xs font-normal text-lagoon-800/50">{{ $demande->statutDemandeurLibelle() }}</span>
                    </dd>
                </div>
                @if ($demande->organisation)
                    <div class="flex justify-between gap-4"><dt class="text-lagoon-800/50">Organisation</dt><dd class="text-lagoon-900">{{ $demande->organisation }}</dd></div>
                @endif
                <div class="flex justify-between gap-4">
                    <dt class="text-lagoon-800/50">Téléphone</dt>
                    <dd><a href="tel:{{ preg_replace('/[^0-9+]/', '', $demande->telephone) }}" class="font-medium text-lagoon-800">{{ $demande->telephone }}</a></dd>
                </div>
                @if ($demande->email)
                    <div class="flex justify-between gap-4">
                        <dt class="text-lagoon-800/50">E-mail</dt>
                        <dd><a href="mailto:{{ $demande->email }}" class="text-lagoon-900 hover:underline">{{ $demande->email }}</a></dd>
                    </div>
                @endif
                <div class="flex justify-between gap-4"><dt class="text-lagoon-800/50">Événement</dt><dd class="max-w-[16rem] text-right text-lagoon-900">{{ $demande->type_evenement }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-lagoon-800/50">Personnes</dt><dd class="text-lagoon-900">{{ $demande->nombre_personnes ?? 'à préciser' }}</dd></div>
                <div class="flex justify-between gap-4">
                    <dt class="text-lagoon-800/50">Date souhaitée</dt>
                    <dd class="text-lagoon-900">{{ $demande->date_souhaitee ? $demande->date_souhaitee->translatedFormat('l d F Y') : 'à préciser' }}</dd>
                </div>
                <div class="flex justify-between gap-4"><dt class="text-lagoon-800/50">Reçue le</dt><dd class="text-lagoon-900">{{ $demande->created_at->translatedFormat('d F Y à H\hi') }}</dd></div>
            </dl>

            @if ($demande->commentaire)
                <div class="mt-5 rounded-xl border border-sand-100 bg-sand-50 p-4">
                    <p class="text-xs font-semibold uppercase tracking-wider text-lagoon-800/45">Son projet, dans ses mots</p>
                    <p class="mt-2 whitespace-pre-line text-sm text-lagoon-800/80">{{ $demande->commentaire }}</p>
                </div>
            @endif

            <div class="mt-6 flex flex-wrap gap-3">
                <x-bouton-whatsapp :lien="$demande->lienWhatsApp()" libelle="WhatsApp le demandeur" />
                @if ($demande->email)
                    <a
                        href="mailto:{{ $demande->email }}?subject={{ rawurlencode('Votre demande de privatisation '.$demande->reference.' - Sunset Tour') }}"
                        class="inline-flex items-center gap-2 rounded-lg border border-lagoon-900/15 px-5 py-2.5 text-sm font-medium text-lagoon-900 transition hover:bg-sand-50"
                    >Répondre par email</a>
                @endif
            </div>
        </div>

        <div class="space-y-6">
            <div class="rounded-xl border border-sand-100 bg-white p-6 shadow-card">
                <h2 class="font-serif text-lg text-lagoon-950">Suivi</h2>
                <p class="mt-1.5 text-sm text-lagoon-800/55">Où en est cette demande, et ce que l'équipe doit savoir.</p>

                <form method="POST" action="{{ route('admin.privatisations.update', $demande) }}" class="mt-5 space-y-5">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label for="statut" class="text-sm font-medium text-lagoon-900">Statut</label>
                        <select id="statut" name="statut" class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">
                            @foreach (\App\Models\DemandePrivatisation::STATUTS as $cle => $libelle)
                                <option value="{{ $cle }}" @selected($demande->statut === $cle)>{{ $libelle }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="notes" class="text-sm font-medium text-lagoon-900">Notes internes</label>
                        <textarea id="notes" name="notes" rows="6" class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm" placeholder="Montant proposé, date confirmée, points à vérifier…">{{ old('notes', $demande->notes) }}</textarea>
                        <p class="mt-1.5 text-xs text-lagoon-800/50">Visible par l'équipe uniquement, jamais par le client.</p>
                    </div>

                    <button type="submit" class="gradient-sunset w-full rounded-lg px-6 py-2.5 text-sm font-medium text-lagoon-950">Enregistrer</button>
                </form>
            </div>

            <div class="rounded-xl border border-red-200 bg-white p-6">
                <p class="text-sm font-medium text-lagoon-900">Supprimer la demande</p>
                <p class="mt-1.5 text-xs text-lagoon-800/55">Définitif. Préférez le statut « Sans suite » pour garder la trace.</p>
                <form method="POST" action="{{ route('admin.privatisations.destroy', $demande) }}" class="mt-4"
                    onsubmit="return confirm('Supprimer définitivement la demande {{ $demande->reference }} ?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-sm font-medium text-red-600 hover:underline">Supprimer</button>
                </form>
            </div>
        </div>
    </div>

@endsection
