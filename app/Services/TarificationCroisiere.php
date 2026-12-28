<?php

namespace App\Services;

use App\Models\CodePromo;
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
     * Montant d'un groupe, avec la réduction d'un code promo éventuel.
     *
     * La réduction se compte PAR PLACE et seulement sur les formules que le
     * code couvre : un code VIP ne réduit pas les places enfant du même
     * groupe. `places_concernees` à zéro signifie que le code ne vaut pour
     * aucune place de ce groupe.
     *
     * @return array{montant:int, montant_initial:int, reduction:int, places_concernees:int,
     *     lignes:array<int,array{libelle:string, offre_id:?int, quantite:int, prix_unitaire:int, total:int, reduction:int}>}
     */
    public function calculer(?Offre $passAdultes, int $adultes, int $enfants, ?CodePromo $promo = null): array
    {
        $lignes = [];

        if ($passAdultes && $adultes > 0) {
            $lignes[] = $this->ligne($passAdultes, $adultes, $promo);
        }

        if ($enfants > 0) {
            // Si aucun pass enfant n'existe en base, les enfants sont comptes
            // au pass choisi : mieux vaut un montant coherent avec ce que le
            // client voit qu'une place gratuite accordee par accident.
            $passEnfant = Offre::passEnfant() ?? $passAdultes;

            if ($passEnfant) {
                $lignes[] = $this->ligne($passEnfant, $enfants, $promo);
            }
        }

        $initial = array_sum(array_column($lignes, 'total'));
        $reduction = array_sum(array_column($lignes, 'reduction'));

        return [
            'montant' => max(0, $initial - $reduction),
            'montant_initial' => $initial,
            'reduction' => $reduction,
            'places_concernees' => array_sum(array_map(
                fn ($l) => $promo && $promo->concerne($l['offre_id']) ? $l['quantite'] : 0,
                $lignes
            )),
            'lignes' => $lignes,
        ];
    }

    private function ligne(Offre $pass, int $quantite, ?CodePromo $promo): array
    {
        $prix = (int) $pass->prix_a_partir_de;

        return [
            'libelle' => $pass->titre,
            'offre_id' => (int) $pass->id,
            'quantite' => $quantite,
            'prix_unitaire' => $prix,
            'total' => $prix * $quantite,
            'reduction' => $promo && $promo->concerne((int) $pass->id) ? $promo->reductionSurPlace($prix) * $quantite : 0,
        ];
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
