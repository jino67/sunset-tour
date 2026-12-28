<?php

namespace Tests\Feature;

use App\Models\Croisiere;
use App\Models\Offre;
use App\Models\Paiement;
use App\Models\Reservation;
use App\Models\User;
use App\Services\PaymentGatewayService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

/**
 * Corrections de la passe du 2026-12-28 sur le reglement des reservations.
 * Chaque test reproduit un defaut constate sur le code en ligne.
 */
class ReglementReservationTest extends TestCase
{
    use RefreshDatabase;

    private const CREER = 'app.rayplusmoney.com/pay/v01/straight/checkout-invoice/create';

    private const CONFIRMER = 'app.rayplusmoney.com/pay/v01/redirect/checkout-invoice/confirm*';

    protected function setUp(): void
    {
        parent::setUp();

        Mail::fake();

        config([
            'services.payment.base_url' => 'https://app.rayplusmoney.com',
            'services.payment.api_key' => 'cle',
            'services.payment.api_token' => 'jeton',
        ]);
    }

    private function croisiere(array $attributs = []): Croisiere
    {
        return Croisiere::create($attributs + [
            'titre' => 'Croisiere test',
            'date_heure' => now()->addDays(10),
            'lieu_depart' => 'Abidjan',
            'capacite_totale' => 55,
            'places_reservees' => 0,
            'statut' => 'ouverte',
            'recurrence' => 'ponctuelle',
        ]);
    }

    private function reservation(Croisiere $croisiere, array $attributs = []): Reservation
    {
        return Reservation::create($attributs + [
            'reference' => Reservation::genererReference(),
            'croisiere_id' => $croisiere->id,
            'nom' => 'Kouame',
            'prenom' => 'Awa',
            'telephone' => '0700000000',
            'email' => 'awa@example.com',
            'nombre_personnes' => 3,
            'nombre_adultes' => 3,
            'nombre_enfants' => 0,
            'montant' => 105000,
            'statut' => 'en_attente',
            'paiement_statut' => 'non_paye',
        ]);
    }

    private function admin(): User
    {
        return User::factory()->create(['name' => 'Agent quai']);
    }

    public function test_encaisser_un_versement_ne_renvoie_plus_une_erreur(): void
    {
        $croisiere = $this->croisiere();
        $reservation = $this->reservation($croisiere);

        $this->actingAs($this->admin())
            ->from(route('admin.reservations.show', $reservation))
            ->post(route('admin.reservations.paiement', $reservation), ['montant' => 30000, 'moyen' => 'especes'])
            ->assertRedirect(route('admin.reservations.show', $reservation));

        $reservation->refresh();
        $this->assertSame('acompte', $reservation->paiement_statut);
        $this->assertSame('confirmee', $reservation->statut);
        $this->assertSame(3, $croisiere->fresh()->places_reservees);
        $this->assertSame('Agent quai', $reservation->paiements->first()->encaisse_par);
    }

    public function test_confirmer_a_la_main_puis_encaisser_ne_compte_les_places_qu_une_fois(): void
    {
        $croisiere = $this->croisiere();
        $reservation = $this->reservation($croisiere);
        $admin = $this->admin();

        $this->actingAs($admin)->patch(route('admin.reservations.update', $reservation), [
            'statut' => 'confirmee', 'paiement_statut' => 'non_paye', 'montant' => 105000,
        ])->assertRedirect();

        $this->assertSame(3, $croisiere->fresh()->places_reservees);

        $this->actingAs($admin)->post(route('admin.reservations.paiement', $reservation), [
            'montant' => 105000, 'moyen' => 'especes',
        ]);

        $this->assertSame(3, $croisiere->fresh()->places_reservees);
        $this->assertSame('payee', $reservation->fresh()->paiement_statut);

        // Annuler rend les places, supprimer ensuite n'en rend pas davantage.
        $this->actingAs($admin)->patch(route('admin.reservations.update', $reservation), [
            'statut' => 'annulee', 'paiement_statut' => 'payee', 'montant' => 105000,
        ]);
        $this->assertSame(0, $croisiere->fresh()->places_reservees);

        $this->actingAs($admin)->delete(route('admin.reservations.destroy', $reservation));
        $this->assertSame(0, $croisiere->fresh()->places_reservees);
    }

