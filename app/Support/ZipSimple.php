<?php

namespace App\Support;

/**
 * Archive ZIP écrite en mémoire, sans l'extension `zip` de PHP.
 *
 * Elle sert de conteneur aux fichiers Excel (.xlsx), qui sont des archives
 * ZIP de fichiers XML. L'extension `zip` n'est pas garantie sur tous les
 * serveurs ni sur tous les postes de développement, alors que `zlib` (pour
 * compresser) l'est partout. Le format n'utilise ici que le strict nécessaire :
 * en-têtes locaux, répertoire central, fin de répertoire. Pas de ZIP64, ce qui
 * limite à 4 Go : très au-delà d'une liste de participants.
 */
class ZipSimple
{
    /** @var list<array{nom: string, crc: int, taille: int, compresse: int, methode: int, position: int}> */
    private array $entrees = [];

    private string $donnees = '';

    public function ajouter(string $nom, string $contenu): void
    {
        $nom = str_replace('\\', '/', $nom);
        $crc = crc32($contenu);
        $compresse = gzdeflate($contenu, 6);
        $methode = 8;

        // Un contenu déjà compressé (image PNG) grossirait : il part tel quel.
        if ($compresse === false || strlen($compresse) >= strlen($contenu)) {
            $compresse = $contenu;
            $methode = 0;
        }

        [$heure, $date] = $this->horodatageDos();
        $position = strlen($this->donnees);

        $this->donnees .= pack('VvvvvvVVVvv', 0x04034B50, 20, 0x0800, $methode, $heure, $date,
            $crc, strlen($compresse), strlen($contenu), strlen($nom), 0).$nom.$compresse;

        $this->entrees[] = [
            'nom' => $nom,
            'crc' => $crc,
            'taille' => strlen($contenu),
            'compresse' => strlen($compresse),
            'methode' => $methode,
            'position' => $position,
            'heure' => $heure,
            'date' => $date,
        ];
    }

    public function contenu(): string
    {
        $repertoire = '';

        foreach ($this->entrees as $e) {
            // Système d'origine Unix (3) et droits 0644 : un fichier se déclarant
            // MS-DOS fait poser par certains extracteurs des noms à antislash.
            $repertoire .= pack('VvvvvvvVVVvvvvvVV', 0x02014B50, (3 << 8) | 20, 20, 0x0800, $e['methode'],
                $e['heure'], $e['date'], $e['crc'], $e['compresse'], $e['taille'], strlen($e['nom']),
                0, 0, 0, 0, (0100644 << 16), $e['position']).$e['nom'];
        }

        return $this->donnees.$repertoire.pack('VvvvvVVv', 0x06054B50, 0, 0, count($this->entrees),
            count($this->entrees), strlen($repertoire), strlen($this->donnees), 0);
    }

    /** @return array{0: int, 1: int} heure et date au format MS-DOS */
    private function horodatageDos(): array
    {
        $t = getdate();

        return [
            ($t['hours'] << 11) | ($t['minutes'] << 5) | intdiv($t['seconds'], 2),
            (max(0, $t['year'] - 1980) << 9) | ($t['mon'] << 5) | $t['mday'],
        ];
    }
}
