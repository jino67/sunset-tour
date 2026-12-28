<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CodePromo;
use App\Models\CodePromoJournal;
use App\Models\Offre;
use App\Models\Reglage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Gestion des codes promo (cahier des charges « Codes promo et Espace
 * commerciaux », module 1) : création, modification, duplication, génération
 * groupée, activation, suppression, et journal de tout cela.
 */
class CodePromoController extends Controller
{
    public function index(Request $request): View
    {
        $filtres = [
            'q' => trim((string) $request->query('q')),
            'type' => (string) $request->query('type'),
            'statut' => (string) $request->query('statut'),
            'du' => $this->date($request->query('du')),
            'au' => $this->date($request->query('au')),
        ];

        $codes = CodePromo::query()
            ->recherche($filtres['q'])
            ->when($filtres['type'] !== '', fn ($q) => $q->where('type_beneficiaire', $filtres['type']))
            ->statut($filtres['statut'] ?: null)
            ->valablesEntre($filtres['du'], $filtres['au'])
            ->withCount(['reservations as utilisations' => fn ($q) => $q->where('statut', 'confirmee')])
            ->latest()
            ->paginate(25)
            ->withQueryString();

        return view('admin.codes-promo.index', [
            'codes' => $codes,
            'filtres' => $filtres,
            'types' => CodePromo::types(),
            'typesEnregistres' => Reglage::typesBeneficiaire(),
        ]);
    }

    public function show(CodePromo $codePromo): View
    {
        $reservations = $codePromo->reservations()
            ->with(['croisiere', 'paiements' => fn ($q) => $q->reussis()])
            ->latest()
            ->get();

        return view('admin.codes-promo.show', [
            'code' => $codePromo,
            'reservations' => $reservations,
            'journal' => $codePromo->journal()->limit(30)->get(),
        ]);
    }

