<?php

namespace App\Http\Controllers;

use App\Models\Croisiere;
use App\Models\Offre;
use App\Models\Prospect;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Page de découverte : la destination du QR code partagé sur les flyers,
 * les affiches et les réseaux.
 *
 * Elle montre d'abord ce qu'on vend (les formules, les prochaines dates), puis
 * propose de laisser ses coordonnées. L'ordre compte : un formulaire posé
 * avant l'offre ne se remplit pas.
 */
class DecouverteController extends Controller
{
    public function show(Request $request): View
    {
        return view('pages.decouvrir', [
            'offres' => Offre::actives()->get(),
            'croisieres' => Croisiere::aVenir()->take(3)->get(),
            // La campagne voyage dans le lien (?c=salon-2026) : c'est ce qui
            // permet de savoir quel support a fonctionné.
            'campagne' => substr(trim((string) $request->query('c')), 0, 60) ?: null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $donnees = $request->validate([
            'prenom' => ['required', 'string', 'max:80'],
            'nom' => ['required', 'string', 'max:80'],
            'email' => ['required', 'email', 'max:150'],
            'telephone' => ['nullable', 'string', 'max:40'],
            'organisation' => ['nullable', 'string', 'max:120'],
            'fonction' => ['nullable', 'string', 'max:120'],
            'interet' => ['nullable', 'string', 'max:120'],
            'message' => ['nullable', 'string', 'max:1000'],
            'campagne' => ['nullable', 'string', 'max:60'],
        ], [], [
            'prenom' => 'prénom',
            'nom' => 'nom',
            'email' => 'adresse email',
        ]);

        Prospect::create($donnees + ['source' => 'qr']);

        return back()
            ->with('prospect_success', 'Merci '.$donnees['prenom'].', nous vous recontactons très vite.')
            ->withFragment('rester-informe');
    }
}
