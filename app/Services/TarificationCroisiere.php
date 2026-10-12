<?php

namespace App\Services;

use App\Models\Offre;

/**
 * Calcul du montant d'une reservation de croisiere.
 *
 * Un groupe mixte n'a pas de prix unitaire unique : le Pass Enfant (15 000) et
 * le Pass Standard (35 000) sont deux tarifs distincts, donc multiplier un seul
 * pass par le nombre de participants surfacture toute famille. La regle
 * retenue : les adultes paient le pass choisi, chaque enfant paie le Pass
 * Enfant.
 *
 * Centralise a dessein : le formulaire public, le back-office et les
 * recapitulatifs par email doivent tous les trois annoncer le meme montant. Un
 * calcul recopie a trois endroits finit par diverger au premier changement de
 * tarif.
 *
 * ⚠ Le montant facture est TOUJOURS recalcule ici a partir des prix en base.
 * Rien de ce que le navigateur annonce n'entre dans ce calcul : l'affichage
 * cote client n'est qu'un apercu.
 */
class TarificationCroisiere
{
    /**
     * @return array{montant:int, lignes:array<int,array{libelle:string, quantite:int, prix_unitaire:int, total:int}>}
     */
    public function calculer(?Offre $passAdultes, int $adultes, int $enfants): array
    {
        $lignes = [];
        $montant = 0;

        if ($passAdultes && $adultes > 0) {
            $prix = (int) $passAdultes->prix_a_partir_de;
            $total = $prix * $adultes;
            $montant += $total;

            $lignes[] = [
                'libelle' => $passAdultes->titre,
                'quantite' => $adultes,
                'prix_unitaire' => $prix,
                'total' => $total,
            ];
        }

        if ($enfants > 0) {
            // Si aucun pass enfant n'existe en base, les enfants sont comptes
            // au pass choisi : mieux vaut un montant coherent avec ce que le
            // client voit qu'une place gratuite accordee par accident.
            $passEnfant = Offre::passEnfant() ?? $passAdultes;

            if ($passEnfant) {
                $prix = (int) $passEnfant->prix_a_partir_de;
                $total = $prix * $enfants;
                $montant += $total;

                $lignes[] = [
                    'libelle' => $passEnfant->titre,
                    'quantite' => $enfants,
                    'prix_unitaire' => $prix,
                    'total' => $total,
                ];
            }
        }

        return ['montant' => $montant, 'lignes' => $lignes];
    }

    /**
     * Grille tarifaire exposee au navigateur pour l'apercu en direct.
     *
     * Ne contient que des prix publics, deja affiches sur le site : aucun
     * secret ne transite, et le montant reellement facture reste celui que
     * `calculer()` produit cote serveur.
     */
    public function grillePourJs(): array
    {
        $enfant = Offre::passEnfant();

        return [
            'passes' => Offre::actives()->get()
                ->mapWithKeys(fn (Offre $o) => [$o->id => (int) $o->prix_a_partir_de])
                ->all(),
            'prix_enfant' => $enfant ? (int) $enfant->prix_a_partir_de : null,
        ];
    }
}