    public function test_supprimer_une_reservation_payee_rend_ses_places(): void
    {
        $croisiere = $this->croisiere(['places_reservees' => 10]);
        $reservation = $this->reservation($croisiere, ['statut' => 'confirmee', 'places_decomptees' => true]);

        $this->actingAs($this->admin())->delete(route('admin.reservations.destroy', $reservation));

        $this->assertSame(7, $croisiere->fresh()->places_reservees);
    }

    public function test_enregistrer_la_fiche_ne_fait_plus_retomber_une_reservation_payee(): void
    {
        $croisiere = $this->croisiere();
        $reservation = $this->reservation($croisiere, [
            'statut' => 'confirmee', 'paiement_statut' => 'payee', 'places_decomptees' => true,
        ]);

        // La fiche preselectionne desormais la bonne valeur.
        $this->actingAs($this->admin())
            ->get(route('admin.reservations.show', $reservation))
            ->assertOk()
            ->assertSee('<option value="payee" selected>', false);

        $this->actingAs($this->admin())->patch(route('admin.reservations.update', $reservation), [
            'statut' => 'confirmee', 'paiement_statut' => 'payee', 'montant' => 105000,
        ])->assertSessionHasNoErrors();

        $this->assertSame('payee', $reservation->fresh()->paiement_statut);

        $this->actingAs($this->admin())
            ->get(route('admin.reservations.facture', $reservation))
            ->assertSee('Facture')
            ->assertDontSee('Proforma');
    }

    public function test_apres_un_acompte_le_solde_n_est_pas_annonce_paye_avant_validation(): void
    {
        $croisiere = $this->croisiere();
        $reservation = $this->reservation($croisiere, [
            'statut' => 'confirmee', 'paiement_statut' => 'acompte', 'places_decomptees' => true,
            'paiement_reference' => 'jeton-solde',
        ]);
        Paiement::create(['reservation_id' => $reservation->id, 'type' => 'acompte', 'montant' => 40000, 'statut' => 'reussi', 'reference' => 'jeton-acompte']);
        Paiement::create(['reservation_id' => $reservation->id, 'type' => 'solde', 'montant' => 65000, 'statut' => 'en_attente', 'reference' => 'jeton-solde']);

        Http::fake([self::CONFIRMER => Http::sequence()
            ->push(['status' => 'pending'])
            ->push(['status' => 'completed', 'amount' => 65000])]);

        $this->assertSame('en_attente', app(PaymentGatewayService::class)->statutPaiement($reservation));
        $this->assertSame('payee', app(PaymentGatewayService::class)->statutPaiement($reservation->fresh()));

        $reservation->refresh();
        $this->assertTrue($reservation->estSoldee());
        $this->assertSame('payee', $reservation->paiement_statut);
        // Les places etaient deja retirees a l'acompte : le solde n'en retire aucune.
        $this->assertSame(0, $croisiere->fresh()->places_reservees);
    }

    public function test_un_webhook_sans_reference_est_retrouve_par_son_jeton(): void
    {
        $croisiere = $this->croisiere();
        $reservation = $this->reservation($croisiere, ['paiement_statut' => 'en_cours', 'paiement_reference' => 'jeton-wave']);
        Paiement::create(['reservation_id' => $reservation->id, 'type' => 'total', 'montant' => 105000, 'statut' => 'en_attente', 'reference' => 'jeton-wave', 'moyen' => 'wave']);

        Http::fake([self::CONFIRMER => Http::response(['status' => 'completed', 'amount' => 105000])]);

        $this->postJson(route('webhooks.payment'), ['status' => 'completed', 'token' => 'jeton-wave'])->assertOk();

        $reservation->refresh();
        $this->assertSame('confirmee', $reservation->statut);
        $this->assertSame('payee', $reservation->paiement_statut);
        $this->assertSame(3, $croisiere->fresh()->places_reservees);
    }

