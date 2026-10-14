<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Un versement par ligne.
     *
     * Jusqu'ici une reservation ne portait qu'un paiement : un montant, un
     * statut, une reference. L'acompte casse ca, parce qu'il y aura au moins
     * deux versements, et que le solde se paiera souvent en especes a
     * l'embarcadere, pas en ligne.
     *
     * La reservation ne stocke donc plus l'etat du reglement, elle le deduit :
     * total paye = somme des versements reussis, reste a payer = montant moins
     * ce total.
     */
    public function up(): void
    {
        Schema::create('paiements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reservation_id')->constrained('reservations')->cascadeOnDelete();

            // acompte · solde · total
            $table->string('type')->default('total');
            $table->unsignedInteger('montant');

            // orange · mtn · wave · moov · especes · virement
            $table->string('moyen')->nullable();

            // en_attente · reussi · echoue
            $table->string('statut')->default('en_attente');

            // Jeton Ray Plus Money du versement. C'est lui qui rattache une
            // notification de la passerelle a CE versement, et non a la
            // reservation : sans ca un second paiement serait impossible a
            // rapprocher.
            $table->string('reference')->nullable()->index();

            $table->timestamp('encaisse_le')->nullable();
            // Nom de la personne qui a encaisse, pour un reglement en especes.
            $table->string('encaisse_par')->nullable();
            $table->string('notes')->nullable();

            $table->timestamps();
            $table->index(['reservation_id', 'statut']);
        });

        Schema::table('reservations', function (Blueprint $table) {
            // Garde-fou d'idempotence : les places d'une reservation ne sont
            // retirees qu'une fois, au premier versement reussi, meme si
            // plusieurs versements suivent.
            $table->boolean('places_decomptees')->default(false)->after('paiement_telephone');
        });
    }

    public function down(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->dropColumn('places_decomptees');
        });
        Schema::dropIfExists('paiements');
    }
};
