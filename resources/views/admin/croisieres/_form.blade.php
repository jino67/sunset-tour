@php
    $croisiere ??= null;
@endphp

<div class="grid gap-6 sm:grid-cols-2">
    <div>
        <label for="titre" class="text-sm font-medium text-lagoon-900">Titre</label>
        <input type="text" id="titre" name="titre" value="{{ old('titre', $croisiere?->titre) }}" required
            class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">
    </div>

    <div>
        <label for="type" class="text-sm font-medium text-lagoon-900">Type d'événement</label>
        <select id="type" name="type" class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">
            @foreach (\App\Models\Croisiere::TYPES as $value => $label)
                <option value="{{ $value }}" @selected(old('type', $croisiere?->type ?? 'billetterie') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <p class="mt-1.5 text-xs text-lagoon-800/55">
            Seule la billetterie est vendue sur le site. Les autres types sont des sorties privées :
            elles n'apparaissent que sur la page Découvrir, où les invités s'enregistrent.
        </p>
    </div>

    <div>
        <label for="theme" class="text-sm font-medium text-lagoon-900">Thème</label>
        <input type="text" id="theme" name="theme" value="{{ old('theme', $croisiere?->theme) }}"
            class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">
    </div>

    <div>
        <label for="date_heure" class="text-sm font-medium text-lagoon-900">Date et heure</label>
        <input type="datetime-local" id="date_heure" name="date_heure"
            value="{{ old('date_heure', $croisiere?->date_heure?->format('Y-m-d\TH:i')) }}" required
            class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">
    </div>

    <div>
        <label for="lieu_depart" class="text-sm font-medium text-lagoon-900">Lieu d'embarquement</label>
        <input type="text" id="lieu_depart" name="lieu_depart" value="{{ old('lieu_depart', $croisiere?->lieu_depart) }}"
            class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">
    </div>

    <div>
        <label for="capacite_totale" class="text-sm font-medium text-lagoon-900">Capacité totale</label>
        <input type="number" id="capacite_totale" name="capacite_totale" min="1"
            value="{{ old('capacite_totale', $croisiere?->capacite_totale) }}" required
            class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">
    </div>

    <div>
        <label for="places_reservees" class="text-sm font-medium text-lagoon-900">Places déjà réservées</label>
        <input type="number" id="places_reservees" name="places_reservees" min="0"
            value="{{ old('places_reservees', $croisiere?->places_reservees ?? 0) }}" required
            class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">
    </div>

    <div>
        <label for="statut" class="text-sm font-medium text-lagoon-900">Statut</label>
        <select id="statut" name="statut" class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">
            @foreach (\App\Models\Croisiere::STATUTS as $value => $label)
                <option value="{{ $value }}" @selected(old('statut', $croisiere?->statut ?? 'ouverte') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="recurrence" class="text-sm font-medium text-lagoon-900">Récurrence</label>
        <select id="recurrence" name="recurrence" class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">
            @foreach (['ponctuelle' => 'Ponctuelle', 'dimanche_recurrente' => 'Dimanche récurrente'] as $value => $label)
                <option value="{{ $value }}" @selected(old('recurrence', $croisiere?->recurrence ?? 'ponctuelle') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
</div>

<label class="mt-6 flex items-center gap-2 text-sm text-lagoon-800/70">
    <input type="checkbox" name="affichage_places_restantes" value="1" class="rounded border-lagoon-900/20"
        @checked(old('affichage_places_restantes', $croisiere?->affichage_places_restantes ?? true))>
    Afficher le compteur de places restantes sur le site
</label>

<div class="mt-6">
    <label for="image" class="text-sm font-medium text-lagoon-900">Photo</label>
    @if ($croisiere?->image)
        <img src="{{ asset('media/images/'.$croisiere->image) }}" alt="" class="mt-2 h-24 w-24 rounded-lg object-cover">
    @endif
    <input type="file" id="image" name="image" accept="image/*"
        class="mt-2 block w-full text-sm text-lagoon-800/70 file:mr-4 file:rounded-lg file:border-0 file:bg-lagoon-900/5 file:px-4 file:py-2 file:text-sm">
</div>

<div class="mt-8 flex gap-3">
    <button type="submit" class="gradient-sunset rounded-lg px-6 py-2.5 text-sm font-medium text-lagoon-950">
        {{ $croisiere ? 'Enregistrer' : 'Créer la croisière' }}
    </button>
    <a href="{{ route('admin.croisieres.index') }}" class="rounded-lg px-6 py-2.5 text-sm font-medium text-lagoon-800/70 hover:bg-lagoon-900/5">
        Annuler
    </a>
</div>
