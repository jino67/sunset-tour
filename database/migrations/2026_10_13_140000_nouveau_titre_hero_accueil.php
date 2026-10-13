<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Nouvelle accroche de l'accueil, fournie par le client.
     *
     * Comme pour Privatisation, ce titre vit dans `page_heroes` et non dans le
     * code : la valeur en base l'emporte sur le repli de la vue. La mise a jour
     * est conditionnee a l'ancienne valeur, pour ne pas effacer une
     * modification faite depuis Bannieres.
     */
    public function up(): void
    {
        DB::table('page_heroes')
            ->where('page', 'accueil')
            ->where('titre', 'La lagune ne se regarde pas.')
            ->update([
                'titre' => 'La lagune vous invite.',
                'titre_accent' => "À vous de vivre l'expérience.",
                'updated_at' => now(),
            ]);
    }

    public function down(): void
    {
        DB::table('page_heroes')
            ->where('page', 'accueil')
            ->where('titre', 'La lagune vous invite.')
            ->update([
                'titre' => 'La lagune ne se regarde pas.',
                'titre_accent' => 'Elle se vit.',
                'updated_at' => now(),
            ]);
    }
};
