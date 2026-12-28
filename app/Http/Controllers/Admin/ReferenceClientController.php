<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ReferenceClient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * « Ils nous font confiance » : les clients et partenaires affiches sur le
 * site. Meme pipeline d'upload que la flotte et les galeries.
 */
class ReferenceClientController extends Controller
{
    public function index(): View
    {
        return view('admin.references.index', [
            'references' => ReferenceClient::orderBy('ordre')->orderBy('nom')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.references.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->valide($request);

        if ($request->hasFile('logo')) {
            $data['logo'] = $this->deposerLogo($request);
        }

        ReferenceClient::create($data);

        return redirect()->route('admin.references.index')->with('status', 'Reference ajoutee.');
    }

    public function edit(ReferenceClient $reference): View
    {
        return view('admin.references.edit', compact('reference'));
    }

    public function update(Request $request, ReferenceClient $reference): RedirectResponse
    {
        $data = $this->valide($request);

        if ($request->hasFile('logo')) {
            $data['logo'] = $this->deposerLogo($request);
        }

        $reference->update($data);

        return redirect()->route('admin.references.index')->with('status', 'Reference mise a jour.');
    }

    public function destroy(ReferenceClient $reference): RedirectResponse
    {
        $nom = $reference->nom;
        $reference->delete();

        return back()->with('status', 'Reference '.$nom.' supprimee.');
    }

    private function valide(Request $request): array
    {
        $data = $request->validate([
            'nom' => ['required', 'string', 'max:120'],
            'site_url' => ['nullable', 'url', 'max:255'],
            'mention' => ['nullable', 'string', 'max:80'],
            'ordre' => ['nullable', 'integer', 'min:0', 'max:999'],
            'logo' => ['nullable', 'image', 'max:4096'],
        ], [
            'site_url.url' => "L'adresse du site doit commencer par https://",
            'logo.image' => 'Le logo doit etre une image.',
        ], ['nom' => 'nom', 'site_url' => 'adresse du site']);

        unset($data['logo']);

        $data['ordre'] = $data['ordre'] ?? 0;
        $data['actif'] = $request->boolean('actif');

        return $data;
    }

    private function deposerLogo(Request $request): string
    {
        $fichier = $request->file('logo');
        $nom = Str::slug(pathinfo($fichier->getClientOriginalName(), PATHINFO_FILENAME))
            .'-'.Str::random(6).'.'.$fichier->getClientOriginalExtension();

        $fichier->move(public_path('media/images/references'), $nom);

        return 'references/'.$nom;
    }
}
