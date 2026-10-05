<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Album;
use App\Models\Croisiere;
use App\Models\Photo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AlbumController extends Controller
{
    /**
     * Galerie logique des photos de participants (distincte des galeries
     * curées 'vie-a-bord' / 'privatisation', qui n'ont pas d'album_id).
     */
    private const GALERIE = 'souvenirs';

    private const MAX_FULL = 2048;   // côté le plus long de la version web/téléchargeable

    private const MAX_THUMB = 600;   // côté le plus long de la vignette de grille

    public function index(): View
    {
        $albums = Album::withCount('photos')
            ->orderBy('ordre')
            ->orderByDesc('date_evenement')
            ->orderByDesc('id')
            ->get();

        return view('admin.albums.index', compact('albums'));
    }

    public function create(): View
    {
        return view('admin.albums.create', ['croisieres' => $this->croisieres()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $album = Album::create($this->validated($request));

        return redirect()->route('admin.albums.edit', $album)
            ->with('status', 'Album créé. Ajoutez maintenant les photos.');
    }

    public function edit(Album $album): View
    {
        $album->load('photos');

        return view('admin.albums.edit', [
            'album' => $album,
            'croisieres' => $this->croisieres(),
        ]);
    }

    public function update(Request $request, Album $album): RedirectResponse
    {
        $album->update($this->validated($request));

        return redirect()->route('admin.albums.edit', $album)->with('status', 'Album mis à jour.');
    }

    public function destroy(Album $album): RedirectResponse
    {
        foreach ($album->photos as $photo) {
            $this->deletePhotoFiles($photo);
            $photo->delete();
        }

        @rmdir(public_path('media/images/souvenirs/'.$album->id));
        $album->delete();

        return redirect()->route('admin.albums.index')->with('status', 'Album supprimé.');
    }

    /**
     * Upload d'UNE photo (appelé en AJAX, une requête par fichier pour ne pas
     * buter sur les limites PHP d'upload multiple de l'hébergement mutualisé).
     */
    public function storePhoto(Request $request, Album $album): JsonResponse
    {
        $request->validate([
            'photo' => ['required', 'file', 'mimes:jpeg,jpg,png,webp', 'max:15360'],
        ]);

        try {
            $result = $this->processAndStore($request->file('photo'), $album->id);
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        $photo = Photo::create([
            'album_id' => $album->id,
            'galerie' => self::GALERIE,
            'image' => $result['image'],
            'format' => $result['format'],
            'ordre' => (int) $album->photos()->max('ordre') + 1,
            'actif' => true,
        ]);

        return response()->json([
            'id' => $photo->id,
            'thumb' => asset('media/images/'.$photo->vignette()),
            'delete_url' => route('admin.albums.photos.destroy', [$album, $photo]),
            'cover_url' => route('admin.albums.couverture', [$album, $photo]),
        ]);
    }

    public function destroyPhoto(Album $album, Photo $photo): JsonResponse
    {
        abort_unless($photo->album_id === $album->id, 404);

        $this->deletePhotoFiles($photo);

        if ($album->couverture === $photo->image) {
            $album->update(['couverture' => null]);
        }

        $photo->delete();

        return response()->json(['ok' => true]);
    }

    public function setCover(Album $album, Photo $photo): JsonResponse
    {
        abort_unless($photo->album_id === $album->id, 404);

        $album->update(['couverture' => $photo->image]);

        return response()->json(['ok' => true]);
    }

    /**
     * Génère (ou régénère) le lien de partage privé de l'album.
     */
    public function genererLien(Album $album): RedirectResponse
    {
        $album->update(['partage_token' => Str::random(40)]);

        return redirect()->route('admin.albums.edit', $album)->with('status', 'Lien de partage généré. Copiez-le et envoyez-le au client.');
    }

    /**
     * Désactive le lien de partage privé (il ne fonctionnera plus).
     */
    public function revoquerLien(Album $album): RedirectResponse
    {
        $album->update(['partage_token' => null]);

        return redirect()->route('admin.albums.edit', $album)->with('status', 'Lien de partage désactivé.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'titre' => ['required', 'string', 'max:160'],
            'date_evenement' => ['nullable', 'date'],
            'description' => ['nullable', 'string', 'max:2000'],
            'croisiere_id' => ['nullable', 'exists:croisieres,id'],
            'ordre' => ['required', 'integer', 'min:0'],
        ]);

        $data['publie'] = $request->boolean('publie');

        return $data;
    }

    private function croisieres()
    {
        return Croisiere::orderByDesc('date_heure')->get(['id', 'titre', 'date_heure']);
    }

    /**
     * Redimensionne et ré-encode la photo en JPEG (version web 2048px +
     * vignette 600px) via GD. Renvoie le chemin relatif et l'orientation.
     */
    private function processAndStore(UploadedFile $file, int $albumId): array
    {
        $dir = public_path('media/images/souvenirs/'.$albumId);
        if (! is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }

        $base = Str::random(12);
        $fullRel = "souvenirs/{$albumId}/{$base}.jpg";
        $thumbRel = "souvenirs/{$albumId}/{$base}-thumb.jpg";

        // Repli si GD indisponible : on déplace l'original tel quel (rare sur LWS).
        if (! function_exists('imagecreatefromstring')) {
            $file->move($dir, $base.'.jpg');
            @copy(public_path('media/images/'.$fullRel), public_path('media/images/'.$thumbRel));

            return ['image' => $fullRel, 'format' => 'paysage'];
        }

        $src = @imagecreatefromstring(file_get_contents($file->getRealPath()));
        if ($src === false) {
            throw new \RuntimeException('Format image non pris en charge (convertissez la photo en JPG).');
        }

        $src = $this->applyExifOrientation($src, $file->getRealPath());

        $w = imagesx($src);
        $h = imagesy($src);

        $full = $this->resized($src, $w, $h, self::MAX_FULL);
        imagejpeg($full, public_path('media/images/'.$fullRel), 82);
        imagedestroy($full);

        $thumb = $this->resized($src, $w, $h, self::MAX_THUMB);
        imagejpeg($thumb, public_path('media/images/'.$thumbRel), 75);
        imagedestroy($thumb);

        imagedestroy($src);

        return [
            'image' => $fullRel,
            'format' => $h > $w ? 'portrait' : 'paysage',
        ];
    }

    /**
     * Renvoie une NOUVELLE image mise à l'échelle (jamais agrandie), sur fond
     * blanc (évite le noir si l'original PNG a de la transparence).
     */
    private function resized(\GdImage $src, int $w, int $h, int $max): \GdImage
    {
        $scale = min(1, $max / max($w, $h));
        $nw = max(1, (int) round($w * $scale));
        $nh = max(1, (int) round($h * $scale));

        $dst = imagecreatetruecolor($nw, $nh);
        $white = imagecolorallocate($dst, 255, 255, 255);
        imagefilledrectangle($dst, 0, 0, $nw, $nh, $white);
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $nw, $nh, $w, $h);

        return $dst;
    }

    /**
     * Corrige l'orientation d'après l'EXIF (photos prises au téléphone).
     */
    private function applyExifOrientation(\GdImage $img, string $path): \GdImage
    {
        if (! function_exists('exif_read_data')) {
            return $img;
        }

        try {
            $exif = @exif_read_data($path);
        } catch (\Throwable $e) {
            return $img;
        }

        $orientation = $exif['Orientation'] ?? 0;
        $angle = match ($orientation) {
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

    private function deletePhotoFiles(Photo $photo): void
    {
        @unlink(public_path('media/images/'.$photo->image));
        @unlink(public_path('media/images/'.Str::replaceLast('.jpg', '-thumb.jpg', $photo->image)));
    }
}
