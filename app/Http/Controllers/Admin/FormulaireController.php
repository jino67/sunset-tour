<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Formulaire;
use App\Models\FormulaireChamp;
use App\Models\Saisie;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Éditeur des formulaires de l'espace commercial : ajouter, modifier,
 * déplacer, désactiver un champ sans développement (cahier des charges,
 * partie 6.3).
 */
class FormulaireController extends Controller
{
    public function index(): View
    {
        return view('admin.espace.formulaires.index', [
            'formulaires' => Formulaire::withCount(['champs', 'saisies'])->orderBy('ordre')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $donnees = $request->validate(['titre' => ['required', 'string', 'max:120']]);

        $base = Str::slug($donnees['titre']) ?: 'formulaire';
        $cle = $base;
        $n = 2;
        while (Formulaire::where('cle', $cle)->exists()) {
            $cle = $base.'-'.$n++;
        }

        $formulaire = Formulaire::create([
            'cle' => $cle, 'titre' => $donnees['titre'], 'actif' => true,
            'ordre' => (int) Formulaire::max('ordre') + 1,
        ]);

        return redirect()->route('admin.espace.formulaires.edit', $formulaire)->with('status', 'Formulaire créé : ajoutez ses champs.');
    }

    public function edit(Formulaire $formulaire): View
    {
        return view('admin.espace.formulaires.edit', [
            'formulaire' => $formulaire,
            'champs' => $formulaire->champs()->get(),
            'champEdite' => request()->filled('champ') ? $formulaire->champs()->find(request()->integer('champ')) : null,
        ]);
    }

    public function update(Request $request, Formulaire $formulaire): RedirectResponse
    {
        $formulaire->update($request->validate([
            'titre' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]) + ['actif' => $request->boolean('actif')]);

        return back()->with('status', 'Formulaire enregistré.');
    }

    public function storeChamp(Request $request, Formulaire $formulaire): RedirectResponse
    {
        $donnees = $this->validerChamp($request);
        $formulaire->champs()->create($donnees + [
            'cle' => FormulaireChamp::cleDepuis($donnees['libelle'], $formulaire),
            'ordre' => (int) $formulaire->champs()->max('ordre') + 1,
            'actif' => true,
        ]);

        return redirect()->route('admin.espace.formulaires.edit', $formulaire)->with('status', 'Champ « '.$donnees['libelle'].' » ajouté.');
    }

    public function updateChamp(Request $request, Formulaire $formulaire, FormulaireChamp $champ): RedirectResponse
    {
        abort_unless($champ->formulaire_id === $formulaire->id, 404);
        $champ->update($this->validerChamp($request) + ['actif' => $request->boolean('actif')]);

        return redirect()->route('admin.espace.formulaires.edit', $formulaire)->with('status', 'Champ « '.$champ->libelle.' » enregistré.');
    }

    /** Monter ou descendre un champ d'un cran. */
    public function deplacer(Request $request, Formulaire $formulaire, FormulaireChamp $champ): RedirectResponse
    {
        abort_unless($champ->formulaire_id === $formulaire->id, 404);

        $champs = $formulaire->champs()->get()->values();
        $i = $champs->search(fn ($c) => $c->id === $champ->id);
        $j = $request->input('sens') === 'haut' ? $i - 1 : $i + 1;

        if ($j >= 0 && $j < $champs->count()) {
            $ordre = $champs->pluck('id')->all();
            [$ordre[$i], $ordre[$j]] = [$ordre[$j], $ordre[$i]];
            foreach ($ordre as $position => $id) {
                FormulaireChamp::whereKey($id)->update(['ordre' => $position + 1]);
            }
        }

        return back();
    }

    /** Un champ qui a déjà reçu des réponses ne se supprime pas : il se désactive. */
    public function destroyChamp(Formulaire $formulaire, FormulaireChamp $champ): RedirectResponse
    {
        abort_unless($champ->formulaire_id === $formulaire->id, 404);

        $utilise = Saisie::where('formulaire_id', $formulaire->id)->get(['valeurs'])
            ->contains(fn ($s) => filled($s->valeurs[$champ->cle] ?? null));

        if ($utilise) {
            return back()->withErrors(['champ' => 'Ce champ a déjà des réponses : désactivez-le plutôt, pour garder l\'historique.']);
        }

        $champ->delete();

        return back()->with('status', 'Champ supprimé.');
    }

    private function validerChamp(Request $request): array
    {
        $donnees = $request->validate([
            'libelle' => ['required', 'string', 'max:150'],
            'type' => ['required', Rule::in(array_keys(FormulaireChamp::TYPES))],
            'options' => ['nullable', 'string', 'max:5000', Rule::requiredIf($request->input('type') === 'liste')],
            'aide' => ['nullable', 'string', 'max:255'],
        ], ['options.required' => 'Une liste de choix a besoin de ses choix, un par ligne.']);

        $options = collect(preg_split('/\R/u', (string) ($donnees['options'] ?? '')) ?: [])
            ->map(fn ($o) => mb_substr(trim($o), 0, 150))->filter()->unique()->values()->all();

        return [
            'libelle' => $donnees['libelle'],
            'type' => $donnees['type'],
            'options' => $donnees['type'] === 'liste' ? $options : null,
            'aide' => $donnees['aide'] ?? null,
            'obligatoire' => $donnees['type'] !== 'section' && $request->boolean('obligatoire'),
        ];
    }
}
