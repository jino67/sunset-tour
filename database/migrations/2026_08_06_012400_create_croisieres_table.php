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
        Schema::create('croisieres', function (Blueprint $table) {
            $table->id();
            $table->string('titre');
            $table->string('theme')->nullable();
            $table->dateTime('date_heure');
            $table->string('lieu_depart')->nullable();
            $table->unsignedInteger('capacite_totale');
            $table->unsignedInteger('places_reservees')->default(0);
            $table->enum('statut', ['ouverte', 'complete', 'annulee'])->default('ouverte');
            $table->enum('recurrence', ['ponctuelle', 'dimanche_recurrente'])->default('ponctuelle');
            $table->string('image')->nullable();
            $table->boolean('affichage_places_restantes')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('croisieres');
    }
};
