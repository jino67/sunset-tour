<?php

namespace Tests\Feature;

use App\Models\CodePromo;
use App\Models\CodePromoJournal;
use App\Models\Commercial;
use App\Models\Croisiere;
use App\Models\Prospect;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NettoyerEssaisTest extends TestCase
{
    use RefreshDatabase;

    private Croisiere $croisiere;

    protected function setUp(): void
    {
        parent::setUp();

        $this->croisiere = Croisiere::create([
            'titre' => 'Sunset du dimanche',
            'date_heure' => now()->addDays(10),
            'lieu_depart' => 'Abidjan',
            'capacite_totale' => 55,
            'places_reservees' => 3,
            'statut' => 'ouverte',
            'recurrence' => 'ponctuelle',
        ]);
    }

    private function reservation(array $attributs): Reservation
    {
        return Reservation::create($attributs + [
            'reference' => Reservation::genererReference(),
            'croisiere_id' => $this->croisiere->id,
            'nom' => 'Essai',
            'prenom' => 'Test',
            'email' => 'essai@example.com',
            'nombre_personnes' => 3,
            'nombre_adultes' => 3,
            'nombre_enfants' => 0,
            'montant' => 105000,
            'statut' => 'en_attente',
            'paiement_statut' => 'non_paye',
        ]);
    }

    public function test_sans_confirmer_rien_n_est_supprime(): void
    {
        $this->reservation(['telephone' => '+226 67 47 75 35']);

        $this->artisan('essais:nettoyer', ['--telephone' => ['22667477535']])
            ->expectsOutputToContain('Réservations (1)')
            ->assertSuccessful();

        $this->assertSame(1, Reservation::count());
    }

    public function test_supprime_les_essais_et_rend_les_places_sans_toucher_aux_vrais_clients(): void
    {
        $confirmee = $this->reservation(['telephone' => '67 47 75 35', 'statut' => 'confirmee', 'places_decomptees' => true]);
        $confirmee->paiements()->create(['montant' => 105000, 'statut' => 'reussi', 'type' => 'total', 'moyen' => 'especes']);
        $this->reservation(['telephone' => '0022667477535']);
        $vrai = $this->reservation(['telephone' => '0707070707', 'email' => 'vrai@example.com']);
        $ancien = $this->reservation(['telephone' => '+22667477535']);
        $ancien->forceFill(['created_at' => now()->subDays(5)])->save();

        Prospect::create(['prenom' => 'Test', 'nom' => 'Essai', 'email' => 'ESSAI@example.com', 'telephone' => '']);
        $code = CodePromo::create(['code' => 'ESSAI10', 'type_beneficiaire' => 'Autre', 'beneficiaire' => 'Essai', 'reduction_type' => 'pourcentage', 'reduction_valeur' => 10, 'actif' => true]);
        CodePromoJournal::noter($code, 'creation', 'essai');
        $commercial = Commercial::create(['nom' => 'Essai', 'identifiant' => 'essai.test', 'actif' => true]);
        $commercial->saisies()->create(['formulaire_id' => \App\Models\Formulaire::first()->id, 'statut' => 'brouillon', 'valeurs' => []]);
        User::factory()->create(['email' => 'reel@example.com']);
        User::factory()->create(['email' => 'essai-admin@example.com']);

        $this->artisan('essais:nettoyer', [
            '--telephone' => ['22667477535'],
            '--email' => ['essai@example.com'],
            '--code' => ['essai10'],
            '--commercial' => ['essai.test'],
            '--admin' => ['essai-admin@example.com'],
            '--confirmer' => true,
        ])->assertSuccessful();

        // L'ancienne réservation (avant --depuis) et le vrai client restent.
        $this->assertEqualsCanonicalizing([$vrai->id, $ancien->id], Reservation::pluck('id')->all());
        $this->assertSame(0, $this->croisiere->fresh()->places_reservees);
        $this->assertSame(0, \App\Models\Paiement::count());
        $this->assertSame(0, Prospect::count());
        $this->assertSame(0, CodePromo::count());
        $this->assertSame(0, CodePromoJournal::count());
        $this->assertSame(0, Commercial::count());
        $this->assertSame(0, \App\Models\Saisie::count());
        $this->assertSame(['reel@example.com'], User::pluck('email')->all());
    }

    public function test_refuse_de_supprimer_le_dernier_acces_admin(): void
    {
        User::factory()->create(['email' => 'seul@example.com']);

        $this->artisan('essais:nettoyer', ['--admin' => ['seul@example.com'], '--confirmer' => true])->assertFailed();

        $this->assertSame(1, User::count());
    }
}
