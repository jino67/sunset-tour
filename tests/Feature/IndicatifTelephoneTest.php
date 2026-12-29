<?php

namespace Tests\Feature;

use App\Models\Croisiere;
use App\Models\DemandePrivatisation;
use App\Models\Offre;
use App\Models\Prospect;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

/**
 * Indicatif pays sur les champs téléphone : +225 par défaut, un autre pays
 * au choix. Le middleware FusionnerIndicatifs réunit les deux morceaux avant
 * la validation, les contrôleurs ne voient qu'un champ.
 */
class IndicatifTelephoneTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Mail::fake();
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

    private function offre(): Offre
    {
        return Offre::create(['titre' => 'Pass Standard', 'prix_a_partir_de' => 35000, 'ordre' => 1, 'actif' => true]);
    }

    private function privatisation(array $champs): \Illuminate\Testing\TestResponse
    {
        return $this->post(route('privatisation.store'), $champs + [
            'nom' => 'Kouame',
            'prenom' => 'Awa',
            'statut_demandeur' => 'particulier',
            'type_evenement' => 'Anniversaire',
        ]);
    }

    // ─── Le middleware ───────────────────────────────────────────────────────

    public function test_le_middleware_reunit_les_champs_simples_imbriques_et_json(): void
    {
        Route::middleware('web')->post('/essai-indicatifs', fn (Request $request) => $request->all());

        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);

        $this->post('/essai-indicatifs', [
            'telephone' => '06 12 34 56 78',
            'telephone_indicatif' => '33',
            'r' => ['telephone_du_client' => '07 58 78 30 93', 'telephone_du_client_indicatif' => '225', 'nom' => 'Awa'],
        ])->assertExactJson([
            'telephone' => '+33 6 12 34 56 78',
            'r' => ['telephone_du_client' => '+225 07 58 78 30 93', 'nom' => 'Awa'],
        ]);

        $this->postJson('/essai-indicatifs', ['telephone' => '70 12 34 56', 'telephone_indicatif' => '226'])
            ->assertExactJson(['telephone' => '+226 70 12 34 56']);

        // Ancienne page restée ouverte : pas de liste, le numéro passe tel quel.
        $this->post('/essai-indicatifs', ['telephone' => '07 58 78 30 93'])
            ->assertExactJson(['telephone' => '07 58 78 30 93']);
    }

    // ─── Formulaires publics ─────────────────────────────────────────────────

    public function test_la_privatisation_enregistre_le_numero_avec_son_indicatif(): void
    {
        $this->privatisation(['telephone' => '06 12 34 56 78', 'telephone_indicatif' => '33'])->assertSessionHasNoErrors();
        $this->privatisation(['telephone' => '07 58 78 30 93', 'telephone_indicatif' => '225'])->assertSessionHasNoErrors();

        $this->assertSame(
            ['+33 6 12 34 56 78', '+225 07 58 78 30 93'],
            DemandePrivatisation::orderBy('id')->pluck('telephone')->all()
        );
    }

    public function test_apres_une_erreur_le_pays_choisi_reste_selectionne(): void
    {
        $this->from(route('privatisation'))
            ->privatisation(['telephone' => '06 12 34 56 78', 'telephone_indicatif' => '33', 'nom' => ''])
            ->assertSessionHasErrors('nom');

        $page = $this->get(route('privatisation'))->assertOk()->getContent();

        $this->assertMatchesRegularExpression('/<option value="33"\s+selected/', $page);
        $this->assertStringContainsString('value="6 12 34 56 78"', $page);
    }

    public function test_les_formulaires_proposent_225_par_defaut(): void
    {
        foreach ([route('privatisation'), route('decouvrir'), route('reservation')] as $url) {
            $page = $this->get($url)->assertOk()->getContent();

            $this->assertMatchesRegularExpression('/<option value="225"\s+selected/', $page, $url);
            $this->assertStringContainsString('+33 France', $page, $url);
        }
    }

    public function test_decouvrir_enregistre_le_numero_avec_son_indicatif(): void
    {
        $this->post(route('decouvrir.store'), [
            'prenom' => 'Awa',
            'nom' => 'Kouame',
            'email' => 'awa@example.com',
            'type_evenement' => 'billetterie',
            'telephone' => '6 12 34 56 78',
            'telephone_indicatif' => '33',
        ])->assertSessionHasNoErrors();

        $this->assertSame('+33 6 12 34 56 78', Prospect::firstOrFail()->telephone);
    }

    public function test_la_reservation_enregistre_le_numero_envoye_par_le_script(): void
    {
        $this->postJson(route('reservation.store'), [
            'croisiere_id' => $this->croisiere()->id,
            'offre_id' => $this->offre()->id,
            'nom' => 'Kouame',
            'prenom' => 'Awa',
            'telephone' => '07 58 78 30 93',
            'telephone_indicatif' => '225',
            'email' => 'awa@example.com',
            'nombre_adultes' => 2,
            'nombre_enfants' => 0,
        ])->assertOk()->assertJsonPath('ok', true);

        $reservation = Reservation::firstOrFail();
        $this->assertSame('+225 07 58 78 30 93', $reservation->telephone);
        $this->assertStringContainsString('wa.me/2250758783093', $reservation->lienWhatsApp());
    }

    // ─── Mobile Money : numéros ivoiriens seulement ──────────────────────────

    public function test_un_numero_etranger_sans_numero_mobile_money_recoit_un_message_clair(): void
    {
        config([
            'services.payment.base_url' => 'https://app.rayplusmoney.com',
            'services.payment.api_key' => 'cle',
            'services.payment.api_token' => 'jeton',
        ]);
        Http::fake();

        $this->postJson(route('reservation.store'), [
            'croisiere_id' => $this->croisiere()->id,
            'offre_id' => $this->offre()->id,
            'nom' => 'Martin',
            'prenom' => 'Louise',
            'telephone' => '06 12 34 56 78',
            'telephone_indicatif' => '33',
            'email' => 'louise@example.com',
            'nombre_adultes' => 1,
            'nombre_enfants' => 0,
            'paiement_reseau' => 'wave',
        ])->assertOk()
            ->assertJsonPath('paiement.mode', 'echec')
            ->assertJsonPath('paiement.rejouable', true)
            ->assertJsonPath('paiement.erreur', 'Le paiement Mobile Money se fait avec un numéro de Côte d\'Ivoire : indiquez celui qui va payer.');

        // Rien n'est parti vers la passerelle, et la réservation est gardée.
        Http::assertNothingSent();
        $this->assertSame('+33 6 12 34 56 78', Reservation::firstOrFail()->telephone);
    }

    public function test_le_solde_refuse_un_numero_etranger(): void
    {
        config([
            'services.payment.base_url' => 'https://app.rayplusmoney.com',
            'services.payment.api_key' => 'cle',
            'services.payment.api_token' => 'jeton',
        ]);
        Http::fake();

        $reservation = Reservation::create([
            'reference' => Reservation::genererReference(),
            'croisiere_id' => $this->croisiere()->id,
            'nom' => 'Martin',
            'prenom' => 'Louise',
            'telephone' => '+33 6 12 34 56 78',
            'email' => 'louise@example.com',
            'nombre_personnes' => 1,
            'nombre_adultes' => 1,
            'nombre_enfants' => 0,
            'montant' => 35000,
            'statut' => 'en_attente',
            'paiement_statut' => 'non_paye',
        ]);

        $this->withSession(['solde_reservation' => $reservation->id])
            ->postJson(route('solder.payer'), ['paiement_reseau' => 'wave', 'paiement_telephone' => '+33 6 12 34 56 78'])
            ->assertStatus(422)
            ->assertJsonValidationErrors('paiement_telephone');

        Http::assertNothingSent();
    }

    // ─── Relecture en back-office ────────────────────────────────────────────

    public function test_le_lien_whatsapp_garde_l_indicatif_etranger(): void
    {
        $this->assertStringContainsString('wa.me/33612345678?', (new Reservation(['telephone' => '+33 6 12 34 56 78']))->lienWhatsApp());
        $this->assertStringContainsString('wa.me/2250711111626?', (new Reservation(['telephone' => '07 11 11 16 26']))->lienWhatsApp());
        $this->assertStringContainsString('wa.me/33612345678?', (new DemandePrivatisation(['telephone' => '+33 6 12 34 56 78']))->lienWhatsApp());
    }

    public function test_le_repertoire_reunit_un_client_saisi_avec_et_sans_indicatif(): void
    {
        $croisiere = $this->croisiere();
        foreach (['07 11 11 16 26', '+225 07 11 11 16 26'] as $telephone) {
            Reservation::create([
                'reference' => Reservation::genererReference(),
                'croisiere_id' => $croisiere->id,
                'nom' => 'Kouame',
                'telephone' => $telephone,
                'email' => null,
                'nombre_personnes' => 1,
                'statut' => 'en_attente',
                'paiement_statut' => 'non_paye',
            ]);
        }

        $this->actingAs(User::factory()->create())
            ->get(route('admin.clients.index'))
            ->assertOk()
            ->assertViewHas('clients', fn ($clients) => count($clients) === 1);
    }
}
