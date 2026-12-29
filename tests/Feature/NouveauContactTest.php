<?php

namespace Tests\Feature;

use App\Http\Controllers\WebchatController;
use App\Mail\AlerteConseiller;
use App\Models\Conversation;
use App\Models\Reglage;
use App\Models\User;
use App\Services\ChatbotService;
use App\Services\WhatsAppService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;
use Twilio\Security\RequestValidator;

/**
 * Chaque nouvelle conversation, webchat ou WhatsApp, prévient l'adresse
 * principale et les copies, pour que l'équipe puisse prendre la main sans
 * attendre que le visiteur la réclame (demande du client, 2026-12-29). Sur le
 * webchat, la réponse du conseiller s'affiche dans la fenêtre du visiteur.
 */
class NouveauContactTest extends TestCase
{
    use RefreshDatabase;

    private const FIL = 'web-essai-123456';

    protected function setUp(): void
    {
        parent::setUp();

        Mail::fake();
        Cache::flush();
        RateLimiter::clear('alerte-nouveau-contact');
        config([
            'services.twilio.token' => 'jeton-test',
            'services.twilio.sid' => 'ACessai',
            'services.whatsapp.menus.reserver' => null,
        ]);
        Reglage::definir(Reglage::CLE_EMAIL_PRINCIPAL, 'equipe@example.com');
        Reglage::definir(Reglage::CLE_EMAIL_COPIES, 'direction@example.com');
    }

    private function assistantRepond(string $reponse = 'Bienvenue chez Sunset Tour.'): void
    {
        $this->mock(ChatbotService::class, fn ($m) => $m->shouldReceive('repondre')->andReturn($reponse));
    }

    private function webchat(string $message, string $fil = self::FIL): TestResponse
    {
        return $this->postJson(route('webchat.message'), ['message' => $message, 'conversation_id' => $fil]);
    }

    private function whatsapp(string $body): TestResponse
    {
        $url = route('webhooks.whatsapp');
        $params = ['From' => 'whatsapp:+2250700000009', 'To' => 'whatsapp:+2250711111626', 'Body' => $body];

        return $this->post($url, $params, [
            'X-Twilio-Signature' => (new RequestValidator('jeton-test'))->computeSignature($url, $params),
        ]);
    }

    private function fil(): Conversation
    {
        return Conversation::where('canal', 'webchat')->where('identifiant', self::FIL)->sole();
    }

    // ─── L'e-mail « nouvelle conversation » ──────────────────────────────────

    public function test_une_nouvelle_conversation_webchat_previent_l_adresse_principale_et_les_copies(): void
    {
        $this->assistantRepond();

        $this->webchat('Bonjour')->assertOk()->assertJsonPath('reply', 'Bienvenue chez Sunset Tour.');

        Mail::assertSent(AlerteConseiller::class, fn (AlerteConseiller $m) => $m->motif === 'nouveau'
            && $m->hasTo('equipe@example.com')
            && $m->hasTo('direction@example.com')
            && $m->envelope()->subject === 'Webchat · nouvelle conversation avec Visiteur #'.$this->fil()->id);

        // La suite de la même conversation ne refait pas d'e-mail.
        $this->webchat('Et vos tarifs ?');
        Mail::assertSent(AlerteConseiller::class, 1);
    }

    public function test_un_visiteur_qui_revient_apres_24_heures_est_un_nouveau_contact(): void
    {
        $this->assistantRepond();
        $this->webchat('Bonjour');

        $this->travel(25)->hours();
        $this->webchat('Me revoilà');

        Mail::assertSent(AlerteConseiller::class, 2);
    }

    public function test_une_nouvelle_conversation_whatsapp_previent_l_equipe(): void
    {
        $this->assistantRepond();

        $this->whatsapp('Bonjour')->assertOk();

        Mail::assertSent(AlerteConseiller::class, fn (AlerteConseiller $m) => $m->motif === 'nouveau'
            && str_starts_with($m->envelope()->subject, 'WhatsApp · nouvelle conversation'));
    }

    public function test_un_premier_message_qui_demande_un_conseiller_ne_fait_qu_un_e_mail(): void
    {
        $this->mock(ChatbotService::class, fn ($m) => $m->shouldNotReceive('repondre'));

        $this->whatsapp('Parler à un conseiller')->assertOk();

        Mail::assertSent(AlerteConseiller::class, 1);
        Mail::assertSent(AlerteConseiller::class, fn (AlerteConseiller $m) => $m->motif === 'bouton');
    }

