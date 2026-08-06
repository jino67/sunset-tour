<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Offre;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class OffreController extends Controller
{
    public function index(): View
    {
        $offres = Offre::orderBy('ordre')->get();

        return view('admin.offres.index', compact('offres'));
    }

    public function create(): View
    {
        return view('admin.offres.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            $data['image'] = $this->storeImage($request);
        }

        Offre::create($data);

        return redirect()->route('admin.offres.index')->with('status', 'Offre créée.');
    }

    public function edit(Offre $offre): View
    {
        return view('admin.offres.edit', compact('offre'));
    }

    public function update(Request $request, Offre $offre): RedirectResponse
    {
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            $data['image'] = $this->storeImage($request);
        }

        $offre->update($data);

        return redirect()->route('admin.offres.index')->with('status', 'Offre mise à jour.');
    }

    public function destroy(Offre $offre): RedirectResponse
    {
        $offre->delete();

        return redirect()->route('admin.offres.index')->with('status', 'Offre supprimée.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'titre' => ['required', 'string', 'max:255'],
            'accroche' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'prix_a_partir_de' => ['required', 'integer', 'min:0'],
            'inclus' => ['nullable', 'string'],
            'ordre' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'max:8192'],
        ]);

        unset($data['image']);

        $data['inclus'] = collect(explode("\n", $data['inclus'] ?? ''))
            ->map(fn ($ligne) => trim($ligne))
            ->filter()
            ->values()
            ->all();

        $data['actif'] = $request->boolean('actif');

        return $data;
    }

    private function storeImage(Request $request): string
    {
        $file = $request->file('image');
        $filename = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)).'-'.Str::random(6).'.'.$file->getClientOriginalExtension();
        $file->move(public_path('media/images/offres'), $filename);

        return "offres/{$filename}";
    }
}
