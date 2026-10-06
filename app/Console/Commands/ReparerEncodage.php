<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Répare les textes stockés en Windows-1252 au lieu d'UTF-8.
 *
 * Symptôme : des losanges noirs à la place des accents sur le site, par
 * exemple « Lagune ◆bri◆ » au lieu de « Lagune Ébrié ». Les octets en base
 * valent alors 0xC9 pour É et 0xE9 pour é, qui ne forment pas de l'UTF-8
 * valide : le navigateur ne peut que les afficher en caractère de
 * remplacement.
 *
 * La détection est sûre dans ce sens : un texte réellement en UTF-8 passe
 * `mb_check_encoding`, donc n'est jamais touché. Seules les valeurs
 * invalides sont converties.
 */
class ReparerEncodage extends Command
{
    protected $signature = 'texte:reparer {--simuler : Montre ce qui serait corrigé sans rien écrire}';

    protected $description = 'Convertit en UTF-8 les textes stockés en Windows-1252';

    /** Colonnes de texte libre, par table. */
    private const CHAMPS = [
        'page_heroes' => ['eyebrow', 'titre', 'titre_accent', 'sous_titre'],
        'croisieres' => ['titre', 'theme', 'lieu_depart'],
        'offres' => ['titre', 'accroche', 'description', 'inclus'],
        'bateaus' => ['nom', 'description'],
        'photos' => ['legende'],
        'albums' => ['titre', 'description'],
        'articles' => ['titre', 'chapo', 'contenu', 'auteur'],
        'categories' => ['nom', 'description'],
        'bloc_contenus' => ['titre', 'chapo', 'items'],
        'reservations' => ['nom', 'croisiere_libelle', 'notes'],
        'message_contacts' => ['nom', 'sujet', 'message'],
        'prospects' => ['prenom', 'nom', 'organisation', 'fonction', 'interet', 'message'],
        'reglages' => ['valeur'],
    ];

    public function handle(): int
    {
        $simulation = (bool) $this->option('simuler');
        $corriges = 0;

        foreach (self::CHAMPS as $table => $colonnes) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            $colonnes = array_values(array_filter(
                $colonnes,
                fn (string $c) => Schema::hasColumn($table, $c),
            ));

            if ($colonnes === []) {
                continue;
            }

            foreach (DB::table($table)->select(array_merge(['id'], $colonnes))->cursor() as $ligne) {
                $correctifs = [];

                foreach ($colonnes as $colonne) {
                    $valeur = $ligne->{$colonne};

                    if (! is_string($valeur) || $valeur === '' || mb_check_encoding($valeur, 'UTF-8')) {
                        continue;
                    }

                    $converti = mb_convert_encoding($valeur, 'UTF-8', 'Windows-1252');
                    $correctifs[$colonne] = $converti;

                    $this->line(sprintf(
                        '  %s#%d.%s : %s',
                        $table,
                        $ligne->id,
                        $colonne,
                        mb_strimwidth($converti, 0, 70, '…'),
                    ));
                }

                if ($correctifs === []) {
                    continue;
                }

                $corriges++;

                if (! $simulation) {
                    DB::table($table)->where('id', $ligne->id)->update($correctifs);
                }
            }
        }

        $this->newLine();

        if ($corriges === 0) {
            $this->info('Aucun texte mal encodé.');

            return self::SUCCESS;
        }

        $this->info($simulation
            ? $corriges.' ligne(s) seraient corrigées. Relancez sans --simuler pour écrire.'
            : $corriges.' ligne(s) corrigées.');

        return self::SUCCESS;
    }
}
