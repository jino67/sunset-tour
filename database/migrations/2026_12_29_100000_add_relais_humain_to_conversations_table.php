<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Relais humain sur WhatsApp (demande du client, 2026-12-29).
     *
     * Jusqu'ici l'assistant répondait seul et personne n'était prévenu quand un
     * client demandait un conseiller. Désormais :
     *   - `relais_demande_le` : le client attend un conseiller depuis cette date
     *     (vidé dès qu'un conseiller répond ou rend la main) ;
     *   - `bot_en_pause_jusqu_au` : l'assistant se tait sur ce fil jusqu'à cette
     *     date, pour ne pas répondre par-dessus le conseiller ;
     *   - `relais_par` : le dernier conseiller qui a pris le fil ;
     *   - `messages_conversation.auteur` : le nom du conseiller pour un message
     *     envoyé depuis le back-office (rôle « conseiller »).
     */
    public function up(): void
    {
        Schema::table('conversations', function (Blueprint $table) {
            $table->timestamp('relais_demande_le')->nullable()->after('lu');
            $table->timestamp('bot_en_pause_jusqu_au')->nullable()->after('relais_demande_le');
            $table->string('relais_par')->nullable()->after('bot_en_pause_jusqu_au');
        });

        Schema::table('messages_conversation', function (Blueprint $table) {
            $table->string('auteur')->nullable()->after('role');
        });
    }

    public function down(): void
    {
        Schema::table('messages_conversation', function (Blueprint $table) {
            $table->dropColumn('auteur');
        });

        Schema::table('conversations', function (Blueprint $table) {
            $table->dropColumn(['relais_demande_le', 'bot_en_pause_jusqu_au', 'relais_par']);
        });
    }
};
