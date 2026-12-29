<?php

namespace Tests\Feature;

use App\Mail\CodePaiementClient;
use App\Mail\RecuSoldeClient;
use App\Models\Croisiere;
use App\Models\Offre;
use App\Models\Paiement;
use App\Models\Reglage;
use App\Models\Reservation;
use App\Models\User;
use App\Services\PaymentGatewayService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

/**
 * Amélioration 5 du cahier des charges du 9 décembre 2026 : code de paiement
 * envoyé après l'acompte, page « Solder mon paiement », suivi en back-office.
 */
class SoldeEnLigneTest extends TestCase
{
    use RefreshDatabase;

    private const CREER = 'app.rayplusmoney.com/pay/v01/straight/checkout-invoice/create';

    private const CONFIRMER = 'app.rayplusmoney.com/pay/v01/redirect/checkout-invoice/confirm*';

    protected function setUp(): void
    {
        parent::setUp();

        Mail::fake();
        RateLimiter::clear('solder:127.0.0.1');

        config([
            'services.payment.base_url' => 'https://app.rayplusmoney.com',
            'services.payment.api_key' => 'cle',
            'services.payment.api_token' => 'jeton',
        ]);
    }

    private function croisiere(): Croisiere
    {
        return Croisiere::create([
            'titre' => 'Sunset du dimanche',
            'date_heure' => now()->addDays(10),
            'lieu_depart' => 'Abidjan',
            'capacite_totale' => 55,
            'places_reservees' => 0,
            'statut' => 'ouverte',
            'recurrence' => 'ponctuelle',
        ]);
    }

