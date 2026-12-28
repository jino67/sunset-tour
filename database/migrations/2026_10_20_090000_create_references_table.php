<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Les clients et partenaires qui ont fait confiance a Sunset Tour.
     *
     * Table a part et non un bloc de contenu : une reference porte un logo,
     * donc un fichier, un ordre d'affichage et un lien. Les blocs de contenu
     * ne savent porter que du texte.
     */
    public function up(): void
    {
        Schema::create('references_clients', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('logo')->nullable();
            $table->string('site_url')->nullable();
            // Mot libre : « Privatisation », « Team building »… Il situe la
            // reference sans obliger a ecrire un temoignage.
            $table->string('mention')->nullable();
            $table->unsignedSmallInteger('ordre')->default(0);
            $table->boolean('actif')->default(true);
            $table->timestamps();

            $table->index(['actif', 'ordre']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('references_clients');
    }
};
