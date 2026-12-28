<?php

namespace Tests\Feature;

use App\Mail\RecapitulatifClient;
use App\Models\CodePromo;
use App\Models\CodePromoJournal;
use App\Models\Croisiere;
use App\Models\Offre;
use App\Models\Paiement;
use App\Models\Reglage;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

/**
 * Codes promo, modules 1 à 3 : reprend les points de recette du cahier des
 * charges (partie 8.2).
 */
class CodesPromoTest extends TestCase
{
    use RefreshDatabase;

    private Offre $vip;

    private Offre $standard;

    private Offre $enfant;

    private Croisiere $croisiere;

    protected function setUp(): void
    {
        parent::setUp();

        Mail::fake();

        $this->vip = Offre::create(['titre' => 'Pass VIP', 'prix_a_partir_de' => 60000, 'actif' => true, 'ordre' => 1]);
        $this->standard = Offre::create(['titre' => 'Pass Standard', 'prix_a_partir_de' => 35000, 'actif' => true, 'ordre' => 2]);
        $this->enfant = Offre::create(['titre' => 'Pass Enfant', 'prix_a_partir_de' => 15000, 'actif' => true, 'ordre' => 3]);

        $this->croisiere = Croisiere::create([
            'titre' => 'Sunset du dimanche',
            'date_heure' => now()->addDays(10),
            'lieu_depart' => 'Abidjan',
            'capacite_totale' => 55,
            'places_reservees' => 0,
            'statut' => 'ouverte',
            'recurrence' => 'ponctuelle',
        ]);
    }

    private function code(array $attributs = []): CodePromo
    {
        return CodePromo::create($attributs + [
            'code' => 'CAROLLE10',
            'type_beneficiaire' => 'Commercial',
            'beneficiaire' => 'Carolle',
            'reduction_type' => 'pourcentage',
            'reduction_valeur' => 10,
            'formules' => null,
            'actif' => true,
        ]);
    }

    private function appliquer(string $code, Offre $pass, int $adultes, int $enfants = 0)
    {
        return $this->postJson(route('reservation.promo'), [
            'code' => $code, 'offre_id' => $pass->id, 'nombre_adultes' => $adultes, 'nombre_enfants' => $enfants,
        ])->assertOk();
    }

    private function reserver(array $donnees = [])
    {
        return $this->postJson(route('reservation.store'), $donnees + [
            'croisiere_id' => $this->croisiere->id,
            'offre_id' => $this->standard->id,
            'nom' => 'Kouame', 'prenom' => 'Awa', 'telephone' => '0700000000', 'email' => 'awa@example.com',
            'nombre_adultes' => 2, 'nombre_enfants' => 1,
        ]);
    }

    private function admin(): User
    {
        return User::factory()->create(['name' => 'Direction']);
    }

    // ─── Module 2 : le code dans la réservation ──────────────────────────────

    public function test_une_reservation_sans_code_ne_change_pas(): void
    {
        $this->reserver()->assertOk();

        $r = Reservation::first();
        $this->assertSame(85000, $r->montant);
        $this->assertNull($r->code_promo_id);
        $this->assertSame(0, $r->reduction_promo);
    }

    public function test_code_en_pourcentage_au_franc_pres_et_casse_ignoree(): void
    {
        $this->code(['reduction_valeur' => 15]);

        // 2 Standard + 1 Enfant = 85 000 ; 15 % par place : 5 250 × 2 + 2 250 = 12 750.
        $this->appliquer('  carolle10 ', $this->standard, 2, 1)
            ->assertJson([
                'ok' => true, 'code' => 'CAROLLE10', 'message' => 'Code CAROLLE10 appliqué : -15 %',
                'montant_initial' => 85000, 'reduction' => 12750, 'montant' => 72250,
            ]);
    }

    public function test_code_en_montant_fixe_par_place(): void
    {
        $this->code(['reduction_type' => 'montant', 'reduction_valeur' => 5000]);

        $this->appliquer('CAROLLE10', $this->vip, 3)
            ->assertJson(['ok' => true, 'montant_initial' => 180000, 'reduction' => 15000, 'montant' => 165000]);
    }

    public function test_la_reduction_ne_touche_que_les_formules_du_code(): void
    {
        $this->code(['formules' => [$this->vip->id]]);

        $this->appliquer('CAROLLE10', $this->standard, 2)
            ->assertJson(['ok' => false, 'message' => 'Code non valable pour cette formule.']);

        // 2 VIP + 1 enfant : seules les places VIP sont réduites.
        $this->appliquer('CAROLLE10', $this->vip, 2, 1)
            ->assertJson(['ok' => true, 'montant_initial' => 135000, 'reduction' => 12000, 'montant' => 123000]);
    }

