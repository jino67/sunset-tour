<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Suivi des echanges entre l'assistant et les visiteurs.
     *
     * Jusqu'ici seul un COMPTEUR etait garde (`chatbot_messages` : canal et
     * date, volontairement aucune donnee personnelle), et les conversations
     * vivaient en cache et dans le navigateur du visiteur. L'equipe ne pouvait
     * donc pas relire un echange, ni reprendre la main sur une demande que le
     * bot n'avait pas su traiter.
     *
     * ⚠ Ce qui est ecrit ici est du contenu redige par des visiteurs : il peut
     * contenir des donnees personnelles. La page de confidentialite le
     * mentionne, et la purge est volontairement laissee a la main de l'equipe
     * (bouton Supprimer), plutot qu'automatique et silencieuse.
     */
    public function up(): void
    {
        Schema::create('conversations', function (Blueprint $table) {
            $table->id();

            // webchat · whatsapp
            $table->string('canal');

            // Numero pour WhatsApp, identifiant tire du navigateur pour le
            // webchat. Unique par canal : deux canaux peuvent porter la meme
            // valeur sans se melanger.
            $table->string('identifiant');

            $table->string('nom')->nullable();
            $table->unsignedInteger('nombre_messages')->default(0);
            $table->timestamp('dernier_message_le')->nullable();
            $table->boolean('lu')->default(false);
            $table->timestamps();

            $table->unique(['canal', 'identifiant']);
            $table->index('dernier_message_le');
        });

        Schema::create('messages_conversation', function (Blueprint $table) {
            $table->id();
            $table->foreignId('conversation_id')->constrained('conversations')->cascadeOnDelete();

            // visiteur · agent
            $table->string('role');
            $table->text('contenu');
            $table->timestamps();

            $table->index(['conversation_id', 'id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('messages_conversation');
        Schema::dropIfExists('conversations');
    }
};
