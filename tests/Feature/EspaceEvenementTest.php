<?php

namespace Tests\Feature;

use App\Models\Croisiere;
use App\Models\Paiement;
use App\Models\Prospect;
use App\Models\Reglage;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Cahier des charges du 9 décembre 2026, parties 1 à 4 : étiquette du chat,
 * section « Trois raisons », formulaire Découvrir (sortie, pass, enfants) et
 * espace événement.
 */
class EspaceEvenementTest extends TestCase
{
    use RefreshDatabase;

    private function evenement(array $attributs = []): Croisiere
    {
        return Croisiere::create($attributs + [
            'titre' => 'Croisiere Sunset du 13 decembre',
            'type' => 'billetterie',
            'date_heure' => now()->addDays(10)->setTime(15, 0),
            'lieu_depart' => 'CIC Marine',
            'capacite_totale' => 55,
            'places_reservees' => 0,
            'statut' => 'ouverte',
            'recurrence' => 'ponctuelle',
        ]);
    }

    private function inscription(Croisiere $e, array $champs = []): \Illuminate\Testing\TestResponse
    {
        return $this->post(route('decouvrir.store'), $champs + [
            'prenom' => 'Awa',
            'nom' => 'Kouame',
            'email' => 'awa@example.com',
            'telephone' => '07 11 11 16 26',
            'type_evenement' => $e->typeCle(),
            'croisiere_id' => $e->id,
            'pass' => 'vip',
            'avec_enfants' => '0',
        ]);
    }

    public function test_l_etiquette_du_chat_suit_le_reglage(): void
    {
        $this->get('/')->assertOk()->assertSee('Échangez avec nous 👋')->assertSee('data-webchat-etiquette', false);

        Reglage::definir(Reglage::CLE_WEBCHAT_ETIQUETTE, 'question');
        $this->get('/')->assertSee('Une question ? Échangez avec nous');

        Reglage::definir(Reglage::CLE_WEBCHAT_ETIQUETTE, 'aucune');
        $this->get('/')->assertDontSee('data-webchat-etiquette', false);
    }

    public function test_la_section_trois_raisons_a_ses_nouveaux_textes(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('Trois raisons de faire une balade avec')
            ->assertSee("Embarquez l'esprit tranquille")
            ->assertSee("On s'occupe de tout")
            ->assertSee('Un souvenir qui vous ressemble')
            ->assertSee('Réserver ma balade')
            ->assertDontSee('larguer les amarres');
    }

    public function test_une_sortie_privee_est_proposee_sur_decouvrir_mais_ni_vendue_ni_listee(): void
    {
        $prive = $this->evenement(['titre' => 'Team building Orange', 'type' => 'team_building']);

        $this->get(route('decouvrir'))->assertOk()->assertSee('Team building Orange');
        $this->get(route('nos-croisieres'))->assertOk()->assertDontSee('Team building Orange');

        $offre = \App\Models\Offre::create(['titre' => 'Pass VIP', 'prix_a_partir_de' => 60000, 'actif' => true]);

        $this->postJson(route('reservation.store'), [
            'croisiere_id' => $prive->id, 'offre_id' => $offre->id,
            'nom' => 'Kouame', 'prenom' => 'Awa', 'telephone' => '0700000000', 'email' => 'a@example.com',
            'nombre_adultes' => 1, 'nombre_enfants' => 0,
        ])->assertStatus(422)->assertJsonValidationErrors('croisiere_id');
    }

    public function test_une_sortie_complete_ou_terminee_n_est_plus_proposee(): void
    {
        $this->evenement(['titre' => 'Sortie complete', 'statut' => 'complete']);
        $this->evenement(['titre' => 'Sortie terminee', 'statut' => 'terminee']);
        $this->evenement(['titre' => 'Sortie pleine', 'places_reservees' => 55]);
        $this->evenement(['titre' => 'Sortie ouverte']);

        $this->get(route('decouvrir'))->assertOk()
            ->assertSee('Sortie ouverte')
            ->assertDontSee('Sortie complete')
            ->assertDontSee('Sortie terminee')
            ->assertDontSee('Sortie pleine');
    }

    public function test_le_lien_s_inscrire_preselectionne_la_sortie(): void
    {
        $e = $this->evenement();

        $this->get(route('decouvrir', ['sortie' => $e->id]))
            ->assertOk()
            ->assertSee('<option value="'.$e->id.'" selected', false);
    }

