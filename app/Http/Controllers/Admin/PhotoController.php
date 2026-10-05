<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Photo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PhotoController extends Controller
{
    /**
     * Galeries gérables et leur libellé lisible.
     */
    public const GALERIES = [
        'vie-a-bord' => 'Vie à bord',
        'privatisation' => 'Privatisation',
    ];

    public function index(Request $request): View
    {
        $galerie = $request->input('galerie');

        $photos = Photo::query()
            ->whereNull('album_id')
            ->when(array_key_exists($galerie, self::GALERIES), fn ($q) => $q->where('galerie', $galerie))
            ->orderBy('galerie')
            ->orderBy('ordre')
            ->orderBy('id')
            ->get();

        return view('admin.photos.index', [
            'photos' => $photos,
            'galeries' => self::GALERIES,
            'galerieActive' => array_key_exists($galerie, self::GALERIES) ? $galerie : null,
        ]);
    }

    public function create(): View
    {
        return view('admin.photos.create', ['galeries' => self::GALERIES]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['image'] = $this->storeImage($request);

        Photo::create($data);

        return redirect()->route('admin.photos.index', ['galerie' => $data['galerie']])->with('status', 'Photo ajoutée à la galerie.');
    }

    public function edit(Photo $photo): View
    {
        return view('admin.photos.edit', ['photo' => $photo, 'galeries' => self::GALERIES]);
    }

    public function update(Request $request, Photo $photo): RedirectResponse
    {
        $data = $this->validated($request, imageRequired: false);

        if ($request->hasFile('image')) {
            $data['image'] = $this->storeImage($request);
        }

        $photo->update($data);

        return redirect()->route('admin.photos.index', ['galerie' => $photo->galerie])->with('status', 'Photo mise à jour.');
    }

    public function destroy(Photo $photo): RedirectResponse
    {
        $galerie = $photo->galerie;
        $photo->delete();

        return redirect()->route('admin.photos.index', ['galerie' => $galerie])->with('status', 'Photo supprimée.');
    }

    private function validated(Request $request, bool $imageRequired = true): array
    {
        $data = $request->validate([
            'galerie' => ['required', 'string', 'in:'.implode(',', array_keys(self::GALERIES))],
            'legende' => ['nullable', 'string', 'max:255'],
            'format' => ['required', 'in:portrait,paysage'],
            'ordre' => ['required', 'integer', 'min:0'],
            'image' => [$imageRequired ? 'required' : 'nullable', 'image', 'max:8192'],
        ]);

        unset($data['image']);

        $data['actif'] = $request->boolean('actif');

        return $data;
    }

    private function storeImage(Request $request): string
    {
        $file = $request->file('image');
        $filename = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)).'-'.Str::random(6).'.'.$file->getClientOriginalExtension();
        $file->move(public_path('media/images/galerie'), $filename);

        return "galerie/{$filename}";
    }
}