    public function test_les_refus_ont_chacun_leur_message(): void
    {
        $this->code(['code' => 'EXPIRE', 'date_fin' => now()->subDay()]);
        $this->code(['code' => 'INACTIF', 'actif' => false]);
        $this->code(['code' => 'EPUISE', 'max_utilisations' => 1]);
        $this->code(['code' => 'BIENTOT', 'date_debut' => now()->addWeek()]);
        Reservation::create([
            'reference' => Reservation::genererReference(), 'nom' => 'X', 'telephone' => '1', 'nombre_personnes' => 1,
            'statut' => 'confirmee', 'code_promo_id' => CodePromo::where('code', 'EPUISE')->value('id'),
        ]);

        $this->appliquer('INCONNU', $this->standard, 1)->assertJson(['ok' => false, 'message' => 'Code inconnu.']);
        $this->appliquer('expire', $this->standard, 1)->assertJson(['ok' => false, 'message' => 'Code expiré.']);
        $this->appliquer('inactif', $this->standard, 1)->assertJson(['ok' => false, 'message' => "Ce code n'est plus actif."]);
        $this->appliquer('epuise', $this->standard, 1)->assertJson(['ok' => false, 'message' => "Nombre d'utilisations atteint."]);
        $this->appliquer('bientot', $this->standard, 1)->assertJson(['ok' => false, 'message' => "Ce code n'est pas encore valable."]);
    }

    public function test_un_code_a_zero_pour_cent_sert_au_suivi(): void
    {
        $this->code(['code' => 'SUIVI', 'reduction_valeur' => 0]);

        $this->appliquer('suivi', $this->standard, 2)->assertJson(['ok' => true, 'reduction' => 0, 'montant' => 70000]);
    }

    public function test_la_reservation_enregistre_le_code_et_le_montant_reduit(): void
    {
        $this->code(['reduction_valeur' => 10]);

        $this->reserver(['code_promo' => 'carolle10'])->assertOk()->assertJson(['montant' => 76500]);

        $r = Reservation::first();
        $this->assertSame('CAROLLE10', $r->code_promo);
        $this->assertSame('Carolle', $r->promo_beneficiaire);
        $this->assertSame(85000, $r->montant_initial);
        $this->assertSame(8500, $r->reduction_promo);
        Mail::assertSent(RecapitulatifClient::class, fn ($m) => str_contains($m->render(), 'CAROLLE10') && str_contains($m->render(), '8 500'));
    }

    public function test_un_code_refuse_au_moment_de_payer_ne_passe_pas(): void
    {
        $this->code(['formules' => [$this->vip->id]]);

        $this->reserver(['code_promo' => 'CAROLLE10'])->assertStatus(422)->assertJsonValidationErrors('code_promo');
        $this->reserver(['code_promo' => 'INVENTE'])->assertStatus(422)->assertJsonValidationErrors('code_promo');
        $this->assertSame(0, Reservation::count());
    }

    public function test_une_utilisation_ne_compte_qu_une_fois_confirmee_et_l_annulation_la_libere(): void
    {
        $code = $this->code(['max_utilisations' => 1]);

        $this->reserver(['code_promo' => 'CAROLLE10'])->assertOk();
        $r = Reservation::first();
        $this->assertSame(0, $code->utilisations());

        // En attente : le code reste disponible.
        $this->appliquer('CAROLLE10', $this->standard, 1)->assertJson(['ok' => true]);

        $r->update(['statut' => 'confirmee']);
        $this->appliquer('CAROLLE10', $this->standard, 1)->assertJson(['ok' => false, 'message' => "Nombre d'utilisations atteint."]);

        $r->update(['statut' => 'annulee']);
        $this->appliquer('CAROLLE10', $this->standard, 1)->assertJson(['ok' => true]);
    }

    public function test_le_lien_personnalise_ouvre_le_formulaire_avec_le_code(): void
    {
        $this->get('/reserver?promo=carolle10')->assertRedirect(route('reservation', ['promo' => 'carolle10']));

        $this->get(route('reservation', ['promo' => 'carolle10']))
            ->assertOk()
            ->assertSee('data-initial="CAROLLE10"', false)
            ->assertSee('Avez-vous un code promo ?');
    }

    // ─── Module 1 : gestion en back-office ───────────────────────────────────

    public function test_creer_un_code_genere_et_journalise(): void
    {
        $this->actingAs($this->admin())->post(route('admin.codes-promo.store'), [
            'code' => '',
            'type_beneficiaire' => 'Influenceur',
            'beneficiaire' => 'Awa Kouamé',
            'reduction_type' => 'montant',
            'reduction_valeur' => 5000,
            'formules_toutes' => '0',
            'formules' => [$this->vip->id, $this->standard->id],
            'actif' => '1',
        ])->assertRedirect();

        $code = CodePromo::first();
        $this->assertSame('AWAKOUAME', $code->code);
        $this->assertSame([$this->vip->id, $this->standard->id], $code->formules);
        $this->assertDatabaseHas('codes_promo_journal', ['code' => 'AWAKOUAME', 'action' => 'creation', 'auteur' => 'Direction']);
    }