    public function test_l_inscription_enregistre_la_sortie_le_pass_et_les_enfants(): void
    {
        $e = $this->evenement();

        $this->inscription($e, [
            'pass' => 'standard',
            'avec_enfants' => '1',
            'nombre_enfants' => '2',
            'enfants' => ['Koffi Kouame', ' Mariam Kouame '],
        ])->assertRedirect()->assertSessionHas('prospect_success', fn ($m) => str_contains($m, 'Awa Kouame')
            && str_contains($m, 'Croisiere Sunset du 13 decembre')
            && str_contains($m, 'Pass Standard')
            && str_contains($m, '2 enfants'));

        $p = Prospect::sole();
        $this->assertSame($e->id, $p->croisiere_id);
        $this->assertSame('standard', $p->pass);
        $this->assertSame(2, $p->nombre_enfants);
        $this->assertSame(['Koffi Kouame', 'Mariam Kouame'], $p->enfants);
    }

    public function test_sortie_pass_et_noms_d_enfants_sont_obligatoires(): void
    {
        $e = $this->evenement();

        $this->inscription($e, ['croisiere_id' => '', 'pass' => ''])
            ->assertSessionHasErrors(['croisiere_id', 'pass']);

        $this->inscription($e, ['avec_enfants' => '1', 'nombre_enfants' => '2', 'enfants' => ['Koffi', '']])
            ->assertSessionHasErrors(['enfants.1' => "Indiquez le nom et le prénom de l'enfant 2."]);

        $this->assertSame(0, Prospect::count());
    }

    /** Un événement privé ne vend pas de pass : il n'est ni demandé ni gardé. */
    public function test_evenement_prive_sans_pass_mais_avec_enfants(): void
    {
        $prive = $this->evenement(['titre' => 'Team building Orange', 'type' => 'team_building']);

        $this->inscription($prive, [
            'pass' => 'vip',
            'avec_enfants' => '1',
            'nombre_enfants' => '1',
            'enfants' => ['Koffi Kouame'],
        ])->assertSessionHasNoErrors()
            ->assertSessionHas('prospect_success', fn ($m) => str_contains($m, 'Team building Orange')
                && str_contains($m, '1 enfant')
                && ! str_contains($m, 'Pass'));

        $p = Prospect::sole();
        $this->assertSame($prive->id, $p->croisiere_id);
        $this->assertNull($p->pass);
        $this->assertSame('Team building', $p->interet);
        $this->assertSame(['Koffi Kouame'], $p->enfants);

        // Sans pass du tout : accepté aussi.
        $this->inscription($prive, ['pass' => '', 'email' => 'b@example.com', 'telephone' => '0101010101'])
            ->assertSessionHasNoErrors();
    }

    /** La sortie doit correspondre à l'événement choisi. */
    public function test_la_sortie_doit_etre_du_type_choisi(): void
    {
        $billetterie = $this->evenement();
        $this->evenement(['titre' => 'Privatisation Kone', 'type' => 'privatisation']);

        $this->inscription($billetterie, ['type_evenement' => 'privatisation'])
            ->assertSessionHasErrors('croisiere_id');

        $this->assertSame(0, Prospect::count());
    }

    /** Aucun événement ouvert de ce type : simple contact, rien d'autre n'est exigé ni gardé. */
    public function test_type_sans_evenement_ouvert_enregistre_un_simple_contact(): void
    {
        $billetterie = $this->evenement();

        $this->inscription($billetterie, [
            'type_evenement' => 'anniversaire',
            'pass' => '',
            'avec_enfants' => '',
        ])->assertSessionHasNoErrors()
            ->assertSessionHas('prospect_success', fn ($m) => str_contains($m, 'Anniversaire ou célébration'));

        $p = Prospect::sole();
        $this->assertNull($p->croisiere_id);
        $this->assertNull($p->pass);
        $this->assertSame(0, $p->nombre_enfants);
        $this->assertSame('Anniversaire ou célébration', $p->interet);
    }

    public function test_l_evenement_du_jour_est_obligatoire(): void
    {
        $e = $this->evenement();

        $this->inscription($e, ['type_evenement' => ''])->assertSessionHasErrors('type_evenement');
        $this->inscription($e, ['type_evenement' => 'inconnu'])->assertSessionHasErrors('type_evenement');
    }

    /** « S'inscrire » sur un événement privé règle l'événement et cache le pass dès l'affichage. */
    public function test_le_lien_d_un_evenement_prive_cache_le_pass(): void
    {
        $prive = $this->evenement(['titre' => 'Team building Orange', 'type' => 'team_building']);

        $html = $this->get(route('decouvrir', ['sortie' => $prive->id]))->assertOk()->getContent();

        $this->assertStringContainsString('<option value="team_building" selected', $html);
        $this->assertMatchesRegularExpression('/<fieldset data-venue-pass class="[^"]*hidden[^"]*" disabled/', $html);
        $this->assertMatchesRegularExpression('/<fieldset data-venue-sortie class="(?![^"]*hidden)[^"]*"\s*>/', $html);
    }

