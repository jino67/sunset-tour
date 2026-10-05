<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Réglages globaux du site, en clé/valeur : ce sont des interrupteurs isolés,
     * pas des entités métier, et leur donner une table chacun n'aurait aucun sens.
     * Premier usage : masquer une page du site public depuis le back-office.
     */
    public function up(): void
    {
        Schema::create('reglages', function (Blueprint $table) {
            $table->id();
            $table->string('cle')->unique();
            $table->text('valeur')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reglages');
    }
};
