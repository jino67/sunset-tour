<?php

namespace App\Support;

/**
 * Générateur de PDF minimal, écrit pour les exports du back-office.
 *
 * Pourquoi pas une librairie : les seules candidates sérieuses (Dompdf, mPDF)
 * pèsent plusieurs mégaoctets avec leurs métriques de polices, et le site est
 * déployé par extraction d'archives sur un mutualisé LWS, sans accès Composer.
 * Un tableau de texte n'a besoin ni de moteur HTML, ni de polices embarquées :
 * les 14 polices de base PDF, dont Helvetica, sont présentes dans tous les
 * lecteurs depuis PDF 1.0.
 *
 * Limites assumées : une seule police, pas d'image, pas de couleur de fond
 * autre que les filets. C'est exactement ce qu'il faut pour une liste.
 */
class PdfTableau
{
    /** Format A4 en points PostScript (1 pt = 1/72 pouce). */
    private const A4_LARGEUR = 841.89;   // paysage : A4 pivoté

    private const A4_HAUTEUR = 595.28;

    private const MARGE = 32.0;

    private const HAUTEUR_LIGNE = 16.0;

    /** @var list<string> flux de contenu, un par page */
    private array $pages = [];

    private string $flux = '';

    private float $y = 0.0;

    private int $numeroPage = 0;

    /**
     * @param  list<array{titre: string, largeur: float, aligne?: string}>  $colonnes
     */
    public function __construct(
        private string $titre,
        private string $sousTitre,
        private array $colonnes,
    ) {}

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

    // ------------------------------------------------------------------ mise en page

    private function nouvellePage(): void
    {
        $this->flux = '';
        $this->numeroPage++;
        $this->y = self::A4_HAUTEUR - self::MARGE;

        if ($this->numeroPage === 1) {
            $this->texte(self::MARGE, $this->y - 14, $this->titre, 17, true);
            $this->y -= 20;
            $this->texte(self::MARGE, $this->y - 12, $this->sousTitre, 9.5, false, 0.42);
            $this->y -= 30;
        } else {
            $this->texte(self::MARGE, $this->y - 11, $this->titre.' (suite)', 11, true, 0.35);
            $this->y -= 26;
        }

        $this->enTeteTableau();
    }

    private function enTeteTableau(): void
    {
        $x = self::MARGE;

        foreach ($this->colonnes as $colonne) {
            $this->texte(
                $x,
                $this->y - 10,
                mb_strtoupper($colonne['titre']),
                7.5,
                true,
                0.45,
                $colonne['aligne'] ?? 'gauche',
                $colonne['largeur'],
            );
            $x += $colonne['largeur'];
        }

        $this->y -= 15;
        $this->filet($this->y, 0.8, 0.2);
        $this->y -= 6;
    }

    /** @param array<int, string|int|null> $ligne */
    private function ecrireLigne(array $ligne): void
    {
        $x = self::MARGE;

        foreach ($this->colonnes as $index => $colonne) {
            $valeur = (string) ($ligne[$index] ?? '');
            $valeur = $this->tronquer($valeur, $colonne['largeur'] - 8, 8.5);

            $this->texte(
                $x,
                $this->y - 10,
                $valeur,
                8.5,
                false,
                0.12,
                $colonne['aligne'] ?? 'gauche',
                $colonne['largeur'],
            );
            $x += $colonne['largeur'];
        }

        $this->y -= self::HAUTEUR_LIGNE;
        $this->filet($this->y + 3, 0.3, 0.82);
    }

    private function terminerPage(): void
    {
        $this->texte(
            self::MARGE,
            self::MARGE - 10,
            'Sunset Tour · '.now()->translatedFormat('d/m/Y').' · page '.$this->numeroPage,
            7.5,
            false,
            0.5,
        );

        $this->pages[] = $this->flux;
    }

    // ------------------------------------------------------------------ primitives

    private function texte(
        float $x,
        float $y,
        string $contenu,
        float $taille,
        bool $gras = false,
        float $gris = 0.0,
        string $aligne = 'gauche',
        ?float $largeurColonne = null,
    ): void {
        if ($contenu === '') {
            return;
        }

        // `x` est le bord gauche de la colonne : on y ajoute la gouttière, puis
        // on repousse le texte vers la droite quand la colonne est alignée ainsi.
        $x += 2;

        if ($aligne === 'droite' && $largeurColonne !== null) {
            $x += $largeurColonne - 6 - $this->largeur($contenu, $taille);
        }

        // Opérateur `g` : 0 pour du noir, 1 pour du blanc.
        $this->flux .= sprintf(
            "BT %s %.2f Tf %.3f g %.2f %.2f Td (%s) Tj ET\n",
            $gras ? '/F2' : '/F1',
            $taille,
            $gris,
            $x,
            $y,
            $this->echapper($contenu),
        );
    }

    private function filet(float $y, float $epaisseur, float $gris): void
    {
        $this->flux .= sprintf(
            "%.3f G %.2f w %.2f %.2f m %.2f %.2f l S\n",
            $gris,
            $epaisseur,
            self::MARGE,
            $y,
            self::A4_LARGEUR - self::MARGE,
            $y,
        );
    }

    /**
     * Les chaînes PDF sont délimitées par des parenthèses : les parenthèses et
     * l'antislash du contenu doivent être neutralisés, sinon le fichier devient
     * illisible. Le texte est converti en WinAnsi, l'encodage déclaré pour les
     * polices : en UTF-8 brut, les accents sortiraient en caractères parasites.
     */
    private function echapper(string $texte): string
    {
        $converti = @iconv('UTF-8', 'Windows-1252//TRANSLIT', $texte);

        if ($converti === false) {
            $converti = preg_replace('/[^\x20-\x7E]/', '', $texte) ?? '';
        }

        return str_replace(['\\', '(', ')', "\r", "\n"], ['\\\\', '\\(', '\\)', ' ', ' '], $converti);
    }

