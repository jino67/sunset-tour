<?php

namespace Database\Seeders;

use App\Models\Photo;
use Illuminate\Database\Seeder;

class PhotoSeeder extends Seeder
{
    /**
     * Reprend les galeries déjà affichées en dur sur Vie à bord et Privatisation.
     * Le champ `format` (portrait/paysage) reprend l'orientation réelle de chaque
     * photo, qui pilotait la mise en page moodboard.
     */
    public function run(): void
    {
        $vieABord = [
            ['image' => 'croisieres/image00002.webp', 'format' => 'paysage'],
            ['image' => 'croisieres/image00006.webp', 'format' => 'portrait'],
            ['image' => 'nourriture/983A6911.webp', 'format' => 'paysage'],
            ['image' => 'croisieres/image00009.webp', 'format' => 'portrait'],
            ['image' => 'nourriture/983A6912.webp', 'format' => 'paysage'],
            ['image' => 'croisieres/image00014.webp', 'format' => 'portrait'],
            ['image' => 'croisieres/image00018.webp', 'format' => 'paysage'],
            ['image' => 'nourriture/983A9573.webp', 'format' => 'paysage'],
            ['image' => 'croisieres/image00023.webp', 'format' => 'portrait'],
            // Intérieurs réels des bateaux récupérés sur l'ancien site (bateaux vides).
            ['image' => 'flotte/salon-panoramique.webp', 'format' => 'paysage'],
            ['image' => 'flotte/pont-superieur.webp', 'format' => 'paysage'],
        ];

        foreach ($vieABord as $index => $photo) {
            Photo::updateOrCreate(
                ['galerie' => 'vie-a-bord', 'image' => $photo['image']],
                ['format' => $photo['format'], 'legende' => null, 'ordre' => $index, 'actif' => true]
            );
        }

        $privatisation = [
            'privatisation/983A1684 (2).webp',
            'privatisation/983A2015 (2).webp',
            'privatisation/983A2139.webp',
            'privatisation/983A2337 (2).webp',
        ];

        foreach ($privatisation as $index => $image) {
            Photo::updateOrCreate(
                ['galerie' => 'privatisation', 'image' => $image],
                ['format' => 'paysage', 'legende' => null, 'ordre' => $index, 'actif' => true]
            );
        }
    }
}
