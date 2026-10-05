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
        Schema::create('photos', function (Blueprint $table) {
            $table->id();
            // Galerie de rattachement : 'vie-a-bord' ou 'privatisation'.
            $table->string('galerie')->index();
            $table->string('image');
            $table->string('legende')->nullable();
            // Orientation réelle de la photo ('portrait' ou 'paysage') : pilote la
            // mise en page moodboard côté public (ratio + largeur de tuile).
            $table->string('format')->default('paysage');
            $table->unsignedInteger('ordre')->default(0);
            $table->boolean('actif')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('photos');
    }
};
