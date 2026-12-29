<?php

namespace Tests\Feature;

use App\Models\Album;
use App\Models\Photo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SouvenirsZipTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_album_sans_fichier_sur_le_disque_repond_404_et_non_500(): void
    {
        $album = Album::create(['titre' => 'Soirée test', 'slug' => 'soiree-test', 'publie' => true]);
        Photo::create(['album_id' => $album->id, 'galerie' => 'souvenirs', 'image' => 'souvenirs/0/absente.jpg', 'format' => 'paysage', 'actif' => true]);

        $this->get('/souvenirs/soiree-test/zip')->assertNotFound();
    }
}
