<?php

namespace App\Console\Commands;

use App\Support\GuideContenu;
use App\Support\GuideDocx;
use App\Support\GuideMarkdown;
use App\Support\GuidePdf;
use Illuminate\Console\Command;

/**
 * Fabrique le guide d'utilisation en PDF et en Word à partir d'une source
 * unique, pour que les deux versions ne puissent pas diverger.
 */
class ExporterGuide extends Command
{
    protected $signature = 'guide:exporter {--dossier=docs : Dossier de sortie, relatif à la racine du projet}';

    protected $description = 'Exporte le guide d\'utilisation en PDF et en document Word';

    public function handle(): int
    {
        $dossier = base_path(trim($this->option('dossier'), '/\\'));

        if (! is_dir($dossier) && ! mkdir($dossier, 0755, true) && ! is_dir($dossier)) {
            $this->error('Dossier de sortie inaccessible : '.$dossier);

            return self::FAILURE;
        }

        $titre = GuideContenu::titre();
        $sousTitre = GuideContenu::sousTitre();
        $blocs = GuideContenu::blocs();

        $pdf = $dossier.'/guide-utilisation.pdf';
        file_put_contents($pdf, (new GuidePdf)->rendre($titre, $sousTitre, $blocs));

        $docx = $dossier.'/guide-utilisation.docx';
        (new GuideDocx)->rendre($titre, $sousTitre, $blocs, $docx);

        $markdown = $dossier.'/guide-utilisation.md';
        file_put_contents($markdown, (new GuideMarkdown)->rendre($titre, $sousTitre, $blocs));

        $this->newLine();
        foreach ([$pdf, $docx, $markdown] as $fichier) {
            $this->line(sprintf(
                '  <fg=green>✓</> %-28s %6.1f Ko',
                basename($fichier),
                filesize($fichier) / 1024,
            ));
        }
        $this->newLine();
        $this->line('  '.count($blocs).' blocs rendus depuis App\Support\GuideContenu.');
        $this->newLine();

        return self::SUCCESS;
    }
}
