<?php

namespace App\Support;

use ZipArchive;

/**
 * Rend le guide d'utilisation en document Word (.docx).
 *
 * Un .docx est une archive ZIP de fichiers XML. On l'écrit directement plutôt
 * que d'embarquer PhpWord : la mise en forme tient en quelques styles, et le
 * site se déploie sans accès Composer.
 *
 * Les quatre pièces produites sont le minimum qu'attend Word : la liste des
 * types de contenu, la relation vers le document principal, le document
 * lui-même et sa feuille de styles.
 */
class GuideDocx
{
    private const NAVY = '000814';

    private const OR_SOMBRE = '8A5F00';

    private const ENCRE = '21292F';

    private const DISCRET = '6B7680';

    /** Largeur utile en twips : A4 (11906) moins les deux marges de 1418. */
    private const LARGEUR_UTILE = 9070;

    /** @param list<array<string, mixed>> $blocs */
    public function rendre(string $titre, string $sousTitre, array $blocs, string $destination): void
    {
        $corps = $this->couverture($titre, $sousTitre);

        foreach ($blocs as $bloc) {
            $corps .= match ($bloc['type']) {
                'section' => $this->titreNiveau($bloc['titre'], 1),
                'soustitre' => $this->titreNiveau($bloc['titre'], 2),
                'texte' => $this->paragraphe($bloc['contenu']),
                'liste' => $this->liste($bloc['items'], false),
                'etapes' => $this->liste($bloc['items'], true),
                'tableau' => $this->tableau($bloc['entetes'], $bloc['lignes'], $bloc['largeurs'] ?? null),
                'encadre' => $this->encadre($bloc['titre'], $bloc['contenu']),
                default => '',
            };
        }

        $this->ecrireArchive($destination, $corps);
    }

    // ------------------------------------------------------------------ blocs

    private function couverture(string $titre, string $sousTitre): string
    {
        return $this->p($titre, ['taille' => 56, 'gras' => true, 'couleur' => self::NAVY, 'apres' => 120])
            .$this->p($sousTitre, ['taille' => 26, 'couleur' => self::DISCRET, 'apres' => 80])
            .$this->p(
                'Croisières lagunaires · Abidjan, Assinie, Jacqueville · Édition du '
                    .now()->translatedFormat('j F Y'),
                ['taille' => 18, 'couleur' => self::DISCRET, 'apres' => 400],
            );
    }

    private function titreNiveau(string $texte, int $niveau): string
    {
        return $this->p($texte, [
            'taille' => $niveau === 1 ? 32 : 24,
            'gras' => true,
            'couleur' => $niveau === 1 ? self::NAVY : self::OR_SOMBRE,
            'avant' => $niveau === 1 ? 400 : 280,
            'apres' => 140,
            'bordure' => $niveau === 1,
        ]);
    }

    private function paragraphe(string $texte): string
    {
        return $this->p($texte, ['taille' => 21, 'couleur' => self::ENCRE, 'apres' => 140]);
    }

    /** @param list<string> $items */
    private function liste(array $items, bool $numerotee): string
    {
        $xml = '';

        foreach ($items as $index => $item) {
            $puce = $numerotee ? ($index + 1).'.  ' : '•  ';
            $xml .= $this->p($puce.$item, [
                'taille' => 21,
                'couleur' => self::ENCRE,
                'retrait' => 360,
                'apres' => 80,
            ]);
        }

        return $xml;
    }

    private function encadre(string $titre, string $contenu): string
    {
        // Word n'a pas d'encadré simple : un tableau d'une cellule au fond
        // crème fait le même effet et reste modifiable.
        return '<w:tbl>'
            .'<w:tblPr><w:tblW w:w="5000" w:type="pct"/>'
            .'<w:tblBorders>'
            .'<w:left w:val="single" w:sz="18" w:color="FFC300"/>'
            .'<w:top w:val="nil"/><w:bottom w:val="nil"/><w:right w:val="nil"/>'
            .'</w:tblBorders>'
            .'<w:tblCellMar><w:left w:w="200" w:type="dxa"/><w:right w:w="200" w:type="dxa"/>'
            .'<w:top w:w="120" w:type="dxa"/><w:bottom w:w="120" w:type="dxa"/></w:tblCellMar>'
            .'</w:tblPr>'
            .'<w:tblGrid><w:gridCol w:w="'.self::LARGEUR_UTILE.'"/></w:tblGrid>'
            .'<w:tr><w:tc>'
            .'<w:tcPr><w:shd w:val="clear" w:fill="F9F3E2"/></w:tcPr>'
            .$this->p($titre, ['taille' => 20, 'gras' => true, 'couleur' => self::OR_SOMBRE, 'apres' => 60])
            .$this->p($contenu, ['taille' => 20, 'couleur' => self::ENCRE, 'apres' => 0])
            .'</w:tc></w:tr></w:tbl>'
            .$this->p('', ['taille' => 10, 'apres' => 120]);
    }

