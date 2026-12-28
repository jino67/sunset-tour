<?php

namespace App\Support;

/**
 * Classeur Excel (.xlsx) d'une seule feuille, écrit à la main.
 *
 * Même raison que pour les PDF ({@see PdfBase}) : le site se déploie sans
 * Composer, et PhpSpreadsheet pèse plusieurs mégaoctets pour produire ici un
 * tableau. Le format OOXML minimal tient en six fichiers XML dans une archive
 * ZIP ({@see ZipSimple}).
 *
 * Ce que la classe sait faire : des lignes de texte ou de nombres, quelques
 * styles (titre, en-tête de tableau, ligne discrète, ligne mise en avant,
 * case d'émargement), des largeurs de colonnes, des cellules fusionnées, une
 * ligne d'en-tête figée, et une image (le logo) en haut à gauche.
 *
 * Les textes sont écrits en « inline strings » : pas de table de chaînes
 * partagées à tenir, Excel et LibreOffice les lisent sans difficulté.
 */
class XlsxSimple
{
    public const NORMAL = 0;

    public const TITRE = 1;

    public const SOUS_TITRE = 2;

    public const EN_TETE = 3;

    public const DISCRET = 4;

    public const ENFANT = 5;

    public const EMARGEMENT = 6;

    public const GRAS = 7;

    /** @var list<array{cellules: list<mixed>, style: int, hauteur: ?float}> */
    private array $lignes = [];

    /** @var list<float> */
    private array $largeurs = [];

    /** @var list<string> plages fusionnées, ex. « A1:F1 » */
    private array $fusions = [];

    private ?int $ligneFigee = null;

    private ?array $image = null;

    public function __construct(private string $nomFeuille = 'Feuille 1')
    {
        // Excel refuse certains caractères et plus de 31 caractères dans un nom de feuille.
        $this->nomFeuille = mb_substr(str_replace(['\\', '/', '?', '*', '[', ']', ':'], ' ', $nomFeuille), 0, 31) ?: 'Feuille 1';
    }

    /** @param list<float> $largeurs largeur de chaque colonne, en caractères */
    public function largeurs(array $largeurs): static
    {
        $this->largeurs = $largeurs;

        return $this;
    }

    /**
     * @param  list<mixed>  $cellules  une valeur par colonne ; un tableau
     *                                 ['valeur' => …, 'style' => …] pour un style de cellule.
     * @return int numéro (base 1) de la ligne ajoutée
     */
    public function ligne(array $cellules, int $style = self::NORMAL, ?float $hauteur = null): int
    {
        $this->lignes[] = ['cellules' => $cellules, 'style' => $style, 'hauteur' => $hauteur];

        return count($this->lignes);
    }

    public function ligneVide(): int
    {
        return $this->ligne([]);
    }

    public function fusionner(int $ligne, int $premiereColonne, int $derniereColonne): static
    {
        $this->fusions[] = self::colonne($premiereColonne).$ligne.':'.self::colonne($derniereColonne).$ligne;

        return $this;
    }

    /** Fige les lignes jusqu'à celle-ci incluse (l'en-tête reste visible en défilant). */
    public function figerJusqua(int $ligne): static
    {
        $this->ligneFigee = $ligne;

        return $this;
    }

    /** Image PNG posée en haut à gauche, sur la hauteur donnée en pixels. */
    public function image(string $png, int $largeurPx, int $hauteurPx): static
    {
        $this->image = ['png' => $png, 'l' => $largeurPx, 'h' => $hauteurPx];

        return $this;
    }

