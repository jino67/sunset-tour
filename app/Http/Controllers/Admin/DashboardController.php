<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChatbotMessage;
use App\Models\Croisiere;
use App\Models\MessageContact;
use App\Models\Offre;
use App\Models\Reservation;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        // Les paiements en ligne restes en attente sont relus apres l'envoi de la page.
        app(\App\Services\PaymentGatewayService::class)->rattraperEnArrierePlan();

        $stats = [
            'reservations_en_attente' => Reservation::where('statut', 'en_attente')->count(),
            'croisieres_a_venir' => Croisiere::aVenir()->count(),
            'places_reservees_mois' => Croisiere::billetterie()->whereMonth('date_heure', now()->month)
                ->whereYear('date_heure', now()->year)
                ->sum('places_reservees'),
            'offres_actives' => Offre::actives()->count(),
            'messages_chatbot' => ChatbotMessage::volume(),
            'messages_non_lus' => MessageContact::where('lu', false)->count(),
        ];

        $prochainesCroisieres = Croisiere::prochains()->take(5)->get();
        $reservationsRecentes = Reservation::recentes()->take(6)->get();

        return view('admin.dashboard', compact('stats', 'prochainesCroisieres', 'reservationsRecentes'));
    }
}
