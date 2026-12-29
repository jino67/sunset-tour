<?php

namespace Tests\Feature;

use App\Models\CodePromo;
use App\Models\Commercial;
use App\Models\Formulaire;
use App\Models\FormulaireChamp;
use App\Models\Offre;
use App\Models\Reservation;
use App\Models\Saisie;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

/**
 * Espace commercial (module 4) : reprend les points de recette du cahier des
 * charges (partie 8.2) et les règles de sécurité (partie 7.2).
 */
class EspaceCommercialTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        RateLimiter::clear('espace:fati|127.0.0.1');
        RateLimiter::clear('espace-ip:127.0.0.1');
    }

    private function commercial(string $nom = 'Fati', string $identifiant = 'fati', string $code = 'ABCD2345'): Commercial
    {
        $c = Commercial::create(['nom' => $nom, 'identifiant' => $identifiant, 'actif' => true]);
        $c->definirCode($code);

        return $c->fresh();
    }

    private function connecter(string $identifiant = 'fati', string $code = 'ABCD2345')
    {
        return $this->post(route('espace.se-connecter'), ['identifiant' => $identifiant, 'code' => $code]);
    }

    private function suiviCommercial(): array
    {
        return [
            'action' => 'envoyer',
            'r' => [
                'date_de_lechange' => now()->toDateString(),
                'telephone_du_client' => '07 11 11 16 26',
                'nom_du_client' => 'Kouamé Awa',
                'action_realisee' => 'Appel',
                'statut_apres_lechange' => 'Intéressé',
                'compte_rendu' => 'Veut 4 places VIP.',
                'prochaine_relance' => now()->subDay()->toDateString(),
                'prochaine_action' => 'Envoyer le lien de paiement',
                'nombre_de_personnes' => '4',
                'montant_prevu_fcfa' => '240000',
            ],
        ];
    }

    public function test_les_deux_documents_de_depart_existent_avec_les_champs_du_modele(): void
    {
        $commercial = Formulaire::where('cle', 'suivi-commercial')->firstOrFail();
        $cles = $commercial->champs()->pluck('cle')->all();

        foreach (['date_de_lechange', 'telephone_du_client', 'action_realisee', 'statut_apres_lechange', 'prochaine_relance', 'origine', 'formule', 'montant_prevu_fcfa'] as $cle) {
            $this->assertContains($cle, $cles);
        }
        $this->assertTrue(Formulaire::where('cle', 'suivi-communication')->exists());
    }

    public function test_un_commercial_se_connecte_remplit_ses_deux_documents_et_ne_voit_que_les_siens(): void
    {
        $fati = $this->commercial();
        $autre = $this->commercial('Annabelle', 'annabelle');
        $saisieAutre = Saisie::create(['formulaire_id' => Formulaire::where('cle', 'suivi-commercial')->value('id'), 'commercial_id' => $autre->id, 'statut' => 'envoyee', 'valeurs' => ['nom_du_client' => 'Client secret']]);

        // Casse et espaces ignorés dans le code.
        $this->connecter('FATI', ' abcd 2345 ')->assertRedirect(route('espace.accueil'));

        $this->post(route('espace.enregistrer', 'suivi-commercial'), $this->suiviCommercial())->assertRedirect();
        $this->post(route('espace.enregistrer', 'suivi-communication'), ['action' => 'envoyer', 'r' => [
            'date_de_publication' => now()->toDateString(), 'canal' => 'Instagram', 'type_de_contenu' => 'Story',
            'vues_ou_personnes_touchees' => '1200',
        ]])->assertRedirect();

        $this->assertSame(2, $fati->saisies()->where('statut', 'envoyee')->count());
        $this->assertSame(240000, $fati->saisies()->first()->valeur('montant_prevu_fcfa'));

        $this->get(route('espace.saisies'))->assertOk()->assertSee('Kouamé Awa')->assertDontSee('Client secret');
        $this->get(route('espace.modifier', $saisieAutre))->assertNotFound();
        $this->put(route('espace.mettre-a-jour', $saisieAutre), $this->suiviCommercial())->assertNotFound();
    }

    public function test_brouillon_sans_obligatoires_puis_envoi_qui_les_exige(): void
    {
        $fati = $this->commercial();
        $this->connecter();

        $this->post(route('espace.enregistrer', 'suivi-commercial'), ['action' => 'brouillon', 'r' => ['nom_du_client' => 'Moussa']])
            ->assertSessionHasNoErrors();
        $saisie = $fati->saisies()->first();
        $this->assertTrue($saisie->estBrouillon());

        $this->put(route('espace.mettre-a-jour', $saisie), ['action' => 'envoyer', 'r' => ['nom_du_client' => 'Moussa']])
            ->assertSessionHasErrors('r.telephone_du_client');
        $this->assertTrue($saisie->fresh()->estBrouillon());

        $this->put(route('espace.mettre-a-jour', $saisie), $this->suiviCommercial())->assertSessionHasNoErrors();
        $this->assertSame('envoyee', $saisie->fresh()->statut);
        $this->assertNotNull($saisie->fresh()->envoyee_le);
    }

    public function test_une_valeur_hors_liste_est_refusee(): void
    {
        $this->commercial();
        $this->connecter();

        $donnees = $this->suiviCommercial();
        $donnees['r']['statut_apres_lechange'] = 'Inventé';

        $this->post(route('espace.enregistrer', 'suivi-commercial'), $donnees)->assertSessionHasErrors('r.statut_apres_lechange');
    }

    public function test_un_compte_desactive_ne_se_connecte_plus_et_garde_ses_donnees(): void
    {
        $fati = $this->commercial();
        $this->connecter();
        $this->post(route('espace.enregistrer', 'suivi-commercial'), $this->suiviCommercial());

        $fati->update(['actif' => false]);

        // La session ouverte est coupée, et la connexion refusée.
        $this->get(route('espace.accueil'))->assertRedirect(route('espace.connexion'));
        $this->connecter()->assertSessionHasErrors(['code' => "Ce compte est désactivé. Contactez l'administrateur."]);
        $this->assertSame(1, $fati->saisies()->count());
    }

    public function test_cinq_codes_faux_bloquent_la_connexion(): void
    {
        $this->commercial();

        for ($i = 0; $i < 5; $i++) {
            $this->connecter('fati', 'FAUX'.$i)->assertSessionHasErrors(['code' => "Identifiant ou code d'accès incorrect."]);
        }

        $this->connecter()->assertSessionHasErrors('code');
        $this->get(route('espace.accueil'))->assertRedirect(route('espace.connexion'));
    }

    public function test_deconnexion_apres_trente_minutes_sans_activite(): void
    {
        $this->commercial();
        $this->connecter();
        $this->get(route('espace.accueil'))->assertOk();

        $this->travel(29)->minutes();
        $this->get(route('espace.accueil'))->assertOk();

        $this->travel(31)->minutes();
        $this->get(route('espace.accueil'))->assertRedirect(route('espace.connexion'));
    }

    public function test_un_code_reinitialise_ferme_la_session_ouverte(): void
    {
        $fati = $this->commercial();
        $this->connecter();

        $fati->definirCode('NOUVEAU22');

        $this->get(route('espace.accueil'))->assertRedirect(route('espace.connexion'));
    }

    public function test_relances_et_resultats_du_code_promo_sur_l_accueil(): void
    {
        $vip = Offre::create(['titre' => 'Pass VIP', 'prix_a_partir_de' => 60000, 'actif' => true]);
        $code = CodePromo::create(['code' => 'FATI10', 'type_beneficiaire' => 'Commercial', 'beneficiaire' => 'Fati', 'reduction_type' => 'pourcentage', 'reduction_valeur' => 10, 'actif' => true]);
        Reservation::create(['reference' => 'ST-PROMO', 'nom' => 'X', 'telephone' => '1', 'offre_id' => $vip->id, 'pass_libelle' => 'Pass VIP', 'nombre_personnes' => 3, 'nombre_adultes' => 3, 'statut' => 'confirmee', 'code_promo_id' => $code->id]);
        $fati = $this->commercial();
        $fati->update(['code_promo_id' => $code->id]);

        $this->connecter();
        $this->post(route('espace.enregistrer', 'suivi-commercial'), $this->suiviCommercial());

        $this->get(route('espace.accueil'))
            ->assertOk()
            ->assertSee('Mes relances')
            ->assertSee('Kouamé Awa')
            ->assertSee('En retard')
            ->assertSee('FATI10')
            ->assertSee('3 Pass VIP');
    }

    // ─── Back-office ─────────────────────────────────────────────────────────

    public function test_l_admin_cree_un_compte_et_le_code_affiche_une_fois_permet_de_se_connecter(): void
    {
        $admin = User::factory()->create();

        $reponse = $this->actingAs($admin)->post(route('admin.espace.commerciaux.store'), ['nom' => 'Fati Koné', 'code_acces' => '']);
        $commercial = Commercial::first();
        $code = session('code_affiche');

        $reponse->assertRedirect(route('admin.espace.commerciaux.edit', $commercial));
        $this->assertSame('fati.kone', $commercial->identifiant);
        $this->assertMatchesRegularExpression('/^[A-Z2-9]{8}$/', $code);
        $this->assertNotSame($code, $commercial->getRawOriginal('code_acces'));

        $this->actingAs($admin)->get(route('admin.espace.commerciaux.edit', $commercial))->assertSee($code);
        // Plus jamais ensuite.
        $this->actingAs($admin)->get(route('admin.espace.commerciaux.edit', $commercial))->assertDontSee($code);

        $this->connecter('fati.kone', $code)->assertRedirect(route('espace.accueil'));
    }

    public function test_l_admin_voit_toutes_les_saisies_filtre_et_exporte(): void
    {
        $fati = $this->commercial();
        $anna = $this->commercial('Annabelle', 'annabelle');
        $id = Formulaire::where('cle', 'suivi-commercial')->value('id');
        Saisie::create(['formulaire_id' => $id, 'commercial_id' => $fati->id, 'statut' => 'envoyee', 'valeurs' => ['nom_du_client' => 'Client de Fati', 'montant_prevu_fcfa' => 70000]]);
        Saisie::create(['formulaire_id' => $id, 'commercial_id' => $anna->id, 'statut' => 'envoyee', 'valeurs' => ['nom_du_client' => 'Client de Annabelle']]);
        $admin = User::factory()->create();

        $this->actingAs($admin)->get(route('admin.espace.saisies.index'))->assertOk()->assertSee('Client de Fati')->assertSee('Client de Annabelle');
        $this->actingAs($admin)->get(route('admin.espace.saisies.index', ['commercial_id' => $anna->id]))->assertSee('Client de Annabelle')->assertDontSee('Client de Fati');
        $this->actingAs($admin)->get(route('admin.espace.saisies.show', Saisie::first()))->assertOk()->assertSee('70 000 FCFA');

        $xlsx = $this->actingAs($admin)->get(route('admin.espace.saisies.xlsx', ['formulaire' => 'suivi-commercial', 'commercial_id' => $fati->id]))->assertOk();
        $this->assertStringStartsWith('PK', $xlsx->getContent());

        foreach ([route('admin.espace.commerciaux.index'), route('admin.espace.commerciaux.create'), route('admin.espace.formulaires.index'), route('admin.espace.formulaires.edit', 'suivi-commercial')] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }

    public function test_un_champ_ajoute_en_back_office_apparait_chez_le_commercial(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)->post(route('admin.espace.formulaires.champs.store', 'suivi-commercial'), [
            'libelle' => 'Budget du client', 'type' => 'liste', 'options' => "Moins de 100 000\nPlus de 100 000\n", 'obligatoire' => '1',
        ])->assertRedirect();

        $champ = FormulaireChamp::where('cle', 'budget_du_client')->firstOrFail();
        $this->assertSame(['Moins de 100 000', 'Plus de 100 000'], $champ->options);

        $this->commercial();
        $this->connecter();
        $this->get(route('espace.creer', 'suivi-commercial'))->assertSee('Budget du client')->assertSee('Plus de 100 000');
        $this->post(route('espace.enregistrer', 'suivi-commercial'), $this->suiviCommercial())->assertSessionHasErrors('r.budget_du_client');
    }

    public function test_le_telephone_du_client_prend_un_indicatif_et_reste_un_seul_client(): void
    {
        $this->commercial();
        $this->connecter();

        // « Noter l'échange » depuis une relance : le numéro revient, +225 choisi.
        $page = $this->get(route('espace.creer', ['suivi-commercial', 'telephone' => '07 11 11 16 26']))->assertOk()->getContent();
        $this->assertStringContainsString('name="r[telephone_du_client_indicatif]"', $page);
        $this->assertStringContainsString('value="07 11 11 16 26"', $page);

        // Une saisie d'avant la liste des pays, puis la même personne avec +225.
        $this->post(route('espace.enregistrer', 'suivi-commercial'), $this->suiviCommercial());
        $donnees = $this->suiviCommercial();
        $donnees['r']['telephone_du_client_indicatif'] = '225';
        $this->post(route('espace.enregistrer', 'suivi-commercial'), $donnees)->assertSessionHasNoErrors();

        $this->assertSame(
            ['07 11 11 16 26', '+225 07 11 11 16 26'],
            Saisie::orderBy('id')->get()->map(fn (Saisie $s) => $s->valeur('telephone_du_client'))->all()
        );
        $this->get(route('espace.accueil'))->assertViewHas('relances', fn (array $relances) => count($relances) === 1);
    }

    public function test_un_commercial_gere_les_conversations_comme_le_back_office(): void
    {
        $fil = \App\Models\Conversation::create(['canal' => 'webchat', 'identifiant' => 'web-essai', 'nombre_messages' => 1, 'dernier_message_le' => now(), 'lu' => false]);
        \App\Models\MessageConversation::create(['conversation_id' => $fil->id, 'role' => 'visiteur', 'contenu' => 'Avez-vous de la place dimanche ?']);

        // Hors connexion : rien.
        $this->get(route('espace.conversations.index'))->assertRedirect(route('espace.connexion'));

        $this->commercial();
        $this->connecter();

        $this->get(route('espace.accueil'))->assertSee('Conversations');
        $this->get(route('espace.conversations.index'))->assertOk()->assertSee('Visiteur #'.$fil->id)->assertSee('Webchat');
        $this->get(route('espace.conversations.show', $fil))->assertOk()
            ->assertSee('Avez-vous de la place dimanche ?')
            ->assertSee('Prendre la main')
            ->assertSee('Envoyer dans le webchat')
            ->assertDontSee('Supprimer cette conversation');
        $this->assertTrue($fil->fresh()->lu);

        $this->post(route('espace.conversations.prendre', $fil))->assertRedirect()->assertSessionHas('espace_succes');
        $this->assertTrue($fil->fresh()->botEnPause());
        $this->assertSame('Fati', $fil->fresh()->relais_par);

        $this->post(route('espace.conversations.repondre', $fil), ['message' => 'Oui, il reste 12 places.'])
            ->assertRedirect(route('espace.conversations.show', $fil).'#repondre');
        $reponse = $fil->messages()->reorder()->latest('id')->first();
        $this->assertTrue($reponse->estConseiller());
        $this->assertSame('Fati', $reponse->auteur);

        // Message vide : l'erreur s'affiche dans le fil (le layout de l'espace ne liste pas les erreurs).
        $this->from(route('espace.conversations.show', $fil))->post(route('espace.conversations.repondre', $fil), ['message' => ''])
            ->assertSessionHasErrors('message');

        $this->post(route('espace.conversations.rendre', $fil))->assertRedirect();
        $this->assertFalse($fil->fresh()->botEnPause());
    }

    public function test_un_champ_qui_a_des_reponses_ne_se_supprime_pas(): void
    {
        $fati = $this->commercial();
        $formulaire = Formulaire::where('cle', 'suivi-commercial')->first();
        $champ = $formulaire->champs()->where('cle', 'nom_du_client')->first();
        $vide = $formulaire->champs()->where('cle', 'origine')->first();
        Saisie::create(['formulaire_id' => $formulaire->id, 'commercial_id' => $fati->id, 'statut' => 'envoyee', 'valeurs' => ['nom_du_client' => 'Awa']]);
        $admin = User::factory()->create();

        $this->actingAs($admin)->delete(route('admin.espace.formulaires.champs.destroy', [$formulaire, $champ]))->assertSessionHasErrors('champ');
        $this->assertModelExists($champ);

        $this->actingAs($admin)->delete(route('admin.espace.formulaires.champs.destroy', [$formulaire, $vide]));
        $this->assertModelMissing($vide);
    }

    public function test_deplacer_un_champ(): void
    {
        $formulaire = Formulaire::where('cle', 'suivi-communication')->first();
        [$premier, $second] = $formulaire->champs()->take(2)->get()->all();

        $this->actingAs(User::factory()->create())
            ->patch(route('admin.espace.formulaires.champs.deplacer', [$formulaire, $second]), ['sens' => 'haut']);

        $this->assertSame([$second->id, $premier->id], $formulaire->champs()->take(2)->pluck('id')->all());
    }

    public function test_l_espace_n_est_pas_dans_le_menu_public_et_n_est_pas_indexe(): void
    {
        $this->get(route('accueil'))->assertDontSee('espace-commercial');
        $this->get(route('espace.connexion'))->assertOk()->assertSee('noindex, nofollow', false);
    }
}
