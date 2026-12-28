<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Croisiere;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CroisiereController extends Controller
{
    public function index(Request $request): View
    {
        // Trois vues : en ligne, archivees, ou tout. Les croisieres archivees
        // sont rangees a part plutot que retirees, pour qu'on voie d'un coup
        // d'oeil ce que le site affiche encore.
        $vue = $request->input('vue', 'en-ligne');

        $croisieres = Croisiere::query()
            ->when($vue === 'en-ligne', fn ($q) => $q->whereNull('archivee_le'))
            ->when($vue === 'archivees', fn ($q) => $q->whereNotNull('archivee_le'))
            ->orderBy('date_heure', 'desc')
            ->paginate(15)
            ->withQueryString();

        return view('admin.croisieres.index', [
            'croisieres' => $croisieres,
            'vue' => $vue,
            'compteurs' => [
                'en-ligne' => Croisiere::whereNull('archivee_le')->count(),
                'archivees' => Croisiere::whereNotNull('archivee_le')->count(),
                'toutes' => Croisiere::count(),
            ],
        ]);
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

    /**
     * Retire une croisiere du site, ou la remet en ligne.
     *
     * Rien n'est supprime : une date passee reste affichee tant que personne
     * ne l'archive, et une date archivee peut revenir. Avant ce geste, une
     * croisiere s'effacait du site des que sa date etait depassee, sans que
     * personne ne l'ait decide.
     */
    public function archiver(Croisiere $croisiere): RedirectResponse
    {
        $enLigne = $croisiere->estArchivee();

        $croisiere->update(['archivee_le' => $enLigne ? null : now()]);

        return back()->with('status', $enLigne
            ? 'Croisiere remise en ligne.'
            : "Croisiere archivee : elle ne s'affiche plus sur le site, mais rien n'a ete supprime.");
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
            'type' => ['required', Rule::in(array_keys(Croisiere::TYPES))],
            'statut' => ['required', Rule::in(array_keys(Croisiere::STATUTS))],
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
