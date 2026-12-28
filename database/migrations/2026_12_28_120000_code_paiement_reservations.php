<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/*
 * Code de paiement du solde (cahier des charges du 9 décembre 2026, partie 5).
 *
 * Après un acompte, la réservation reçoit un code court (ST-7K4P9) avec
 * lequel le client solde lui-même en ligne sur /solder. `solde_par` garde le
 * nom de la personne qui a marqué un solde payé en espèces.
 *
 * Les réservations déjà en acompte reçoivent leur code ici, sans envoi : le
 * back-office peut ensuite le transmettre par le bouton « Envoyer le code ».
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->string('code_paiement', 12)->nullable()->unique()->after('reference');
            $table->timestamp('code_envoye_le')->nullable()->after('code_paiement');
            $table->timestamp('solde_le')->nullable()->after('code_envoye_le');
            $table->string('solde_par', 120)->nullable()->after('solde_le');
        });

        $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $pris = [];

        DB::table('reservations')->where('paiement_statut', 'acompte')->whereNull('code_paiement')
            ->orderBy('id')->pluck('id')
            ->each(function ($id) use ($alphabet, &$pris) {
                do {
                    $code = 'ST-';
                    for ($i = 0; $i < 5; $i++) {
                        $code .= $alphabet[random_int(0, strlen($alphabet) - 1)];
                    }
                } while (isset($pris[$code]) || DB::table('reservations')->where('reference', $code)->exists());

                $pris[$code] = true;
                DB::table('reservations')->where('id', $id)->update(['code_paiement' => $code]);
            });
    }

    public function down(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->dropUnique(['code_paiement']);
            $table->dropColumn(['code_paiement', 'code_envoye_le', 'solde_le', 'solde_par']);
        });
    }
};
