<?php

namespace Tests\Feature;

use App\Models\BlocContenu;
use App\Models\Reglage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

/**
 * Section « Trois raisons » de l'accueil : cartes, photos et titre
 * modifiables dans Contenus.
 */
class TroisRaisonsTest extends TestCase
{
    use RefreshDatabase;

    /** Photos déposées pendant le test, effacées à la fin. */
    private array $fichiers = [];

    protected function tearDown(): void
    {
        foreach ($this->fichiers as $chemin) {
            // Garde-fou : un test ne touche qu'à ses propres fichiers, jamais
            // à une vraie photo du site.
            if (str_starts_with((string) $chemin, 'contenus/') || str_starts_with((string) $chemin, 'essai-origine/')) {
                @unlink(public_path('media/images/'.$chemin));
            }
        }
        @rmdir(public_path('media/images/essai-origine'));
        @rmdir(public_path('media/images/contenus'));

        parent::tearDown();
    }

    private function carte(int $ordre): BlocContenu
    {
        return BlocContenu::where('section', 'raisons')->where('ordre', $ordre)->firstOrFail();
    }

    public function test_la_migration_reprend_les_trois_cartes_en_place(): void
    {
        $cartes = BlocContenu::section('raisons')->get();

        $this->assertSame(
            ["Embarquez l'esprit tranquille", "On s'occupe de tout", 'Un souvenir qui vous ressemble'],
            $cartes->pluck('titre')->all(),
        );
        $this->assertSame(
            ['flotte/983A2394.webp', 'croisieres/image00003.webp', 'privatisation/983A1765.webp'],
            $cartes->pluck('image')->all(),
        );

        $this->get(route('accueil'))
            ->assertOk()
            ->assertSee('Trois raisons de faire une balade avec')
            ->assertSee("Embarquez l'esprit tranquille")
            ->assertSee('media/images/croisieres/image00003.webp', false)
            ->assertSee('Réserver ma balade');
    }

    public function test_l_admin_change_le_texte_et_la_photo_d_une_carte(): void
    {
        // Photo d'origine factice : les vraies photos du site ne sont pas
        // forcément présentes sur la machine qui lance les tests.
        @mkdir(public_path('media/images/essai-origine'), 0755, true);
        file_put_contents(public_path('media/images/essai-origine/bateau.webp'), 'origine');
        $this->fichiers[] = 'essai-origine/bateau.webp';

        $carte = $this->carte(0);
        $carte->update(['image' => 'essai-origine/bateau.webp']);

        $this->actingAs(User::factory()->create())
            ->put(route('admin.contenus.update', $carte), [
                'section' => 'raisons',
                'ordre' => 0,
                'titre' => 'Sécurité avant tout',
                'texte' => 'Gilets pour tous.',
                'actif' => '1',
                'image' => UploadedFile::fake()->image('bateau.jpg', 2400, 3000),
            ])
            ->assertRedirect(route('admin.contenus.index', ['section' => 'raisons']));

        $carte->refresh();
        $this->fichiers[] = $carte->image;

        $this->assertStringStartsWith('contenus/', $carte->image);
        $this->assertFileExists(public_path('media/images/'.$carte->image));
        // Redimensionnée : 1400 px sur le grand côté.
        [$largeur, $hauteur] = getimagesize(public_path('media/images/'.$carte->image));
        $this->assertSame(1400, max($largeur, $hauteur));

        $this->get(route('accueil'))
            ->assertSee('Sécurité avant tout')
            ->assertSee('media/images/'.$carte->image, false)
            ->assertDontSee('media/images/essai-origine/bateau.webp', false);

        // Une photo d'origine sert ailleurs sur le site : jamais effacée.
        $this->assertFileExists(public_path('media/images/essai-origine/bateau.webp'));
    }

