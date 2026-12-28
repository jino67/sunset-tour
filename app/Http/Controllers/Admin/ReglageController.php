<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reglage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ReglageController extends Controller
{
    public function index(): View
    {
        $reglages = Reglage::tout();

        return view('admin.reglages.index', [
            'pages' => Reglage::PAGES_MASQUABLES,
            'visibles' => collect(array_keys(Reglage::PAGES_MASQUABLES))
                ->mapWithKeys(fn (string $route) => [$route => Reglage::pageVisible($route)])
                ->all(),
            'emailPrincipal' => $reglages[Reglage::CLE_EMAIL_PRINCIPAL] ?? Reglage::EMAIL_PRINCIPAL_DEFAUT,
            'emailCopies' => $reglages[Reglage::CLE_EMAIL_COPIES] ?? '',
            'destinataires' => Reglage::emailsNotification(),
            'themes' => Reglage::THEMES,
            'themeActif' => Reglage::theme(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        // Une case décochée n'est pas envoyée par le navigateur : on parcourt donc
        // la liste de référence, et l'absence vaut « masquée ».
        foreach (array_keys(Reglage::PAGES_MASQUABLES) as $route) {
            Reglage::definir('page.'.$route, $request->boolean('pages.'.$route) ? '1' : '0');
        }

        return back()->with('success', 'Visibilité des pages mise à jour.');
    }

    /**
     * Acompte : actif ou non, et pourcentage minimum du total.
     *
     * Le pourcentage est borne a la lecture (`Reglage::acomptePourcentage`)
     * autant qu'a l'ecriture : une valeur aberrante arrivee par un autre
     * chemin ne doit pas produire un acompte de 1 %.
     */
    public function updateAcompte(Request $request): RedirectResponse
    {
        $donnees = $request->validate([
            'mode' => ['required', Rule::in(array_keys(Reglage::ACOMPTE_MODES))],
            'pourcentage' => ['required_if:mode,pourcentage', 'nullable', 'integer', 'min:5', 'max:100'],
            'fixe' => ['required_if:mode,fixe', 'nullable', 'integer', 'min:500', 'max:1000000'],
        ], [
            'pourcentage.min' => "L'acompte minimum ne peut pas descendre sous 5 % du total.",
            'pourcentage.max' => "L'acompte ne peut pas depasser 100 % du total.",
            'fixe.min' => "Le montant fixe doit etre d'au moins 500 FCFA par personne.",
        ], ['pourcentage' => 'pourcentage', 'fixe' => 'montant par personne']);

        Reglage::definir(Reglage::CLE_ACOMPTE_ACTIF, $request->boolean('actif') ? '1' : '0');
        Reglage::definir(Reglage::CLE_ACOMPTE_MODE, $donnees['mode']);
        if (! empty($donnees['pourcentage'])) {
            Reglage::definir(Reglage::CLE_ACOMPTE_POURCENTAGE, (string) $donnees['pourcentage']);
        }
        if (! empty($donnees['fixe'])) {
            Reglage::definir(Reglage::CLE_ACOMPTE_FIXE, (string) $donnees['fixe']);
        }

        return back()->with('success', $request->boolean('actif')
            ? 'Acompte active, minimum '.Reglage::acompteDescription().'.'
            : 'Acompte desactive : les clients reglent la totalite en ligne.');
    }

    /**
     * Adresses qui reçoivent les récapitulatifs de réservation.
     *
     * Les copies sont stockées telles que saisies : le filtrage et la
     * déduplication se font à la lecture (`Reglage::emailsNotification()`), ce
     * qui évite de perdre une adresse mal tapée que l'admin voulait corriger.
     */
    public function updateEmails(Request $request): RedirectResponse
    {
        $donnees = $request->validate([
            'email_principal' => ['nullable', 'email', 'max:150'],
            'email_copies' => ['nullable', 'string', 'max:1000'],
        ], [], [
            'email_principal' => 'adresse principale',
            'email_copies' => 'copies',
        ]);

        Reglage::definir(Reglage::CLE_EMAIL_PRINCIPAL, $donnees['email_principal'] ?? null);
        Reglage::definir(Reglage::CLE_EMAIL_COPIES, $donnees['email_copies'] ?? null);

        $nombre = count(Reglage::emailsNotification());

        return back()->with('success', $nombre === 1
            ? 'Une seule adresse recevra les récapitulatifs.'
            : $nombre.' adresses recevront les récapitulatifs.');
    }

    /** Texte de l'étiquette « Échangez avec nous » à côté de la bulle de chat. */
    public function updateWebchat(Request $request): RedirectResponse
    {
        $donnees = $request->validate([
            'etiquette' => ['required', Rule::in(array_keys(Reglage::WEBCHAT_ETIQUETTES))],
        ]);

        Reglage::definir(Reglage::CLE_WEBCHAT_ETIQUETTE, $donnees['etiquette']);

        return back()->with('success', $donnees['etiquette'] === 'aucune'
            ? 'La bulle de chat s\'affiche désormais sans étiquette.'
            : 'Étiquette du chat mise à jour.');
    }

    /**
     * Habillage visuel du site. Le thème n'est qu'un jeu de variables CSS posé
     * par `data-theme` sur <html> : changer d'option rhabille le site public
     * et le back-office sans toucher à une seule classe des vues.
     */
    public function updateTheme(Request $request): RedirectResponse
    {
        $donnees = $request->validate([
            'theme' => ['required', Rule::in(array_keys(Reglage::THEMES))],
        ]);

        Reglage::definir(Reglage::CLE_THEME, $donnees['theme']);

        return back()->with('success', 'Thème appliqué : '.Reglage::THEMES[$donnees['theme']]['nom'].'.');
    }
}