    public function test_repasser_sur_non_ignore_les_enfants_envoyes(): void
    {
        $e = $this->evenement();

        $this->inscription($e, ['avec_enfants' => '0', 'enfants' => ['Fantome']])->assertSessionHasNoErrors();

        $this->assertSame(0, Prospect::sole()->nombre_enfants);
        $this->assertNull(Prospect::sole()->enfants);
    }

    public function test_l_inscription_refuse_un_groupe_plus_grand_que_les_places(): void
    {
        $e = $this->evenement(['capacite_totale' => 2]);

        $this->inscription($e, ['avec_enfants' => '1', 'nombre_enfants' => '2', 'enfants' => ['A', 'B']])
            ->assertSessionHasErrors(['croisiere_id' => 'Il ne reste que 2 places pour cette sortie.']);
    }

    public function test_l_espace_evenement_regroupe_inscriptions_et_reservations(): void
    {
        $e = $this->evenement();
        $autre = $this->evenement(['titre' => 'Autre sortie']);

        $this->inscription($e, ['avec_enfants' => '1', 'nombre_enfants' => '1', 'enfants' => ['Koffi Kouame']]);
        $this->inscription($autre, ['prenom' => 'Intrus', 'email' => 'intrus@example.com', 'telephone' => '0101010101']);

        // Même personne, même téléphone écrit autrement : une seule ligne,
        // qui prend le règlement de la réservation.
        $reservation = Reservation::create([
            'reference' => Reservation::genererReference(),
            'croisiere_id' => $e->id, 'nom' => 'Kouame', 'prenom' => 'Awa',
            'telephone' => '+225 0711111626', 'email' => 'autre@example.com',
            'nombre_personnes' => 2, 'nombre_adultes' => 1, 'nombre_enfants' => 1,
            'montant' => 75000, 'statut' => 'confirmee', 'paiement_statut' => 'acompte',
        ]);
        Paiement::create(['reservation_id' => $reservation->id, 'type' => 'acompte', 'montant' => 30000, 'moyen' => 'wave', 'statut' => 'reussi']);

        // Réservation sans inscription : elle a sa propre ligne.
        Reservation::create([
            'reference' => Reservation::genererReference(),
            'croisiere_id' => $e->id, 'nom' => 'Bamba', 'prenom' => 'Ali', 'pass_libelle' => 'Pass Standard',
            'telephone' => '0505050505', 'email' => 'ali@example.com',
            'nombre_personnes' => 3, 'nombre_adultes' => 3, 'nombre_enfants' => 0,
            'montant' => 105000, 'statut' => 'en_attente', 'paiement_statut' => 'non_paye',
        ]);

        $this->actingAs(User::factory()->create())
            ->get(route('admin.evenements.show', $e))
            ->assertOk()
            ->assertSee('KOUAME')
            ->assertSee('Koffi Kouame')
            ->assertSee('Acompte payé')
            ->assertSee('BAMBA')
            ->assertDontSee('Intrus')
            ->assertViewHas('compteurs', fn ($c) => $c['inscrits'] === 2
                && $c['vip'] === 1 && $c['standard'] === 3 && $c['enfants'] === 1
                && $c['a_bord'] === 5 && $c['places_restantes'] === 50);
    }

    public function test_ajout_manuel_pointage_et_filtre(): void
    {
        $e = $this->evenement();
        $admin = User::factory()->create();

        $this->actingAs($admin)->post(route('admin.evenements.participants.store', $e), [
            'prenom' => 'Jean', 'nom' => 'Yao', 'telephone' => '0102030405',
            'pass' => 'vip', 'enfants' => "Lea Yao\n\nTom Yao", 'paiement_statut' => 'solde',
        ])->assertRedirect(route('admin.evenements.show', $e));

        $p = Prospect::sole();
        $this->assertSame(['Lea Yao', 'Tom Yao'], $p->enfants);
        $this->assertSame(2, $p->nombre_enfants);

        $this->actingAs($admin)->patch(route('admin.evenements.presence', [$e, 'inscription', $p->id]), ['present' => '1']);
        $this->assertNotNull($p->fresh()->present_le);

        $this->actingAs($admin)->get(route('admin.evenements.show', [$e, 'pass' => 'standard']))
            ->assertOk()->assertDontSee('YAO');
    }

