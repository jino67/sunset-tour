<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('page_heroes', function (Blueprint $table) {
            $table->id();
            // Clé de page ('accueil', 'presentation', 'privatisation') — jeu fixe,
            // édité (jamais créé/supprimé) depuis le back-office.
            $table->string('page')->unique();
            $table->string('eyebrow')->nullable();
            $table->string('titre')->nullable();
            // Mot/expression mis en avant en script doré à la fin du titre.
            $table->string('titre_accent')->nullable();
            $table->text('sous_titre')->nullable();
            // Image de fond (présentation/privatisation) ou poster (accueil, dont le
            // hero reste une vidéo). Null = on garde le rendu par défaut de la page.
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('page_heroes');
    }
};
