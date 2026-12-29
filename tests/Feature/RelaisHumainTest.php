<?php

namespace Tests\Feature;

use App\Mail\AlerteConseiller;
use App\Models\Conversation;
use App\Models\Reglage;
use App\Models\User;
use App\Services\ChatbotService;
use App\Services\RelaisHumain;
use App\Services\WhatsAppService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;
use Twilio\Security\RequestValidator;

/**
 * Relais humain sur WhatsApp (demande du client, 2026-12-29) : le client
 * demande un conseiller, l'équipe est prévenue, l'assistant se tait, un
 * conseiller répond depuis le back-office puis rend la main.
 */
class RelaisHumainTest extends TestCase
{
    use RefreshDatabase;

    private const CLIENT = '+2250700000001';

    protected function setUp(): void
    {
        parent::setUp();

        Mail::fake();
        Cache::flush();
        config([
            'services.twilio.token' => 'jeton-test',
            'services.twilio.sid' => 'ACessai',
            'services.whatsapp.number' => '2250711111626',
            'services.whatsapp.menus.reserver' => 'HXmenu',
        ]);
        Reglage::definir(Reglage::CLE_EMAIL_PRINCIPAL, 'equipe@example.com');
    }

    /** Requête signée comme Twilio la signerait. */
    private function whatsapp(string $body): TestResponse
    {
        $url = route('webhooks.whatsapp');
        $params = [
            'From' => 'whatsapp:'.self::CLIENT,
            'To' => 'whatsapp:+2250711111626',
            'Body' => $body,
            'ProfileName' => 'Awa',
        ];

        return $this->post($url, $params, [
            'X-Twilio-Signature' => (new RequestValidator('jeton-test'))->computeSignature($url, $params),
        ]);
    }

    private function assistantRepond(string $reponse): void
    {
        $this->mock(ChatbotService::class, fn ($m) => $m->shouldReceive('repondre')->andReturn($reponse));
    }

    private function assistantMuet(): void
    {
        $this->mock(ChatbotService::class, fn ($m) => $m->shouldNotReceive('repondre'));
    }

    private function conversation(): Conversation
    {
        return Conversation::where('identifiant', self::CLIENT)->sole();
    }

    public function test_le_bouton_passe_la_main_sans_interroger_l_assistant(): void
    {
        $this->assistantMuet();

        $this->whatsapp('Parler à un conseiller')
            ->assertOk()
            ->assertSee('je transmets votre demande à un conseiller', false);

        $c = $this->conversation();
        $this->assertTrue($c->attendUnConseiller());
        $this->assertSame('Awa', $c->nom);

        // L'e-mail porte le client, ses derniers messages et le lien vers le fil.
        $html = (new AlerteConseiller($c, 'bouton'))->render();
        $this->assertStringContainsString(self::CLIENT, $html);
        $this->assertStringContainsString('Parler à un conseiller', $html);
        $this->assertStringContainsString(route('admin.conversations.show', $c), $html);

        Mail::assertSent(AlerteConseiller::class, fn (AlerteConseiller $m) => $m->hasTo('equipe@example.com')
            && $m->motif === 'bouton'
            && str_contains($m->envelope()->subject, 'demande un conseiller'));
    }

    public function test_l_assistant_se_tait_pendant_le_relais_et_l_equipe_n_est_pas_inondee(): void
    {
        $this->assistantMuet();

        $this->whatsapp('Parler à un conseiller');
        $reponse = $this->whatsapp('Vous êtes là ?')->assertOk();

        // TwiML vide : aucune réponse automatique par-dessus le conseiller.
        $this->assertStringNotContainsString('<Message', $reponse->getContent());

        $messages = $this->conversation()->messages;
        $this->assertSame('Vous êtes là ?', $messages->last()->contenu);
        $this->assertTrue($messages->last()->estVisiteur());

        // Une seule alerte : la relance attend 5 minutes.
        Mail::assertSentCount(1);

        $this->travel(4)->minutes();
        $this->whatsapp('??');
        Mail::assertSentCount(1);

        $this->travel(2)->minutes();
        $this->whatsapp('Toujours personne ?');
        Mail::assertSentCount(2);
        Mail::assertSent(AlerteConseiller::class, fn (AlerteConseiller $m) => $m->motif === 'message');
    }

    public function test_la_reponse_du_client_au_conseiller_est_signalee_aussitot(): void
    {
        $this->assistantMuet();
        $this->whatsapp('Parler à un conseiller');
        Mail::assertSentCount(1);

        $this->mock(WhatsAppService::class, fn ($m) => $m->shouldReceive('envoyer')->once());
        $this->actingAs(User::factory()->create())
            ->post(route('admin.conversations.repondre', $this->conversation()), ['message' => 'Bonjour, quelle date vous intéresse ?']);

        // Une minute plus tard, bien avant la fin du délai de relance.
        $this->travel(1)->minutes();
        $this->whatsapp('Le 17 janvier, pour 4 personnes');

        Mail::assertSentCount(2);
        $this->assertSame('Le 17 janvier, pour 4 personnes', $this->conversation()->messages->last()->contenu);
    }

