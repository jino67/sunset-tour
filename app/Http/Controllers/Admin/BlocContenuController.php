<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlocContenu;
use App\Models\Reglage;
use App\Support\OptimiseImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlocContenuController extends Controller
{
    use OptimiseImage;

    public function index(Request $request): View
    {
        $section = $request->input('section');

        $blocs = BlocContenu::query()
            ->when(array_key_exists($section, BlocContenu::SECTIONS), fn ($q) => $q->where('section', $section))
            ->orderBy('section')->orderBy('ordre')->orderBy('id')
            ->get();

        return view('admin.contenus.index', [
            'blocs' => $blocs,
            'sections' => BlocContenu::SECTIONS,
            'sectionActive' => array_key_exists($section, BlocContenu::SECTIONS) ? $section : null,
            'enteteRaisons' => Reglage::enteteRaisons(),
        ]);
    }

    public function create(Request $request): View
    {
        return view('admin.contenus.create', [
            'sections' => BlocContenu::SECTIONS,
            // « + Nouveau bloc » depuis un onglet garde sa section.
            'sectionChoisie' => array_key_exists($request->input('section'), BlocContenu::SECTIONS) ? $request->input('section') : null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            $data['image'] = $this->stockerImageOptimisee($request->file('image'), BlocContenu::DOSSIER_IMAGES, 1400);
        }

        BlocContenu::create($data);

        return redirect()->route('admin.contenus.index', ['section' => $data['section']])->with('status', 'Bloc ajouté.');
    }

    public function edit(BlocContenu $contenu): View
    {
        return view('admin.contenus.edit', ['contenu' => $contenu, 'sections' => BlocContenu::SECTIONS]);
    }

    public function update(Request $request, BlocContenu $contenu): RedirectResponse
    {
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            $nouvelle = $this->stockerImageOptimisee($request->file('image'), BlocContenu::DOSSIER_IMAGES, 1400);
            // L'ancienne photo n'est effacée qu'une fois la nouvelle en place.
            $contenu->supprimerImageDeposee();
            $data['image'] = $nouvelle;
        }

        $contenu->update($data);

        return redirect()->route('admin.contenus.index', ['section' => $contenu->section])->with('status', 'Bloc mis à jour.');
    }

    public function destroy(BlocContenu $contenu): RedirectResponse
    {
        $section = $contenu->section;
        $contenu->supprimerImageDeposee();
        $contenu->delete();

        return redirect()->route('admin.contenus.index', ['section' => $section])->with('status', 'Bloc supprimé.');
    }

    /**
     * Sur-titre, titre et mot en écriture manuscrite de la section « Trois
     * raisons ». Un champ vidé reprend le texte d'origine.
     */
    public function enregistrerEntete(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'surtitre' => ['nullable', 'string', 'max:80'],
            'titre' => ['nullable', 'string', 'max:120'],
            'accent' => ['nullable', 'string', 'max:40'],
        ]);

        foreach (array_keys(Reglage::RAISONS_ENTETE) as $cle) {
            $champ = substr($cle, strlen('accueil.raisons.'));
            $valeur = trim((string) ($data[$champ] ?? ''));
            Reglage::definir($cle, $valeur !== '' ? $valeur : null);
        }

        return redirect()->route('admin.contenus.index', ['section' => 'raisons'])->with('status', 'Titre de la section mis à jour.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'section' => ['required', 'string', 'in:'.implode(',', array_keys(BlocContenu::SECTIONS))],
            'icone' => ['nullable', 'string', 'max:40'],
            'titre' => ['nullable', 'string', 'max:255'],
            'texte' => ['nullable', 'string', 'max:1000'],
            'items' => ['nullable', 'string'],
            'ordre' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
        ], [
            'image.image' => 'Le fichier doit être une photo.',
            'image.mimes' => 'La photo doit être au format JPG, PNG ou WebP.',
            'image.max' => 'La photo ne doit pas dépasser 8 Mo.',
        ]);

        // La photo est traitée à part (redimensionnée, puis rangée).
        unset($data['image']);

        // Puces : une par ligne dans le textarea → tableau (ou null si vide).
        $items = collect(preg_split('/\r\n|\r|\n/', (string) $request->input('items')))
            ->map(fn ($l) => trim($l))
            ->filter()
            ->values()
            ->all();
        $data['items'] = $items ?: null;

        $data['actif'] = $request->boolean('actif');

        return $data;
    }
}