    /**
     * Largeur d'un texte en points.
     *
     * Les valeurs sont les métriques Helvetica (millièmes de cadratin). Elles ne
     * servent qu'à décider où couper et à aligner à droite : une approximation
     * décalerait le texte, elle ne corromprait pas le fichier.
     */
    private function largeur(string $texte, float $taille): float
    {
        static $metriques = null;

        if ($metriques === null) {
            $metriques = self::metriquesHelvetica();
        }

        $total = 0;
        $converti = @iconv('UTF-8', 'Windows-1252//TRANSLIT', $texte) ?: $texte;

        foreach (str_split($converti) as $caractere) {
            $total += $metriques[ord($caractere)] ?? 556;
        }

        return $total * $taille / 1000;
    }

    private function tronquer(string $texte, float $largeurMax, float $taille): string
    {
        if ($this->largeur($texte, $taille) <= $largeurMax) {
            return $texte;
        }

        $coupe = $texte;
        while ($coupe !== '' && $this->largeur($coupe.'...', $taille) > $largeurMax) {
            $coupe = mb_substr($coupe, 0, mb_strlen($coupe) - 1);
        }

        return rtrim($coupe).'...';
    }

    /** @return array<int, int> */
    private static function metriquesHelvetica(): array
    {
        $largeurs = array_fill(0, 256, 556);

        $table = [
            32 => 278, 33 => 278, 34 => 355, 35 => 556, 36 => 556, 37 => 889, 38 => 667,
            39 => 191, 40 => 333, 41 => 333, 42 => 389, 43 => 584, 44 => 278, 45 => 333,
            46 => 278, 47 => 278, 58 => 278, 59 => 278, 60 => 584, 61 => 584, 62 => 584,
            63 => 556, 64 => 1015, 65 => 667, 66 => 667, 67 => 722, 68 => 722, 69 => 667,
            70 => 611, 71 => 778, 72 => 722, 73 => 278, 74 => 500, 75 => 667, 76 => 556,
            77 => 833, 78 => 722, 79 => 778, 80 => 667, 81 => 778, 82 => 722, 83 => 667,
            84 => 611, 85 => 722, 86 => 667, 87 => 944, 88 => 667, 89 => 667, 90 => 611,
            91 => 278, 92 => 278, 93 => 278, 94 => 469, 95 => 556, 96 => 333, 97 => 556,
            98 => 556, 99 => 500, 100 => 556, 101 => 556, 102 => 278, 103 => 556, 104 => 556,
            105 => 222, 106 => 222, 107 => 500, 108 => 222, 109 => 833, 110 => 556, 111 => 556,
            112 => 556, 113 => 556, 114 => 333, 115 => 500, 116 => 278, 117 => 556, 118 => 500,
            119 => 722, 120 => 500, 121 => 500, 122 => 500, 123 => 334, 124 => 260, 125 => 334,
            126 => 584,
        ];

        foreach ($table as $code => $largeur) {
            $largeurs[$code] = $largeur;
        }

        return $largeurs;
    }

    // ------------------------------------------------------------------ assemblage

    /**
     * Assemble le fichier. La table de références croisées (xref) donne l'octet
     * exact où commence chaque objet : elle se construit donc en mesurant le
     * document au fur et à mesure, jamais en estimant.
     */
    private function assembler(): string
    {
        $nombrePages = count($this->pages);
        $premierePage = 5;                               // 1 catalogue, 2 pages, 3-4 polices
        $premierContenu = $premierePage + $nombrePages;

        $objets = [];

        $kids = [];
        for ($i = 0; $i < $nombrePages; $i++) {
            $kids[] = ($premierePage + $i).' 0 R';
        }

        $objets[1] = '<< /Type /Catalog /Pages 2 0 R >>';
        $objets[2] = '<< /Type /Pages /Kids ['.implode(' ', $kids).'] /Count '.$nombrePages.' >>';
        $objets[3] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>';
        $objets[4] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>';

        for ($i = 0; $i < $nombrePages; $i++) {
            $objets[$premierePage + $i] = sprintf(
                '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 %.2f %.2f] '
                .'/Resources << /Font << /F1 3 0 R /F2 4 0 R >> >> /Contents %d 0 R >>',
                self::A4_LARGEUR,
                self::A4_HAUTEUR,
                $premierContenu + $i,
            );

            $contenu = $this->pages[$i];
            $objets[$premierContenu + $i] = '<< /Length '.strlen($contenu)." >>\nstream\n".$contenu."endstream";
        }

        ksort($objets);

        $pdf = "%PDF-1.4\n";
        $positions = [];

        foreach ($objets as $numero => $corps) {
            $positions[$numero] = strlen($pdf);
            $pdf .= $numero." 0 obj\n".$corps."\nendobj\n";
        }

        $debutXref = strlen($pdf);
        $total = count($objets) + 1;

        $pdf .= "xref\n0 ".$total."\n";
        $pdf .= "0000000000 65535 f \n";

        for ($numero = 1; $numero < $total; $numero++) {
            $pdf .= sprintf("%010d 00000 n \n", $positions[$numero]);
        }

        $pdf .= "trailer\n<< /Size ".$total." /Root 1 0 R >>\nstartxref\n".$debutXref."\n%%EOF";

        return $pdf;
    }
}
