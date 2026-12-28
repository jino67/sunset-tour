<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Sauvegarde des données métier (cahier des charges des codes promo, partie
 * 7.2) : réservations, paiements, codes promo, saisies des commerciaux…
 *
 * Un fichier JSON compressé par passage, dans storage/app/sauvegardes, hors
 * d'atteinte du web. Les 30 plus récents sont gardés. Elle complète la
 * sauvegarde de l'hébergeur, sans la remplacer : celle-ci reste la seule à
 * couvrir les fichiers et les médias.
 *
 * Les comptes du back-office (mots de passe) ne sont pas copiés ici.
 */
class SauvegarderDonnees extends Command
{
    protected $signature = 'sauvegarde:donnees {--garder=30 : nombre de sauvegardes conservées}';

    protected $description = 'Sauvegarde les données métier dans storage/app/sauvegardes';

    private const TABLES = [
        'reservations', 'paiements', 'codes_promo', 'codes_promo_journal',
        'commerciaux', 'formulaires', 'formulaire_champs', 'saisies',
        'prospects', 'demandes_privatisation', 'message_contacts',
        'croisieres', 'offres', 'reglages',
    ];

    public function handle(): int
    {
        $dossier = storage_path('app/sauvegardes');
        if (! is_dir($dossier) && ! mkdir($dossier, 0755, true) && ! is_dir($dossier)) {
            $this->error('Impossible de créer '.$dossier);

            return self::FAILURE;
        }

        $chemin = $dossier.'/donnees-'.now()->format('Y-m-d-His').'.json.gz';
        $flux = gzopen($chemin, 'wb6');
        gzwrite($flux, '{"cree_le":'.json_encode(now()->toIso8601String()).',"tables":{');

        $compte = [];
        $premiereTable = true;
        foreach (self::TABLES as $table) {
            if (! Schema::hasTable($table)) {
                continue;
            }
            gzwrite($flux, ($premiereTable ? '' : ',').json_encode($table).':[');
            $premiereTable = false;
            $n = 0;
            DB::table($table)->orderBy('id')->chunk(500, function ($lignes) use ($flux, &$n) {
                foreach ($lignes as $ligne) {
                    gzwrite($flux, ($n++ ? ',' : '').json_encode($ligne, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE));
                }
            });
            gzwrite($flux, ']');
            $compte[$table] = $n;
        }

        gzwrite($flux, '}}');
        gzclose($flux);

        // Rotation : les plus anciennes partent.
        $fichiers = glob($dossier.'/donnees-*.json.gz') ?: [];
        rsort($fichiers);
        foreach (array_slice($fichiers, max(1, (int) $this->option('garder'))) as $ancien) {
            @unlink($ancien);
        }

        $this->info('Sauvegarde écrite : '.basename($chemin).' ('.round(filesize($chemin) / 1024).' Ko, '.array_sum($compte).' lignes).');

        return self::SUCCESS;
    }
}