    public function create(Request $request): View
    {
        // « Dupliquer » ouvre le formulaire rempli avec un code existant, code vide.
        $modele = $request->filled('dupliquer') ? CodePromo::find($request->integer('dupliquer')) : null;

        $code = $modele ? $modele->replicate(['code']) : new CodePromo([
            'reduction_type' => 'pourcentage',
            'reduction_valeur' => 10,
            'actif' => true,
        ]);

        return view('admin.codes-promo.form', [
            'code' => $code,
            'duplique' => $modele,
            'types' => CodePromo::types(),
            'offres' => Offre::orderBy('ordre')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $donnees = $this->valider($request);

        if ($donnees['code'] === '') {
            $donnees['code'] = CodePromo::genererDepuis($donnees['beneficiaire']);
        }

        $code = CodePromo::create($donnees);

        $duplique = $request->filled('duplique_de') ? CodePromo::find($request->integer('duplique_de')) : null;
        CodePromoJournal::noter($code, $duplique ? 'duplication' : 'creation', $duplique ? 'Copie de '.$duplique->code : null);

        return redirect()->route('admin.codes-promo.show', $code)->with('status', 'Code '.$code->code.' créé.');
    }

    public function edit(CodePromo $codePromo): View
    {
        return view('admin.codes-promo.form', [
            'code' => $codePromo,
            'duplique' => null,
            'types' => CodePromo::types(),
            'offres' => Offre::orderBy('ordre')->get(),
        ]);
    }

    public function update(Request $request, CodePromo $codePromo): RedirectResponse
    {
        $donnees = $this->valider($request, $codePromo);

        if ($donnees['code'] === '') {
            $donnees['code'] = $codePromo->code;
        }

        $avant = $codePromo->only(array_keys($donnees));
        $codePromo->update($donnees);

        $changes = $this->resumerChangements($avant, $codePromo->fresh()->only(array_keys($donnees)));
        if ($changes !== '') {
            CodePromoJournal::noter($codePromo, 'modification', $changes);
        }

        return redirect()->route('admin.codes-promo.show', $codePromo)->with('status', 'Code '.$codePromo->code.' mis à jour.');
    }

    /** Activer ou désactiver en un clic. */
    public function basculer(CodePromo $codePromo): RedirectResponse
    {
        $codePromo->update(['actif' => ! $codePromo->actif]);
        CodePromoJournal::noter($codePromo, $codePromo->actif ? 'activation' : 'desactivation');

        return back()->with('status', 'Code '.$codePromo->code.' '.($codePromo->actif ? 'activé.' : 'désactivé.'));
    }

    public function destroy(CodePromo $codePromo): RedirectResponse
    {
        // Un code déjà utilisé garde son historique : on le désactive.
        if ($codePromo->estUtilise()) {
            return back()->withErrors(['code' => 'Le code '.$codePromo->code.' a déjà servi : il ne peut pas être supprimé. Désactivez-le pour garder son historique.']);
        }

        CodePromoJournal::noter($codePromo, 'suppression', $codePromo->beneficiaire.' · '.$codePromo->reductionLibelle());
        $codePromo->delete();

        return redirect()->route('admin.codes-promo.index')->with('status', 'Code supprimé.');
    }

    // ─── Génération groupée ──────────────────────────────────────────────────

    public function generation(): View
    {
        return view('admin.codes-promo.generation', [
            'types' => CodePromo::types(),
            'offres' => Offre::orderBy('ordre')->get(),
        ]);
    }

    /**
     * Plusieurs codes d'un coup, un par bénéficiaire : « INFLU » et « Awa »
     * donnent INFLU-AWA. Mêmes conditions pour tous.
     */
    public function generer(Request $request): RedirectResponse
    {
        $request->validate([
            'prefixe' => ['required', 'string', 'max:15', 'regex:/^[A-Za-z0-9-]+$/'],
            'beneficiaires' => ['required', 'string', 'max:10000'],
        ], [
            'prefixe.regex' => 'Le préfixe ne contient que des lettres, des chiffres et des tirets.',
            'beneficiaires.required' => 'Indiquez au moins un bénéficiaire, un par ligne.',
        ]);

        $request->merge(['code' => null, 'beneficiaire' => 'groupe']);
        $commun = $this->valider($request);
        unset($commun['code'], $commun['beneficiaire']);

        $noms = collect(preg_split('/\R/u', (string) $request->input('beneficiaires')) ?: [])
            ->map(fn ($n) => mb_substr(trim($n), 0, 150))
            ->filter()
            ->unique()
            ->values();

        if ($noms->count() > 100) {
            throw ValidationException::withMessages(['beneficiaires' => '100 bénéficiaires au plus par génération.']);
        }

        $crees = [];
        foreach ($noms as $nom) {
            $code = CodePromo::create($commun + [
                'beneficiaire' => $nom,
                'code' => CodePromo::genererDepuis($nom, $request->input('prefixe')),
            ]);
            CodePromoJournal::noter($code, 'generation', 'Préfixe '.CodePromo::normaliser($request->input('prefixe')));
            $crees[] = $code->code;
        }

        return redirect()->route('admin.codes-promo.index', ['q' => CodePromo::normaliser($request->input('prefixe'))])
            ->with('status', count($crees).' code'.(count($crees) > 1 ? 's créés' : ' créé').' : '.implode(', ', $crees).'.');
    }

    // ─── Types de bénéficiaire et journal ────────────────────────────────────

    public function types(Request $request): RedirectResponse
    {
        $request->validate(['types' => ['required', 'string', 'max:3000']], ['types.required' => 'Gardez au moins un type.']);

        Reglage::definir(Reglage::CLE_PROMO_TYPES, (string) $request->input('types'));

        return back()->with('status', 'Types de bénéficiaire enregistrés.');
    }

    public function journal(): View
    {
        return view('admin.codes-promo.journal', [
            'lignes' => CodePromoJournal::with('codePromo')->latest('created_at')->latest('id')->paginate(40),
        ]);
    }

    // ─── Privé ───────────────────────────────────────────────────────────────

    private function valider(Request $request, ?CodePromo $existant = null): array
    {
        $request->merge(['code' => CodePromo::normaliser($request->input('code'))]);

        $donnees = $request->validate([
            'code' => ['nullable', 'string', 'max:40', 'regex:/^[A-Z0-9_-]+$/u', Rule::unique('codes_promo', 'code')->ignore($existant?->id)],
            'type_beneficiaire' => ['required', 'string', 'max:60'],
            'beneficiaire' => ['required', 'string', 'max:150'],
            'telephone' => ['nullable', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:150'],
            'reduction_type' => ['required', Rule::in(array_keys(CodePromo::REDUCTIONS))],
            'reduction_valeur' => ['required', 'integer', 'min:0', $request->input('reduction_type') === 'pourcentage' ? 'max:100' : 'max:10000000'],
            'formules_toutes' => ['nullable', 'boolean'],
            'formules' => ['nullable', 'array'],
            'formules.*' => ['integer', 'exists:offres,id'],
            'date_debut' => ['nullable', 'date'],
            'date_fin' => ['nullable', 'date', 'after_or_equal:date_debut'],
            'max_utilisations' => ['nullable', 'integer', 'min:1'],
            'actif' => ['nullable', 'boolean'],
            'note' => ['nullable', 'string', 'max:2000'],
        ], [
            'code.regex' => 'Le code ne contient que des lettres, des chiffres, des tirets et des soulignés.',
            'code.unique' => 'Ce code existe déjà.',
            'beneficiaire.required' => 'Indiquez le bénéficiaire du code.',
            'reduction_valeur.max' => 'Un pourcentage ne dépasse pas 100.',
            'date_fin.after_or_equal' => 'La date de fin suit la date de début.',
        ]);

        $toutes = $request->boolean('formules_toutes');
        $formules = array_values(array_unique(array_map('intval', $donnees['formules'] ?? [])));

        if (! $toutes && $formules === []) {
            throw ValidationException::withMessages(['formules' => 'Choisissez au moins une formule, ou « Toutes les formules ».']);
        }

        unset($donnees['formules_toutes']);
        $donnees['formules'] = $toutes ? null : $formules;
        $donnees['code'] = (string) ($donnees['code'] ?? '');
        $donnees['actif'] = $request->boolean('actif');

        return $donnees;
    }

    private function resumerChangements(array $avant, array $apres): string
    {
        $libelles = [
            'code' => 'code', 'type_beneficiaire' => 'type', 'beneficiaire' => 'bénéficiaire',
            'telephone' => 'téléphone', 'email' => 'e-mail', 'reduction_type' => 'type de réduction',
            'reduction_valeur' => 'valeur', 'formules' => 'formules', 'date_debut' => 'début',
            'date_fin' => 'fin', 'max_utilisations' => 'utilisations max', 'actif' => 'statut', 'note' => 'note',
        ];

        $morceaux = [];
        foreach ($libelles as $cle => $libelle) {
            $a = $this->lisible($avant[$cle] ?? null);
            $b = $this->lisible($apres[$cle] ?? null);
            if ($a !== $b) {
                $morceaux[] = $cle === 'note' ? 'note modifiée' : "$libelle : $a → $b";
            }
        }

        return implode(' ; ', $morceaux);
    }

    private function lisible(mixed $valeur): string
    {
        return match (true) {
            $valeur === null || $valeur === '' => '·',
            is_bool($valeur) => $valeur ? 'actif' : 'inactif',
            $valeur instanceof \DateTimeInterface => $valeur->format('d/m/Y'),
            is_array($valeur) => implode(', ', $valeur),
            default => (string) $valeur,
        };
    }

    private function date(mixed $valeur): ?string
    {
        if (! is_string($valeur) || $valeur === '') {
            return null;
        }

        try {
            return \Carbon\Carbon::parse($valeur)->toDateString();
        } catch (\Throwable) {
            return null;
        }
    }
}