    public function test_un_code_existant_ne_peut_pas_etre_recree_meme_en_minuscules(): void
    {
        $this->code();

        $this->actingAs($this->admin())->post(route('admin.codes-promo.store'), [
            'code' => 'carolle10', 'type_beneficiaire' => 'Commercial', 'beneficiaire' => 'Autre',
            'reduction_type' => 'pourcentage', 'reduction_valeur' => 5, 'formules_toutes' => '1', 'actif' => '1',
        ])->assertSessionHasErrors('code');
    }

    public function test_modifier_desactiver_et_journal(): void
    {
        $code = $this->code();
        $admin = $this->admin();

        $this->actingAs($admin)->put(route('admin.codes-promo.update', $code), [
            'code' => 'CAROLLE10', 'type_beneficiaire' => 'Commercial', 'beneficiaire' => 'Carolle',
            'reduction_type' => 'pourcentage', 'reduction_valeur' => 20, 'formules_toutes' => '1', 'actif' => '1',
        ])->assertRedirect();
        $this->assertSame(20, $code->fresh()->reduction_valeur);

        $this->actingAs($admin)->patch(route('admin.codes-promo.basculer', $code));
        $this->assertFalse($code->fresh()->actif);

        $this->assertSame(['desactivation', 'modification'], CodePromoJournal::orderByDesc('id')->pluck('action')->all());
        $this->assertStringContainsString('valeur : 10 → 20', CodePromoJournal::where('action', 'modification')->value('details'));
    }

    public function test_un_code_utilise_ne_se_supprime_pas(): void
    {
        $utilise = $this->code();
        $libre = $this->code(['code' => 'LIBRE']);
        Reservation::create(['reference' => 'ST-AAAAA', 'nom' => 'X', 'telephone' => '1', 'nombre_personnes' => 1, 'statut' => 'annulee', 'code_promo_id' => $utilise->id]);
        $admin = $this->admin();

        $this->actingAs($admin)->delete(route('admin.codes-promo.destroy', $utilise))->assertSessionHasErrors('code');
        $this->assertModelExists($utilise);

        $this->actingAs($admin)->delete(route('admin.codes-promo.destroy', $libre))->assertRedirect(route('admin.codes-promo.index'));
        $this->assertModelMissing($libre);
        $this->assertDatabaseHas('codes_promo_journal', ['code' => 'LIBRE', 'action' => 'suppression', 'code_promo_id' => null]);
    }

    public function test_generer_plusieurs_codes_avec_un_prefixe(): void
    {
        $this->code(['code' => 'INFLU-AWA']);

        $this->actingAs($this->admin())->post(route('admin.codes-promo.generer'), [
            'prefixe' => 'influ',
            'beneficiaires' => "Awa\nMoussa Traoré\n\nMoussa Traoré",
            'type_beneficiaire' => 'Influenceur',
            'reduction_type' => 'pourcentage',
            'reduction_valeur' => 10,
            'formules_toutes' => '1',
            'actif' => '1',
        ])->assertRedirect();

        $this->assertEqualsCanonicalizing(['INFLU-AWA', 'INFLU-AWA2', 'INFLU-MOUSSATRAORE'], CodePromo::pluck('code')->all());
        $this->assertSame(2, CodePromoJournal::where('action', 'generation')->count());
    }

    public function test_dupliquer_pre_remplit_le_formulaire(): void
    {
        $code = $this->code(['note' => 'Accord salon']);

        $this->actingAs($this->admin())->get(route('admin.codes-promo.create', ['dupliquer' => $code->id]))
            ->assertOk()
            ->assertSee('Dupliquer le code CAROLLE10')
            ->assertSee('Accord salon');
    }

    public function test_ajouter_un_type_de_beneficiaire(): void
    {
        $this->actingAs($this->admin())->post(route('admin.codes-promo.types'), ['types' => "Commercial\nAmbassadeur\n"]);

        $this->assertSame(['Commercial', 'Ambassadeur'], Reglage::typesBeneficiaire());
    }