    public function test_une_photo_deposee_est_effacee_quand_on_la_remplace(): void
    {
        $admin = User::factory()->create();
        $carte = $this->carte(1);
        $champs = ['section' => 'raisons', 'ordre' => 1, 'titre' => $carte->titre, 'actif' => '1'];

        $this->actingAs($admin)->put(route('admin.contenus.update', $carte), $champs + [
            'image' => UploadedFile::fake()->image('une.jpg', 800, 1000),
        ]);
        $premiere = $carte->refresh()->image;
        $this->fichiers[] = $premiere;

        $this->actingAs($admin)->put(route('admin.contenus.update', $carte), $champs + [
            'image' => UploadedFile::fake()->image('deux.jpg', 800, 1000),
        ]);
        $seconde = $carte->refresh()->image;
        $this->fichiers[] = $seconde;

        $this->assertNotSame($premiere, $seconde);
        $this->assertFileDoesNotExist(public_path('media/images/'.$premiere));
        $this->assertFileExists(public_path('media/images/'.$seconde));

        // Sans nouveau fichier, la photo reste.
        $this->actingAs($admin)->put(route('admin.contenus.update', $carte), $champs);
        $this->assertSame($seconde, $carte->refresh()->image);
    }

    public function test_un_fichier_qui_n_est_pas_une_photo_est_refuse(): void
    {
        $carte = $this->carte(0);

        $this->actingAs(User::factory()->create())
            ->from(route('admin.contenus.edit', $carte))
            ->put(route('admin.contenus.update', $carte), [
                'section' => 'raisons',
                'ordre' => 0,
                'titre' => 'X',
                'image' => UploadedFile::fake()->create('tarifs.pdf', 100, 'application/pdf'),
            ])
            ->assertSessionHasErrors('image');

        $this->assertSame('flotte/983A2394.webp', $carte->refresh()->image);
    }

    public function test_une_carte_masquee_quitte_l_accueil_et_sans_carte_la_section_disparait(): void
    {
        $this->carte(2)->update(['actif' => false]);

        $this->get(route('accueil'))
            ->assertSee("On s'occupe de tout")
            ->assertDontSee('Un souvenir qui vous ressemble');

        BlocContenu::where('section', 'raisons')->update(['actif' => false]);

        $this->get(route('accueil'))
            ->assertOk()
            ->assertDontSee('Trois raisons de faire une balade avec')
            ->assertDontSee('Réserver ma balade');
    }

    public function test_le_titre_de_la_section_se_modifie_et_revient_au_texte_d_origine_si_vide(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->put(route('admin.contenus.entete'), ['surtitre' => 'Pourquoi nous', 'titre' => 'Trois bonnes raisons de monter à bord avec', 'accent' => 'nous'])
            ->assertRedirect(route('admin.contenus.index', ['section' => 'raisons']));

        $this->get(route('accueil'))
            ->assertSee('Pourquoi nous')
            ->assertSee('Trois bonnes raisons de monter à bord avec');

        $this->actingAs($admin)->put(route('admin.contenus.entete'), ['surtitre' => '', 'titre' => ' ', 'accent' => '']);

        $this->assertSame(
            ['surtitre' => "Le récit d'une traversée", 'titre' => 'Trois raisons de faire une balade avec', 'accent' => 'Sunset Tour'],
            Reglage::enteteRaisons(),
        );
    }

    public function test_l_onglet_trois_raisons_du_back_office(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('admin.contenus.index', ['section' => 'raisons']))
            ->assertOk()
            ->assertSee('Titre de la section')
            ->assertSee('Enregistrer le titre')
            ->assertSee('media/images/privatisation/983A1765.webp', false)
            ->assertSee(route('admin.contenus.create', ['section' => 'raisons']), false);

        $this->actingAs(User::factory()->create())
            ->get(route('admin.contenus.create', ['section' => 'raisons']))
            ->assertOk()
            ->assertSee('enctype="multipart/form-data"', false)
            ->assertSee('<option value="raisons" selected', false);
    }

    public function test_supprimer_une_carte_efface_sa_photo_deposee(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)->post(route('admin.contenus.store'), [
            'section' => 'raisons',
            'ordre' => 3,
            'titre' => 'Quatrième raison',
            'actif' => '1',
            'image' => UploadedFile::fake()->image('quatre.png', 600, 750),
        ]);
        $carte = BlocContenu::where('titre', 'Quatrième raison')->firstOrFail();
        $this->fichiers[] = $carte->image;
        $this->assertFileExists(public_path('media/images/'.$carte->image));

        $this->get(route('accueil'))->assertSee('Quatrième raison')->assertSee('>04<', false);

        $this->actingAs($admin)->delete(route('admin.contenus.destroy', $carte));

        $this->assertFileDoesNotExist(public_path('media/images/'.$carte->image));
    }
}
