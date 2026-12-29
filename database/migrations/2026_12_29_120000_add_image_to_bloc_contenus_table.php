<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Section « Trois raisons » de l'accueil, rendue modifiable en back-office
 * (Contenus) : chaque carte devient un bloc de la section `raisons`, avec sa
 * photo.
 *
 * Les trois cartes en place sont recopiées ici, et non dans un seeder : la
 * production ne lance jamais les seeders, et la section disparaîtrait de
 * l'accueil dès la mise en ligne. Les photos restent celles d'origine, dans
 * leurs dossiers ; seules les photos déposées depuis le back-office vont dans
 * `media/images/contenus/`.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bloc_contenus', function (Blueprint $table) {
            $table->string('image')->nullable()->after('items');
        });

        if (DB::table('bloc_contenus')->where('section', 'raisons')->exists()) {
            return;
        }

        $maintenant = now();
        $cartes = [
            [
                'titre' => "Embarquez l'esprit tranquille",
                'texte' => 'Un équipage expérimenté, des gilets de sauvetage pour tous et des bateaux entretenus : votre seule mission, profiter.',
                'image' => 'flotte/983A2394.webp',
            ],
            [
                'titre' => "On s'occupe de tout",
                'texte' => "Réservation en ligne en 2 minutes, accueil à l'embarquement, ambiance et parcours prévus. Vous arrivez, on vous fait vivre le moment.",
                'image' => 'croisieres/image00003.webp',
            ],
            [
                'titre' => 'Un souvenir qui vous ressemble',
                'texte' => "Entre amis, en couple, en famille ou entre collègues, au coucher du soleil sur la lagune : des photos et des émotions qu'on n'oublie pas. Privatisation possible.",
                'image' => 'privatisation/983A1765.webp',
            ],
        ];

        foreach ($cartes as $ordre => $carte) {
            DB::table('bloc_contenus')->insert($carte + [
                'section' => 'raisons',
                'ordre' => $ordre,
                'actif' => true,
                'created_at' => $maintenant,
                'updated_at' => $maintenant,
            ]);
        }
    }

    public function down(): void
    {
        DB::table('bloc_contenus')->where('section', 'raisons')->delete();

        Schema::table('bloc_contenus', function (Blueprint $table) {
            $table->dropColumn('image');
        });
    }
};
