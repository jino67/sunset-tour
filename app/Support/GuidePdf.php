<?php

namespace App\Support;

/**
 * Rend le guide d'utilisation en PDF.
 *
 * Mise en page sobre et aérée : fond crème, titres navy, filets dorés. Les
 * deux teintes viennent de la charte du client (#000814 et #ffc300), converties
 * ici en composantes 0-1, la seule écriture que comprend le format PDF.
 */
class GuidePdf extends PdfBase
{
    private const LARGEUR = 595.28;   // A4 portrait

    private const HAUTEUR = 841.89;

    private const MARGE = 64.0;

    private const NAVY = '0 0.031 0.078';

    private const OR = '1 0.765 0';

    /* Les sous-titres passent au navy : l'or du client ne porte pas de
       texte sur la creme. Il reste present en filets et en aplats. */
    private const OR_SOMBRE = '0 0.114 0.239';

    private const ENCRE = '0.13 0.16 0.19';

    private const DISCRET = '0.42 0.46 0.5';

    private const CREME = '0.992 0.984 0.969';

    private function colonne(): float
    {
        return self::LARGEUR - 2 * self::MARGE;
    }

    protected function largeurPage(): float
    {
        return self::LARGEUR;
    }

    protected function hauteurPage(): float
    {
        return self::HAUTEUR;
    }

    /** @param list<array<string, mixed>> $blocs */
    public function rendre(string $titre, string $sousTitre, array $blocs): string
    {
        $this->couverture($titre, $sousTitre);
        $this->nouvellePage();

        foreach ($blocs as $bloc) {
            match ($bloc['type']) {
                'section' => $this->section($bloc['titre']),
                'soustitre' => $this->sousTitre($bloc['titre']),
                'texte' => $this->paragraphe($bloc['contenu']),
                'liste' => $this->liste($bloc['items'], false),
                'etapes' => $this->liste($bloc['items'], true),
                'tableau' => $this->tableau($bloc['entetes'], $bloc['lignes'], $bloc['largeurs'] ?? null),
                'encadre' => $this->encadre($bloc['titre'], $bloc['contenu']),
                default => null,
            };
        }

        $this->terminerPage();

        return $this->assembler();
    }

    // ------------------------------------------------------------------ pages

    private function couverture(string $titre, string $sousTitre): void
    {
        $this->flux = '';
        $this->numeroPage++;

        $this->aplat(0, 0, self::LARGEUR, self::HAUTEUR, self::NAVY);

        // Un bandeau doré en pied : la signature visuelle de la marque, sans
        // image à embarquer.
        $this->aplat(0, 0, self::LARGEUR, 10, self::OR);

        $y = self::HAUTEUR - 260;

        $this->texte(self::MARGE, $y + 120, 'SUNSET TOUR', 11, true, self::OR);
        $this->trait(self::MARGE, $y + 104, self::MARGE + 56, $y + 104, 2, self::OR);

        foreach ($this->habiller($titre, $this->colonne(), 34, true) as $ligne) {
            $this->texte(self::MARGE, $y, $ligne, 34, true, '1 1 1');
            $y -= 42;
        }

        $y -= 6;
        foreach ($this->habiller($sousTitre, $this->colonne(), 14) as $ligne) {
            $this->texte(self::MARGE, $y, $ligne, 14, false, '0.72 0.76 0.8');
            $y -= 20;
        }

        $this->texte(
            self::MARGE,
            96,
            'Croisières lagunaires · Abidjan, Assinie, Jacqueville',
            10,
            false,
            '0.55 0.6 0.65',
        );
        $this->texte(self::MARGE, 78, 'Édition du '.now()->translatedFormat('j F Y'), 10, false, '0.45 0.5 0.55');

        $this->pages[] = $this->flux;
    }

    private function nouvellePage(): void
    {
        $this->flux = '';
        $this->numeroPage++;
        $this->y = self::HAUTEUR - self::MARGE;

        $this->aplat(0, 0, self::LARGEUR, self::HAUTEUR, self::CREME);
        // Filet doré en tête de page : discret, il relie toutes les pages.
        $this->aplat(0, self::HAUTEUR - 4, self::LARGEUR, 4, self::OR);
    }

    private function terminerPage(): void
    {
        $this->texte(
            self::MARGE,
            40,
            'Sunset Tour · Guide d\'utilisation',
            8,
            false,
            self::DISCRET,
        );
        $this->texte(
            self::MARGE,
            40,
            (string) ($this->numeroPage - 1),
            8,
            true,
            self::DISCRET,
            'droite',
            $this->colonne(),
        );

        $this->pages[] = $this->flux;
    }

    /** Réserve `$hauteur` points ; passe à la page suivante si ça ne tient pas. */
    private function reserver(float $hauteur): void
    {
        if ($this->y - $hauteur >= self::MARGE + 20) {
            return;
        }

        $this->terminerPage();
        $this->nouvellePage();
    }

    // ------------------------------------------------------------------ blocs

