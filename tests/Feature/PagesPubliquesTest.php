<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Chaque page publique repond, avec les donnees de demonstration.
 * C'est le filet le plus large : une vue cassee par une passe de
 * modification se voit ici avant d'atteindre le serveur.
 */
class PagesPubliquesTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    public static function pages(): array
    {
        return array_map(fn ($p) => [$p], [
            '/', '/presentation', '/nos-croisieres', '/nos-offres', '/vie-a-bord', '/privatisation',
            '/flotte', '/reservation', '/decouvrir', '/contact', '/souvenirs', '/blog',
            '/mentions-legales', '/cgv', '/confidentialite', '/admin/login',
        ]);
    }

    #[DataProvider('pages')]
    public function test_la_page_repond(string $chemin): void
    {
        $this->get($chemin)->assertOk();
    }
}
