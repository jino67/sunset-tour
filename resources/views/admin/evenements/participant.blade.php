@extends('layouts.admin')

@section('title', $participant ? 'Modifier un participant' : 'Ajouter un participant')
@section('heading', $participant ? 'Modifier un participant' : 'Ajouter un participant')

@section('content')

    <a href="{{ route('admin.evenements.show', $evenement) }}" class="text-sm text-lagoon-800/50 transition hover:text-lagoon-900">&larr; {{ $evenement->titre }}</a>

    @if ($errors->any())
        <ul class="mt-4 list-inside list-disc rounded-xl border border-red-500/20 bg-red-500/5 px-5 py-4 text-sm text-red-600">
            @foreach ($errors->all() as $erreur)
                <li>{{ $erreur }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST"
        action="{{ $participant ? route('admin.evenements.participants.update', [$evenement, $participant]) : route('admin.evenements.participants.store', $evenement) }}"
        class="mt-6 max-w-3xl rounded-xl border border-sand-100 bg-white p-7 shadow-card">
        @csrf
        @if ($participant) @method('PUT') @endif

        @php $champ = 'mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm'; @endphp

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="prenom" class="text-sm font-medium text-lagoon-900">Prénom *</label>
                <input type="text" id="prenom" name="prenom" required value="{{ old('prenom', $participant?->prenom) }}" class="{{ $champ }}">
            </div>
            <div>
                <label for="nom" class="text-sm font-medium text-lagoon-900">Nom *</label>
                <input type="text" id="nom" name="nom" required value="{{ old('nom', $participant?->nom) }}" class="{{ $champ }}">
            </div>
            <div>
                <label for="telephone" class="text-sm font-medium text-lagoon-900">Téléphone</label>
                <x-champ-telephone nom="telephone" id="telephone" :valeur="old('telephone', $participant?->telephone)" classe="rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm" />
            </div>
            <div>
                <label for="email" class="text-sm font-medium text-lagoon-900">E-mail</label>
                <input type="email" id="email" name="email" value="{{ old('email', $participant?->email) }}" class="{{ $champ }}">
            </div>
            <div>
                <label for="organisation" class="text-sm font-medium text-lagoon-900">Organisation</label>
                <input type="text" id="organisation" name="organisation" value="{{ old('organisation', $participant?->organisation) }}" class="{{ $champ }}">
            </div>
            {{-- Un événement privé ne vend pas de pass : le champ n'a pas lieu d'être. --}}
            @if ($evenement->estEnBilletterie())
                <div>
                    <label for="pass" class="text-sm font-medium text-lagoon-900">Type de pass</label>
                    <select id="pass" name="pass" class="{{ $champ }}">
                        <option value="">Non précisé</option>
                        @foreach (\App\Models\Prospect::PASS as $cle => $libelle)
                            <option value="{{ $cle }}" @selected(old('pass', $participant?->pass) === $cle)>{{ $libelle }}</option>
                        @endforeach
                    </select>
                </div>
            @endif
            <div class="sm:col-span-2">
                <label for="enfants" class="text-sm font-medium text-lagoon-900">Enfants</label>
                <textarea id="enfants" name="enfants" rows="3" placeholder="Un nom et prénom par ligne"
                    class="{{ $champ }}">{{ old('enfants', implode("\n", $participant?->nomsEnfants() ?? [])) }}</textarea>
                <p class="mt-1.5 text-xs text-lagoon-800/50">Un enfant par ligne. Le nombre d'enfants se calcule tout seul.</p>
            </div>
            <div>
                <label for="paiement_statut" class="text-sm font-medium text-lagoon-900">Paiement</label>
                <select id="paiement_statut" name="paiement_statut" class="{{ $champ }}">
                    @foreach (\App\Models\Prospect::PAIEMENT_STATUTS as $cle => $libelle)
                        <option value="{{ $cle }}" @selected(old('paiement_statut', $participant?->paiement_statut ?? 'non_paye') === $cle)>{{ $libelle }}</option>
                    @endforeach
                </select>
                <p class="mt-1.5 text-xs text-lagoon-800/50">Si la personne a aussi réservé en ligne, c'est sa réservation qui fait foi.</p>
            </div>
            <div class="sm:col-span-2">
                <label for="message" class="text-sm font-medium text-lagoon-900">Note</label>
                <textarea id="message" name="message" rows="2" class="{{ $champ }}">{{ old('message', $participant?->message) }}</textarea>
            </div>
        </div>

        <div class="mt-7 flex gap-3">
            <button type="submit" class="gradient-sunset rounded-lg px-6 py-2.5 text-sm font-medium text-lagoon-950">{{ $participant ? 'Enregistrer' : 'Ajouter à la liste' }}</button>
            <a href="{{ route('admin.evenements.show', $evenement) }}" class="rounded-lg px-6 py-2.5 text-sm text-lagoon-800/70 hover:text-lagoon-900">Annuler</a>
        </div>
    </form>

@endsection
