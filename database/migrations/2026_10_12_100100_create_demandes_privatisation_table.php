<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Demandes de privatisation (bouton « Demander un proforma »).
     *
     * Table distincte de `reservations` a dessein : une privatisation n'a ni
     * pass, ni place a decompter, ni billet d'embarquement, et son prix se
     * negocie au lieu de se calculer. Les faire cohabiter aurait rempli la
     * table de reservations de colonnes nulles et casse le decompte de places.
     */
    public function up(): void
    {
        Schema::create('demandes_privatisation', function (Blueprint $table) {
            $table->id();

            // Reference communiquee au client, comme pour les reservations.
            $table->string('reference')->unique();

            $table->string('nom');
            $table->string('prenom');

            // Le client n'avait pas liste de moyen de contact dans ses champs,
            // mais une demande de proforma sans numero est inexploitable :
            // le telephone est donc obligatoire, l'email facultatif.
            $table->string('telephone');
            $table->string('email')->nullable();

            // particulier · entreprise
            $table->string('statut_demandeur');
            $table->string('organisation')->nullable();

            $table->string('type_evenement');
            $table->unsignedInteger('nombre_personnes')->nullable();
            $table->date('date_souhaitee')->nullable();
            $table->text('commentaire')->nullable();

            // nouvelle · en_cours · proforma_envoye · gagnee · perdue
            $table->string('statut')->default('nouvelle');
            $table->text('notes')->nullable();

            // Pastille dans la barre laterale, comme les messages de contact.
            $table->boolean('lu')->default(false);

            $table->timestamps();

            $table->index('statut');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('demandes_privatisation');
    }
};