    public function test_un_robot_ne_noie_pas_la_boite_de_l_equipe(): void
    {
        // Le robot change d'adresse IP : la limite par IP de la route ne
        // l'arrête pas, c'est le plafond d'e-mails qui doit tenir.
        $this->withoutMiddleware(\Illuminate\Routing\Middleware\ThrottleRequests::class);
        $this->assistantRepond();

        for ($i = 0; $i < 32; $i++) {
            $this->webchat('Bonjour', 'web-robot-'.$i);
        }

        Mail::assertSent(AlerteConseiller::class, 30);
        $this->assertSame(32, Conversation::count());
    }

    public function test_l_e_mail_webchat_mene_au_fil_sans_parler_de_whatsapp(): void
    {
        $this->assistantRepond();
        $this->webchat('Bonjour');

        $html = (new AlerteConseiller($this->fil(), 'nouveau'))->render();

        $this->assertStringContainsString('Nouvelle conversation', $html);
        $this->assertStringContainsString('Prendre la main', $html);
        $this->assertStringContainsString('Ouvrir la conversation', $html);
        $this->assertStringContainsString(route('admin.conversations.show', $this->fil()), $html);
        $this->assertStringNotContainsString('tel:', $html);
        $this->assertStringNotContainsString('numéro WhatsApp officiel', $html);
    }

    // ─── Le conseiller prend la main sur le webchat ──────────────────────────

    public function test_le_conseiller_prend_la_main_et_repond_dans_le_webchat(): void
    {
        $this->assistantRepond();
        $this->webchat('Bonjour');
        $fil = $this->fil();
        $admin = User::factory()->create(['name' => 'Awa Koné']);

        // Rien ne part par WhatsApp pour un fil du webchat.
        $this->mock(WhatsAppService::class, fn ($m) => $m->shouldNotReceive('envoyer'));

        $this->actingAs($admin)->get(route('admin.conversations.show', $fil))
            ->assertOk()->assertSee('Prendre la main')->assertSee('Envoyer dans le webchat');

        $this->actingAs($admin)->post(route('admin.conversations.repondre', $fil), ['message' => 'Bonjour, je suis Awa, je vous aide.'])
            ->assertRedirect()->assertSessionHas('status');
        $this->assertTrue($fil->fresh()->botEnPause());

        // La fenêtre du visiteur relève la réponse, une seule fois.
        $releve = $this->getJson(route('webchat.messages', ['conversation_id' => self::FIL]))
            ->assertOk()
            ->assertJsonPath('conseiller', true)
            ->assertJsonCount(1, 'messages')
            ->assertJsonPath('messages.0.contenu', 'Bonjour, je suis Awa, je vous aide.');

        $this->getJson(route('webchat.messages', ['conversation_id' => self::FIL, 'apres' => $releve->json('messages.0.id')]))
            ->assertJsonCount(0, 'messages');
    }

    public function test_pendant_la_reprise_l_assistant_se_tait_et_l_equipe_est_relancee(): void
    {
        $this->assistantRepond();
        $this->webchat('Bonjour');
        $this->actingAs(User::factory()->create())->post(route('admin.conversations.prendre', $this->fil()))->assertRedirect();

        $this->mock(ChatbotService::class, fn ($m) => $m->shouldNotReceive('repondre'));

        $this->webchat('Vous êtes là ?')
            ->assertOk()
            ->assertJsonPath('conseiller', true)
            ->assertJsonPath('reply', WebchatController::MESSAGE_TRANSMIS);

        $this->assertSame('Vous êtes là ?', $this->fil()->messages->last()->contenu);
        Mail::assertSent(AlerteConseiller::class, fn (AlerteConseiller $m) => $m->motif === 'message');
    }

    public function test_la_releve_ne_montre_que_les_messages_des_conseillers(): void
    {
        $this->assistantRepond('Réponse de l’assistant.');
        $this->webchat('Message du visiteur');

        $this->getJson(route('webchat.messages', ['conversation_id' => self::FIL]))
            ->assertOk()->assertJsonCount(0, 'messages')->assertJsonPath('conseiller', false);

        $this->getJson(route('webchat.messages', ['conversation_id' => 'web-inconnu']))
            ->assertOk()->assertJsonCount(0, 'messages');
    }
}
