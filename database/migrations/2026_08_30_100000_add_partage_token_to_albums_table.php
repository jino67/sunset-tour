<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Jeton de partage privé : permet de générer un lien unique et non
     * indexable pour qu'un client télécharge les photos d'un album, même
     * si l'album n'est pas publié sur le site.
     */
    public function up(): void
    {
        Schema::table('albums', function (Blueprint $table) {
            $table->string('partage_token', 64)->nullable()->unique()->after('slug');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('albums', function (Blueprint $table) {
            $table->dropColumn('partage_token');
        });
    }
};
