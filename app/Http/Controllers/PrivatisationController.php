<?php

namespace App\Http\Controllers;

use App\Models\BlocContenu;
use App\Models\DemandePrivatisation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PrivatisationController extends Controller
{
    /**
     * Types d'evenement proposes dans le menu deroulant.
     *
     * Alimentes par les occasions editables en back-office (bloc de contenu
     * « occasions »), pour que le client fasse evoluer la liste lui-meme sans
     * passer par nous. Repli sur un jeu par defaut si le bloc est vide, afin
     * que le menu ne se retrouve jamais sans options.
     */
    public static function typesEvenement(): array
    {
        $occasions = BlocContenu::section('occasions')->pluck('titre')->filter()->values()->all();

        $types = $occasions !== [] ? $occasions : DemandePrivatisation::TYPES_PAR_DEFAUT;

        // « Autre » ferme toujours la liste : une occasion non prevue ne doit
        // pas empecher d'envoyer la demande.
        if (! collect($types)->contains(fn ($t) => str_contains(mb_strtolower($t), 'autre'))) {
            $types[] = 'Autre evenement';
        }

        return $types;
    }

    /**
     * Enregistre une demande de proforma pour une privatisation.
     *
     * Aucun email sortant ici, a l'inverse d'une reservation : la demande
     * arrive dans le back-office avec une pastille, et l'equipe rappelle. Un
     * formulaire public sans friction est expose au remplissage automatique,
     * et chaque envoi couterait un message SMTP.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nom' => ['required', 'string', 'max:120'],
            'prenom' => ['required', 'string', 'max:120'],
            'telephone' => ['required', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:150'],
            'statut_demandeur' => ['required', Rule::in(array_keys(DemandePrivatisation::STATUTS_DEMANDEUR))],
            'organisation' => ['nullable', 'string', 'max:150'],
            'type_evenement' => ['required', 'string', 'max:150'],
            'nombre_personnes' => ['nullable', 'integer', 'min:1', 'max:500'],
            'date_souhaitee' => ['nullable', 'date', 'after_or_equal:today'],
            'commentaire' => ['nullable', 'string', 'max:2000'],
        ], [
            'nom.required' => 'Indiquez votre nom.',
            'prenom.required' => 'Indiquez votre prenom.',
            'telephone.required' => 'Indiquez un numero : c\'est par la que nous revenons vers vous avec la proforma.',
            'statut_demandeur.required' => 'Precisez si vous ecrivez en tant que particulier ou pour une entreprise.',
            'type_evenement.required' => 'Choisissez le type d\'evenement.',
            'date_souhaitee.after_or_equal' => 'La date souhaitee ne peut pas etre dans le passe.',
        ], [
            'statut_demandeur' => 'statut',
            'type_evenement' => 'type d\'evenement',
            'date_souhaitee' => 'date souhaitee',
            'nombre_personnes' => 'nombre de personnes',
        ]);

        $demande = DemandePrivatisation::create($data + [
            'reference' => DemandePrivatisation::genererReference(),
            'statut' => 'nouvelle',
        ]);

        return back()
            ->with('privatisation_success', $demande->reference)
            ->withFragment('demande-proforma');
    }
}
