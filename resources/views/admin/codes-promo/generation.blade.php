@extends('layouts.admin')

@section('title', 'Générer plusieurs codes')
@section('heading', 'Générer plusieurs codes')

@section('content')

    @include('admin.codes-promo._onglets')

    <p class="mt-6 max-w-3xl text-sm text-lagoon-800/60">
        Un code par bénéficiaire, avec un préfixe commun et les mêmes conditions. Le préfixe INFLU et la
        bénéficiaire « Awa » donnent le code INFLU-AWA ; un chiffre s'ajoute si le code existe déjà.
    </p>

    <form method="POST" action="{{ route('admin.codes-promo.generer') }}" class="mt-8 max-w-4xl space-y-10">
        @csrf

        <section class="grid gap-6 sm:grid-cols-2">
            <div>
                <label for="prefixe" class="text-sm font-medium text-lagoon-900">Préfixe commun</label>
                <input type="text" id="prefixe" name="prefixe" maxlength="15" required value="{{ old('prefixe') }}" placeholder="INFLU"
                    class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 font-mono text-sm uppercase tracking-wider">
            </div>

            <div>
                <label for="type_beneficiaire" class="text-sm font-medium text-lagoon-900">Type de bénéficiaire</label>
                <select id="type_beneficiaire" name="type_beneficiaire" required class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">
                    @foreach ($types as $type)
                        <option value="{{ $type }}" @selected(old('type_beneficiaire') === $type)>{{ $type }}</option>
                    @endforeach
                </select>
            </div>

            <div class="sm:col-span-2">
                <label for="beneficiaires" class="text-sm font-medium text-lagoon-900">Bénéficiaires, un par ligne</label>
                <textarea id="beneficiaires" name="beneficiaires" rows="8" required placeholder="Awa&#10;Carolle&#10;Moussa"
                    class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">{{ old('beneficiaires') }}</textarea>
                <p class="mt-1.5 text-xs text-lagoon-800/55">100 au plus par génération. Les contacts se complètent ensuite sur chaque code.</p>
            </div>
        </section>

        <section>
            <h2 class="font-serif text-lg text-lagoon-950">Conditions communes</h2>
            <div class="mt-5">
                @include('admin.codes-promo._conditions', ['code' => null])
            </div>
        </section>

        <div class="border-t border-sand-100 pt-6">
            <button type="submit" class="gradient-sunset rounded-lg px-6 py-2.5 text-sm font-semibold text-lagoon-950">Générer les codes</button>
        </div>
    </form>

@endsection
