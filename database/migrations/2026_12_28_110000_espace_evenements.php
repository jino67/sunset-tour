<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 * Espace événement (cahier des charges du 9 décembre 2026, parties 3 et 4).
 *
 * Un événement est une croisière avec un type : seules les croisières en
 * billetterie sont vendues sur le site ; une privatisation, un team building,
 * une excursion ou un anniversaire n'apparaissent que sur la page Découvrir,
 * où les invités s'enregistrent.
 *
 * Le statut passe d'une énumération à une chaîne pour accueillir « terminee » :
 * modifier une ENUM imposerait de réécrire la liste à chaque nouvel état.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('croisieres', function (Blueprint $table) {
            $table->string('type', 30)->default('billetterie')->after('titre');
        });

        Schema::table('croisieres', function (Blueprint $table) {
            $table->string('statut', 20)->default('ouverte')->change();
        });

        Schema::table('prospects', function (Blueprint $table) {
            $table->foreignId('croisiere_id')->nullable()->after('id')->constrained('croisieres')->nullOnDelete();
            $table->string('pass', 20)->nullable()->after('interet');
            $table->unsignedTinyInteger('nombre_enfants')->default(0)->after('pass');
            $table->json('enfants')->nullable()->after('nombre_enfants');
            // Réglement saisi à la main pour une inscription prise par téléphone.
            // Quand une réservation en ligne correspond, c'est elle qui fait foi.
            $table->string('paiement_statut', 20)->nullable()->after('enfants');
            $table->timestamp('present_le')->nullable()->after('paiement_statut');
        });
    }

    public function down(): void
    {
        Schema::table('prospects', function (Blueprint $table) {
            $table->dropConstrainedForeignId('croisiere_id');
            $table->dropColumn(['pass', 'nombre_enfants', 'enfants', 'paiement_statut', 'present_le']);
        });

        Schema::table('croisieres', function (Blueprint $table) {
            $table->dropColumn('type');
        });
    }
};
