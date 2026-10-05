<?php

namespace Database\Seeders;

use App\Models\BlocContenu;
use Illuminate\Database\Seeder;

class BlocContenuSeeder extends Seeder
{
    /**
     * Reprend le contenu éditorial jusque-là en dur dans les vues (services
     * entreprise, prestations privatisation, occasions, chiffres clés).
     * Idempotent via updateOrCreate sur (section, ordre).
     */
    public function run(): void
    {
        $services = [
            ['icone' => 'sail', 'titre' => 'Croisière en billetterie', 'texte' => 'Intégrez vos collaborateurs ou partenaires à nos croisières événementielles, ouvertes au public et organisées régulièrement.', 'items' => ['Thématiques variées : Sunset, Networking, Culture…', 'Ambiance festive, musicale ou détente', 'Billets en nombre pour vos équipes ou clients', 'Pack entreprise : visibilité + accueil personnalisé à bord']],
            ['icone' => 'anchor', 'titre' => 'Privatisations', 'texte' => 'Offrez à vos équipes, partenaires ou clients une parenthèse unique sur la lagune.', 'items' => ["Jusqu'à 60 personnes", 'Durée de 3 à 4 h', 'Animation, restauration, DJ, décoration sur-mesure', 'Célébrations, lancements de produit, afterwork exclusif']],
            ['icone' => 'wheel', 'titre' => 'Team building nautique & terrestre', 'texte' => 'Renforcez la cohésion de vos équipes à travers des activités originales.', 'items' => ['Jeux collectifs sur bateau', 'Activités sportives ou ludiques sur plage', 'Ateliers de cohésion encadrés par des professionnels', 'À Abidjan, Assinie ou Jacqueville']],
            ['icone' => 'compass', 'titre' => "Excursions & journées d'entreprise", 'texte' => "Des journées d'évasion organisées de A à Z.", 'items' => ['Départ organisé depuis Abidjan', 'Villages lacustres, îles et plages', 'Restauration, musique, animations', 'Programme de sensibilisation en option (écologie, patrimoine…)']],
        ];
        foreach ($services as $i => $s) {
            BlocContenu::updateOrCreate(['section' => 'services', 'ordre' => $i], $s + ['actif' => true]);
        }

        $prestations = [
            ['titre' => 'Animation & DJ', 'texte' => "Ambiance musicale, DJ et animations pour rythmer votre soirée sur l'eau."],
            ['titre' => 'Restauration & traiteur', 'texte' => 'Buffet, cocktails et menus composés selon vos envies et votre budget.'],
            ['titre' => 'Décoration personnalisée', 'texte' => 'Une mise en scène à votre image : thème, couleurs et scénographie au choix.'],
            ['titre' => 'Accompagnement dédié', 'texte' => 'Un interlocuteur unique qui orchestre votre événement de bout en bout.'],
        ];
        foreach ($prestations as $i => $p) {
            BlocContenu::updateOrCreate(['section' => 'prestations', 'ordre' => $i], $p + ['actif' => true]);
        }

        $occasions = ['Anniversaires', 'Demandes en mariage', 'Mariages & fiançailles', 'EVJF / EVG', 'Anniversaires de mariage', "Afterworks d'entreprise", 'Lancements de produit', 'Cadeaux & surprises'];
        foreach ($occasions as $i => $label) {
            BlocContenu::updateOrCreate(['section' => 'occasions', 'ordre' => $i], ['titre' => $label, 'actif' => true]);
        }

        $chiffres = [
            ['titre' => "Jusqu'à 60", 'texte' => 'invités à bord'],
            ['titre' => '3 à 4 h', 'texte' => 'de croisière privée'],
            ['titre' => '100 %', 'texte' => 'sur-mesure, de A à Z'],
        ];
        foreach ($chiffres as $i => $c) {
            BlocContenu::updateOrCreate(['section' => 'chiffres', 'ordre' => $i], $c + ['actif' => true]);
        }
    }
}