    public function test_un_webhook_portant_un_jeton_inconnu_ne_confirme_rien(): void
    {
        $croisiere = $this->croisiere();
        $reservation = $this->reservation($croisiere, ['paiement_statut' => 'en_cours', 'paiement_reference' => 'jeton-a']);
        Paiement::create(['reservation_id' => $reservation->id, 'montant' => 105000, 'statut' => 'en_attente', 'reference' => 'jeton-a']);

        Http::fake([self::CONFIRMER => Http::response(['status' => 'completed', 'amount' => 105000])]);

        // Jeton d'un autre paiement, rejoue sur la reference d'une victime.
        $this->postJson(route('webhooks.payment'), [
            'token' => 'jeton-d-un-tiers',
            'custom_data' => ['transaction_id' => $reservation->reference],
        ])->assertStatus(422);

        $this->assertSame('en_attente', $reservation->fresh()->statut);
        Http::assertNothingSent();
    }

    public function test_le_bouton_verifier_encaisse_un_paiement_wave_reste_en_attente(): void
    {
        $croisiere = $this->croisiere();
        $reservation = $this->reservation($croisiere, ['paiement_statut' => 'en_cours', 'paiement_reference' => 'jeton-wave']);
        Paiement::create(['reservation_id' => $reservation->id, 'type' => 'acompte', 'montant' => 40000, 'statut' => 'en_attente', 'reference' => 'jeton-wave', 'moyen' => 'wave']);

        Http::fake([self::CONFIRMER => Http::response(['status' => 'completed', 'amount' => 40000])]);

        $this->actingAs($this->admin())
            ->from(route('admin.reservations.show', $reservation))
            ->post(route('admin.reservations.verifier-paiement', $reservation))
            ->assertSessionHas('success');

        $reservation->refresh();
        $this->assertSame('acompte', $reservation->paiement_statut);
        $this->assertSame(65000, $reservation->resteAPayer());
    }

    public function test_le_premier_paiement_en_ligne_envoie_le_billet_confirme(): void
    {
        $croisiere = $this->croisiere();
        $reservation = $this->reservation($croisiere, ['paiement_statut' => 'en_cours', 'paiement_reference' => 'jeton-x']);
        Paiement::create(['reservation_id' => $reservation->id, 'montant' => 105000, 'statut' => 'en_attente', 'reference' => 'jeton-x']);

        Http::fake([self::CONFIRMER => Http::response(['status' => 'completed', 'amount' => 105000])]);

        app(PaymentGatewayService::class)->statutPaiement($reservation);
        // Un second passage (webhook arrive apres le navigateur) n'envoie rien de plus.
        app(PaymentGatewayService::class)->statutPaiement($reservation->fresh());

        Mail::assertSent(\App\Mail\RecapitulatifClient::class, 1);
    }

    public function test_une_reservation_trop_grande_pour_les_places_restantes_est_refusee(): void
    {
        $croisiere = $this->croisiere(['capacite_totale' => 20, 'places_reservees' => 18]);
        $offre = Offre::create(['titre' => 'Pass Standard', 'prix_a_partir_de' => 35000, 'actif' => true]);

        $this->postJson(route('reservation.store'), [
            'croisiere_id' => $croisiere->id, 'offre_id' => $offre->id,
            'nom' => 'Kone', 'prenom' => 'Ali', 'telephone' => '0700000000', 'email' => 'ali@example.com',
            'nombre_adultes' => 3, 'nombre_enfants' => 0,
        ])->assertStatus(422)->assertJsonValidationErrors('nombre_adultes');

        $this->assertSame(0, Reservation::count());
    }

    public function test_une_croisiere_passee_ne_se_reserve_plus(): void
    {
        $croisiere = $this->croisiere(['date_heure' => now()->subDay()]);
        $offre = Offre::create(['titre' => 'Pass Standard', 'prix_a_partir_de' => 35000, 'actif' => true]);

        $this->postJson(route('reservation.store'), [
            'croisiere_id' => $croisiere->id, 'offre_id' => $offre->id,
            'nom' => 'Kone', 'prenom' => 'Ali', 'telephone' => '0700000000', 'email' => 'ali@example.com',
            'nombre_adultes' => 1, 'nombre_enfants' => 0,
        ])->assertStatus(422)->assertJsonValidationErrors('croisiere_id');
    }
}
