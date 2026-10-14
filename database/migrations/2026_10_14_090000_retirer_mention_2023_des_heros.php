<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Retrait de la mention « depuis 2023 », a la demande du client.
     *
     * Ces textes vivent dans `page_heroes`, pas dans le code : les corriger
     * dans les vues et les seeders ne changerait rien en production. Chaque
     * mise a jour est conditionnee a la valeur attendue, pour ne pas ecraser
     * un texte modifie depuis Bannieres.
     *
     * Le numero RCCM des mentions legales contient aussi « 2023 » : il n'est
     * evidemment pas touche, c'est un identifiant officiel.
     */
    public function up(): void
    {
        DB::table('page_heroes')
            ->where('page', 'accueil')
            ->where('sous_titre', 'Croisières lagunaires festives et exclusives depuis 2023. Sunset Tour vous emmène là où le coucher de soleil devient une expérience.')
            ->update([
                'sous_titre' => 'Croisières lagunaires festives et exclusives sur la lagune Ébrié. Sunset Tour vous emmène là où le coucher de soleil devient une expérience.',
                'updated_at' => now(),
            ]);

        DB::table('page_heroes')
            ->where('page', 'presentation')
            ->where('eyebrow', 'Depuis 2023')
            ->update(['eyebrow' => 'Notre histoire', 'updated_at' => now()]);
    }

    public function down(): void
    {
        DB::table('page_heroes')
            ->where('page', 'accueil')
            ->where('sous_titre', 'Croisières lagunaires festives et exclusives sur la lagune Ébrié. Sunset Tour vous emmène là où le coucher de soleil devient une expérience.')
            ->update([
                'sous_titre' => 'Croisières lagunaires festives et exclusives depuis 2023. Sunset Tour vous emmène là où le coucher de soleil devient une expérience.',
                'updated_at' => now(),
            ]);

        DB::table('page_heroes')
            ->where('page', 'presentation')
            ->where('eyebrow', 'Notre histoire')
            ->update(['eyebrow' => 'Depuis 2023', 'updated_at' => now()]);
    }
};
