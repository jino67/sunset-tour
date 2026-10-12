<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Archivage manuel des croisieres.
     *
     * Jusqu'ici une croisiere disparaissait du site publique des que sa date
     * etait passee, par le seul effet du filtre `aVenir()`. Rien n'etait
     * supprime en base, mais cote client l'effet etait le meme : la date
     * s'effacait du site sans que personne ne l'ait decide, et il n'y avait
     * aucun moyen de la laisser en ligne ni de choisir le moment de son
     * retrait.
     *
     * Desormais c'est un geste : une croisiere reste visible jusqu'a ce qu'on
     * l'archive, et une croisiere archivee peut revenir en ligne. Rien ne
     * part de la base dans un cas comme dans l'autre.
     */
    public function up(): void
    {
        Schema::table('croisieres', function (Blueprint $table) {
            $table->timestamp('archivee_le')->nullable()->after('affichage_places_restantes');
            $table->index('archivee_le');
        });
    }

    public function down(): void
    {
        Schema::table('croisieres', function (Blueprint $table) {
            $table->dropIndex(['archivee_le']);
            $table->dropColumn('archivee_le');
        });
    }
};
