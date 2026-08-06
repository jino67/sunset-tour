<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Croisiere;
use App\Models\Offre;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'croisieres_a_venir' => Croisiere::aVenir()->count(),
            'places_reservees_mois' => Croisiere::whereMonth('date_heure', now()->month)
                ->whereYear('date_heure', now()->year)
                ->sum('places_reservees'),
            'offres_actives' => Offre::actives()->count(),
        ];

        $prochainesCroisieres = Croisiere::aVenir()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'prochainesCroisieres'));
    }
}
