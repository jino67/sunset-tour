<?php

use App\Services\PaymentGatewayService;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
 * Rattrapage des paiements en ligne restes en attente : un paiement Wave se
 * valide dans l'application Wave, et si ni la notification de la passerelle
 * ni le retour du client n'arrivent, le site ne l'apprend jamais.
 *
 * Le back-office le declenche deja de lui-meme (voir
 * DashboardController), cette commande sert a la main ou depuis une tache
 * planifiee si l'hebergement en propose une.
 */
Artisan::command('paiements:rattraper {--jours=7}', function (PaymentGatewayService $gateway) {
    if (! $gateway->estConfigure()) {
        $this->warn('Passerelle de paiement non configuree : rien a verifier.');

        return 0;
    }

    $bilan = $gateway->rattraperVersementsEnAttente((int) $this->option('jours'));

    $this->info(sprintf(
        'Encaisses : %d · echoues : %d · toujours en attente : %d · indetermines : %d',
        $bilan['payee'], $bilan['echec'], $bilan['en_attente'], $bilan['inconnu'],
    ));

    return 0;
})->purpose('Relit aupres de la passerelle les paiements en ligne restes en attente');

Schedule::command('paiements:rattraper')->everyTenMinutes()->withoutOverlapping();

// Sauvegarde quotidienne des données métier (voir SauvegarderDonnees). Ne
// tourne que si une tâche cron appelle « php artisan schedule:run » chaque
// minute sur l'hébergement : procédure dans le guide de déploiement.
Schedule::command('sauvegarde:donnees')->dailyAt('03:30')->withoutOverlapping();
