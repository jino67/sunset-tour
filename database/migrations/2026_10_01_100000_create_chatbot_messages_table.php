<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Journal de volume du chatbot. Volontairement limité au canal et à la date :
     * l'historique des conversations vit en cache côté serveur et en localStorage
     * côté visiteur, inutile de dupliquer ici des messages personnels pour un
     * simple compteur.
     */
    public function up(): void
    {
        Schema::create('chatbot_messages', function (Blueprint $table) {
            $table->id();
            $table->string('canal', 20)->index();
            $table->timestamp('created_at')->nullable()->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chatbot_messages');
    }
};
