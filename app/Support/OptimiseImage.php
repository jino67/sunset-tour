<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

/**
 * Optimisation d'image à l'upload via GD : redimensionne (jamais d'agrandissement),
 * corrige l'orientation EXIF et ré-encode en JPEG. Une seule version servie.
 */
trait OptimiseImage
{
    protected function stockerImageOptimisee(UploadedFile $file, string $sousDossier, int $max = 1600): string
    {
        $dir = public_path("media/images/{$sousDossier}");
        if (! is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }

        $base = Str::random(12);
        $rel = "{$sousDossier}/{$base}.jpg";
        $dest = public_path("media/images/{$rel}");

        // Repli si GD indisponible : on déplace l'original (rare sur LWS).
        if (! function_exists('imagecreatefromstring')) {
            $file->move($dir, $base.'.jpg');

            return $rel;
        }

        $src = @imagecreatefromstring(file_get_contents($file->getRealPath()));
        if ($src === false) {
            throw new \RuntimeException('Format image non pris en charge (convertissez la photo en JPG).');
        }

        $src = $this->corrigerOrientation($src, $file->getRealPath());

        $w = imagesx($src);
        $h = imagesy($src);
        $scale = min(1, $max / max($w, $h));
        $nw = max(1, (int) round($w * $scale));
        $nh = max(1, (int) round($h * $scale));

        $dst = imagecreatetruecolor($nw, $nh);
        $white = imagecolorallocate($dst, 255, 255, 255);
        imagefilledrectangle($dst, 0, 0, $nw, $nh, $white);
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $nw, $nh, $w, $h);
        imagejpeg($dst, $dest, 82);

        imagedestroy($dst);
        imagedestroy($src);

        return $rel;
    }

    protected function corrigerOrientation(\GdImage $img, string $path): \GdImage
    {
        if (! function_exists('exif_read_data')) {
            return $img;
        }

        try {
            $exif = @exif_read_data($path);
        } catch (\Throwable $e) {
            return $img;
        }

        $angle = match ($exif['Orientation'] ?? 0) {
            3 => 180,
            6 => -90,
            8 => 90,
            default => 0,
        };

        if ($angle !== 0) {
            $rotated = imagerotate($img, $angle, 0);
            if ($rotated !== false) {
                imagedestroy($img);
                $img = $rotated;
            }
        }

        return $img;
    }
}
