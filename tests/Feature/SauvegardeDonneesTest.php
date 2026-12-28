<?php

namespace Tests\Feature;

use App\Models\CodePromo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SauvegardeDonneesTest extends TestCase
{
    use RefreshDatabase;

    public function test_la_sauvegarde_ecrit_les_tables_et_garde_les_plus_recentes(): void
    {
        $dossier = storage_path('app/sauvegardes');
        $avant = glob($dossier.'/donnees-*.json.gz') ?: [];

        CodePromo::create(['code' => 'SAUVE', 'type_beneficiaire' => 'Autre', 'beneficiaire' => 'Test', 'reduction_type' => 'pourcentage', 'reduction_valeur' => 0, 'actif' => true]);

        $this->artisan('sauvegarde:donnees', ['--garder' => 50])->assertSuccessful();

        $nouveaux = array_values(array_diff(glob($dossier.'/donnees-*.json.gz') ?: [], $avant));
        $this->assertCount(1, $nouveaux);

        $donnees = json_decode(gzdecode(file_get_contents($nouveaux[0])), true);
        $this->assertSame('SAUVE', $donnees['tables']['codes_promo'][0]['code']);
        $this->assertArrayHasKey('saisies', $donnees['tables']);
        $this->assertArrayNotHasKey('users', $donnees['tables']);

        unlink($nouveaux[0]);
    }
}
