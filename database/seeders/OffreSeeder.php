<?php

namespace Database\Seeders;

use App\Models\Offre;
use Illuminate\Database\Seeder;

class OffreSeeder extends Seeder
{
    /**
     * Formules réelles reprises des affiches officielles Sunset Tour (PASS VIP /
     * STANDARD / ENFANT) : tarifs et inclusions exacts. Baseline officielle :
     * « Vivez des moments inoubliables sur l'eau ».
     */
    public function run(): void
    {
        Offre::query()->delete();

        Offre::create([
            'titre' => 'Pass VIP',
            'accroche' => 'L\'expérience haut de gamme, champagne à volonté',
            'description' => 'La formule premium pour vivre la croisière avec le plus grand confort : buffet et boissons à volonté, dans une ambiance festive et exclusive.',
            'prix_a_partir_de' => 60000,
            'inclus' => ['Buffet à volonté', 'Bouteille de champagne', 'De l\'eau', 'Boissons softs'],
            'image' => 'nourriture/983A2135.webp',
            'ordre' => 1,
            'actif' => true,
        ]);

        Offre::create([
            'titre' => 'Pass Standard',
            'accroche' => 'La croisière festive Sunset Tour',
            'description' => 'L\'essentiel de l\'expérience Sunset Tour : embarquez pour une croisière au coucher du soleil, buffet à volonté et welcome drink à l\'arrivée.',
            'prix_a_partir_de' => 35000,
            'inclus' => ['Buffet à volonté', 'Welcome drink'],
            'image' => 'croisieres/image00003.webp',
            'ordre' => 2,
            'actif' => true,
        ]);

        Offre::create([
            'titre' => 'Pass Enfant',
            'accroche' => 'La croisière en famille',
            'description' => 'La formule pensée pour les plus jeunes, pour partager la magie de la lagune en famille.',
            'prix_a_partir_de' => 15000,
            'inclus' => ['Buffet à volonté', 'De l\'eau'],
            'image' => 'nourriture/983A6912.webp',
            'ordre' => 3,
            'actif' => true,
        ]);
    }
}
