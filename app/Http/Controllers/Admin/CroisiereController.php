<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Croisiere;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CroisiereController extends Controller
{
    public function index(): View
    {
        $croisieres = Croisiere::orderBy('date_heure', 'desc')->paginate(15);

        return view('admin.croisieres.index', compact('croisieres'));
    }

    public function create(): View
    {
        return view('admin.croisieres.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            $data['image'] = $this->storeImage($request);
        }

        Croisiere::create($data);

        return redirect()->route('admin.croisieres.index')->with('status', 'Croisière créée.');
    }

    public function edit(Croisiere $croisiere): View
    {
        return view('admin.croisieres.edit', compact('croisiere'));
    }

    public function update(Request $request, Croisiere $croisiere): RedirectResponse
    {
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            $data['image'] = $this->storeImage($request);
        }

        $croisiere->update($data);

        return redirect()->route('admin.croisieres.index')->with('status', 'Croisière mise à jour.');
    }

    public function destroy(Croisiere $croisiere): RedirectResponse
    {
        $croisiere->delete();

        return redirect()->route('admin.croisieres.index')->with('status', 'Croisière supprimée.');
    }

    public function togglePlaces(Croisiere $croisiere): RedirectResponse
    {
        $croisiere->update([
            'affichage_places_restantes' => ! $croisiere->affichage_places_restantes,
        ]);

        return back()->with('status', 'Affichage des places restantes mis à jour.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'titre' => ['required', 'string', 'max:255'],
            'theme' => ['nullable', 'string', 'max:255'],
            'date_heure' => ['required', 'date'],
            'lieu_depart' => ['nullable', 'string', 'max:255'],
            'capacite_totale' => ['required', 'integer', 'min:1'],
            'places_reservees' => ['required', 'integer', 'min:0', 'lte:capacite_totale'],
            'statut' => ['required', 'in:ouverte,complete,annulee'],
            'recurrence' => ['required', 'in:ponctuelle,dimanche_recurrente'],
            'image' => ['nullable', 'image', 'max:8192'],
        ]);

        unset($data['image']);

        $data['affichage_places_restantes'] = $request->boolean('affichage_places_restantes');

        return $data;
    }

    private function storeImage(Request $request): string
    {
        $file = $request->file('image');
        $filename = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)).'-'.Str::random(6).'.'.$file->getClientOriginalExtension();
        $file->move(public_path('media/images/croisieres'), $filename);

        return "croisieres/{$filename}";
    }
}
