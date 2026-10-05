<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->unique();

            // Rattachée à une croisière programmée si possible ; on garde aussi le
            // libellé texte au cas où la croisière serait supprimée plus tard.
            $table->foreignId('croisiere_id')->nullable()->constrained('croisieres')->nullOnDelete();
            $table->string('croisiere_libelle')->nullable();

            $table->string('nom');
            $table->string('telephone');
            $table->string('email')->nullable();
            $table->unsignedInteger('nombre_personnes')->default(1);
            $table->string('moyen_paiement')->nullable();

            // Montant en FCFA (entier — pas de centimes en franc CFA).
            $table->unsignedInteger('montant')->nullable();

            // en_attente · confirmee · annulee
            $table->string('statut')->default('en_attente');

            // Suivi paiement (préparé pour Ray Money / agrégateur) sans le brancher.
            $table->string('paiement_statut')->default('non_paye'); // non_paye · en_cours · paye
            $table->string('paiement_reference')->nullable();

            $table->string('source')->default('site'); // site · whatsapp · admin
            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index('statut');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
