<?php

namespace Database\Seeders;

use App\Models\Croisiere;
use Illuminate\Database\Seeder;

class CroisiereSeeder extends Seeder
{
    /**
     * Croisières thématiques reprenant les vrais thèmes des affiches Sunset Tour
     * (Salsa Kizomba, Sous les tropiques, Sunset du dimanche, Networking…) et le
     * vrai point d'embarquement principal : CIC Marine, Treichville Zone 3, Abidjan.
     * Dates projetées dans le futur (les affiches d'origine étaient datées 2025).
     * À ajuster par le client depuis le back-office.
     */
    public function run(): void
    {
        Croisiere::query()->delete();

        // Lieu réel principal (l'ancien site indiquait « CIC Marine, Treichville
        // zone 3, Boulevard de Marseille »). On préfixe « Abidjan » pour rester
        // compatible avec le filtre par zone de la carte interactive.
        $cicMarine = 'Abidjan · CIC Marine, Treichville Zone 3';

        Croisiere::create([
            'titre' => 'Sunset du dimanche',
            'theme' => 'Coucher de soleil & DJ set',
            'date_heure' => now()->next('Sunday')->setTime(16, 30),
            'lieu_depart' => $cicMarine,
            'capacite_totale' => 50,
            'places_reservees' => 31,
            'statut' => 'ouverte',
            'recurrence' => 'dimanche_recurrente',
            'image' => 'croisieres/image00001.webp',
            'affichage_places_restantes' => true,
        ]);

        Croisiere::create([
            'titre' => 'Salsa Kizomba Cruise Party',
            'theme' => 'Soirée dansante Salsa & Kizomba',
            'date_heure' => now()->addDays(12)->setTime(16, 0),
            'lieu_depart' => $cicMarine,
            'capacite_totale' => 45,
            'places_reservees' => 30,
            'statut' => 'ouverte',
            'recurrence' => 'ponctuelle',
            'image' => 'croisieres/image00005.webp',
            'affichage_places_restantes' => true,
        ]);

        Croisiere::create([
            'titre' => 'Sous les tropiques',
            'theme' => 'Ambiance tropicale & buffet',
            'date_heure' => now()->addDays(18)->setTime(16, 0),
            'lieu_depart' => $cicMarine,
            'capacite_totale' => 40,
            'places_reservees' => 9,
            'statut' => 'ouverte',
            'recurrence' => 'ponctuelle',
            'image' => 'croisieres/image00002.webp',
            'affichage_places_restantes' => true,
        ]);

        Croisiere::create([
            'titre' => 'Afterwork Networking',
            'theme' => 'Networking & musique live',
            'date_heure' => now()->addDays(24)->setTime(18, 0),
            'lieu_depart' => $cicMarine,
            'capacite_totale' => 40,
            'places_reservees' => 6,
            'statut' => 'ouverte',
            'recurrence' => 'ponctuelle',
            'image' => 'croisieres/image00009.webp',
            'affichage_places_restantes' => true,
        ]);

        Croisiere::create([
            'titre' => 'Sunset Classique à Assinie',
            'theme' => 'Découverte & coucher de soleil',
            'date_heure' => now()->addDays(14)->setTime(17, 0),
            'lieu_depart' => 'Assinie',
            'capacite_totale' => 30,
            'places_reservees' => 30,
            'statut' => 'complete',
            'recurrence' => 'ponctuelle',
            'image' => 'croisieres/image00008.webp',
            'affichage_places_restantes' => true,
        ]);

        Croisiere::create([
            'titre' => 'Escale Jacqueville',
            'theme' => 'Culturelle & culinaire',
            'date_heure' => now()->addDays(21)->setTime(15, 30),
            'lieu_depart' => 'Jacqueville',
            'capacite_totale' => 30,
            'places_reservees' => 8,
            'statut' => 'ouverte',
            'recurrence' => 'ponctuelle',
            'image' => 'croisieres/image00020.webp',
            'affichage_places_restantes' => true,
        ]);
    }
}
