<?php

namespace Database\Seeders;

use App\Models\Bateau;
use Illuminate\Database\Seeder;

class BateauSeeder extends Seeder
{
    /**
     * Flotte RÉELLE reprise de la page /notre-flotte/ de l'ancien site : 4 unités
     * distinctes avec leurs vraies capacités (55, 40 « balade », 13, 5 places) et
     * les vraies photos des bateaux (bateaux vides, aucun visage). Les noms sont
     * des descriptifs de type d'embarcation (pas des specs inventées).
     */
    public function run(): void
    {
        Bateau::query()->delete();

        $bateaux = [
            [
                'nom' => 'Le grand double-pont',
                'capacite' => 55,
                'description' => 'Notre plus grande unité : un pont supérieur ouvert pour vivre le coucher de soleil à ciel ouvert, et un salon panoramique couvert pour l\'ambiance en soirée. Idéal pour les grandes croisières et les privatisations.',
                'image' => 'flotte/bateau-55-places.webp',
                'ordre' => 0,
            ],
            [
                'nom' => 'Le bateau de balade',
                'capacite' => 40,
                'description' => 'Pensé pour les balades découverte sur la lagune : de larges assises, une vue dégagée et de la place pour profiter du paysage.',
                'image' => 'flotte/bateau-40-places-balade.webp',
                'ordre' => 1,
            ],
            [
                'nom' => 'Le lounge ponton',
                'capacite' => 13,
                'description' => 'Un ponton lounge convivial et intimiste, parfait pour une sortie entre amis au fil de l\'eau, à l\'abri d\'un taud.',
                'image' => 'flotte/bateau-13-places.webp',
                'ordre' => 2,
            ],
            [
                'nom' => 'Le runabout privé',
                'capacite' => 5,
                'description' => 'Notre plus petite unité, pour une sortie privée à quelques-uns, en toute intimité.',
                'image' => 'flotte/bateau-5-places.webp',
                'ordre' => 3,
            ],
        ];

        foreach ($bateaux as $b) {
            Bateau::create($b + ['actif' => true]);
        }
    }
}
