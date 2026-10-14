<?php

namespace App\Http\Controllers;

use App\Models\Croisiere;
use App\Models\Prospect;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Page de découverte : la destination du QR code partagé sur les flyers,
 * les affiches et les réseaux.
 *
 * Le formulaire ouvre la page, a la demande du client : la personne qui scanne
 * le QR a deja l'affiche sous les yeux, lui represente l'offre avant de lui
 * demander ses coordonnees ne fait que rallonger le chemin. Les prochaines
 * dates suivent, pour donner une raison de revenir.
 */
class DecouverteController extends Controller
{
    public function show(Request $request): View
    {
        return view('pages.decouvrir', [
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
            'date_naissance' => ['nullable', 'date', 'before:today'],
            'organisation' => ['nullable', 'string', 'max:120'],
            'fonction' => ['nullable', 'string', 'max:120'],
            'interet' => ['nullable', 'string', 'max:120'],
            'message' => ['nullable', 'string', 'max:1000'],
            'campagne' => ['nullable', 'string', 'max:60'],
            'consentement_offres' => ['nullable', 'boolean'],
        ], [], [
            'prenom' => 'prénom',
            'nom' => 'nom',
            'email' => 'adresse email',
        ]);

        Prospect::create($donnees + [
            'source' => 'qr',
            'consentement_offres' => $request->boolean('consentement_offres'),
        ]);

        return back()
            ->with('prospect_success', 'Merci '.$donnees['prenom'].' et bienvenue à bord de la Sunset Xpérience !')
            ->withFragment('rester-informe');
    }
}
