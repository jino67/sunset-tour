<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DemandePrivatisation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Demandes de privatisation arrivees par le bouton « Demander une proforma ».
 *
 * La proforma elle-meme se redige hors du site : l'equipe rappelle le
 * demandeur, d'ou le bouton WhatsApp sur chaque fiche. Ce qui est suivi ici,
 * c'est l'avancement de la demande, pour qu'aucune ne reste sans reponse.
 */
class DemandePrivatisationController extends Controller
{
    public function index(Request $request): View
    {
        $statut = $request->input('statut');

        $demandes = DemandePrivatisation::parStatut($statut)
            ->recentes()
            ->paginate(20)
            ->withQueryString();

        return view('admin.privatisations.index', [
            'demandes' => $demandes,
            'statut' => $statut,
            'compteurs' => DemandePrivatisation::selectRaw('statut, count(*) as total')
                ->groupBy('statut')
                ->pluck('total', 'statut')
                ->all(),
            'total' => DemandePrivatisation::count(),
        ]);
    }

    public function show(DemandePrivatisation $privatisation): View
    {
        // L'ouverture de la fiche vaut lecture : la pastille du menu compte les
        // demandes que personne n'a encore regardees.
        if (! $privatisation->lu) {
            $privatisation->update(['lu' => true]);
        }

        return view('admin.privatisations.show', ['demande' => $privatisation]);
    }

    public function update(Request $request, DemandePrivatisation $privatisation): RedirectResponse
    {
        $data = $request->validate([
            'statut' => ['required', Rule::in(array_keys(DemandePrivatisation::STATUTS))],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $privatisation->update($data);

        return back()->with('status', 'Demande mise a jour.');
    }

    public function destroy(DemandePrivatisation $privatisation): RedirectResponse
    {
        $reference = $privatisation->reference;
        $privatisation->delete();

        return redirect()
            ->route('admin.privatisations.index')
            ->with('status', 'Demande '.$reference.' supprimee.');
    }
}
