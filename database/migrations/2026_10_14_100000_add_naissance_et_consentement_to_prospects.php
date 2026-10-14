<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Deux ajouts au formulaire d'enregistrement avant embarquement.
     *
     * `date_naissance` sert aux attentions d'anniversaire : c'est la seule
     * raison pour laquelle elle est demandee, et elle reste facultative.
     *
     * `consentement_offres` est separe a dessein : s'enregistrer et accepter
     * de recevoir des offres sont deux choses differentes, et confondre les
     * deux reviendrait a inscrire tout le monde sans le lui demander.
     */
    public function up(): void
    {
        Schema::table('prospects', function (Blueprint $table) {
            $table->date('date_naissance')->nullable()->after('telephone');
            $table->boolean('consentement_offres')->default(false)->after('message');
        });
    }

    public function down(): void
    {
        Schema::table('prospects', function (Blueprint $table) {
            $table->dropColumn(['date_naissance', 'consentement_offres']);
        });
    }
};
