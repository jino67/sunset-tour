<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

/**
 * Compte de la personne connectée, et gestion des accès de l'équipe.
 *
 * Sans cet écran, le mot de passe posé au déploiement restait le seul
 * possible, et le conseil « une personne, un compte » du guide était
 * inapplicable.
 */
class CompteController extends Controller
{
    public function edit(): View
    {
        return view('admin.compte.edit', [
            'utilisateur' => Auth::user(),
            'equipe' => User::orderBy('name')->get(),
        ]);
    }

    /** Nom et adresse de connexion. */
    public function update(Request $request): RedirectResponse
    {
        $utilisateur = $request->user();

        $donnees = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users')->ignore($utilisateur->id)],
        ], [], ['name' => 'nom', 'email' => 'adresse email']);

        $utilisateur->update($donnees);

        return back()->with('success', 'Vos informations sont à jour.');
    }

    /**
     * Changement de mot de passe.
     *
     * Le mot de passe actuel est exigé : sans lui, quelqu'un qui trouverait
     * une session ouverte sur un poste pourrait verrouiller le compte en
     * quelques secondes. Les autres sessions du même compte sont ensuite
     * déconnectées, ce qui est le seul moyen de reprendre la main si le
     * mot de passe avait fuité.
     */
    public function updateMotDePasse(Request $request): RedirectResponse
    {
        $donnees = $request->validate([
            'mot_de_passe_actuel' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(10)->letters()->numbers()],
        ], [
            'mot_de_passe_actuel.current_password' => 'Le mot de passe actuel est incorrect.',
            'password.confirmed' => 'Les deux nouveaux mots de passe ne correspondent pas.',
        ], ['password' => 'nouveau mot de passe']);

        $request->user()->update(['password' => $donnees['password']]);

        Auth::logoutOtherDevices($donnees['password']);
        $request->session()->regenerate();

        return back()->with('success', 'Mot de passe changé. Les autres appareils connectés ont été déconnectés.');
    }

    /** Ajout d'un accès pour un collègue. */
    public function storeUtilisateur(Request $request): RedirectResponse
    {
        $donnees = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(10)->letters()->numbers()],
        ], [
            'email.unique' => 'Un accès existe déjà avec cette adresse.',
            'password.confirmed' => 'Les deux mots de passe ne correspondent pas.',
        ], ['name' => 'nom', 'email' => 'adresse email', 'password' => 'mot de passe']);

        User::create($donnees);

        return back()->with('success', 'Accès créé pour '.$donnees['name'].'.');
    }

    /**
     * Retrait d'un accès.
     *
     * Deux garde-fous : on ne supprime pas son propre compte (on se
     * verrouillerait dehors en un clic), et on ne supprime pas le dernier
     * accès restant (plus personne ne pourrait entrer).
     */
    public function destroyUtilisateur(Request $request, User $utilisateur): RedirectResponse
    {
        if ($utilisateur->is($request->user())) {
            return back()->withErrors(['equipe' => 'Vous ne pouvez pas supprimer votre propre accès.']);
        }

        if (User::count() <= 1) {
            return back()->withErrors(['equipe' => 'Il doit rester au moins un accès au back-office.']);
        }

        $nom = $utilisateur->name;
        $utilisateur->delete();

        return back()->with('success', 'Accès de '.$nom.' supprimé.');
    }
}
