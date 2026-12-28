<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Codes promo (cahier des charges « Codes promo et Espace commerciaux »,
 * modules 1 à 3) : les codes, le journal des actions faites dessus, et ce que
 * la réservation retient du code utilisé.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('codes_promo', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique();
            $table->string('type_beneficiaire', 60);
            $table->string('beneficiaire', 150);
            $table->string('telephone', 40)->nullable();
            $table->string('email', 150)->nullable();
            $table->string('reduction_type', 12)->default('pourcentage');
            $table->unsignedInteger('reduction_valeur')->default(0);
            // null = toutes les formules, y compris celles créées plus tard.
            $table->json('formules')->nullable();
            $table->date('date_debut')->nullable();
            $table->date('date_fin')->nullable();
            $table->unsignedInteger('max_utilisations')->nullable();
            $table->boolean('actif')->default(true);
            $table->text('note')->nullable();
            $table->timestamps();

            $table->index(['type_beneficiaire', 'actif']);
        });

        Schema::create('codes_promo_journal', function (Blueprint $table) {
            $table->id();
            $table->foreignId('code_promo_id')->nullable()->constrained('codes_promo')->nullOnDelete();
            // Copie du code : la ligne reste lisible après une suppression.
            $table->string('code', 40);
            $table->string('action', 30);
            $table->text('details')->nullable();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('auteur', 150)->nullable();
            $table->timestamp('created_at')->nullable();
        });

        Schema::table('reservations', function (Blueprint $table) {
            $table->foreignId('code_promo_id')->nullable()->after('offre_id')->constrained('codes_promo')->nullOnDelete();
            $table->string('code_promo', 40)->nullable()->after('code_promo_id');
            $table->string('promo_beneficiaire', 150)->nullable()->after('code_promo');
            $table->unsignedInteger('montant_initial')->nullable()->after('montant');
            $table->unsignedInteger('reduction_promo')->default(0)->after('montant_initial');
        });
    }

    public function down(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->dropConstrainedForeignId('code_promo_id');
            $table->dropColumn(['code_promo', 'promo_beneficiaire', 'montant_initial', 'reduction_promo']);
        });
        Schema::dropIfExists('codes_promo_journal');
        Schema::dropIfExists('codes_promo');
    }
};
