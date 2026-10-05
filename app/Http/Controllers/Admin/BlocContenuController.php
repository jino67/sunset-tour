<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlocContenu;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlocContenuController extends Controller
{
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
        ]);
    }

    public function create(): View
    {
        return view('admin.contenus.create', ['sections' => BlocContenu::SECTIONS]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        BlocContenu::create($data);

        return redirect()->route('admin.contenus.index', ['section' => $data['section']])->with('status', 'Bloc ajouté.');
    }

    public function edit(BlocContenu $contenu): View
    {
        return view('admin.contenus.edit', ['contenu' => $contenu, 'sections' => BlocContenu::SECTIONS]);
    }

    public function update(Request $request, BlocContenu $contenu): RedirectResponse
    {
        $contenu->update($this->validated($request));

        return redirect()->route('admin.contenus.index', ['section' => $contenu->section])->with('status', 'Bloc mis à jour.');
    }

    public function destroy(BlocContenu $contenu): RedirectResponse
    {
        $section = $contenu->section;
        $contenu->delete();

        return redirect()->route('admin.contenus.index', ['section' => $section])->with('status', 'Bloc supprimé.');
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
        ]);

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
