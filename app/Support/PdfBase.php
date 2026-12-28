<?php

namespace App\Support;

/**
 * Plomberie PDF commune aux exports du back-office.
 *
 * Écrit le format à la main plutôt que d'embarquer Dompdf ou mPDF : le site se
 * déploie par extraction d'archives sur un mutualisé LWS, sans accès Composer,
 * et ces librairies pèsent plusieurs mégaoctets de métriques de polices pour
 * produire ici du texte et des filets.
 *
 * Ce qui vit dans cette classe : la page, le texte, les traits, les aplats,
 * l'échappement, les métriques Helvetica et l'assemblage final avec sa table
 * de références croisées. Ce qui vit dans les classes filles : la mise en page.
 */
abstract class PdfBase
{
    /** @var list<string> flux de contenu, un par page */
    protected array $pages = [];

    protected string $flux = '';

    protected float $y = 0.0;

    protected int $numeroPage = 0;

    /** @var array<string, array{jpeg: string, l: int, h: int}> images déclarées, par nom de ressource */
    protected array $images = [];

    abstract protected function largeurPage(): float;

    abstract protected function hauteurPage(): float;

    // ------------------------------------------------------------------ primitives

    /**
     * @param  string  $aligne  'gauche' ou 'droite' ; à droite, `$largeurZone`
     *                          donne le bord sur lequel caler le texte.
     */
    protected function texte(
        float $x,
        float $y,
        string $contenu,
        float $taille,
        bool $gras = false,
        string $couleur = '0 0 0',
        string $aligne = 'gauche',
        ?float $largeurZone = null,
    ): void {
        if ($contenu === '') {
            return;
        }

        if ($aligne === 'droite' && $largeurZone !== null) {
            $x += $largeurZone - $this->largeur($contenu, $taille, $gras);
        }

        $this->flux .= sprintf(
            "BT %s %.2f Tf %s rg %.2f %.2f Td (%s) Tj ET\n",
            $gras ? '/F2' : '/F1',
            $taille,
            $couleur,
            $x,
            $y,
            $this->echapper($contenu),
        );
    }

    protected function trait(float $x1, float $y1, float $x2, float $y2, float $epaisseur, string $couleur): void
    {
        $this->flux .= sprintf(
            "%s RG %.2f w %.2f %.2f m %.2f %.2f l S\n",
            $couleur, $epaisseur, $x1, $y1, $x2, $y2,
        );
    }

    /**
     * Déclare une image JPEG, utilisable ensuite sur toutes les pages. Le JPEG
     * s'embarque tel quel (filtre DCTDecode) : aucun décodage à faire.
     */
    protected function declarerImageJpeg(string $nom, string $jpeg, int $largeurPx, int $hauteurPx): void
    {
        $this->images[$nom] = ['jpeg' => $jpeg, 'l' => $largeurPx, 'h' => $hauteurPx];
    }

    /** Pose une image déclarée ; (x, y) est son coin inférieur gauche. */
    protected function image(string $nom, float $x, float $y, float $largeur, float $hauteur): void
    {
        if (! isset($this->images[$nom])) {
            return;
        }

        $this->flux .= sprintf("q %.2f 0 0 %.2f %.2f %.2f cm /%s Do Q\n", $largeur, $hauteur, $x, $y, $nom);
    }

    protected function aplat(float $x, float $y, float $largeur, float $hauteur, string $couleur): void
    {
        $this->flux .= sprintf("%s rg %.2f %.2f %.2f %.2f re f\n", $couleur, $x, $y, $largeur, $hauteur);
    }

    /**
     * Les chaînes PDF sont délimitées par des parenthèses : celles du contenu,
     * et l'antislash, doivent être neutralisées. Le texte passe en WinAnsi,
     * l'encodage déclaré pour les polices ; en UTF-8 brut les accents
     * sortiraient en caractères parasites.
     */
    protected function echapper(string $texte): string
    {
        $converti = @iconv('UTF-8', 'Windows-1252//TRANSLIT', $texte);

        if ($converti === false) {
            $converti = preg_replace('/[^\x20-\x7E]/', '', $texte) ?? '';
        }

        return str_replace(['\\', '(', ')', "\r", "\n"], ['\\\\', '\\(', '\\)', ' ', ' '], $converti);
    }

    /**
     * Largeur d'un texte en points, d'après les métriques Helvetica (millièmes
     * de cadratin). Elles servent à couper les lignes et à aligner : une
     * approximation décalerait le texte, elle ne corromprait pas le fichier.
     */
    protected function largeur(string $texte, float $taille, bool $gras = false): float
    {
        $metriques = $gras ? self::metriquesGras() : self::metriques();

        $total = 0;
        $converti = @iconv('UTF-8', 'Windows-1252//TRANSLIT', $texte) ?: $texte;

        foreach (str_split($converti) as $caractere) {
            $total += $metriques[ord($caractere)] ?? 556;
        }

        return $total * $taille / 1000;
    }

