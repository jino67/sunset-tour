<?php

namespace App\Support;

/**
 * Rend le guide en Markdown, pour la version qui vit dans le dépôt.
 *
 * Troisième sortie du même contenu : sans elle, le fichier du dépôt dériverait
 * du PDF et du Word au premier changement.
 */
class GuideMarkdown
{
    /** @param list<array<string, mixed>> $blocs */
    public function rendre(string $titre, string $sousTitre, array $blocs): string
    {
        $sortie = "# {$titre}\n\n_{$sousTitre} · édition du "
            .now()->translatedFormat('j F Y')."_\n\n"
            ."> Ce fichier est **généré** par `php artisan guide:exporter`.\n"
            .("> Le contenu se modifie dans `app/Support/GuideContenu.php`, jamais ici.\n\n");

        foreach ($blocs as $bloc) {
            $sortie .= match ($bloc['type']) {
                'section' => "\n## ".$bloc['titre']."\n\n",
                'soustitre' => "\n### ".$bloc['titre']."\n\n",
                'texte' => $bloc['contenu']."\n\n",
                'liste' => $this->liste($bloc['items'], false),
                'etapes' => $this->liste($bloc['items'], true),
                'tableau' => $this->tableau($bloc['entetes'], $bloc['lignes']),
                'encadre' => '> **'.$bloc['titre'].'**  '."\n".'> '.$bloc['contenu']."\n\n",
                default => '',
            };
        }

        return rtrim($sortie)."\n";
    }

    /** @param list<string> $items */
    private function liste(array $items, bool $numerotee): string
    {
        $sortie = '';

        foreach ($items as $index => $item) {
            $sortie .= ($numerotee ? ($index + 1).'. ' : '- ').$item."\n";
        }

        return $sortie."\n";
    }

    /**
     * @param  list<string>  $entetes
     * @param  list<list<string>>  $lignes
     */
    private function tableau(array $entetes, array $lignes): string
    {
        $sortie = '| '.implode(' | ', $entetes)." |\n";
        $sortie .= '|'.str_repeat(' --- |', count($entetes))."\n";

        foreach ($lignes as $ligne) {
            // Une barre verticale dans une cellule couperait la colonne en deux.
            $cellules = array_map(fn ($v) => str_replace('|', '\\|', (string) $v), $ligne);
            $sortie .= '| '.implode(' | ', $cellules)." |\n";
        }

        return $sortie."\n";
    }
}
