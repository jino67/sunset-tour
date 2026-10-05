<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bloc_contenus', function (Blueprint $table) {
            $table->id();
            // Section éditoriale : 'services', 'prestations', 'occasions', 'chiffres'.
            $table->string('section')->index();
            $table->string('icone')->nullable();   // nom d'icône x-nav-icon (services)
            $table->string('titre')->nullable();   // titre / valeur (chiffres) / libellé (occasions)
            $table->text('texte')->nullable();     // chapô / description / label (chiffres)
            $table->json('items')->nullable();     // puces (services)
            $table->unsignedInteger('ordre')->default(0);
            $table->boolean('actif')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bloc_contenus');
    }
};