    public function rendre(): string
    {
        $zip = new ZipSimple;

        $zip->ajouter('[Content_Types].xml', $this->typesContenu());
        $zip->ajouter('_rels/.rels', $this->xml('<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            .'</Relationships>'));
        $zip->ajouter('xl/workbook.xml', $this->xml('<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            .'<sheets><sheet name="'.$this->e($this->nomFeuille).'" sheetId="1" r:id="rId1"/></sheets></workbook>'));
        $zip->ajouter('xl/_rels/workbook.xml.rels', $this->xml('<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            .'<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            .'</Relationships>'));
        $zip->ajouter('xl/styles.xml', $this->styles());
        $zip->ajouter('xl/worksheets/sheet1.xml', $this->feuille());

        if ($this->image) {
            $zip->ajouter('xl/worksheets/_rels/sheet1.xml.rels', $this->xml('<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
                .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/drawing" Target="../drawings/drawing1.xml"/>'
                .'</Relationships>'));
            $zip->ajouter('xl/drawings/drawing1.xml', $this->dessin());
            $zip->ajouter('xl/drawings/_rels/drawing1.xml.rels', $this->xml('<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
                .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/image" Target="../media/image1.png"/>'
                .'</Relationships>'));
            $zip->ajouter('xl/media/image1.png', $this->image['png']);
        }

        return $zip->contenu();
    }

    /** Numéro de colonne (base 1) vers lettres : 1 → A, 27 → AA. */
    public static function colonne(int $numero): string
    {
        $lettres = '';
        while ($numero > 0) {
            $reste = ($numero - 1) % 26;
            $lettres = chr(65 + $reste).$lettres;
            $numero = intdiv($numero - 1, 26);
        }

        return $lettres;
    }

    // ------------------------------------------------------------------ parties

    private function typesContenu(): string
    {
        return $this->xml('<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            .'<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            .'<Default Extension="xml" ContentType="application/xml"/>'
            .'<Default Extension="png" ContentType="image/png"/>'
            .'<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            .'<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            .'<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            .($this->image ? '<Override PartName="/xl/drawings/drawing1.xml" ContentType="application/vnd.openxmlformats-officedocument.drawing+xml"/>' : '')
            .'</Types>');
    }

    /**
     * Les styles sont indexés dans l'ordre des constantes de la classe :
     * l'attribut s="N" d'une cellule renvoie au N-ième <xf>.
     */
    private function styles(): string
    {
        $polices = '<fonts count="5">'
            .'<font><sz val="10"/><name val="Calibri"/></font>'
            .'<font><b/><sz val="16"/><name val="Calibri"/></font>'
            .'<font><sz val="10"/><color rgb="FF666666"/><name val="Calibri"/></font>'
            .'<font><b/><sz val="10"/><color rgb="FF121212"/><name val="Calibri"/></font>'
            .'<font><i/><sz val="10"/><color rgb="FF444444"/><name val="Calibri"/></font>'
            .'</fonts>';

        $remplissages = '<fills count="4">'
            .'<fill><patternFill patternType="none"/></fill>'
            .'<fill><patternFill patternType="gray125"/></fill>'
            .'<fill><patternFill patternType="solid"><fgColor rgb="FFFFC300"/><bgColor indexed="64"/></patternFill></fill>'
            .'<fill><patternFill patternType="solid"><fgColor rgb="FFF6F4EE"/><bgColor indexed="64"/></patternFill></fill>'
            .'</fills>';

        $bordures = '<borders count="2">'
            .'<border><left/><right/><top/><bottom/><diagonal/></border>'
            .'<border><left style="thin"><color rgb="FFBBBBBB"/></left><right style="thin"><color rgb="FFBBBBBB"/></right>'
            .'<top style="thin"><color rgb="FFBBBBBB"/></top><bottom style="thin"><color rgb="FFBBBBBB"/></bottom><diagonal/></border>'
            .'</borders>';

        $alignement = '<alignment vertical="center" wrapText="1"/>';

        // Ordre = constantes NORMAL, TITRE, SOUS_TITRE, EN_TETE, DISCRET, ENFANT, EMARGEMENT, GRAS.
        $formats = '<cellXfs count="8">'
            .'<xf numFmtId="0" fontId="0" fillId="0" borderId="1" applyBorder="1" applyAlignment="1">'.$alignement.'</xf>'
            .'<xf numFmtId="0" fontId="1" fillId="0" borderId="0" applyFont="1"/>'
            .'<xf numFmtId="0" fontId="2" fillId="0" borderId="0" applyFont="1"/>'
            .'<xf numFmtId="0" fontId="3" fillId="2" borderId="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1">'.$alignement.'</xf>'
            .'<xf numFmtId="0" fontId="2" fillId="0" borderId="1" applyFont="1" applyBorder="1" applyAlignment="1">'.$alignement.'</xf>'
            .'<xf numFmtId="0" fontId="4" fillId="3" borderId="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1">'.$alignement.'</xf>'
            .'<xf numFmtId="0" fontId="0" fillId="0" borderId="1" applyBorder="1"/>'
            .'<xf numFmtId="0" fontId="3" fillId="0" borderId="0" applyFont="1"/>'
            .'</cellXfs>';

        return $this->xml('<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            .$polices.$remplissages.$bordures
            .'<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            .$formats
            .'<cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles>'
            .'</styleSheet>');
    }

    private function feuille(): string
    {
        $vue = '<sheetViews><sheetView workbookViewId="0"'.($this->ligneFigee ? '' : '/>');
        if ($this->ligneFigee) {
            $vue .= '><pane ySplit="'.$this->ligneFigee.'" topLeftCell="A'.($this->ligneFigee + 1).'" activePane="bottomLeft" state="frozen"/></sheetView>';
        }
        $vue .= '</sheetViews>';

        $colonnes = '';
        if ($this->largeurs) {
            $colonnes = '<cols>';
            foreach ($this->largeurs as $i => $largeur) {
                $colonnes .= sprintf('<col min="%1$d" max="%1$d" width="%2$.1f" customWidth="1"/>', $i + 1, $largeur);
            }
            $colonnes .= '</cols>';
        }

        $donnees = '<sheetData>';
        foreach ($this->lignes as $i => $ligne) {
            $numero = $i + 1;
            $donnees .= '<row r="'.$numero.'"'.($ligne['hauteur'] ? sprintf(' ht="%.1f" customHeight="1"', $ligne['hauteur']) : '').'>';

            foreach ($ligne['cellules'] as $j => $cellule) {
                $style = $ligne['style'];
                if (is_array($cellule)) {
                    $style = $cellule['style'] ?? $style;
                    $cellule = $cellule['valeur'] ?? null;
                }

                $ref = self::colonne($j + 1).$numero;

                if ($cellule === null || $cellule === '') {
                    $donnees .= '<c r="'.$ref.'" s="'.$style.'"/>';
                } elseif (is_int($cellule) || is_float($cellule)) {
                    $donnees .= '<c r="'.$ref.'" s="'.$style.'"><v>'.$cellule.'</v></c>';
                } else {
                    $donnees .= '<c r="'.$ref.'" s="'.$style.'" t="inlineStr"><is><t xml:space="preserve">'
                        .$this->e((string) $cellule).'</t></is></c>';
                }
            }

            $donnees .= '</row>';
        }
        $donnees .= '</sheetData>';

        $fusions = $this->fusions
            ? '<mergeCells count="'.count($this->fusions).'">'
                .implode('', array_map(fn ($f) => '<mergeCell ref="'.$f.'"/>', $this->fusions)).'</mergeCells>'
            : '';

        return $this->xml('<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            .$vue.'<sheetFormatPr defaultRowHeight="15"/>'.$colonnes.$donnees.$fusions
            .'<pageMargins left="0.4" right="0.4" top="0.5" bottom="0.5" header="0.3" footer="0.3"/>'
            .'<pageSetup orientation="landscape" paperSize="9" fitToWidth="1" fitToHeight="0"/>'
            .($this->image ? '<drawing r:id="rId1"/>' : '')
            .'</worksheet>');
    }

    private function dessin(): string
    {
        // EMU : 9525 par pixel à 96 ppp.
        $cx = $this->image['l'] * 9525;
        $cy = $this->image['h'] * 9525;

        return $this->xml('<xdr:wsDr xmlns:xdr="http://schemas.openxmlformats.org/drawingml/2006/spreadsheetDrawing" xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            .'<xdr:oneCellAnchor><xdr:from><xdr:col>0</xdr:col><xdr:colOff>0</xdr:colOff><xdr:row>0</xdr:row><xdr:rowOff>0</xdr:rowOff></xdr:from>'
            .'<xdr:ext cx="'.$cx.'" cy="'.$cy.'"/>'
            .'<xdr:pic><xdr:nvPicPr><xdr:cNvPr id="2" name="Logo"/><xdr:cNvPicPr><a:picLocks noChangeAspect="1"/></xdr:cNvPicPr></xdr:nvPicPr>'
            .'<xdr:blipFill><a:blip r:embed="rId1"/><a:stretch><a:fillRect/></a:stretch></xdr:blipFill>'
            .'<xdr:spPr><a:xfrm><a:off x="0" y="0"/><a:ext cx="'.$cx.'" cy="'.$cy.'"/></a:xfrm><a:prstGeom prst="rect"><a:avLst/></a:prstGeom></xdr:spPr>'
            .'</xdr:pic><xdr:clientData/></xdr:oneCellAnchor></xdr:wsDr>');
    }

    private function xml(string $corps): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'."\n".$corps;
    }

    /** Échappe le texte et retire les caractères de contrôle, interdits en XML. */
    private function e(string $texte): string
    {
        $texte = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', $texte) ?? '';

        return htmlspecialchars($texte, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }
}