    private function section(string $titre): void
    {
        // Un titre de chapitre ne commence jamais en bas de page.
        $this->reserver(110);

        $this->y -= 18;
        $this->trait(self::MARGE, $this->y + 12, self::MARGE + 40, $this->y + 12, 2.5, self::OR);
        $this->y -= 10;

        foreach ($this->habiller($titre, $this->colonne(), 22, true) as $ligne) {
            $this->texte(self::MARGE, $this->y, $ligne, 22, true, self::NAVY);
            $this->y -= 28;
        }

        $this->y -= 8;
    }

    private function sousTitre(string $titre): void
    {
        $this->reserver(60);
        $this->y -= 14;

        foreach ($this->habiller($titre, $this->colonne(), 13, true) as $ligne) {
            $this->texte(self::MARGE, $this->y, $ligne, 13, true, self::OR_SOMBRE);
            $this->y -= 18;
        }

        $this->y -= 4;
    }

    private function paragraphe(string $texte): void
    {
        foreach ($this->habiller($texte, $this->colonne(), 10.5) as $ligne) {
            $this->reserver(16);
            $this->texte(self::MARGE, $this->y, $ligne, 10.5, false, self::ENCRE);
            $this->y -= 15.5;
        }

        $this->y -= 7;
    }

    /** @param list<string> $items */
    private function liste(array $items, bool $numerotee): void
    {
        $retrait = 20.0;

        foreach ($items as $index => $item) {
            $puce = $numerotee ? ($index + 1).'.' : '•';
            $premiere = true;

            foreach ($this->habiller($item, $this->colonne() - $retrait, 10.5) as $ligne) {
                $this->reserver(16);

                if ($premiere) {
                    $this->texte(self::MARGE, $this->y, $puce, 10.5, true, self::OR_SOMBRE);
                    $premiere = false;
                }

                $this->texte(self::MARGE + $retrait, $this->y, $ligne, 10.5, false, self::ENCRE);
                $this->y -= 15.5;
            }

            $this->y -= 3;
        }

        $this->y -= 6;
    }

    private function encadre(string $titre, string $contenu): void
    {
        $lignes = $this->habiller($contenu, $this->colonne() - 34, 10);
        $hauteur = 34 + count($lignes) * 14.5;

        $this->reserver($hauteur + 14);

        $haut = $this->y + 10;
        $this->aplat(self::MARGE, $haut - $hauteur, $this->colonne(), $hauteur, '0.976 0.953 0.886');
        // Le liseré doré à gauche signale l'encadré sans l'enfermer dans une boîte.
        $this->aplat(self::MARGE, $haut - $hauteur, 3, $hauteur, self::OR);

        $this->y -= 8;
        $this->texte(self::MARGE + 16, $this->y, $titre, 10, true, self::OR_SOMBRE);
        $this->y -= 16;

        foreach ($lignes as $ligne) {
            $this->texte(self::MARGE + 16, $this->y, $ligne, 10, false, self::ENCRE);
            $this->y -= 14.5;
        }

        $this->y -= 16;
    }

    /**
     * @param  list<string>  $entetes
     * @param  list<list<string>>  $lignes
     * @param  list<float>|null  $largeurs  parts de la largeur utile
     */
    private function tableau(array $entetes, array $lignes, ?array $largeurs): void
    {
        $nombre = count($entetes);
        $parts = $largeurs ?: array_fill(0, $nombre, 1 / $nombre);
        $colonnes = array_map(fn (float $part) => $part * $this->colonne(), $parts);

        $this->reserver(50);
        $this->y -= 6;

        // En-tête.
        $x = self::MARGE;
        foreach ($entetes as $index => $entete) {
            $this->texte($x, $this->y, mb_strtoupper($entete), 8, true, self::DISCRET);
            $x += $colonnes[$index];
        }
        $this->y -= 10;
        $this->trait(self::MARGE, $this->y, self::MARGE + $this->colonne(), $this->y, 1, self::OR);
        $this->y -= 14;

        foreach ($lignes as $ligne) {
            // Chaque cellule s'habille dans sa colonne ; la ligne prend la
            // hauteur de la cellule la plus longue.
            $cellules = [];
            $hauteurMax = 0;

            foreach ($ligne as $index => $valeur) {
                $habillee = $this->habiller((string) $valeur, $colonnes[$index] - 10, 9.5, $index === 0);
                $cellules[] = $habillee;
                $hauteurMax = max($hauteurMax, count($habillee));
            }

            $hauteur = $hauteurMax * 13.5 + 8;
            $this->reserver($hauteur);

            $depart = $this->y;
            $x = self::MARGE;

            foreach ($cellules as $index => $habillee) {
                $yCellule = $depart;
                foreach ($habillee as $texte) {
                    $this->texte($x, $yCellule, $texte, 9.5, $index === 0, $index === 0 ? self::NAVY : self::ENCRE);
                    $yCellule -= 13.5;
                }
                $x += $colonnes[$index];
            }

            $this->y = $depart - $hauteur;
            $this->trait(self::MARGE, $this->y + 6, self::MARGE + $this->colonne(), $this->y + 6, 0.4, '0.85 0.83 0.78');
        }

        $this->y -= 10;
    }
}
