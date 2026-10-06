<?php

namespace App\Support;

/**
 * Export d'une liste en PDF : un tableau paginé, en paysage.
 *
 * Toute la plomberie du format vit dans {@see PdfBase} ; ici il n'y a que la
 * mise en page du tableau.
 */
class PdfTableau extends PdfBase
{
    /** Format A4 en points PostScript, pivoté en paysage. */
    private const LARGEUR = 841.89;

    private const HAUTEUR = 595.28;

    private const MARGE = 32.0;

    private const HAUTEUR_LIGNE = 16.0;

    private const ENCRE = '0.12 0.12 0.12';

    private const DISCRET = '0.45 0.45 0.45';

    /**
     * @param  list<array{titre: string, largeur: float, aligne?: string}>  $colonnes
     */
    public function __construct(
        private string $titre,
        private string $sousTitre,
        private array $colonnes,
    ) {}

    protected function largeurPage(): float
    {
        return self::LARGEUR;
    }

    protected function hauteurPage(): float
    {
        return self::HAUTEUR;
    }

    /**
     * @param  iterable<array<int, string|int|null>>  $lignes
     */
    public function rendre(iterable $lignes): string
    {
        $this->nouvellePage();

        foreach ($lignes as $ligne) {
            if ($this->y < self::MARGE + self::HAUTEUR_LIGNE * 2) {
                $this->terminerPage();
                $this->nouvellePage();
            }

            $this->ecrireLigne($ligne);
        }

        $this->terminerPage();

        return $this->assembler();
    }

    private function nouvellePage(): void
    {
        $this->flux = '';
        $this->numeroPage++;
        $this->y = self::HAUTEUR - self::MARGE;

        if ($this->numeroPage === 1) {
            $this->texte(self::MARGE, $this->y - 14, $this->titre, 17, true, self::ENCRE);
            $this->y -= 20;
            $this->texte(self::MARGE, $this->y - 12, $this->sousTitre, 9.5, false, self::DISCRET);
            $this->y -= 30;
        } else {
            $this->texte(self::MARGE, $this->y - 11, $this->titre.' (suite)', 11, true, self::DISCRET);
            $this->y -= 26;
        }

        $this->enTeteTableau();
    }

    private function enTeteTableau(): void
    {
        $x = self::MARGE;

        foreach ($this->colonnes as $colonne) {
            $this->texte(
                $x + 2,
                $this->y - 10,
                mb_strtoupper($colonne['titre']),
                7.5,
                true,
                self::DISCRET,
                $colonne['aligne'] ?? 'gauche',
                $colonne['largeur'] - 6,
            );
            $x += $colonne['largeur'];
        }

        $this->y -= 15;
        $this->filet($this->y, 0.8, '0.2 0.2 0.2');
        $this->y -= 6;
    }

    /** @param array<int, string|int|null> $ligne */
    private function ecrireLigne(array $ligne): void
    {
        $x = self::MARGE;

        foreach ($this->colonnes as $index => $colonne) {
            $valeur = $this->tronquer((string) ($ligne[$index] ?? ''), $colonne['largeur'] - 8, 8.5);

            $this->texte(
                $x + 2,
                $this->y - 10,
                $valeur,
                8.5,
                false,
                self::ENCRE,
                $colonne['aligne'] ?? 'gauche',
                $colonne['largeur'] - 6,
            );
            $x += $colonne['largeur'];
        }

        $this->y -= self::HAUTEUR_LIGNE;
        $this->filet($this->y + 3, 0.3, '0.82 0.82 0.82');
    }

    private function filet(float $y, float $epaisseur, string $couleur): void
    {
        $this->trait(self::MARGE, $y, self::LARGEUR - self::MARGE, $y, $epaisseur, $couleur);
    }

    private function terminerPage(): void
    {
        $this->texte(
            self::MARGE,
            self::MARGE - 10,
            'Sunset Tour · '.now()->translatedFormat('d/m/Y').' · page '.$this->numeroPage,
            7.5,
            false,
            '0.5 0.5 0.5',
        );

        $this->pages[] = $this->flux;
    }
}