    /** Événement privé : ni compteurs de pass, ni colonne Pass, en back-office comme dans les listes. */
    public function test_l_espace_d_un_evenement_prive_ne_parle_pas_de_pass(): void
    {
        $prive = $this->evenement(['titre' => 'Privatisation Kone', 'type' => 'privatisation']);
        $this->inscription($prive, ['avec_enfants' => '1', 'nombre_enfants' => '1', 'enfants' => ['Koffi Kouame']]);

        $admin = User::factory()->create();

        $this->actingAs($admin)->get(route('admin.evenements.show', $prive))
            ->assertOk()
            ->assertSee('Adultes')
            ->assertDontSee('Pass VIP')
            ->assertDontSee('Tous les pass')
            ->assertDontSee('sans pass précisé');

        $this->actingAs($admin)->get(route('admin.evenements.participants.create', $prive))
            ->assertOk()
            ->assertDontSee('Type de pass');

        $feuille = $this->extraireDuZip(
            $this->actingAs($admin)->get(route('admin.evenements.xlsx', $prive))->getContent(),
            'xl/worksheets/sheet1.xml'
        );
        $this->assertStringContainsString('2 personnes à bord : 1 adulte, 1 enfant', $feuille);
        $this->assertStringNotContainsString('Pass', $feuille);

        $pdf = $this->actingAs($admin)->get(route('admin.evenements.pdf', $prive))->getContent();
        $this->assertStringNotContainsString('(PASS)', $pdf);
        $this->assertStringNotContainsString('Pass Enfant', $pdf);
    }

    public function test_les_exports_ne_contiennent_que_l_evenement_avec_les_enfants_sur_leur_ligne(): void
    {
        $e = $this->evenement();
        $autre = $this->evenement(['titre' => 'Autre sortie']);
        $this->inscription($e, ['pass' => 'standard', 'avec_enfants' => '1', 'nombre_enfants' => '1', 'enfants' => ['Koffi Kouame']]);
        $this->inscription($e, ['prenom' => 'Zoe', 'nom' => 'Zadi', 'email' => 'z@example.com', 'telephone' => '0909090909', 'pass' => 'vip']);
        $this->inscription($autre, ['prenom' => 'Intrus', 'email' => 'intrus@example.com', 'telephone' => '0101010101']);

        $admin = User::factory()->create();

        $xlsx = $this->actingAs($admin)->get(route('admin.evenements.xlsx', $e));
        $xlsx->assertOk()->assertHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $feuille = $this->extraireDuZip($xlsx->getContent(), 'xl/worksheets/sheet1.xml');

        $this->assertStringContainsString('Croisiere Sunset du 13 decembre', $feuille);
        $this->assertStringContainsString('Émargement', $feuille);
        $this->assertStringContainsString('Koffi Kouame', $feuille);
        $this->assertStringNotContainsString('Intrus', $feuille);
        // VIP d'abord : Zadi (VIP) avant Kouame (Standard), puis l'enfant sous son parent.
        $this->assertLessThan(strpos($feuille, 'KOUAME'), strpos($feuille, 'ZADI'));
        $this->assertLessThan(strpos($feuille, 'Koffi Kouame'), strpos($feuille, 'KOUAME'));

        $pdf = $this->actingAs($admin)->get(route('admin.evenements.pdf', $e));
        $pdf->assertOk()->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-1.4', $pdf->getContent());
        $this->assertStringContainsString('Croisiere Sunset du 13 decembre', $pdf->getContent());
        $this->assertStringContainsString('Koffi Kouame', $pdf->getContent());
        $this->assertStringNotContainsString('Intrus', $pdf->getContent());
        // Témoin du test « événement privé » : en billetterie, la colonne existe.
        $this->assertStringContainsString('(PASS)', $pdf->getContent());
    }

    /** Lit une entrée d'une archive ZIP sans l'extension zip (méthode stockée ou deflate). */
    private function extraireDuZip(string $zip, string $nom): string
    {
        $position = 0;
        while (($position = strpos($zip, "PK\x03\x04", $position)) !== false) {
            $entete = unpack('vversion/vflags/vmethode/vheure/vdate/Vcrc/Vcompresse/Vtaille/vnom/vextra', substr($zip, $position + 4, 26));
            $nomEntree = substr($zip, $position + 30, $entete['nom']);
            $debut = $position + 30 + $entete['nom'] + $entete['extra'];
            $donnees = substr($zip, $debut, $entete['compresse']);
            if ($nomEntree === $nom) {
                $contenu = $entete['methode'] === 8 ? gzinflate($donnees) : $donnees;
                $this->assertSame($entete['crc'], crc32($contenu), 'CRC de '.$nom);

                return $contenu;
            }
            $position = $debut + $entete['compresse'];
        }

        $this->fail($nom.' absent de l\'archive');
    }
}
