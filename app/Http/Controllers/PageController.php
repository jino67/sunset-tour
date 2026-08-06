<?php

namespace App\Http\Controllers;

use App\Models\Croisiere;
use App\Models\Offre;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function accueil()
    {
        $prochaineCroisiere = Croisiere::aVenir()->first();

        return view('pages.accueil', array_merge(
            compact('prochaineCroisiere'),
            $this->optionsFiltres(),
            ['stats' => $this->statistiques()]
        ));
    }

    public function presentation()
    {
        $zones = [
            [
                'slug' => 'jacqueville',
                'nom' => 'Jacqueville',
                'description' => 'Une escale culturelle et culinaire à l\'ouest de la lagune, entre traditions locales et douceur du littoral.',
                'x' => 18,
                'y' => 68,
            ],
            [
                'slug' => 'abidjan',
                'nom' => 'Abidjan',
                'description' => 'Le point de départ historique de Sunset Tour, au cœur de la lagune Ébrié, entre Cocody et la Riviera.',
                'x' => 48,
                'y' => 60,
            ],
            [
                'slug' => 'assinie',
                'nom' => 'Assinie',
                'description' => 'Des eaux plus larges à l\'est, entre lagune et océan, pour une croisière plus grand large.',
                'x' => 78,
                'y' => 72,
            ],
        ];

        return view('pages.presentation', compact('zones'));
    }

    public function nosCroisieres(Request $request)
    {
        $croisieres = Croisiere::aVenir()
            ->when($request->filled('zone'), fn ($query) => $query->where('lieu_depart', 'like', '%'.$request->input('zone').'%'))
            ->when($request->filled('theme'), fn ($query) => $query->where('theme', $request->input('theme')))
            ->when($request->filled('date'), fn ($query) => $query->whereDate('date_heure', $request->input('date')))
            ->get();

        return view('pages.nos-croisieres', array_merge(
            compact('croisieres'),
            $this->optionsFiltres()
        ));
    }

    public function nosOffres()
    {
        $offres = Offre::actives()->get();

        return view('pages.nos-offres', compact('offres'));
    }

    public function vieABord()
    {
        return view('pages.vie-a-bord');
    }

    public function privatisation()
    {
        return view('pages.privatisation');
    }

    public function flotte()
    {
        return view('pages.flotte');
    }

    public function reservation()
    {
        $croisieres = Croisiere::aVenir()->get();

        return view('pages.reservation', compact('croisieres'));
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function mentionsLegales()
    {
        return view('pages.legal.mentions-legales');
    }

    public function cgv()
    {
        return view('pages.legal.cgv');
    }

    public function confidentialite()
    {
        return view('pages.legal.confidentialite');
    }

    private function optionsFiltres(): array
    {
        return [
            'zones' => Croisiere::aVenir()->pluck('lieu_depart')->filter()->unique()->values(),
            'themes' => Croisiere::aVenir()->pluck('theme')->filter()->unique()->values(),
        ];
    }

    /**
     * Statistiques calculées en direct depuis le back-office (aucun chiffre figé en dur).
     */
    private function statistiques(): array
    {
        return [
            'croisieres_programmees' => Croisiere::aVenir()->count(),
            'places_reservees_mois' => Croisiere::whereMonth('date_heure', now()->month)
                ->whereYear('date_heure', now()->year)
                ->sum('places_reservees'),
            'places_disponibles' => Croisiere::aVenir()->sum('capacite_totale'),
            'offres_actives' => Offre::actives()->count(),
        ];
    }
}
