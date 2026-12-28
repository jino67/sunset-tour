<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Commercial;
use App\Models\Formulaire;
use App\Models\FormulaireChamp;
use App\Models\Saisie;
use App\Support\LogoExport;
use App\Support\XlsxSimple;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

/**
 * Saisies de tous les commerciaux, avec filtres par commercial, document et
 * période, et export Excel (cahier des charges, partie 6.3).
 */
class SaisieController extends Controller
{
    public function index(Request $request): View
    {
        $f = $this->filtres($request);

        return view('admin.espace.saisies.index', [
            'saisies' => $this->requete($f)->with(['commercial', 'formulaire.champs'])->latest()->paginate(30)->withQueryString(),
            'f' => $f,
            'commerciaux' => Commercial::orderBy('nom')->get(['id', 'nom', 'actif']),
            'formulaires' => Formulaire::orderBy('ordre')->get(),
        ]);
    }

    public function show(Saisie $saisie): View
    {
        $champs = $saisie->formulaire->champs()->get();
        $connues = $champs->pluck('cle')->all();

        return view('admin.espace.saisies.show', [
            'saisie' => $saisie->load('commercial'),
            'champs' => $champs,
            // Réponses à des champs supprimés depuis : montrées à part, rien ne se perd.
            'orphelines' => collect($saisie->valeurs ?? [])->except($connues)->filter(fn ($v) => filled($v)),
        ]);
    }

    /** Un classeur par document : chaque document a ses propres colonnes. */
    public function xlsx(Request $request, Formulaire $formulaire): Response
    {
        $f = $this->filtres($request);
        $f['formulaire'] = $formulaire;

        $saisies = $this->requete($f)->with('commercial')->orderBy('created_at')->get();
        $champs = $formulaire->champs()->get()->reject(fn (FormulaireChamp $c) => $c->estSection())
            // Un champ désactivé reste exporté s'il porte des réponses.
            ->filter(fn (FormulaireChamp $c) => $c->actif || $saisies->contains(fn ($s) => filled($s->valeur($c->cle))))
            ->values();

        $x = new XlsxSimple($formulaire->titre);
        $x->largeurs(array_merge([14, 22, 11], $champs->map(fn ($c) => match ($c->type) {
            'texte_long' => 45.0, 'date', 'nombre', 'montant', 'oui_non' => 14.0, default => 22.0,
        })->all()));

        $logo = LogoExport::png(110);
        if ($logo) {
            $x->image($logo['donnees'], 70, 70);
            $x->ligne([], XlsxSimple::NORMAL, 28);
            $x->ligne([], XlsxSimple::NORMAL, 28);
        }

        $largeur = max(4, 3 + $champs->count());
        $x->fusionner($x->ligne([$formulaire->titre.' · saisies des commerciaux'], XlsxSimple::TITRE, 24), 1, min($largeur, 10));
        $x->fusionner($x->ligne([$this->resume($f, $saisies->count())], XlsxSimple::SOUS_TITRE), 1, min($largeur, 10));
        $x->ligneVide();

        $x->figerJusqua($x->ligne(array_merge(['Saisie le', 'Commercial', 'Statut'], $champs->pluck('libelle')->all()), XlsxSimple::EN_TETE, 20));

        foreach ($saisies as $s) {
            $x->ligne(array_merge(
                [$s->created_at->format('d/m/Y H:i'), $s->commercial?->nom, Saisie::STATUTS[$s->statut] ?? $s->statut],
                $champs->map(function (FormulaireChamp $c) use ($s) {
                    $v = $s->valeur($c->cle);

                    // Les nombres restent des nombres : Excel peut les additionner.
                    return in_array($c->type, ['nombre', 'montant'], true) && $v !== null ? (int) $v : $c->lisible($v);
                })->all(),
            ));
        }

        return response($x->rendre(), 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="'.$formulaire->cle.'-'.now()->format('Y-m-d').'.xlsx"',
        ]);
    }

    private function filtres(Request $request): array
    {
        $date = fn ($v) => is_string($v) && $v !== '' ? rescue(fn () => \Carbon\Carbon::parse($v)->toDateString(), null, false) : null;

        return [
            'commercial_id' => $request->integer('commercial_id') ?: null,
            'formulaire' => $request->filled('formulaire') ? Formulaire::where('cle', $request->query('formulaire'))->first() : null,
            'statut' => array_key_exists((string) $request->query('statut'), Saisie::STATUTS) ? $request->query('statut') : null,
            'du' => $date($request->query('du')),
            'au' => $date($request->query('au')),
        ];
    }

    private function requete(array $f): Builder
    {
        return Saisie::query()
            ->when($f['commercial_id'], fn ($q) => $q->where('commercial_id', $f['commercial_id']))
            ->when($f['formulaire'], fn ($q) => $q->where('formulaire_id', $f['formulaire']->id))
            ->when($f['statut'], fn ($q) => $q->where('statut', $f['statut']))
            ->when($f['du'], fn ($q) => $q->whereDate('created_at', '>=', $f['du']))
            ->when($f['au'], fn ($q) => $q->whereDate('created_at', '<=', $f['au']));
    }

    private function resume(array $f, int $nombre): string
    {
        $morceaux = [$nombre.' saisie'.($nombre > 1 ? 's' : '')];
        if ($f['commercial_id']) {
            $morceaux[] = Commercial::find($f['commercial_id'])?->nom;
        }
        if ($f['statut']) {
            $morceaux[] = Saisie::STATUTS[$f['statut']].'s';
        }
        if ($f['du'] || $f['au']) {
            $morceaux[] = trim(($f['du'] ? 'du '.date('d/m/Y', strtotime($f['du'])) : '').' '.($f['au'] ? 'au '.date('d/m/Y', strtotime($f['au'])) : ''));
        }

        return implode(' · ', array_filter($morceaux)).' · extrait le '.now()->format('d/m/Y à H\hi');
    }
}
