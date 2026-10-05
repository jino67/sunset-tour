<?php

namespace App\Services;

use BaconQrCode\Common\ErrorCorrectionLevel;
use BaconQrCode\Encoder\Encoder;

/**
 * Génère les QR codes des billets.
 *
 * L'encodage (choix de version, correction d'erreurs Reed-Solomon, masquage)
 * vient de `bacon/bacon-qr-code`. Le rendu, lui, est fait ici en GD : la
 * librairie ne sait produire du bitmap qu'avec Imagick, absent du mutualisé
 * LWS, alors que GD y est présent et sert déjà aux photos et aux albums.
 */
class QrCodeService
{
    /**
     * Zone de silence autour du symbole, en modules. Quatre est le minimum
     * imposé par la norme ISO/IEC 18004 : en dessous, beaucoup de lecteurs
     * ne trouvent plus les repères de position.
     */
    public const MARGE_MODULES = 4;

    public function disponible(): bool
    {
        return class_exists(Encoder::class) && function_exists('imagecreatetruecolor');
    }

    /**
     * PNG binaire du QR code.
     *
     * @param  int  $taille  Côté visé en pixels. La taille réelle est arrondie au
     *                       multiple de modules le plus proche en dessous : un QR
     *                       dont les modules tombent sur des demi-pixels devient
     *                       flou et cesse d'être lu de façon fiable.
     */
    public function png(string $contenu, int $taille = 520): string
    {
        $matrice = Encoder::encode($contenu, ErrorCorrectionLevel::M())->getMatrix();

        $modules = $matrice->getWidth();
        $total = $modules + 2 * self::MARGE_MODULES;
        $cote = max(1, intdiv($taille, $total));
        $pixels = $total * $cote;

        $image = imagecreatetruecolor($pixels, $pixels);
        $blanc = imagecolorallocate($image, 255, 255, 255);
        $noir = imagecolorallocate($image, 0, 0, 0);

        imagefilledrectangle($image, 0, 0, $pixels - 1, $pixels - 1, $blanc);

        for ($y = 0; $y < $modules; $y++) {
            for ($x = 0; $x < $modules; $x++) {
                if ($matrice->get($x, $y) !== 1) {
                    continue;
                }

                $gauche = ($x + self::MARGE_MODULES) * $cote;
                $haut = ($y + self::MARGE_MODULES) * $cote;
                imagefilledrectangle($image, $gauche, $haut, $gauche + $cote - 1, $haut + $cote - 1, $noir);
            }
        }

        ob_start();
        imagepng($image, null, 9);
        $binaire = ob_get_clean();
        imagedestroy($image);

        return (string) $binaire;
    }

    /** Variante `data:` pour un affichage direct en HTML (back-office, billet). */
    public function dataUri(string $contenu, int $taille = 520): string
    {
        return 'data:image/png;base64,'.base64_encode($this->png($contenu, $taille));
    }
}