    public function test_les_pages_du_back_office_s_affichent(): void
    {
        $code = $this->code();
        $admin = $this->admin();

        foreach ([
            route('admin.codes-promo.index'),
            route('admin.codes-promo.index', ['statut' => 'actif', 'type' => 'Commercial', 'du' => '2026-01-01', 'au' => '2027-12-31']),
            route('admin.codes-promo.create'),
            route('admin.codes-promo.edit', $code),
            route('admin.codes-promo.show', $code),
            route('admin.codes-promo.generation'),
            route('admin.codes-promo.journal'),
            route('admin.codes-promo.statistiques'),
        ] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }

    // ─── Module 3 : statistiques ─────────────────────────────────────────────

    public function test_statistiques_classement_et_annulation_exclue(): void
    {
        $carolle = $this->code();
        $awa = $this->code(['code' => 'AWA', 'beneficiaire' => 'Awa', 'type_beneficiaire' => 'Influenceur']);

        $resa = function (CodePromo $code, string $statut, int $paye, int $adultes = 2, int $enfants = 0) {
            $r = Reservation::create([
                'reference' => Reservation::genererReference(), 'nom' => 'Client', 'telephone' => '1',
                'croisiere_id' => $this->croisiere->id, 'offre_id' => $this->vip->id, 'pass_libelle' => 'Pass VIP',
                'nombre_personnes' => $adultes + $enfants, 'nombre_adultes' => $adultes, 'nombre_enfants' => $enfants,
                'montant' => 100000, 'reduction_promo' => 1000, 'statut' => $statut, 'code_promo_id' => $code->id,
            ]);
            Paiement::create(['reservation_id' => $r->id, 'type' => 'total', 'montant' => $paye, 'statut' => 'reussi']);
        };

        $resa($carolle, 'confirmee', 50000, 2, 1);
        $resa($awa, 'confirmee', 90000);
        $resa($awa, 'confirmee', 90000);
        $resa($carolle, 'annulee', 70000);
        Reservation::create(['reference' => 'ST-SANS1', 'nom' => 'Sans', 'telephone' => '1', 'nombre_personnes' => 1, 'nombre_adultes' => 1, 'statut' => 'confirmee']);

        $page = $this->actingAs($this->admin())->get(route('admin.codes-promo.statistiques', ['tri' => 'ca']))->assertOk();
        $lignes = $page->viewData('lignes');

        $this->assertSame(['AWA', 'CAROLLE10'], array_column($lignes, 'libelle'));
        $this->assertSame(2, $lignes[0]['reservations']);
        $this->assertSame(180000, $lignes[0]['ca']);
        // La réservation annulée de Carolle est sortie des chiffres.
        $this->assertSame(1, $lignes[1]['reservations']);
        $this->assertSame(['Pass VIP' => 2, 'Pass Enfant' => 1], $lignes[1]['places']);

        $comparaison = $page->viewData('comparaison');
        $this->assertSame(3, $comparaison['avec']['reservations']);
        $this->assertSame(1, $comparaison['sans']['reservations']);

        // Par type de bénéficiaire.
        $parType = $this->get(route('admin.codes-promo.statistiques', ['groupe' => 'type']))->viewData('lignes');
        $this->assertSame(['Influenceur', 'Commercial'], array_column($parType, 'libelle'));
    }

    public function test_exports_excel_et_csv(): void
    {
        $code = $this->code();
        Reservation::create([
            'reference' => 'ST-EXP01', 'nom' => 'Client', 'telephone' => '1', 'offre_id' => $this->vip->id, 'pass_libelle' => 'Pass VIP',
            'nombre_personnes' => 2, 'nombre_adultes' => 2, 'statut' => 'confirmee', 'code_promo_id' => $code->id, 'reduction_promo' => 12000,
        ]);
        $admin = $this->admin();

        $xlsx = $this->actingAs($admin)->get(route('admin.codes-promo.statistiques.xlsx'))->assertOk();
        $this->assertStringStartsWith('PK', $xlsx->getContent());

        $csv = $this->actingAs($admin)->get(route('admin.codes-promo.statistiques.csv', ['type' => 'Commercial']))->assertOk()->streamedContent();
        $this->assertStringContainsString('CAROLLE10;Carolle;Commercial', $csv);
        $this->assertStringContainsString(';12000;', $csv);
    }

    public function test_la_fiche_reservation_montre_le_code_et_le_beneficiaire(): void
    {
        $code = $this->code();
        $r = Reservation::create([
            'reference' => 'ST-FICHE', 'nom' => 'Client', 'telephone' => '1', 'nombre_personnes' => 2, 'statut' => 'en_attente',
            'code_promo_id' => $code->id, 'code_promo' => 'CAROLLE10', 'promo_beneficiaire' => 'Carolle',
            'montant_initial' => 70000, 'reduction_promo' => 7000, 'montant' => 63000,
        ]);

        $this->actingAs($this->admin())->get(route('admin.reservations.show', $r))
            ->assertOk()
            ->assertSee('CAROLLE10')
            ->assertSee('Carolle')
            ->assertSee('-7 000 FCFA');
    }
}
