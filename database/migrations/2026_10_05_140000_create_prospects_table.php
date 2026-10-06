<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prospects', function (Blueprint $table) {
            $table->id();

            // Seuls ces trois champs sont demandés : un formulaire d'accroche
            // qui réclame trop se fait abandonner.
            $table->string('prenom');
            $table->string('nom');
            $table->string('email');

            $table->string('telephone')->nullable();
            $table->string('organisation')->nullable();
            $table->string('fonction')->nullable();
            $table->string('interet')->nullable();   // formule ou type de sortie visé
            $table->text('message')->nullable();

            // D'où vient le contact : `qr` par défaut, puisque la page est
            // d'abord faite pour être atteinte en scannant un flyer.
            $table->string('source')->default('qr');
            $table->string('campagne')->nullable();  // ?c=salon-2026 sur le lien partagé

            $table->boolean('lu')->default(false);

            $table->timestamps();

            $table->index('created_at');
            $table->index('lu');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prospects');
    }
};