    private function reservation(array $attributs = []): Reservation
    {
        return Reservation::create($attributs + [
            'reference' => Reservation::genererReference(),
            'croisiere_id' => $this->croisiere()->id,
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

    /** Réservation à l'acompte encaissé, code déjà attribué. */
    private function reservationAcompte(): Reservation
    {
        $reservation = $this->reservation(['statut' => 'confirmee', 'paiement_statut' => 'acompte', 'places_decomptees' => true]);
        Paiement::create(['reservation_id' => $reservation->id, 'type' => 'acompte', 'montant' => 40000, 'statut' => 'reussi', 'reference' => 'jeton-acompte']);
        $reservation->forceFill(['code_paiement' => 'ST-AB2CD'])->save();

        return $reservation->fresh();
    }

    public function test_le_code_genere_a_le_bon_format_et_se_normalise(): void
    {
        $code = Reservation::genererCodePaiement();

        $this->assertMatchesRegularExpression('/^ST-[ABCDEFGHJKLMNPQRSTUVWXYZ2-9]{5}$/', $code);
        $this->assertSame('ST-AB2CD', Reservation::normaliserCode(' st ab2cd '));
        $this->assertSame('ST-AB2CD', Reservation::normaliserCode('ab2cd'));
        $this->assertSame('ST-AB2CD', Reservation::normaliserCode('ST-AB2CD'));
    }

    public function test_un_acompte_encaisse_au_quai_attribue_et_envoie_le_code(): void
    {
        $reservation = $this->reservation();

        $this->actingAs(User::factory()->create())
            ->post(route('admin.reservations.paiement', $reservation), ['montant' => 40000, 'moyen' => 'especes'])
            ->assertRedirect();

        $reservation->refresh();
        $this->assertMatchesRegularExpression('/^ST-[A-Z2-9]{5}$/', $reservation->code_paiement);
        $this->assertNotNull($reservation->code_envoye_le);
        Mail::assertSent(CodePaiementClient::class, fn ($mail) => $mail->hasTo('awa@example.com'));
    }

    public function test_un_acompte_en_ligne_attribue_le_code_et_le_montre_au_tunnel(): void
    {
        $reservation = $this->reservation(['paiement_reference' => 'jeton-acompte']);
        Paiement::create(['reservation_id' => $reservation->id, 'type' => 'acompte', 'montant' => 40000, 'statut' => 'en_attente', 'reference' => 'jeton-acompte']);
        Http::fake([self::CONFIRMER => Http::response(['status' => 'completed', 'amount' => 40000])]);

        $this->assertSame('payee', app(PaymentGatewayService::class)->statutPaiement($reservation));

        $reservation->refresh();
        $this->assertNotNull($reservation->code_paiement);
        Mail::assertSent(CodePaiementClient::class);

        // Un second passage n'attribue pas un nouveau code et ne renvoie rien.
        $code = $reservation->code_paiement;
        app(PaymentGatewayService::class)->statutPaiement($reservation);
        $this->assertSame($code, $reservation->fresh()->code_paiement);
        Mail::assertSent(CodePaiementClient::class, 1);
    }

    public function test_un_paiement_complet_d_un_coup_ne_donne_ni_code_ni_recu(): void
    {
        $reservation = $this->reservation();

        $this->actingAs(User::factory()->create())
            ->post(route('admin.reservations.paiement', $reservation), ['montant' => 105000, 'moyen' => 'especes']);

        $reservation->refresh();
        $this->assertNull($reservation->code_paiement);
        $this->assertNull($reservation->solde_le);
        Mail::assertNotSent(CodePaiementClient::class);
        Mail::assertNotSent(RecuSoldeClient::class);
    }

    public function test_un_code_valide_ouvre_le_recapitulatif(): void
    {
        $reservation = $this->reservationAcompte();

        $this->post(route('solder.valider'), ['code' => 'st-ab2cd'])->assertRedirect(route('solder'));

        $this->get(route('solder'))
            ->assertOk()
            ->assertSee('Sunset du dimanche')
            ->assertSee('Acompte déjà payé')
            ->assertSee('65 000');
        $this->assertSame($reservation->id, session('solde_reservation'));
    }

    public function test_un_code_faux_est_refuse_et_cinq_essais_bloquent(): void
    {
        $this->reservationAcompte();

        for ($i = 0; $i < 5; $i++) {
            $this->from(route('solder'))->post(route('solder.valider'), ['code' => 'ST-ZZZZ'.$i])
                ->assertSessionHasErrors(['code' => "Ce code n'existe pas. Vérifiez-le ou contactez-nous."]);
        }

        // Même le bon code est refusé pendant le blocage.
        $this->from(route('solder'))->post(route('solder.valider'), ['code' => 'ST-AB2CD'])
            ->assertSessionHasErrors('code');
        $this->assertNull(session('solde_reservation'));
    }

    public function test_une_reservation_annulee_ne_s_ouvre_pas(): void
    {
        $reservation = $this->reservationAcompte();
        $reservation->update(['statut' => 'annulee']);

        $this->from(route('solder'))->post(route('solder.valider'), ['code' => 'ST-AB2CD'])->assertSessionHasErrors('code');
    }

    public function test_une_reservation_deja_soldee_le_dit(): void
    {
        $reservation = $this->reservationAcompte();
        Paiement::create(['reservation_id' => $reservation->id, 'type' => 'solde', 'montant' => 65000, 'statut' => 'reussi', 'reference' => 'jeton-solde']);

        $this->withSession(['solde_reservation' => $reservation->id])
            ->get(route('solder'))
            ->assertOk()
            ->assertSee('Votre paiement est déjà soldé.');
    }

    public function test_payer_sans_session_est_refuse(): void
    {
        $this->postJson(route('solder.payer'), ['paiement_reseau' => 'wave', 'paiement_telephone' => '0700000000'])
            ->assertStatus(410);
    }

    public function test_solder_en_ligne_encaisse_le_reste_exact_puis_envoie_le_recu(): void
    {
        $reservation = $this->reservationAcompte();

        Http::fake([
            self::CREER => Http::response(['response_code' => '00', 'token' => 'jeton-solde', 'response_text' => 'Validez sur votre téléphone']),
            self::CONFIRMER => Http::response(['status' => 'completed', 'amount' => 65000]),
        ]);

        $this->withSession(['solde_reservation' => $reservation->id])
            ->postJson(route('solder.payer'), ['paiement_reseau' => 'wave', 'paiement_telephone' => '0700000000', 'montant' => 1])
            ->assertOk()
            ->assertJsonPath('ok', true);

        // Le montant envoyé à la passerelle est le reste recalculé, jamais celui du navigateur.
        Http::assertSent(fn ($requete) => str_contains($requete->url(), 'create')
            && str_contains($requete->body(), '"total_amount":65000'));

        $this->withSession(['solde_reservation' => $reservation->id])
            ->getJson(route('solder.statut'))
            ->assertOk()
            ->assertJson(['statut' => 'payee', 'solde' => true]);

        $reservation->refresh();
        $this->assertTrue($reservation->estSoldee());
        $this->assertNotNull($reservation->solde_le);
        $this->assertSame('En ligne', $reservation->solde_par);
        Mail::assertSent(RecuSoldeClient::class, 1);
    }

    public function test_marquer_comme_solde_au_quai_trace_l_agent_et_envoie_le_recu(): void
    {
        $reservation = $this->reservationAcompte();

        $this->actingAs(User::factory()->create(['name' => 'Agent quai']))
            ->post(route('admin.reservations.paiement', $reservation), ['montant' => 65000, 'moyen' => 'especes']);

        $reservation->refresh();
        $this->assertTrue($reservation->estSoldee());
        $this->assertSame('Agent quai', $reservation->solde_par);
        $this->assertSame('Soldé', $reservation->reglementLibelle());
        Mail::assertSent(RecuSoldeClient::class, 1);
    }

    public function test_le_back_office_retrouve_une_reservation_par_son_code(): void
    {
        $reservation = $this->reservationAcompte();
        $this->reservation(['nom' => 'Autre', 'reference' => 'ST-ZZZZZ']);

        $this->actingAs(User::factory()->create())
            ->get(route('admin.reservations.index', ['q' => 'ab2cd']))
            ->assertOk()
            ->assertSee($reservation->reference)
            ->assertDontSee('ST-ZZZZZ');
    }

    public function test_renvoyer_le_code_depuis_la_fiche(): void
    {
        $reservation = $this->reservationAcompte();

        $this->actingAs(User::factory()->create())
            ->from(route('admin.reservations.show', $reservation))
            ->post(route('admin.reservations.envoyer-code', $reservation))
            ->assertSessionHas('success');

        Mail::assertSent(CodePaiementClient::class);
        $this->assertNotNull($reservation->fresh()->code_envoye_le);
    }

    public function test_la_fiche_montre_le_code_et_le_bouton_solder(): void
    {
        $reservation = $this->reservationAcompte();

        $this->actingAs(User::factory()->create())
            ->get(route('admin.reservations.show', $reservation))
            ->assertOk()
            ->assertSee('ST-AB2CD')
            ->assertSee('Envoyer le code')
            ->assertSee('Marquer comme soldé')
            ->assertSee('Acompte payé');
    }

    public function test_la_page_solder_sans_code_affiche_le_formulaire(): void
    {
        $this->get(route('solder', ['code' => 'ST-AB2CD']))
            ->assertOk()
            ->assertSee('noindex', false)
            ->assertSee('ST-AB2CD');
    }

    public function test_acompte_fixe_par_personne(): void
    {
        Reglage::definir(Reglage::CLE_ACOMPTE_MODE, 'fixe');
        Reglage::definir(Reglage::CLE_ACOMPTE_FIXE, '15000');

        $this->assertSame(45000, Reglage::acompteMinimum(105000, 3));
        // Jamais plus que le total.
        $this->assertSame(20000, Reglage::acompteMinimum(20000, 3));
    }

    /**
     * Le modèle WhatsApp approuvé par Meta ne porte qu'UNE variable, le code :
     * envoyer davantage ferait échouer l'envoi chez Twilio.
     */
    public function test_le_whatsapp_n_envoie_que_le_code(): void
    {
        config([
            'services.whatsapp.modeles.code_paiement' => 'HXmodele',
            'services.twilio.sid' => 'ACessai',
        ]);

        $this->mock(\App\Services\WhatsAppService::class, function ($mock) {
            $mock->shouldReceive('envoyerContenu')
                ->once()
                ->with('2250700000000', 'HXmodele', ['1' => 'ST-AB2CD']);
        });

        $rapport = app(\App\Services\SoldeEnLigne::class)->envoyerCode($this->reservationAcompte());

        $this->assertTrue($rapport['whatsapp']);
    }
}
