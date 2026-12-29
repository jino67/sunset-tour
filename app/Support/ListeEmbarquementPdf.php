<?php

namespace App\Support;

/**
 * Liste d'embarquement d'un événement, à imprimer pour le quai.
 *
 * A4 paysage. En tête : logo, nom de l'événement, date, heure, lieu, et le
 * total des personnes à bord par pass. Puis une ligne par adulte, suivie d'une
 * ligne par enfant qu'il a inscrit (mention « Enfant », fond grisé), et une
 * case « Émargement » vide sur chaque ligne pour signer ou cocher.
 */
class ListeEmbarquementPdf extends PdfBase
{
    private const LARGEUR = 841.89;

    private const HAUTEUR = 595.28;

    private const MARGE = 32.0;

    private const HAUTEUR_LIGNE = 21.0;

    private const ENCRE = '0.1 0.1 0.1';

    private const DISCRET = '0.42 0.42 0.42';

    /** Colonnes : titre, largeur en points. */
    private const COLONNES = [
        ['N°', 26],
        ['Nom et prénom', 160],
        ['Type', 50],
        ['Pass', 90],
        ['Pers.', 34],
        ['Téléphone', 92],
        ['Organisation', 108],
        ['Paiement', 74],
        ['Émargement', 143.89],
    ];

    /**
     * `avec_pass` à false (événement privé : aucun pass vendu) retire la
     * colonne Pass, dont la largeur revient au nom.
     *
     * @param  array{titre: string, date: string, lieu: ?string, total: string, avec_pass?: bool}  $entete
     */
    public function __construct(private array $entete) {}

    /** @return list<array{0: string, 1: float|int}> */
    private function colonnes(): array
    {
        if ($this->entete['avec_pass'] ?? true) {
            return self::COLONNES;
        }

        $colonnes = array_values(array_filter(self::COLONNES, fn (array $c) => $c[0] !== 'Pass'));
        $colonnes[1][1] += self::COLONNES[3][1];

        return $colonnes;
    }

    protected function largeurPage(): float
    {
        return self::LARGEUR;
    }

    protected function hauteurPage(): float
    {
        return self::HAUTEUR;
    }

    /**
     * @param  iterable<array{numero: ?string, nom: string, type: string, pass: string, personnes: ?string, telephone: ?string, organisation: ?string, paiement: ?string, enfant: bool}>  $lignes
     */
    public function rendre(iterable $lignes): string
    {
        $logo = LogoExport::jpeg();
        if ($logo) {
            $this->declarerImageJpeg('Logo', $logo['donnees'], $logo['l'], $logo['h']);
        }

        $this->nouvellePage();
        $vide = true;

        foreach ($lignes as $ligne) {
            $vide = false;
            if ($this->y < self::MARGE + self::HAUTEUR_LIGNE + 10) {
                $this->terminerPage();
                $this->nouvellePage();
            }
            $this->ecrireLigne($ligne);
        }

        if ($vide) {
            $this->texte(self::MARGE, $this->y - 16, 'Aucun participant pour le moment.', 10, false, self::DISCRET);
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
            $x = self::MARGE;
            if (isset($this->images['Logo'])) {
                $this->image('Logo', self::MARGE, $this->y - 58, 58, 58);
                $x += 72;
            }

            $this->texte($x, $this->y - 10, mb_strtoupper("Liste d'embarquement"), 8, true, self::DISCRET);
            $this->texte($x, $this->y - 29, $this->tronquer($this->entete['titre'], 560, 17, true), 17, true, self::ENCRE);
            $this->texte($x, $this->y - 44, $this->entete['date'].($this->entete['lieu'] ? ' · '.$this->entete['lieu'] : ''), 10, false, self::ENCRE);
            $this->texte($x, $this->y - 58, $this->entete['total'], 10, true, self::ENCRE);
            $this->y -= 76;
        } else {
            $this->texte(self::MARGE, $this->y - 11, $this->entete['titre'].' (suite)', 11, true, self::DISCRET);
            $this->y -= 26;
        }

        $this->enTete();
    }

    private function enTete(): void
    {
        $this->aplat(self::MARGE, $this->y - 17, self::LARGEUR - 2 * self::MARGE, 17, '1 0.765 0');
        $x = self::MARGE;
        foreach ($this->colonnes() as [$titre, $largeur]) {
            $this->texte($x + 4, $this->y - 12, mb_strtoupper($titre), 7.5, true, self::ENCRE);
            $x += $largeur;
        }
        $this->y -= 17;
    }

    private function ecrireLigne(array $ligne): void
    {
        $haut = $this->y;
        $bas = $this->y - self::HAUTEUR_LIGNE;

        $colonnes = $this->colonnes();
        $largeurEmargement = end($colonnes)[1];

        if ($ligne['enfant']) {
            $this->aplat(self::MARGE, $bas, self::LARGEUR - 2 * self::MARGE - $largeurEmargement, self::HAUTEUR_LIGNE, '0.955 0.95 0.93');
        }

        $valeurs = [
            $ligne['numero'] ?? '',
            ($ligne['enfant'] ? '      ' : '').$ligne['nom'],
            $ligne['type'],
            ...(($this->entete['avec_pass'] ?? true) ? [$ligne['pass']] : []),
            $ligne['personnes'] ?? '',
            $ligne['telephone'] ?? '',
            $ligne['organisation'] ?? '',
            $ligne['paiement'] ?? '',
        ];

        $x = self::MARGE;
        foreach ($valeurs as $i => $valeur) {
            [, $largeur] = $colonnes[$i];
            $taille = $ligne['enfant'] ? 8.5 : 9;
            $this->texte(
                $x + 4,
                $bas + 7,
                $this->tronquer((string) $valeur, $largeur - 8, $taille, $i === 1 && ! $ligne['enfant']),
                $taille,
                $i === 1 && ! $ligne['enfant'],
                $ligne['enfant'] ? self::DISCRET : self::ENCRE,
            );
            $x += $largeur;
        }

        // Case d'émargement : un cadre vide, à signer ou cocher sur le quai.
        $xCase = $x + 4;
        $lCase = $largeurEmargement - 8;
        $this->trait($xCase, $bas + 3, $xCase + $lCase, $bas + 3, 0.6, '0.55 0.55 0.55');
        $this->trait($xCase, $haut - 3, $xCase + $lCase, $haut - 3, 0.6, '0.55 0.55 0.55');
        $this->trait($xCase, $bas + 3, $xCase, $haut - 3, 0.6, '0.55 0.55 0.55');
        $this->trait($xCase + $lCase, $bas + 3, $xCase + $lCase, $haut - 3, 0.6, '0.55 0.55 0.55');

        $this->trait(self::MARGE, $bas, self::LARGEUR - self::MARGE, $bas, 0.3, '0.8 0.8 0.8');
        $this->y = $bas;
    }

    private function terminerPage(): void
    {
        $this->texte(
            self::MARGE,
            self::MARGE - 12,
            'Sunset Tour · liste éditée le '.now()->translatedFormat('d/m/Y à H\hi').' · page '.$this->numeroPage,
            7.5,
            false,
            '0.5 0.5 0.5',
        );

        $this->pages[] = $this->flux;
    }
}