    /**
     * Découpe un texte en lignes qui tiennent dans `$largeurMax`.
     *
     * @return list<string>
     */
    protected function habiller(string $texte, float $largeurMax, float $taille, bool $gras = false): array
    {
        $lignes = [];
        $courante = '';

        foreach (preg_split('/\s+/u', trim($texte)) ?: [] as $mot) {
            $essai = $courante === '' ? $mot : $courante.' '.$mot;

            if ($this->largeur($essai, $taille, $gras) <= $largeurMax) {
                $courante = $essai;

                continue;
            }

            if ($courante !== '') {
                $lignes[] = $courante;
            }
            $courante = $mot;
        }

        if ($courante !== '') {
            $lignes[] = $courante;
        }

        return $lignes ?: [''];
    }

    protected function tronquer(string $texte, float $largeurMax, float $taille, bool $gras = false): string
    {
        if ($this->largeur($texte, $taille, $gras) <= $largeurMax) {
            return $texte;
        }

        $coupe = $texte;
        while ($coupe !== '' && $this->largeur($coupe.'...', $taille, $gras) > $largeurMax) {
            $coupe = mb_substr($coupe, 0, mb_strlen($coupe) - 1);
        }

        return rtrim($coupe).'...';
    }

    // ------------------------------------------------------------------ assemblage

    /**
     * Assemble le fichier. La table de références croisées donne l'octet exact
     * où commence chaque objet : elle se construit en mesurant le document au
     * fur et à mesure, jamais en estimant.
     */
    protected function assembler(): string
    {
        $nombrePages = count($this->pages);
        $premierePage = 5;                           // 1 catalogue, 2 pages, 3-4 polices
        $premierContenu = $premierePage + $nombrePages;

        $kids = [];
        for ($i = 0; $i < $nombrePages; $i++) {
            $kids[] = ($premierePage + $i).' 0 R';
        }

        $objets = [
            1 => '<< /Type /Catalog /Pages 2 0 R >>',
            2 => '<< /Type /Pages /Kids ['.implode(' ', $kids).'] /Count '.$nombrePages.' >>',
            3 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>',
            4 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>',
        ];

        // Les images viennent après les contenus de page.
        $xobjets = '';
        $numeroImage = $premierContenu + $nombrePages;
        foreach ($this->images as $nom => $image) {
            $objets[$numeroImage] = sprintf(
                "<< /Type /XObject /Subtype /Image /Width %d /Height %d /ColorSpace /DeviceRGB "
                ."/BitsPerComponent 8 /Filter /DCTDecode /Length %d >>\nstream\n%s\nendstream",
                $image['l'], $image['h'], strlen($image['jpeg']), $image['jpeg'],
            );
            $xobjets .= '/'.$nom.' '.$numeroImage.' 0 R ';
            $numeroImage++;
        }
        $ressourcesImages = $xobjets !== '' ? ' /XObject << '.$xobjets.'>>' : '';

        for ($i = 0; $i < $nombrePages; $i++) {
            $objets[$premierePage + $i] = sprintf(
                '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 %.2f %.2f] '
                .'/Resources << /Font << /F1 3 0 R /F2 4 0 R >>%s >> /Contents %d 0 R >>',
                $this->largeurPage(),
                $this->hauteurPage(),
                $ressourcesImages,
                $premierContenu + $i,
            );

            $contenu = $this->pages[$i];
            $objets[$premierContenu + $i] = '<< /Length '.strlen($contenu)." >>\nstream\n".$contenu.'endstream';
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

        $pdf .= "xref\n0 ".$total."\n0000000000 65535 f \n";

        for ($numero = 1; $numero < $total; $numero++) {
            $pdf .= sprintf("%010d 00000 n \n", $positions[$numero]);
        }

        return $pdf.'trailer'."\n".'<< /Size '.$total.' /Root 1 0 R >>'."\nstartxref\n".$debutXref."\n%%EOF";
    }

    // ------------------------------------------------------------------ métriques

    /** @return array<int, int> */
    protected static function metriques(): array
    {
        static $table = null;

        if ($table === null) {
            $table = array_fill(0, 256, 556);
            foreach (self::LARGEURS_HELVETICA as $code => $largeur) {
                $table[$code] = $largeur;
            }
        }

        return $table;
    }

    /** @return array<int, int> */
    protected static function metriquesGras(): array
    {
        static $table = null;

        if ($table === null) {
            // Helvetica-Bold est globalement plus large ; faute de table
            // complète, un facteur suffit pour la coupe des lignes.
            $table = array_map(fn (int $l) => (int) round($l * 1.06), self::metriques());
        }

        return $table;
    }

    private const LARGEURS_HELVETICA = [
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
}
