<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CodePromo;
use App\Models\Commercial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Comptes de l'espace commercial : création, modification, réinitialisation
 * du code d'accès, désactivation. Rien ne se supprime : un compte désactivé
 * garde ses saisies (cahier des charges, partie 6.1).
 */
class CommercialController extends Controller
{
    public function index(): View
    {
        return view('admin.espace.commerciaux.index', [
            'commerciaux' => Commercial::with('codePromo')->withCount(['saisies as envoyees' => fn ($q) => $q->where('statut', 'envoyee')])
                ->orderByDesc('actif')->orderBy('nom')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.espace.commerciaux.form', ['commercial' => new Commercial(['actif' => true]), 'codes' => $this->codes()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $donnees = $this->valider($request);
        $code = filled($request->input('code_acces')) ? Commercial::normaliserCode($request->input('code_acces')) : Commercial::genererCode();

        $donnees['identifiant'] = $donnees['identifiant'] ?: Commercial::identifiantDepuis($donnees['nom']);
        $commercial = Commercial::create($donnees + ['actif' => true]);
        $commercial->definirCode($code);

        return redirect()->route('admin.espace.commerciaux.edit', $commercial)
            ->with('status', 'Compte créé.')
            ->with('code_affiche', $code);
    }

    public function edit(Commercial $commercial): View
    {
        return view('admin.espace.commerciaux.form', ['commercial' => $commercial, 'codes' => $this->codes()]);
    }

    public function update(Request $request, Commercial $commercial): RedirectResponse
    {
        $donnees = $this->valider($request, $commercial);
        $donnees['identifiant'] = $donnees['identifiant'] ?: $commercial->identifiant;
        $commercial->update($donnees);

        return redirect()->route('admin.espace.commerciaux.index')->with('status', 'Compte de '.$commercial->nom.' mis à jour.');
    }

    /** Nouveau code d'accès, montré une seule fois. Les sessions ouvertes avec l'ancien se ferment. */
    public function reinitialiser(Request $request, Commercial $commercial): RedirectResponse
    {
        $request->validate(['code_acces' => ['nullable', 'string', 'min:6', 'max:40']], ['code_acces.min' => 'Six caractères au moins.']);
        $code = filled($request->input('code_acces')) ? Commercial::normaliserCode($request->input('code_acces')) : Commercial::genererCode();
        $commercial->definirCode($code);

        return redirect()->route('admin.espace.commerciaux.edit', $commercial)
            ->with('status', "Code d'accès réinitialisé.")
            ->with('code_affiche', $code);
    }

    public function basculer(Commercial $commercial): RedirectResponse
    {
        $commercial->update(['actif' => ! $commercial->actif]);

        return back()->with('status', 'Compte de '.$commercial->nom.' '.($commercial->actif ? 'réactivé.' : 'désactivé : ses saisies sont conservées.'));
    }

    private function valider(Request $request, ?Commercial $existant = null): array
    {
        $request->merge(['identifiant' => Commercial::normaliserIdentifiant($request->input('identifiant'))]);

        return $request->validate([
            'nom' => ['required', 'string', 'max:120'],
            'identifiant' => ['nullable', 'string', 'max:60', 'regex:/^[a-z0-9._-]+$/', Rule::unique('commerciaux', 'identifiant')->ignore($existant?->id)],
            'telephone' => ['nullable', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:150'],
            'code_promo_id' => ['nullable', 'integer', 'exists:codes_promo,id'],
            'code_acces' => $existant ? ['prohibited'] : ['nullable', 'string', 'min:6', 'max:40'],
        ], [
            'identifiant.regex' => "L'identifiant ne contient que des lettres minuscules, des chiffres, des points et des tirets.",
            'identifiant.unique' => 'Cet identifiant est déjà pris.',
            'code_acces.min' => "Le code d'accès compte six caractères au moins.",
        ]) + ['code_promo_id' => null];
    }

    private function codes()
    {
        return CodePromo::orderBy('code')->get(['id', 'code', 'beneficiaire']);
    }
}
