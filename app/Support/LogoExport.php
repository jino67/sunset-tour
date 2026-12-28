<?php

namespace App\Support;

/**
 * Logo Sunset Tour prêt à poser dans un export (PDF ou Excel).
 *
 * Le fichier `logo.png` du site est en réalité encodé en WebP, avec
 * transparence. Un PDF écrit à la main n'embarque simplement que du JPEG, qui
 * n'a pas de transparence : le logo est donc posé sur fond blanc, ce qui est
 * le fond de la page. Excel, lui, reçoit un vrai PNG.
 *
 * Rend null si le fichier manque ou si GD ne sait pas le lire : l'export sort
 * alors sans logo plutôt que d'échouer.
 */
class LogoExport
{
    /** @return array{donnees: string, l: int, h: int}|null */
    public static function jpeg(int $cote = 240): ?array
    {
        return self::produire($cote, fn ($image) => imagejpeg($image, null, 88));
    }

    /** @return array{donnees: string, l: int, h: int}|null */
    public static function png(int $cote = 160): ?array
    {
        return self::produire($cote, fn ($image) => imagepng($image, null, 9));
    }

    private static function produire(int $cote, callable $encoder): ?array
    {
        $fichier = public_path('media/images/logo.png');

        if (! is_file($fichier) || ! function_exists('imagecreatefromstring')) {
            return null;
        }

        $source = @imagecreatefromstring((string) file_get_contents($fichier));
        if (! $source) {
            return null;
        }

        $l = imagesx($source);
        $h = imagesy($source);
        $echelle = min(1, $cote / max($l, $h));
        $nl = max(1, (int) round($l * $echelle));
        $nh = max(1, (int) round($h * $echelle));

        $cible = imagecreatetruecolor($nl, $nh);
        imagefill($cible, 0, 0, imagecolorallocate($cible, 255, 255, 255));
        imagecopyresampled($cible, $source, 0, 0, 0, 0, $nl, $nh, $l, $h);

        ob_start();
        $encoder($cible);
        $donnees = (string) ob_get_clean();

        imagedestroy($source);
        imagedestroy($cible);

        return $donnees !== '' ? ['donnees' => $donnees, 'l' => $nl, 'h' => $nh] : null;
    }
}
