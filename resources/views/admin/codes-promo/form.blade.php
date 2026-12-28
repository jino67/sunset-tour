@extends('layouts.admin')

@php
    $edition = $code->exists;
    $titre = $edition ? 'Modifier le code '.$code->code : ($duplique ? 'Dupliquer le code '.$duplique->code : 'Nouveau code promo');
@endphp

@section('title', $titre)
@section('heading', $titre)

@section('content')

    @include('admin.codes-promo._onglets')

    <form method="POST" action="{{ $edition ? route('admin.codes-promo.update', $code) : route('admin.codes-promo.store') }}" class="mt-8 max-w-4xl space-y-10">
        @csrf
        @if ($edition) @method('PUT') @endif
        @if ($duplique) <input type="hidden" name="duplique_de" value="{{ $duplique->id }}"> @endif

        <section>
            <h2 class="font-serif text-lg text-lagoon-950">Le code et son bénéficiaire</h2>
            <div class="mt-5 grid gap-6 sm:grid-cols-2">
                <div>
                    <label for="code" class="text-sm font-medium text-lagoon-900">Code</label>
                    <input type="text" id="code" name="code" maxlength="40" value="{{ old('code', $code->code) }}"
                        placeholder="{{ $edition ? '' : 'Vide = généré depuis le nom' }}" autocapitalize="characters"
                        class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 font-mono text-sm uppercase tracking-wider">
                    <p class="mt-1.5 text-xs text-lagoon-800/55">Ex. CAROLLE10 ou INFLU-AWA. Majuscules et minuscules sont ignorées.</p>
                </div>

                <div>
                    <label for="type_beneficiaire" class="text-sm font-medium text-lagoon-900">Type de bénéficiaire</label>
                    <select id="type_beneficiaire" name="type_beneficiaire" required class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">
                        @foreach ($types as $type)
                            <option value="{{ $type }}" @selected(old('type_beneficiaire', $code->type_beneficiaire) === $type)>{{ $type }}</option>
                        @endforeach
                    </select>
                    <p class="mt-1.5 text-xs text-lagoon-800/55">De nouveaux types s'ajoutent depuis la liste des codes.</p>
                </div>

                <div>
                    <label for="beneficiaire" class="text-sm font-medium text-lagoon-900">Nom du bénéficiaire</label>
                    <input type="text" id="beneficiaire" name="beneficiaire" maxlength="150" required value="{{ old('beneficiaire', $code->beneficiaire) }}"
                        placeholder="Personne ou structure"
                        class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="telephone" class="text-sm font-medium text-lagoon-900">Téléphone / WhatsApp</label>
                        <input type="text" id="telephone" name="telephone" maxlength="40" value="{{ old('telephone', $code->telephone) }}"
                            class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">
                    </div>
                    <div>
                        <label for="email" class="text-sm font-medium text-lagoon-900">E-mail</label>
                        <input type="email" id="email" name="email" maxlength="150" value="{{ old('email', $code->email) }}"
                            class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">
                    </div>
                </div>
            </div>
        </section>

        <section>
            <h2 class="font-serif text-lg text-lagoon-950">Conditions</h2>
            <div class="mt-5">
                @include('admin.codes-promo._conditions', ['code' => $code])
            </div>
        </section>

        <div class="flex flex-wrap gap-3 border-t border-sand-100 pt-6">
            <button type="submit" class="gradient-sunset rounded-lg px-6 py-2.5 text-sm font-semibold text-lagoon-950">{{ $edition ? 'Enregistrer' : 'Créer le code' }}</button>
            <a href="{{ $edition ? route('admin.codes-promo.show', $code) : route('admin.codes-promo.index') }}" class="rounded-lg border border-lagoon-900/15 px-6 py-2.5 text-sm font-medium text-lagoon-900">Annuler</a>
        </div>
    </form>

@endsection
