<?php

namespace App\Providers;

use App\Models\Album;
use App\Models\Article;
use App\Models\Bateau;
use App\Models\BlocContenu;
use App\Models\Categorie;
use App\Models\Croisiere;
use App\Models\Offre;
use App\Models\PageHero;
use App\Models\Reglage;
use App\Models\Photo;
use App\Services\ChatbotService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Le chatbot (webchat + WhatsApp) s'appuie sur une base de connaissances
        // mise en cache. Dès qu'un contenu du site change en back-office, on vide
        // ce cache : le bot connaît donc toujours l'état à jour du site, sans
        // attendre l'expiration du cache (créations, modifications, suppressions).
        $modelesDeContenu = [
            Croisiere::class,
            Offre::class,
            Bateau::class,
            Photo::class,
            Album::class,
            Article::class,
            Categorie::class,
            BlocContenu::class,
            PageHero::class,
            // Masquer une page change ce que le bot a le droit de proposer.
            Reglage::class,
        ];

        // Vide la base de connaissances de TOUS les canaux : le webchat et WhatsApp
        // ont chacun leur entrée de cache, les consignes de mise en forme différant.
        $viderContexte = fn (Model $model) => ChatbotService::viderContexte();

        foreach ($modelesDeContenu as $modele) {
            $modele::saved($viderContexte);
            $modele::deleted($viderContexte);
        }
    }
}
