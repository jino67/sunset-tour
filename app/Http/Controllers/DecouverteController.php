<?php

namespace App\Http\Controllers;

use App\Models\Croisiere;
use App\Models\Prospect;
use Illuminate\Http\RedirectResponse;
use App\Services\ParticipantsEvenement;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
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
    public function show(Request $request, ParticipantsEvenement $participants): View
    {
        $sorties = $this->sortiesOuvertes($participants);
        $choisie = (int) $request->query('sortie');

        return view('pages.decouvrir', [
            'sorties' => $sorties,
            'sortieChoisie' => $sorties->contains('id', $choisie) ? $choisie : null,
            // La campagne voyage dans le lien (?c=salon-2026) : c'est ce qui
            // permet de savoir quel support a fonctionné.
            'campagne' => substr(trim((string) $request->query('c')), 0, 60) ?: null,
        ]);
    }

    public function store(Request $request, ParticipantsEvenement $participants): RedirectResponse
    {
        $sorties = $this->sortiesOuvertes($participants);
        // Sortie, pass et enfants ne sont demandés que s'il y a une sortie à
        // choisir : sans événement ouvert, la page reste une simple inscription.
        $avecSortie = $sorties->isNotEmpty();
        $avecEnfants = $request->input('avec_enfants') === '1';

        $donnees = $request->validate([
            'prenom' => ['required', 'string', 'max:80'],
            'nom' => ['required', 'string', 'max:80'],
            'email' => ['required', 'email', 'max:150'],
            'telephone' => ['nullable', 'string', 'max:40'],
            'date_naissance' => ['nullable', 'date', 'before:today'],
            'organisation' => ['nullable', 'string', 'max:120'],
            'fonction' => ['nullable', 'string', 'max:120'],
            'interet' => ['nullable', 'string', 'max:120'],
            'croisiere_id' => [Rule::requiredIf($avecSortie), 'nullable', 'integer', Rule::in($sorties->pluck('id')->all())],
            'pass' => [Rule::requiredIf($avecSortie), 'nullable', Rule::in(array_keys(Prospect::PASS))],
            'avec_enfants' => [Rule::requiredIf($avecSortie), 'nullable', 'in:0,1'],
            'nombre_enfants' => [Rule::requiredIf($avecEnfants), 'nullable', 'integer', 'min:1', 'max:10'],
            'enfants' => [Rule::requiredIf($avecEnfants), 'nullable', 'array', 'max:10'],
            'enfants.*' => ['required', 'string', 'max:120'],
            'message' => ['nullable', 'string', 'max:1000'],
            'campagne' => ['nullable', 'string', 'max:60'],
            'consentement_offres' => ['nullable', 'boolean'],
        ], [
            'croisiere_id.required' => 'Choisissez la sortie concernée.',
            'croisiere_id.in' => "Cette sortie n'accepte plus d'inscriptions. Choisissez-en une autre.",
            'pass.required' => 'Choisissez votre pass.',
            'avec_enfants.required' => 'Indiquez si vous venez avec un ou des enfants.',
            'enfants.*.required' => "Indiquez le nom et le prénom de l'enfant :position.",
        ], [
            'prenom' => 'prénom',
            'nom' => 'nom',
            'email' => 'adresse email',
            'nombre_enfants' => "nombre d'enfants",
        ]);

        $enfants = $avecEnfants ? array_values(array_map('trim', $donnees['enfants'] ?? [])) : [];
        $sortie = $avecSortie ? $sorties->firstWhere('id', (int) $donnees['croisiere_id']) : null;

        // Le nombre d'enfants suit toujours la liste des noms : c'est elle qui
        // remplit la liste d'embarquement.
        if ($sortie) {
            $restantes = $participants->compteurs($sortie)['places_restantes'];
            $personnes = 1 + count($enfants);
            if ($personnes > $restantes) {
                throw ValidationException::withMessages([
                    'croisiere_id' => $restantes > 0
                        ? "Il ne reste que {$restantes} place".($restantes > 1 ? 's' : '').' pour cette sortie.'
                        : 'Cette sortie est complète. Choisissez-en une autre.',
                ]);
            }
        }

        unset($donnees['avec_enfants'], $donnees['enfants'], $donnees['nombre_enfants']);

        Prospect::create($donnees + [
            'source' => 'qr',
            'consentement_offres' => $request->boolean('consentement_offres'),
            'nombre_enfants' => count($enfants),
            'enfants' => $enfants ?: null,
        ]);

        $nom = trim($donnees['prenom'].' '.$donnees['nom']);
        $message = $sortie
            ? sprintf(
                'Merci %s, votre inscription est enregistrée : %s, %s, %s.',
                $nom,
                $sortie->libelleSortie(),
                Prospect::PASS[$donnees['pass']],
                count($enfants) === 0 ? 'sans enfant' : count($enfants).' enfant'.(count($enfants) > 1 ? 's' : ''),
            )
            : 'Merci '.$donnees['prenom'].' et bienvenue à bord de la Sunset Xpérience !';

        return back()
            ->with('prospect_success', $message)
            ->withFragment('rester-informe');
    }

    /**
     * Événements ouverts aux inscriptions, privés compris, qui ont encore de
     * la place. Un événement Complet ou Terminé n'est plus proposé.
     *
     * @return Collection<int, Croisiere>
     */
    private function sortiesOuvertes(ParticipantsEvenement $participants): Collection
    {
        return Croisiere::ouvertsAuxInscriptions()->get()
            ->filter(fn (Croisiere $c) => $participants->compteurs($c)['places_restantes'] > 0)
            ->values();
    }
}
