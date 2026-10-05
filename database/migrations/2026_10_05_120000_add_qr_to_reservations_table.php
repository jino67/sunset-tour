<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            // Jeton opaque porté par le QR code du billet. Volontairement distinct
            // de `reference` : la référence est communiquée par téléphone et sur la
            // facture, donc devinable ; le jeton, lui, vaut droit d'embarquement.
            $table->string('qr_token', 64)->nullable()->unique()->after('reference');

            // Contrôle à l'embarquement. `embarque_le` non nul = billet déjà utilisé,
            // c'est ce qui permet de refuser un second scan du même QR.
            $table->timestamp('embarque_le')->nullable()->after('notes');
            $table->string('embarque_par')->nullable()->after('embarque_le');

            // Trace d'envoi du récapitulatif, pour pouvoir le renvoyer sans doublon
            // involontaire et voir d'un coup d'œil les billets jamais partis.
            $table->timestamp('recap_envoye_le')->nullable()->after('embarque_par');
        });
    }

    public function down(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->dropColumn(['qr_token', 'embarque_le', 'embarque_par', 'recap_envoye_le']);
        });
    }
};
