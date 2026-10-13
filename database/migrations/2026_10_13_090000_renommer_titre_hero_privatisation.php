<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * « Composez votre soiree » devient « Preparez votre evenement ».
     *
     * Ce titre est editable en back-office : il vit dans `page_heroes`, pas
     * dans le code. Changer le repli de la vue ne suffirait donc pas, la
     * valeur en base l'emporte.
     *
     * La mise a jour est conditionnee a l'ancienne valeur : si quelqu'un a
     * modifie ce titre entre-temps depuis Bannieres, son texte est conserve.
     * Une migration ne doit pas effacer le travail de l'equipe.
     */
    public function up(): void
    {
        DB::table('page_heroes')
            ->where('page', 'privatisation')
            ->where('titre', 'Composez votre')
            ->update([
                'titre' => 'Préparez votre',
                'titre_accent' => 'événement',
                'updated_at' => now(),
            ]);
    }

    public function down(): void
    {
        DB::table('page_heroes')
            ->where('page', 'privatisation')
            ->where('titre', 'Préparez votre')
            ->update([
                'titre' => 'Composez votre',
                'titre_accent' => 'soirée',
                'updated_at' => now(),
            ]);
    }
};
