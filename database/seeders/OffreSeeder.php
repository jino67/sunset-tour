<?php

namespace Database\Seeders;

use App\Models\Offre;
use Illuminate\Database\Seeder;

class OffreSeeder extends Seeder
{
    /**
     * Tarifs de démonstration, à valider avec le client avant mise en ligne.
     */
    public function run(): void
    {
        Offre::query()->delete();

        Offre::create([
            'titre' => 'Croisière Groupe',
            'accroche' => 'L\'expérience Sunset Tour classique, entre amis',
            'description' => 'Une croisière conviviale sur la lagune Ébrié : coucher de soleil, musique, boissons et ambiance festive à bord.',
            'prix_a_partir_de' => 15000,
            'inclus' => ['Accès à bord (2h)', 'Boissons non alcoolisées', 'Animation musicale'],
            'image' => 'croisieres/image00003.webp',
            'ordre' => 1,
            'actif' => true,
        ]);

        Offre::create([
            'titre' => 'Croisière Premium',
            'accroche' => 'Plus de confort, plus de service',
            'description' => 'Un espace plus intime, un service dédié et une sélection de boissons et snacks à bord.',
            'prix_a_partir_de' => 35000,
            'inclus' => ['Accès à bord (3h)', 'Formule boissons premium', 'Snacks à bord', 'Photographe (extrait photo)'],
            'image' => 'nourriture/983A2135.webp',
            'ordre' => 2,
            'actif' => true,
        ]);

        Offre::create([
            'titre' => 'Privatisation Événement',
            'accroche' => 'Votre embarcation, votre soirée, sur-mesure',
            'description' => 'Anniversaire, mariage, événement d\'entreprise : privatisez une embarcation Sunset Tour pour une expérience entièrement personnalisée.',
            'prix_a_partir_de' => 250000,
            'inclus' => ['Embarcation privatisée', 'Décoration sur demande', 'Traiteur en option', 'Accompagnement dédié'],
            'image' => 'privatisation/983A1765.webp',
            'ordre' => 3,
            'actif' => true,
        ]);
    }
}
