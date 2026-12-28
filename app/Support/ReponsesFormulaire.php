<?php

namespace App\Support;

use App\Models\Formulaire;
use App\Models\FormulaireChamp;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

/**
 * Lecture et validation des réponses d'un formulaire de suivi, pour la
 * création comme pour la modification.
 *
 * Un brouillon n'exige pas les champs obligatoires ; un envoi, si. Les
 * réponses à des champs désactivés depuis sont conservées telles quelles.
 */
class ReponsesFormulaire
{
    /** @return array<string, mixed> */
    public static function lire(Request $request, Formulaire $formulaire, bool $strict, array $existantes = []): array
    {
        $champs = $formulaire->champsActifs()->get()->reject(fn (FormulaireChamp $c) => $c->estSection());

        $regles = [];
        $noms = [];
        foreach ($champs as $c) {
            $regles['r.'.$c->cle] = $c->regles($strict);
            $noms['r.'.$c->cle] = '« '.$c->libelle.' »';
        }

        $validateur = validator($request->all(), $regles, [
            'required' => 'Le champ :attribute est obligatoire pour envoyer.',
            'integer' => 'Le champ :attribute attend un nombre entier.',
            'min' => 'Le champ :attribute ne peut pas être négatif.',
            'date' => 'Le champ :attribute attend une date.',
            'email' => 'Le champ :attribute attend une adresse e-mail.',
            'in' => 'Choisissez une valeur de la liste pour :attribute.',
            'max' => 'Le champ :attribute est trop long.',
        ], $noms);

        if ($validateur->fails()) {
            throw new ValidationException($validateur);
        }

        $valeurs = $existantes;
        foreach ($champs as $c) {
            $v = $request->input('r.'.$c->cle);
            $valeurs[$c->cle] = is_string($v) ? (trim($v) === '' ? null : trim($v)) : $v;
            if (in_array($c->type, ['nombre', 'montant'], true) && $valeurs[$c->cle] !== null) {
                $valeurs[$c->cle] = (int) $valeurs[$c->cle];
            }
        }

        return $valeurs;
    }
}
