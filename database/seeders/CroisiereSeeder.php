<?php

namespace Database\Seeders;

use App\Models\Croisiere;
use Illuminate\Database\Seeder;

class CroisiereSeeder extends Seeder
{
    /**
     * Données de démonstration, à remplacer par le contenu réel du client via le back-office.
     */
    public function run(): void
    {
        Croisiere::query()->delete();

        Croisiere::create([
            'titre' => 'Croisière du dimanche',
            'theme' => 'Ambiance festive & DJ set',
            'date_heure' => now()->next('Sunday')->setTime(16, 30),
            'lieu_depart' => 'Abidjan, Embarcadère Riviera',
            'capacite_totale' => 40,
            'places_reservees' => 27,
            'statut' => 'ouverte',
            'recurrence' => 'dimanche_recurrente',
            'image' => 'croisieres/image00001.webp',
            'affichage_places_restantes' => true,
        ]);

        Croisiere::create([
            'titre' => 'Croisière du dimanche',
            'theme' => 'Ambiance festive & DJ set',
            'date_heure' => now()->next('Sunday')->addWeek()->setTime(16, 30),
            'lieu_depart' => 'Abidjan, Embarcadère Riviera',
            'capacite_totale' => 40,
            'places_reservees' => 12,
            'statut' => 'ouverte',
            'recurrence' => 'dimanche_recurrente',
            'image' => 'croisieres/image00005.webp',
            'affichage_places_restantes' => true,
        ]);

        Croisiere::create([
            'titre' => 'Sunset Classique à Assinie',
            'theme' => 'Découverte & coucher de soleil',
            'date_heure' => now()->addDays(10)->setTime(17, 0),
            'lieu_depart' => 'Assinie',
            'capacite_totale' => 25,
            'places_reservees' => 25,
            'statut' => 'complete',
            'recurrence' => 'ponctuelle',
            'image' => 'croisieres/image00012.webp',
            'affichage_places_restantes' => true,
        ]);

        Croisiere::create([
            'titre' => 'Croisière Jacqueville',
            'theme' => 'Culturelle & culinaire',
            'date_heure' => now()->addDays(17)->setTime(15, 30),
            'lieu_depart' => 'Jacqueville',
            'capacite_totale' => 30,
            'places_reservees' => 6,
            'statut' => 'ouverte',
            'recurrence' => 'ponctuelle',
            'image' => 'croisieres/image00020.webp',
            'affichage_places_restantes' => true,
        ]);
    }
}
