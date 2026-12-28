<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CodePromo;
use App\Models\Offre;
use App\Services\StatistiquesPromo;
use App\Support\LogoExport;
use App\Support\XlsxSimple;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Tableau de bord des codes promo (cahier des charges, module 3) et ses
 * exports Excel et CSV, qui reprennent les filtres de l'écran.
 */
class StatistiquesPromoController extends Controller
{
    public function __construct(private StatistiquesPromo $stats) {}

    public function index(Request $request): View
    {
        $f = $this->stats->filtres($request);
        $lignes = $this->stats->classement($f);

        return view('admin.codes-promo.statistiques', [
            'f' => $f,
            'lignes' => $lignes,
            'totaux' => $this->stats->totaux($lignes),
            'comparaison' => $this->stats->comparaison($f),
            'formules' => $this->stats->formules(),
            'types' => CodePromo::types(),
            'beneficiaires' => CodePromo::query()
                ->when($f['type'] !== '', fn ($q) => $q->where('type_beneficiaire', $f['type']))
                ->orderBy('beneficiaire')->distinct()->pluck('beneficiaire'),
            'offres' => Offre::orderBy('ordre')->get(),
        ]);
    }

    public function xlsx(Request $request): Response
    {
        [$f, $entetes, $lignes, $resume] = $this->tableau($request);

        $x = new XlsxSimple('Codes promo');
        $x->largeurs(array_merge([6, 22, 30], array_fill(0, count($entetes) - 3, 14)));

        $logo = LogoExport::png(110);
        if ($logo) {
            $x->image($logo['donnees'], 70, 70);
            $x->ligne([], XlsxSimple::NORMAL, 28);
            $x->ligne([], XlsxSimple::NORMAL, 28);
        }

        $x->fusionner($x->ligne(['Codes promo · '.StatistiquesPromo::GROUPES[$f['groupe']]], XlsxSimple::TITRE, 24), 1, 8);
        $x->fusionner($x->ligne([$resume], XlsxSimple::SOUS_TITRE), 1, 8);
        $x->ligneVide();

        $x->figerJusqua($x->ligne($entetes, XlsxSimple::EN_TETE, 20));
        foreach ($lignes as $ligne) {
            $x->ligne($ligne);
        }

        return response($x->rendre(), 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="codes-promo-'.now()->format('Y-m-d').'.xlsx"',
        ]);
    }

    public function csv(Request $request): StreamedResponse
    {
        [, $entetes, $lignes] = $this->tableau($request);

        return response()->streamDownload(function () use ($entetes, $lignes) {
            $sortie = fopen('php://output', 'w');
            // BOM et point-virgule : Excel en français ouvre le fichier sans réglage.
            fwrite($sortie, "\xEF\xBB\xBF");
            fputcsv($sortie, $entetes, ';');
            foreach ($lignes as $ligne) {
                fputcsv($sortie, $ligne, ';');
            }
            fclose($sortie);
        }, 'codes-promo-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** En-têtes et lignes communs aux deux exports. */
    private function tableau(Request $request): array
    {
        $f = $this->stats->filtres($request);
        $formules = $this->stats->formules();
        $parCode = $f['groupe'] === 'code';

        $entetes = array_merge(
            ['Rang', $parCode ? 'Code' : ($f['groupe'] === 'type' ? 'Type' : 'Bénéficiaire'), $parCode ? 'Bénéficiaire' : 'Codes'],
            $parCode ? ['Type', 'Réduction', 'Formules', 'Validité', 'Statut'] : [],
            ['Réservations', 'Places'],
            $formules,
            ["Chiffre d'affaires (FCFA)", 'Réductions (FCFA)', 'Dernière utilisation'],
        );

        $lignes = [];
        foreach ($this->stats->classement($f) as $i => $l) {
            $code = $l['code'];
            $lignes[] = array_merge(
                [$i + 1, $l['libelle'], $parCode ? $code->beneficiaire : implode(', ', $l['codes'])],
                $parCode ? [$code->type_beneficiaire, $code->reductionLibelle(), $code->formulesLibelle(), $code->periodeLibelle(), $code->statutLibelle()] : [],
                [$l['reservations'], $l['places_total']],
                array_map(fn ($t) => $l['places'][$t] ?? 0, $formules),
                [$l['ca'], $l['reductions'], $l['derniere']?->format('d/m/Y')],
            );
        }

        $morceaux = [StatistiquesPromo::BASES[$f['base']]];
        $morceaux[] = match (true) {
            $f['du'] && $f['au'] => 'du '.date('d/m/Y', strtotime($f['du'])).' au '.date('d/m/Y', strtotime($f['au'])),
            (bool) $f['du'] => 'depuis le '.date('d/m/Y', strtotime($f['du'])),
            (bool) $f['au'] => "jusqu'au ".date('d/m/Y', strtotime($f['au'])),
            default => 'toutes dates',
        };
        if ($f['type'] !== '') {
            $morceaux[] = $f['type'];
        }
        if ($f['beneficiaire'] !== '') {
            $morceaux[] = $f['beneficiaire'];
        }
        if ($f['offre_id']) {
            $morceaux[] = Offre::find($f['offre_id'])?->titre;
        }
        $resume = 'Réservations confirmées · '.implode(' · ', array_filter($morceaux)).' · extrait le '.now()->format('d/m/Y à H\hi');

        return [$f, $entetes, $lignes, $resume];
    }
}
