<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Paiement;
use App\Models\Reservation;
use App\Services\NotificationReservation;
use App\Services\PaymentGatewayService;
use App\Services\QrCodeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ReservationController extends Controller
{
    public function index(Request $request, PaymentGatewayService $gateway)
    {
        $gateway->rattraperEnArrierePlan();

        $statut = $request->query('statut');
        $recherche = trim((string) $request->query('q'));

        $reservations = Reservation::parStatut($statut)
            // Recherche par code de paiement (saisi tel que le client le lit),
            // référence, nom ou téléphone.
            ->when($recherche !== '', function ($q) use ($recherche) {
                $motif = '%'.$recherche.'%';
                $q->where(fn ($q) => $q
                    ->where('code_paiement', Reservation::normaliserCode($recherche))
                    ->orWhere('reference', 'like', $motif)
                    ->orWhere('nom', 'like', $motif)
                    ->orWhere('prenom', 'like', $motif)
                    ->orWhere('telephone', 'like', $motif)
                    ->orWhere('email', 'like', $motif));
            })
            ->recentes()
            ->paginate(20)
            ->withQueryString();

        $compteurs = [
            'toutes' => Reservation::count(),
            'en_attente' => Reservation::where('statut', 'en_attente')->count(),
            'confirmee' => Reservation::where('statut', 'confirmee')->count(),
            'annulee' => Reservation::where('statut', 'annulee')->count(),
        ];

        return view('admin.reservations.index', compact('reservations', 'compteurs', 'statut', 'recherche'));
    }

    public function show(Reservation $reservation, QrCodeService $qr)
    {
        // Le billet est affiche dans la fiche : l'equipe peut le montrer ou le
        // reimprimer sans passer par la boite mail du client.
        $qrDataUri = null;

        if ($qr->disponible()) {
            try {
                $qrDataUri = $qr->dataUri($reservation->urlBillet(), 400);
            } catch (\Throwable) {
                $qrDataUri = null;
            }
        }

        return view('admin.reservations.show', compact('reservation', 'qrDataUri'));
    }

    public function update(Request $request, Reservation $reservation)
    {
        $data = $request->validate([
            'statut' => ['required', Rule::in(array_keys(Reservation::STATUTS))],
            'montant' => ['nullable', 'integer', 'min:0'],
            'moyen_paiement' => ['nullable', 'string', 'max:60'],
            'paiement_statut' => ['required', Rule::in(array_keys(Reservation::PAIEMENT_STATUTS))],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $ancienStatut = $reservation->statut;

        // Les places suivent le statut, sous verrou : un paiement en ligne
        // confirme dans la meme seconde ne doit pas les retirer une seconde fois.
        DB::transaction(function () use ($reservation, $data) {
            $verrouillee = Reservation::whereKey($reservation->getKey())->lockForUpdate()->first();
            $verrouillee->fill($data);

            if ($data['statut'] === 'confirmee') {
                $verrouillee->reserverPlaces();
            } else {
                $verrouillee->libererPlaces();
            }

            $verrouillee->save();
        });

        $reservation->refresh();

        $message = 'Réservation mise à jour.';

        // Passage en « confirmée » : le client reçoit son billet définitif.
        // L'envoi ne conditionne pas la mise à jour, déjà enregistrée au-dessus.
        if ($ancienStatut !== 'confirmee' && $data['statut'] === 'confirmee') {
            $rapport = app(NotificationReservation::class)->envoyer($reservation, confirmation: true);
            $message .= $rapport['client']
                ? ' Billet de confirmation envoyé au client.'
                : ' Le billet n\'a pas pu partir : '.($rapport['erreurs'][0] ?? 'raison inconnue');
        }

        return redirect()
            ->route('admin.reservations.show', $reservation)
            ->with('success', $message);
    }

    /**
     * Enregistre un versement encaisse hors du site : especes a
     * l'embarcadere, virement, ou paiement mobile pris a la main.
     *
     * C'est la contrepartie indispensable de l'acompte : le solde se regle le
     * plus souvent sur le quai, et sans cet ecran il ne serait trace nulle
     * part. Le premier versement reserve la place, comme un paiement en ligne.
     */
    public function ajouterPaiement(Request $request, Reservation $reservation): RedirectResponse
    {
        $donnees = $request->validate([
            'montant' => ['required', 'integer', 'min:1', 'max:'.max(1, $reservation->resteAPayer())],
            'moyen' => ['required', Rule::in(array_keys(Paiement::MOYENS))],
            'notes' => ['nullable', 'string', 'max:200'],
        ], [
            'montant.max' => 'Le montant depasse le reste a payer ('.number_format($reservation->resteAPayer(), 0, ',', ' ').' FCFA).',
        ], ['montant' => 'montant', 'moyen' => 'moyen de paiement']);

        $premiereConfirmation = false;

        DB::transaction(function () use ($reservation, $donnees, $request, &$premiereConfirmation) {
            $verrouillee = Reservation::whereKey($reservation->getKey())->lockForUpdate()->first();
            $premiereConfirmation = $verrouillee->statut !== 'confirmee';

            Paiement::create([
                'reservation_id' => $verrouillee->id,
                'type' => $donnees['montant'] >= $verrouillee->resteAPayer() ? 'solde' : 'acompte',
                'montant' => $donnees['montant'],
                'moyen' => $donnees['moyen'],
                'statut' => 'reussi',
                'encaisse_le' => now(),
                'encaisse_par' => $request->user()?->name,
                'notes' => $donnees['notes'] ?? null,
            ]);

            $verrouillee->refresh();

            // Le premier versement reserve la place, quel que soit son moyen.
            $verrouillee->reserverPlaces();

            $verrouillee->paiement_statut = $verrouillee->estSoldee() ? 'payee' : 'acompte';
            $verrouillee->statut = 'confirmee';
            $verrouillee->save();
        });

        $reservation->refresh();

        // Le billet part au client dès que la réservation est confirmée par ce
        // versement, comme pour un paiement en ligne.
        if ($premiereConfirmation) {
            app(\App\Services\NotificationReservation::class)->envoyer($reservation, confirmation: true);
        }

        // Acompte : code de paiement envoyé au client. Solde : reçu final, avec
        // le nom de l'agent qui l'a encaissé.
        app(\App\Services\SoldeEnLigne::class)->apresVersement($reservation, $request->user()?->name);
        $reservation->refresh();

        return back()->with('success', $reservation->estSoldee()
            ? 'Versement enregistre. La reservation est soldee.'
            : 'Versement enregistre. Reste a payer : '.number_format($reservation->resteAPayer(), 0, ',', ' ').' FCFA.');
    }

    /**
     * Envoie (ou renvoie) au client son code de paiement du solde. Une
     * réservation passée en acompte avant cette fonction reçoit son code ici.
     */
    public function envoyerCode(Reservation $reservation, \App\Services\SoldeEnLigne $solde): RedirectResponse
    {
        if ($reservation->montantPaye() <= 0 || $reservation->resteAPayer() <= 0) {
            return back()->with('success', "Pas de code à envoyer : aucun acompte, ou réservation déjà soldée.");
        }

        $solde->attribuerCode($reservation);
        $rapport = $solde->envoyerCode($reservation->refresh());

        $canaux = array_keys(array_filter($rapport));

        return back()->with('success', $canaux === []
            ? 'Code '.$reservation->code_paiement.' créé, mais aucun envoi n\'a abouti (e-mail absent ou refusé). Communiquez-le au client.'
            : 'Code '.$reservation->code_paiement.' envoyé par '.implode(' et ', array_map(fn ($c) => $c === 'email' ? 'e-mail' : 'WhatsApp', $canaux)).'.');
    }

    public function destroy(Reservation $reservation)
    {
        // Les places retirees sont rendues, que la reservation ait ete
        // confirmee a la main ou par un versement.
        DB::transaction(function () use ($reservation) {
            $verrouillee = Reservation::whereKey($reservation->getKey())->lockForUpdate()->first();
            $verrouillee?->libererPlaces();
            $verrouillee?->delete();
        });

        return redirect()
            ->route('admin.reservations.index')
            ->with('success', 'Réservation supprimée.');
    }

    /**
     * Relit aupres de la passerelle les paiements en ligne restes en attente.
     *
     * Un paiement Wave se valide dans l'application Wave : si le client ne
     * revient pas sur le site et que la notification de la passerelle se
     * perd, rien ne dit au site que l'argent est arrive. Ce bouton tranche.
     */
    public function verifierPaiement(Reservation $reservation, PaymentGatewayService $gateway): RedirectResponse
    {
        $versements = $reservation->paiements()
            ->where('statut', 'en_attente')
            ->whereNotNull('reference')
            ->get();

        if ($versements->isEmpty()) {
            return back()->with('success', 'Aucun paiement en ligne en attente sur cette réservation.');
        }

        if (! $gateway->estConfigure()) {
            return back()->with('error', 'La passerelle de paiement n\'est pas configurée sur ce serveur.');
        }

        $bilan = ['payee' => 0, 'echec' => 0, 'en_attente' => 0, 'inconnu' => 0];
        foreach ($versements as $versement) {
            $bilan[$gateway->verifierVersement($versement)]++;
        }

        $parties = array_filter([
            $bilan['payee'] ? $bilan['payee'].' paiement(s) confirmé(s) et encaissé(s).' : null,
            $bilan['echec'] ? $bilan['echec'].' paiement(s) refusé(s) ou abandonné(s).' : null,
            $bilan['en_attente'] ? $bilan['en_attente'].' paiement(s) toujours en attente chez l\'opérateur.' : null,
            $bilan['inconnu'] ? $bilan['inconnu'].' paiement(s) que la passerelle n\'a pas su décrire, réessayez plus tard.' : null,
        ]);

        return back()->with($bilan['payee'] > 0 ? 'success' : 'error', implode(' ', $parties));
    }

    /**
     * Facture imprimable (Ctrl+P → PDF). Version « proforma » tant que le paiement
     * n'est pas encaissé ; devient une facture définitive une fois marquée payée.
     */
    public function facture(Reservation $reservation)
    {
        return view('admin.reservations.facture', compact('reservation'));
    }

    /**
     * Renvoie le récapitulatif et le billet, à la demande.
     *
     * Sert quand le client a perdu l'email, s'est trompé d'adresse (corrigée
     * depuis dans la fiche) ou quand l'envoi initial a échoué.
     */
    public function renvoyerRecap(Reservation $reservation, NotificationReservation $notifier)
    {
        $rapport = $notifier->envoyer($reservation, confirmation: $reservation->statut === 'confirmee');

        $parties = [$rapport['client']
            ? 'Récapitulatif envoyé au client.'
            : 'Récapitulatif non envoyé au client.'];

        if ($rapport['interne'] > 0) {
            $parties[] = $rapport['interne'].' copie interne envoyée.';
        }

        foreach ($rapport['erreurs'] as $erreur) {
            $parties[] = $erreur;
        }

        return back()->with($rapport['client'] ? 'success' : 'error', implode(' ', $parties));
    }
}
