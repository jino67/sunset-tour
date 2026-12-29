<?php

namespace App\Http\Middleware;

use App\Support\Telephone;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Recompose les numéros de téléphone avant toute validation.
 *
 * Un champ téléphone arrive en deux morceaux : `telephone` (le numéro tapé)
 * et `telephone_indicatif` (la liste des pays). Ce middleware les réunit en
 * une seule valeur, « +225 07 58 78 30 93 », et retire le morceau
 * `_indicatif`. Les contrôleurs, la validation et la base ne voient donc
 * qu'un champ, comme avant : aucun n'a eu à changer.
 *
 * Marche aussi pour les champs imbriqués (`r[telephone_du_client]` de
 * l'espace commercial) et pour les envois JSON du formulaire de réservation.
 * Un formulaire sans `_indicatif` (ancienne page restée ouverte dans un
 * navigateur) passe tel quel.
 */
class FusionnerIndicatifs
{
    private const SUFFIXE = '_indicatif';

    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->isMethodSafe()) {
            $source = $request->isJson() ? $request->json() : $request->request;
            $donnees = $source->all();
            $fusionnees = $this->fusionner($donnees);

            if ($fusionnees !== $donnees) {
                $source->replace($fusionnees);
            }
        }

        return $next($request);
    }

    /**
     * @param  array<mixed>  $donnees
     * @return array<mixed>
     */
    private function fusionner(array $donnees): array
    {
        foreach ($donnees as $cle => $valeur) {
            if (is_array($valeur)) {
                $donnees[$cle] = $this->fusionner($valeur);

                continue;
            }

            if (! is_string($cle) || ! str_ends_with($cle, self::SUFFIXE)) {
                continue;
            }

            $champ = substr($cle, 0, -strlen(self::SUFFIXE));
            if ($champ === '' || ! array_key_exists($champ, $donnees) || is_array($donnees[$champ])) {
                continue;
            }

            $donnees[$champ] = Telephone::composer(is_scalar($valeur) ? (string) $valeur : null, $donnees[$champ]);
            unset($donnees[$cle]);
        }

        return $donnees;
    }
}
