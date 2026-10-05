<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PageHero;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PageHeroController extends Controller
{
    public function index(): View
    {
        // On garantit l'existence des 3 lignes éditables, même si le seeder n'a pas tourné.
        $heros = collect(PageHero::PAGES)->map(fn ($label, $page) => PageHero::pour($page))->values();

        return view('admin.heros.index', ['heros' => $heros, 'labels' => PageHero::PAGES]);
    }

    public function edit(PageHero $hero): View
    {
        return view('admin.heros.edit', ['hero' => $hero, 'labels' => PageHero::PAGES]);
    }

    public function update(Request $request, PageHero $hero): RedirectResponse
    {
        $data = $request->validate([
            'eyebrow' => ['nullable', 'string', 'max:255'],
            'titre' => ['nullable', 'string', 'max:255'],
            'titre_accent' => ['nullable', 'string', 'max:255'],
            'sous_titre' => ['nullable', 'string', 'max:1000'],
            'image' => ['nullable', 'image', 'max:8192'],
            // Vidéo de fond du hero (Accueil) : mp4 uniquement, jusqu'à ~50 Mo
            // (dépend aussi de upload_max_filesize / post_max_size de PHP).
            'video' => ['nullable', 'file', 'mimetypes:video/mp4', 'max:51200'],
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $this->storeImage($request);
        } else {
            unset($data['image']);
        }

        if ($request->hasFile('video')) {
            $data['video'] = $this->storeVideo($request);
        } else {
            unset($data['video']);
        }

        $hero->update($data);

        return redirect()->route('admin.heros.index')->with('status', 'Bannière mise à jour.');
    }

    private function storeImage(Request $request): string
    {
        $file = $request->file('image');
        $filename = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)).'-'.Str::random(6).'.'.$file->getClientOriginalExtension();
        $file->move(public_path('media/images/heros'), $filename);

        return "heros/{$filename}";
    }

    private function storeVideo(Request $request): string
    {
        $file = $request->file('video');
        $filename = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)).'-'.Str::random(6).'.'.$file->getClientOriginalExtension();
        $file->move(public_path('media/video'), $filename);

        return "video/{$filename}";
    }
}
