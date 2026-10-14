<?php

namespace Database\Seeders;

use App\Models\PageHero;
use Illuminate\Database\Seeder;

class PageHeroSeeder extends Seeder
{
    /**
     * Reprend les textes/images de hero déjà en place sur les 3 pages, pour que
     * le back-office parte de l'existant (idempotent via updateOrCreate sur `page`).
     */
    public function run(): void
    {
        $heros = [
            [
                'page' => 'accueil',
                'eyebrow' => 'Lagune Ébrié · Abidjan · Assinie · Jacqueville',
                'titre' => 'La lagune ne se regarde pas.',
                'titre_accent' => 'Elle se vit.',
                'sous_titre' => 'Croisières lagunaires festives et exclusives sur la lagune Ébrié. Sunset Tour vous emmène là où le coucher de soleil devient une expérience.',
                'image' => null, // le hero d'accueil garde sa vidéo + poster par défaut
            ],
            [
                'page' => 'presentation',
                'eyebrow' => 'Notre histoire',
                'titre' => 'Notre',
                'titre_accent' => 'histoire',
                'sous_titre' => null,
                'image' => null,
            ],
            [
                'page' => 'privatisation',
                'eyebrow' => 'Sur-mesure',
                'titre' => 'Préparez votre',
                'titre_accent' => 'événement',
                'sous_titre' => null,
                'image' => 'flotte/pont-superieur.webp',
            ],
        ];

        foreach ($heros as $hero) {
            PageHero::updateOrCreate(['page' => $hero['page']], $hero);
        }
    }
}
