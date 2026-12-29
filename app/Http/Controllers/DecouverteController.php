<?php

namespace App\Http\Controllers;

use App\Models\Croisiere;
use App\Models\Prospect;
use App\Services\ParticipantsEvenement;
use Illuminate\Http\RedirectResponse;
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
 *
 * ⚠️ « Événement du jour » pilote le reste du formulaire (demande du client,
 * 2026-12-29 : les champs doivent rester cohérents entre eux) :
 *   - billetterie : sortie (croisières en billetterie seulement), pass
 *     VIP / Standard, enfants ;
 *   - événement privé (privatisation, team building…) : sortie de ce type,
 *     enfants, mais PAS de pass, un événement privé n'en vend pas ;
 *   - aucun événement ouvert de ce type : simple contact, plus un lien vers la
 *     demande de proforma.
 * La même règle est appliquée côté navigateur (app.js) ET ici : le serveur ne
 * croit jamais le navigateur sur la cohérence.
 */
class DecouverteController extends Controller
{
    public function show(Request $request, ParticipantsEvenement $participants): View
    {
        $sorties = $this->sortiesOuvertes($participants);
        $choisie = $sorties->firstWhere('id', (int) $request->query('sortie'));

        return view('pages.decouvrir', [
            'sorties' => $sorties,
            'sortieChoisie' => $choisie?->id,
            // « S'inscrire » sur une sortie règle aussi l'événement du jour.
            'typeChoisi' => $choisie?->typeCle(),
            // La campagne voyage dans le lien (?c=salon-2026) : c'est ce qui
            // permet de savoir quel support a fonctionné.
            'campagne' => substr(trim((string) $request->query('c')), 0, 60) ?: null,
        ]);
    }

    public function store(Request $request, ParticipantsEvenement $participants): RedirectResponse
    {
        $type = (string) $request->input('type_evenement');
        $sortiesDuType = array_key_exists($type, Croisiere::TYPES)
            ? $this->sortiesOuvertes($participants)->filter(fn (Croisiere $c) => $c->typeCle() === $type)->values()
            : collect();

        // Sortie et enfants ne se demandent que s'il existe une sortie ouverte
        // du type choisi ; le pass, seulement en billetterie.
        $avecSortie = $sortiesDuType->isNotEmpty();
        $avecPass = $avecSortie && $type === Croisiere::TYPE_BILLETTERIE;
        $avecEnfants = $avecSortie && $request->input('avec_enfants') === '1';

        $donnees = $request->validate([
            'prenom' => ['required', 'string', 'max:80'],
            'nom' => ['required', 'string', 'max:80'],
            'email' => ['required', 'email', 'max:150'],
            'telephone' => ['nullable', 'string', 'max:40'],
            'date_naissance' => ['nullable', 'date', 'before:today'],
            'organisation' => ['nullable', 'string', 'max:120'],
            'fonction' => ['nullable', 'string', 'max:120'],
            'type_evenement' => ['required', Rule::in(array_keys(Croisiere::TYPES))],
            'croisiere_id' => [Rule::excludeIf(! $avecSortie), 'required', 'integer', Rule::in($sortiesDuType->pluck('id')->all())],
            'pass' => [Rule::excludeIf(! $avecPass), 'required', Rule::in(array_keys(Prospect::PASS))],
            'avec_enfants' => [Rule::excludeIf(! $avecSortie), 'required', 'in:0,1'],
            'nombre_enfants' => [Rule::excludeIf(! $avecEnfants), 'required', 'integer', 'min:1', 'max:10'],
            'enfants' => [Rule::excludeIf(! $avecEnfants), 'required', 'array', 'max:10'],
            'enfants.*' => [Rule::excludeIf(! $avecEnfants), 'required', 'string', 'max:120'],
            'message' => ['nullable', 'string', 'max:1000'],
            'campagne' => ['nullable', 'string', 'max:60'],
            'consentement_offres' => ['nullable', 'boolean'],
        ], [
            'type_evenement.required' => "Indiquez l'événement du jour.",
            'croisiere_id.required' => 'Choisissez la sortie concernée.',
            'croisiere_id.in' => "Cette sortie ne correspond pas à l'événement choisi ou n'accepte plus d'inscriptions. Choisissez-en une autre.",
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
        $sortie = $avecSortie ? $sortiesDuType->firstWhere('id', (int) $donnees['croisiere_id']) : null;
        $pass = $avecPass ? $donnees['pass'] : null;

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

        unset($donnees['type_evenement'], $donnees['avec_enfants'], $donnees['enfants'], $donnees['nombre_enfants']);

        Prospect::create([
            ...$donnees,
            // L'intérêt garde son libellé lisible, comme les inscriptions
            // antérieures à ce formulaire.
            'interet' => Croisiere::TYPES[$type],
            'croisiere_id' => $sortie?->id,
            'pass' => $pass,
            'source' => 'qr',
            'consentement_offres' => $request->boolean('consentement_offres'),
            'nombre_enfants' => count($enfants),
            'enfants' => $enfants ?: null,
        ]);

        return back()
            ->with('prospect_success', $this->confirmation($donnees, $type, $sortie, $pass, count($enfants)))
            ->withFragment('rester-informe');
    }

    /** Le message reprend ce qui a été enregistré, et seulement ce qui a un sens pour ce type. */
    private function confirmation(array $donnees, string $type, ?Croisiere $sortie, ?string $pass, int $enfants): string
    {
        if (! $sortie) {
            return sprintf(
                'Merci %s, votre demande est bien enregistrée (%s). Nous revenons vers vous très vite.',
                $donnees['prenom'],
                Croisiere::TYPES[$type],
            );
        }

        $details = array_filter([
            $sortie->libelleSortie(),
            $pass ? Prospect::PASS[$pass] : null,
            $enfants === 0 ? 'sans enfant' : $enfants.' enfant'.($enfants > 1 ? 's' : ''),
        ]);

        return sprintf(
            'Merci %s, votre inscription est enregistrée : %s.',
            trim($donnees['prenom'].' '.$donnees['nom']),
            implode(', ', $details),
        );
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