    /**
     * @param  list<string>  $entetes
     * @param  list<list<string>>  $lignes
     * @param  list<float>|null  $largeurs
     */
    private function tableau(array $entetes, array $lignes, ?array $largeurs): string
    {
        $nombre = count($entetes);
        $parts = $largeurs ?: array_fill(0, $nombre, 1 / $nombre);

        $xml = '<w:tbl><w:tblPr><w:tblW w:w="5000" w:type="pct"/>'
            .'<w:tblBorders>'
            .'<w:insideH w:val="single" w:sz="4" w:color="DCD8D0"/>'
            .'<w:bottom w:val="single" w:sz="4" w:color="DCD8D0"/>'
            .'</w:tblBorders>'
            .'<w:tblCellMar><w:left w:w="0" w:type="dxa"/><w:right w:w="160" w:type="dxa"/>'
            .'<w:top w:w="100" w:type="dxa"/><w:bottom w:w="100" w:type="dxa"/></w:tblCellMar>'
            .'</w:tblPr>';

        $xml .= '<w:tblGrid>';
        foreach ($parts as $part) {
            $xml .= '<w:gridCol w:w="'.(int) round($part * self::LARGEUR_UTILE).'"/>';
        }
        $xml .= '</w:tblGrid>';

        $xml .= '<w:tr><w:trPr><w:tblHeader/></w:trPr>';
        foreach ($entetes as $index => $entete) {
            $xml .= '<w:tc>'.$this->largeurCellule($parts[$index])
                .'<w:tcPr><w:tcBorders><w:bottom w:val="single" w:sz="12" w:color="FFC300"/></w:tcBorders></w:tcPr>'
                .$this->p(mb_strtoupper($entete), ['taille' => 16, 'gras' => true, 'couleur' => self::DISCRET, 'apres' => 40])
                .'</w:tc>';
        }
        $xml .= '</w:tr>';

        foreach ($lignes as $ligne) {
            $xml .= '<w:tr>';
            foreach ($ligne as $index => $valeur) {
                $xml .= '<w:tc>'.$this->largeurCellule($parts[$index] ?? (1 / $nombre))
                    .$this->p((string) $valeur, [
                        'taille' => 19,
                        'gras' => $index === 0,
                        'couleur' => $index === 0 ? self::NAVY : self::ENCRE,
                        'apres' => 40,
                    ])
                    .'</w:tc>';
            }
            $xml .= '</w:tr>';
        }

        return $xml.'</w:tbl>'.$this->p('', ['taille' => 10, 'apres' => 160]);
    }

    private function largeurCellule(float $part): string
    {
        return '<w:tcPr><w:tcW w:w="'.(int) round($part * 5000).'" w:type="pct"/></w:tcPr>';
    }

    // ------------------------------------------------------------------ primitives

    /** @param array<string, mixed> $options */
    private function p(string $texte, array $options = []): string
    {
        $taille = $options['taille'] ?? 21;          // demi-points
        $couleur = $options['couleur'] ?? self::ENCRE;

        $proprietes = '<w:spacing'
            .' w:before="'.(int) ($options['avant'] ?? 0).'"'
            .' w:after="'.(int) ($options['apres'] ?? 120).'"'
            .' w:line="276" w:lineRule="auto"/>';

        if (! empty($options['retrait'])) {
            $proprietes .= '<w:ind w:left="'.(int) $options['retrait'].'" w:hanging="200"/>';
        }

        if (! empty($options['bordure'])) {
            $proprietes .= '<w:pBdr><w:top w:val="single" w:sz="18" w:color="FFC300" w:space="6"/></w:pBdr>';
        }

        $format = '<w:rFonts w:ascii="Calibri" w:hAnsi="Calibri"/>'
            .'<w:sz w:val="'.$taille.'"/><w:szCs w:val="'.$taille.'"/>'
            .'<w:color w:val="'.$couleur.'"/>'
            .(! empty($options['gras']) ? '<w:b/>' : '');

        return '<w:p><w:pPr>'.$proprietes.'<w:rPr>'.$format.'</w:rPr></w:pPr>'
            .($texte === '' ? '' : '<w:r><w:rPr>'.$format.'</w:rPr><w:t xml:space="preserve">'
                .htmlspecialchars($texte, ENT_XML1 | ENT_QUOTES, 'UTF-8').'</w:t></w:r>')
            .'</w:p>';
    }

    private function ecrireArchive(string $destination, string $corps): void
    {
        if (file_exists($destination)) {
            unlink($destination);
        }

        $archive = new ZipArchive;
        if ($archive->open($destination, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException('Impossible de créer '.$destination);
        }

        $archive->addFromString('[Content_Types].xml',
            '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            .'<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            .'<Default Extension="xml" ContentType="application/xml"/>'
            .'<Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/>'
            .'</Types>');

        $archive->addFromString('_rels/.rels',
            '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/>'
            .'</Relationships>');

        $archive->addFromString('word/_rels/document.xml.rels',
            '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"/>');

        $archive->addFromString('word/document.xml',
            '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">'
            .'<w:body>'.$corps
            // Marges A4 généreuses : le guide se lit, il ne se remplit pas.
            .'<w:sectPr><w:pgSz w:w="11906" w:h="16838"/>'
            .'<w:pgMar w:top="1418" w:right="1418" w:bottom="1418" w:left="1418" w:header="709" w:footer="709"/>'
            .'</w:sectPr>'
            .'</w:body></w:document>');

        $archive->close();
    }
}