    public function test_une_demande_ecrite_passe_par_le_marqueur_de_l_assistant(): void
    {
        $this->assistantRepond("Je comprends. Un conseiller Sunset Tour vous répond ici même.\n[[MENU:reserver]]\n[[HUMAIN]]");
        // Pas de menu à boutons au moment de passer la main.
        $this->mock(WhatsAppService::class, fn ($m) => $m->shouldNotReceive('envoyer', 'envoyerContenu'));

        $reponse = $this->whatsapp("Je voudrais parler à quelqu'un pour un remboursement")->assertOk();

        $this->assertStringContainsString('Un conseiller Sunset Tour vous répond ici même.', $reponse->getContent());
        $this->assertStringNotContainsString('[[', $reponse->getContent());
        $this->assertTrue($this->conversation()->attendUnConseiller());
        Mail::assertSent(AlerteConseiller::class, fn (AlerteConseiller $m) => $m->motif === 'bot');
    }

    public function test_une_panne_de_l_assistant_previent_l_equipe(): void
    {
        $this->mock(ChatbotService::class, fn ($m) => $m->shouldReceive('repondre')->andThrow(new \RuntimeException('quota')));

        $this->whatsapp('Bonjour')->assertOk()->assertSee('Un conseiller Sunset Tour va vous répondre', false);

        $this->assertTrue($this->conversation()->attendUnConseiller());
        Mail::assertSent(AlerteConseiller::class, fn (AlerteConseiller $m) => $m->motif === 'panne');
    }

    public function test_une_question_ordinaire_reste_a_l_assistant(): void
    {
        $this->assistantRepond('Le Pass VIP est à 60 000 FCFA.');
        $this->mock(WhatsAppService::class, fn ($m) => $m->shouldReceive('envoyer')->once()
            ->with('whatsapp:'.self::CLIENT, 'Le Pass VIP est à 60 000 FCFA.')
            ->shouldReceive('envoyerContenu')->once());

        $this->whatsapp('Quel est le prix du pass VIP ?')->assertOk();

        $this->assertFalse($this->conversation()->botEnPause());
        // Seul l'avis « nouvelle conversation » part : aucun relais.
        Mail::assertSent(AlerteConseiller::class, 1);
        Mail::assertSent(AlerteConseiller::class, fn (AlerteConseiller $m) => $m->motif === 'nouveau');
    }

    public function test_le_conseiller_repond_depuis_le_back_office_puis_rend_la_main(): void
    {
        $this->assistantMuet();
        $this->whatsapp('Parler à un conseiller');
        $c = $this->conversation();

        $this->mock(WhatsAppService::class, fn ($m) => $m->shouldReceive('envoyer')->once()->with(self::CLIENT, 'Bonjour Awa, je regarde votre dossier.'));
        $admin = User::factory()->create(['name' => 'Mariam']);

        $this->actingAs($admin)
            ->post(route('admin.conversations.repondre', $c), ['message' => 'Bonjour Awa, je regarde votre dossier.'])
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $c->refresh();
        $this->assertFalse($c->attendUnConseiller());
        $this->assertTrue($c->botEnPause());
        $this->assertSame('Mariam', $c->relais_par);
        $dernier = $c->messages->last();
        $this->assertTrue($dernier->estConseiller());
        $this->assertSame('Mariam', $dernier->auteur);

        $this->actingAs($admin)->get(route('admin.conversations.show', $c))
            ->assertOk()
            ->assertSee('Conseiller · Mariam')
            ->assertSee('Rendre la main');

        $this->actingAs($admin)->post(route('admin.conversations.rendre', $c))->assertRedirect();
        $this->assertFalse($c->fresh()->botEnPause());
    }

    public function test_plus_de_reponse_libre_apres_24_heures(): void
    {
        $this->assistantMuet();
        $this->whatsapp('Parler à un conseiller');
        $c = $this->conversation();

        $this->travel(25)->hours();
        $this->mock(WhatsAppService::class, fn ($m) => $m->shouldNotReceive('envoyer'));

        $this->actingAs(User::factory()->create())
            ->post(route('admin.conversations.repondre', $c), ['message' => 'Bonjour'])
            ->assertSessionHasErrors('message');
    }

