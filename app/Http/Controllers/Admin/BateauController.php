<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bateau;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BateauController extends Controller
{
    public function index(): View
    {
        $bateaux = Bateau::orderBy('ordre')->orderBy('id')->get();

        return view('admin.bateaux.index', compact('bateaux'));
    }

    public function create(): View
    {
        return view('admin.bateaux.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            $data['image'] = $this->storeImage($request);
        }

        Bateau::create($data);

        return redirect()->route('admin.bateaux.index')->with('status', 'Embarcation ajoutée.');
    }

    public function edit(Bateau $bateau): View
    {
        return view('admin.bateaux.edit', compact('bateau'));
    }

    public function update(Request $request, Bateau $bateau): RedirectResponse
    {
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            $data['image'] = $this->storeImage($request);
        }

        $bateau->update($data);

        return redirect()->route('admin.bateaux.index')->with('status', 'Embarcation mise à jour.');
    }

    public function destroy(Bateau $bateau): RedirectResponse
    {
        $bateau->delete();

        return redirect()->route('admin.bateaux.index')->with('status', 'Embarcation supprimée.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'capacite' => ['nullable', 'integer', 'min:1'],
            'ordre' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'max:8192'],
        ]);

        unset($data['image']);

        $data['actif'] = $request->boolean('actif');

        return $data;
    }

    private function storeImage(Request $request): string
    {
        $file = $request->file('image');
        $filename = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)).'-'.Str::random(6).'.'.$file->getClientOriginalExtension();
        $file->move(public_path('media/images/flotte'), $filename);

        return "flotte/{$filename}";
    }
}
