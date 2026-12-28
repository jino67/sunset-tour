{{--
    Conditions d'un code : réduction, formules, validité, plafond, statut,
    note. Partagées par le formulaire d'un code et la génération groupée.
--}}
@php
    $code ??= null;
    $formulesChoisies = old('formules', $code?->formules ?? []);
    $toutes = old('formules_toutes', $code ? ($code->formules === null ? '1' : '0') : '1') === '1';
    $typeReduction = old('reduction_type', $code?->reduction_type ?? 'pourcentage');
@endphp

<div class="grid gap-6 sm:grid-cols-2">
    <div>
        <p class="text-sm font-medium text-lagoon-900">Type de réduction</p>
        <div class="mt-2 flex flex-wrap gap-2">
            @foreach (\App\Models\CodePromo::REDUCTIONS as $cle => $libelle)
                <label class="cursor-pointer rounded-lg border border-lagoon-900/10 px-4 py-2 text-sm text-lagoon-900 has-checked:border-sunset-coral has-checked:bg-sunset-coral/10">
                    <input type="radio" name="reduction_type" value="{{ $cle }}" class="sr-only" data-reduction-type @checked($typeReduction === $cle)>
                    {{ $libelle }}
                </label>
            @endforeach
        </div>
    </div>

    <div>
        <label for="reduction_valeur" class="text-sm font-medium text-lagoon-900">Valeur de la réduction</label>
        <div class="mt-2 flex items-center gap-2">
            <input type="number" id="reduction_valeur" name="reduction_valeur" min="0" step="1" required
                value="{{ old('reduction_valeur', $code?->reduction_valeur ?? 10) }}"
                class="w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">
            <span class="shrink-0 text-sm text-lagoon-800/60" data-reduction-unite>{{ $typeReduction === 'montant' ? 'FCFA par place' : '%' }}</span>
        </div>
        <p class="mt-1.5 text-xs text-lagoon-800/55">0 est permis : le code sert alors seulement au suivi, sans remise pour le client.</p>
    </div>

    <div class="sm:col-span-2">
        <p class="text-sm font-medium text-lagoon-900">Formules concernées</p>
        <div class="mt-2 flex flex-wrap gap-2" data-formules>
            <label class="flex cursor-pointer items-center gap-2 rounded-lg border border-lagoon-900/10 px-4 py-2 text-sm font-medium text-lagoon-900 has-checked:border-sunset-coral has-checked:bg-sunset-coral/10">
                <input type="hidden" name="formules_toutes" value="0">
                <input type="checkbox" name="formules_toutes" value="1" data-formules-toutes @checked($toutes)>
                Toutes les formules
            </label>
            @foreach ($offres as $offre)
                <label class="flex cursor-pointer items-center gap-2 rounded-lg border border-lagoon-900/10 px-4 py-2 text-sm text-lagoon-900 has-checked:border-sunset-coral has-checked:bg-sunset-coral/10 has-disabled:opacity-40">
                    <input type="checkbox" name="formules[]" value="{{ $offre->id }}" data-formule
                        @checked(in_array($offre->id, array_map('intval', (array) $formulesChoisies), true)) @disabled($toutes)>
                    {{ $offre->titre }}
                    <span class="text-xs text-lagoon-800/50">{{ number_format($offre->prix_a_partir_de, 0, ',', ' ') }} F</span>
                </label>
            @endforeach
        </div>
        <p class="mt-1.5 text-xs text-lagoon-800/55">
            La réduction ne s'applique qu'aux places de ces formules : un code VIP ne réduit pas une place Standard.
            « Toutes » couvre aussi les formules créées plus tard.
        </p>
    </div>

    <div>
        <label for="date_debut" class="text-sm font-medium text-lagoon-900">Date de début <span class="font-normal text-lagoon-800/50">(facultatif)</span></label>
        <input type="date" id="date_debut" name="date_debut" value="{{ old('date_debut', $code?->date_debut?->format('Y-m-d')) }}"
            class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">
    </div>

    <div>
        <label for="date_fin" class="text-sm font-medium text-lagoon-900">Date de fin <span class="font-normal text-lagoon-800/50">(vide = illimité)</span></label>
        <input type="date" id="date_fin" name="date_fin" value="{{ old('date_fin', $code?->date_fin?->format('Y-m-d')) }}"
            class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">
    </div>

    <div>
        <label for="max_utilisations" class="text-sm font-medium text-lagoon-900">Nombre maximum d'utilisations <span class="font-normal text-lagoon-800/50">(vide = illimité)</span></label>
        <input type="number" id="max_utilisations" name="max_utilisations" min="1" value="{{ old('max_utilisations', $code?->max_utilisations) }}"
            class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">
        <p class="mt-1.5 text-xs text-lagoon-800/55">Une utilisation compte quand la réservation est confirmée. Une annulation la libère.</p>
    </div>

    <div>
        <p class="text-sm font-medium text-lagoon-900">Statut</p>
        <label class="mt-3 flex items-center gap-3 text-sm text-lagoon-900">
            <input type="hidden" name="actif" value="0">
            <input type="checkbox" name="actif" value="1" class="h-4 w-4" @checked(old('actif', $code?->actif ?? true))>
            Actif : le code est accepté dans le formulaire de réservation
        </label>
    </div>

    <div class="sm:col-span-2">
        <label for="note" class="text-sm font-medium text-lagoon-900">Note interne <span class="font-normal text-lagoon-800/50">(facultatif)</span></label>
        <textarea id="note" name="note" rows="3" placeholder="Campagne, accord partenaire…"
            class="mt-2 w-full rounded-lg border border-lagoon-900/10 px-4 py-2.5 text-sm">{{ old('note', $code?->note) }}</textarea>
    </div>
</div>

{{-- Le back-office ne charge pas le JS du site : petit script en ligne. --}}
<script>
    (() => {
        const toutes = document.querySelector('[data-formules-toutes]');
        const formules = document.querySelectorAll('[data-formule]');
        const maj = () => formules.forEach((c) => { c.disabled = toutes.checked; });
        toutes?.addEventListener('change', maj);

        const unite = document.querySelector('[data-reduction-unite]');
        document.querySelectorAll('[data-reduction-type]').forEach((r) => r.addEventListener('change', () => {
            unite.textContent = r.value === 'montant' ? 'FCFA par place' : '%';
        }));
    })();
</script>