    public function test_la_pause_expire_et_l_assistant_reprend(): void
    {
        $this->assistantMuet();
        $this->whatsapp('Parler à un conseiller');

        $this->travel(RelaisHumain::PAUSE_HEURES + 1)->hours();
        $this->assistantRepond('Bonjour, que puis-je pour vous ?');
        $this->mock(WhatsAppService::class, fn ($m) => $m->shouldReceive('envoyer')->once()
            ->with('whatsapp:'.self::CLIENT, 'Bonjour, que puis-je pour vous ?')
            ->shouldReceive('envoyerContenu')->once());

        $this->whatsapp('Bonjour')->assertOk();
    }

    // ─── Bouton « Parler à un conseiller » dès la première réponse ───────────

    public function test_la_premiere_reponse_propose_le_bouton_conseiller(): void
    {
        // Le menu choisi par l'assistant cède la place à celui du conseiller.
        $this->assistantRepond("Bienvenue chez Sunset Tour, croisières sur la lagune Ébrié.\n[[MENU:accueil]]");
        $this->mock(WhatsAppService::class, fn ($m) => $m
            ->shouldReceive('envoyer')->once()->with('whatsapp:'.self::CLIENT, 'Bienvenue chez Sunset Tour, croisières sur la lagune Ébrié.')
            ->shouldReceive('envoyerContenu')->once()->with('whatsapp:'.self::CLIENT, 'HXmenu'));

        $reponse = $this->whatsapp('Bonjour')->assertOk();

        // Texte et boutons sont partis par l'API : rien en double dans le TwiML.
        $this->assertStringNotContainsString('<Message', $reponse->getContent());
        Mail::assertNotSent(AlerteConseiller::class, fn (AlerteConseiller $m) => $m->motif !== 'nouveau');
    }

    public function test_les_reponses_suivantes_ne_reposent_pas_le_bouton(): void
    {
        $this->mock(WhatsAppService::class, fn ($m) => $m->shouldReceive('envoyer')->once()->shouldReceive('envoyerContenu')->once());
        $this->assistantRepond('Bienvenue chez Sunset Tour.');
        $this->whatsapp('Bonjour');

        $this->assistantRepond('Le Pass VIP est à 60 000 FCFA.');
        $this->whatsapp('Et le prix du pass VIP ?')->assertOk()->assertSee('60 000 FCFA', false);
    }

    public function test_sans_le_modele_le_premier_message_indique_le_mot_conseiller(): void
    {
        config(['services.whatsapp.menus.reserver' => null]);
        $this->assistantRepond('Bienvenue chez Sunset Tour.');
        $this->mock(WhatsAppService::class, fn ($m) => $m->shouldNotReceive('envoyer', 'envoyerContenu'));

        $this->whatsapp('Bonjour')->assertOk()
            ->assertSee('Bienvenue chez Sunset Tour.', false)
            ->assertSee('Pour parler à un conseiller, répondez « conseiller ».', false);

        // Le mot seul passe bien la main.
        $this->assistantMuet();
        $this->whatsapp('conseiller')->assertOk();
        $this->assertTrue($this->conversation()->attendUnConseiller());
    }

    public function test_si_les_boutons_echouent_l_indication_part_en_texte(): void
    {
        $this->assistantRepond('Bienvenue chez Sunset Tour.');
        $this->mock(WhatsAppService::class, fn ($m) => $m
            ->shouldReceive('envoyer')->once()->with('whatsapp:'.self::CLIENT, 'Bienvenue chez Sunset Tour.')
            ->shouldReceive('envoyerContenu')->once()->andThrow(new \RuntimeException('63016'))
            ->shouldReceive('envoyer')->once()->with('whatsapp:'.self::CLIENT, 'Pour parler à un conseiller, répondez « conseiller ».'));

        $this->whatsapp('Bonjour')->assertOk();
    }

    public function test_le_menu_signale_les_clients_en_attente(): void
    {
        $this->assistantMuet();
        $this->whatsapp('Parler à un conseiller');
        $admin = User::factory()->create();

        // Le fil ouvert reste signalé tant que personne n'a répondu.
        $this->actingAs($admin)->get(route('admin.conversations.show', $this->conversation()))->assertOk();
        $this->actingAs($admin)->get(route('admin.conversations.index', ['filtre' => 'a-traiter']))
            ->assertOk()
            ->assertSee('Conseiller demandé')
            ->assertSee('Awa')
            ->assertViewHas('enAttente', 1);
    }

    public function test_le_webchat_n_affiche_jamais_le_marqueur(): void
    {
        $this->assistantRepond("Appelez-nous au 27 35 95 75 72.\n[[HUMAIN]]");

        $this->postJson(route('webchat.message'), ['message' => 'Je veux un humain'])
            ->assertOk()
            ->assertJsonPath('reply', 'Appelez-nous au 27 35 95 75 72.');
    }
}
