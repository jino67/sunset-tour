<?php

namespace Database\Seeders;

use App\Models\Categorie;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorieSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['nom' => 'Destinations', 'couleur' => '#E8A04B', 'description' => 'Île Boulay, Baie des Milliardaires, lagune Ébrié…'],
            ['nom' => 'Découvrir Abidjan', 'couleur' => '#CE6A3C', 'description' => 'Lieux à visiter, activités, patrimoine.'],
            ['nom' => 'Croisières', 'couleur' => '#2F7E8C', 'description' => 'Types de croisières, expériences, conseils.'],
            ['nom' => 'Conseils & Guides', 'couleur' => '#6E8B3D', 'description' => 'Comment préparer une sortie, quoi emporter…'],
            ['nom' => 'Événements', 'couleur' => '#C65B7C', 'description' => 'Anniversaire, team building, demande en mariage…'],
            ['nom' => 'Culture & Histoire', 'couleur' => '#8A5A44', 'description' => "Canal de Vridi, Port d'Abidjan, villages lagunaires…"],
            ['nom' => 'Actualités', 'couleur' => '#5B6B78', 'description' => 'Nouveautés, événements et annonces.'],
        ];

        foreach ($categories as $i => $c) {
            Categorie::updateOrCreate(
                ['slug' => Str::slug($c['nom'])],
                ['nom' => $c['nom'], 'couleur' => $c['couleur'], 'description' => $c['description'], 'ordre' => $i]
            );
        }
    }
}
