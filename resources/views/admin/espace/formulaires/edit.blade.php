@extends('layouts.admin')

@section('title', $formulaire->titre)
@section('heading', $formulaire->titre)

@section('content')

    @include('admin.espace._onglets')

    <form method="POST" action="{{ route('admin.espace.formulaires.update', $formulaire) }}" class="mt-6 grid max-w-4xl gap-4 rounded-xl border border-sand-100 bg-sand-50 p-5 sm:grid-cols-[1fr_auto]">
        @csrf @method('PUT')
        <div class="space-y-3">
            <input type="text" name="titre" required maxlength="120" value="{{ old('titre', $formulaire->titre) }}" class="w-full rounded-lg border border-lagoon-900/10 bg-white px-4 py-2 text-sm font-medium">
            <textarea name="description" rows="2" maxlength="2000" placeholder="Consigne affichée en haut du formulaire" class="w-full rounded-lg border border-lagoon-900/10 bg-white px-4 py-2 text-sm">{{ old('description', $formulaire->description) }}</textarea>
        </div>
        <div class="flex flex-col justify-between gap-3">
            <label class="flex items-center gap-2 text-sm text-lagoon-900">
                <input type="hidden" name="actif" value="0">
                <input type="checkbox" name="actif" value="1" @checked($formulaire->actif)> Proposé aux commerciaux
            </label>
            <button type="submit" class="rounded-lg bg-lagoon-950 px-4 py-2 text-sm font-medium text-sand-50">Enregistrer</button>
        </div>
    </form>

    <h2 class="mt-10 font-serif text-xl text-lagoon-950">Champs</h2>
    <p class="mt-1 text-xs text-lagoon-800/55">Un champ qui a des réponses ne se supprime pas : désactivez-le, ses réponses restent dans les saisies et les exports.</p>

    <ul class="mt-4 max-w-4xl divide-y divide-sand-100 overflow-hidden rounded-xl border border-sand-100 bg-white shadow-card">
        @foreach ($champs as $c)
            <li class="flex flex-wrap items-center gap-3 px-4 py-3 text-sm {{ $c->actif ? '' : 'opacity-50' }} {{ $c->estSection() ? 'bg-sand-50' : '' }}">
                <span class="flex flex-col">
                    <form method="POST" action="{{ route('admin.espace.formulaires.champs.deplacer', [$formulaire, $c]) }}">
                        @csrf @method('PATCH')
                        <input type="hidden" name="sens" value="haut">
                        <button type="submit" class="px-1 text-xs text-lagoon-800/50 hover:text-lagoon-900" @disabled($loop->first) aria-label="Monter">▲</button>
                    </form>
                    <form method="POST" action="{{ route('admin.espace.formulaires.champs.deplacer', [$formulaire, $c]) }}">
                        @csrf @method('PATCH')
                        <input type="hidden" name="sens" value="bas">
                        <button type="submit" class="px-1 text-xs text-lagoon-800/50 hover:text-lagoon-900" @disabled($loop->last) aria-label="Descendre">▼</button>
                    </form>
                </span>
                <span class="min-w-0 flex-1">
                    <span class="{{ $c->estSection() ? 'font-serif text-base text-lagoon-950' : 'font-medium text-lagoon-900' }}">{{ $c->libelle }}</span>
                    @if ($c->obligatoire)<span class="text-red-600"> *</span>@endif
                    <span class="block text-xs text-lagoon-800/55">
                        {{ \App\Models\FormulaireChamp::TYPES[$c->type] ?? $c->type }}
                        @if ($c->type === 'liste') · {{ implode(', ', array_slice($c->options ?? [], 0, 5)) }}{{ count($c->options ?? []) > 5 ? '…' : '' }} @endif
                        @unless ($c->actif) · désactivé @endunless
                    </span>
                </span>
                <a href="{{ route('admin.espace.formulaires.edit', [$formulaire, 'champ' => $c->id]) }}#champ" class="text-xs font-medium text-lagoon-800 hover:underline">Modifier</a>
                <form method="POST" action="{{ route('admin.espace.formulaires.champs.destroy', [$formulaire, $c]) }}" onsubmit="return confirm('Supprimer ce champ ?');">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-xs font-medium text-red-600 hover:underline">Supprimer</button>
                </form>
            </li>
        @endforeach
    </ul>

    {{-- Ajout, ou modification du champ choisi. --}}
    @php $ch = $champEdite; @endphp
    <form id="champ" method="POST" action="{{ $ch ? route('admin.espace.formulaires.champs.update', [$formulaire, $ch]) : route('admin.espace.formulaires.champs.store', $formulaire) }}"
        class="mt-8 grid max-w-4xl gap-4 rounded-xl border border-sand-100 bg-white p-5 shadow-card sm:grid-cols-2">
        @csrf
        @if ($ch) @method('PUT') @endif
        <p class="font-serif text-lg text-lagoon-950 sm:col-span-2">{{ $ch ? 'Modifier « '.$ch->libelle.' »' : 'Ajouter un champ' }}</p>

        <div>
            <label for="libelle" class="text-sm font-medium text-lagoon-900">Libellé</label>
            <input type="text" id="libelle" name="libelle" required maxlength="150" value="{{ old('libelle', $ch?->libelle) }}" class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">
        </div>
        <div>
            <label for="type" class="text-sm font-medium text-lagoon-900">Type</label>
            <select id="type" name="type" data-type-champ class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">
                @foreach (\App\Models\FormulaireChamp::TYPES as $cle => $libelle)
                    <option value="{{ $cle }}" @selected(old('type', $ch?->type ?? 'texte') === $cle)>{{ $libelle }}</option>
                @endforeach
            </select>
        </div>
        <div class="sm:col-span-2" data-options-champ>
            <label for="options" class="text-sm font-medium text-lagoon-900">Choix de la liste, un par ligne</label>
            <textarea id="options" name="options" rows="5" class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">{{ old('options', implode("\n", $ch?->options ?? [])) }}</textarea>
        </div>
        <div class="sm:col-span-2">
            <label for="aide" class="text-sm font-medium text-lagoon-900">Aide sous le champ <span class="font-normal text-lagoon-800/50">(facultatif)</span></label>
            <input type="text" id="aide" name="aide" maxlength="255" value="{{ old('aide', $ch?->aide) }}" class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">
        </div>
        <div class="flex flex-wrap gap-6 sm:col-span-2">
            <label class="flex items-center gap-2 text-sm text-lagoon-900">
                <input type="hidden" name="obligatoire" value="0">
                <input type="checkbox" name="obligatoire" value="1" @checked(old('obligatoire', $ch?->obligatoire))> Obligatoire pour envoyer
            </label>
            @if ($ch)
                <label class="flex items-center gap-2 text-sm text-lagoon-900">
                    <input type="hidden" name="actif" value="0">
                    <input type="checkbox" name="actif" value="1" @checked(old('actif', $ch->actif))> Actif (proposé à la saisie)
                </label>
            @endif
        </div>
        <div class="flex gap-3 sm:col-span-2">
            <button type="submit" class="gradient-sunset rounded-lg px-6 py-2.5 text-sm font-semibold text-lagoon-950">{{ $ch ? 'Enregistrer le champ' : 'Ajouter le champ' }}</button>
            @if ($ch)<a href="{{ route('admin.espace.formulaires.edit', $formulaire) }}" class="rounded-lg border border-lagoon-900/15 px-6 py-2.5 text-sm font-medium text-lagoon-900">Annuler</a>@endif
        </div>
    </form>

    <script>
        (() => {
            const type = document.querySelector('[data-type-champ]');
            const bloc = document.querySelector('[data-options-champ]');
            const maj = () => bloc.classList.toggle('hidden', type.value !== 'liste');
            type.addEventListener('change', maj);
            maj();
        })();
    </script>

@endsection
