<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('page_heroes', function (Blueprint $table) {
            // Vidéo de fond (utilisée par le hero Accueil, qui est une vidéo en
            // boucle) — l'image sert alors de poster de secours.
            $table->string('video')->nullable()->after('image');
        });
    }

    public function down(): void
    {
        Schema::table('page_heroes', function (Blueprint $table) {
            $table->dropColumn('video');
        });
    }
};
