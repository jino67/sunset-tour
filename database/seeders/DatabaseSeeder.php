<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin Sunset Tour',
            'email' => 'admin@sunset-tour.com',
            'password' => bcrypt('SunsetAdmin2026!'),
        ]);

        $this->call([
            CroisiereSeeder::class,
            OffreSeeder::class,
            BateauSeeder::class,
            PhotoSeeder::class,
            PageHeroSeeder::class,
            BlocContenuSeeder::class,
            CategorieSeeder::class,
            ArticleSeeder::class,
        ]);
    }
}
