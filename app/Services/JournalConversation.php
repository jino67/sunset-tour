<?php

namespace App\Services;

use App\Models\Conversation;
use App\Models\MessageConversation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Consigne les echanges entre l'assistant et les visiteurs, pour que l'equipe
 * puisse les relire et reprendre la main quand le bot n'a pas suffi.
 *
 * Jusqu'ici seul un compteur existait : canal et date, sans contenu. Les
 * conversations vivaient en cache et dans le navigateur du visiteur, donc
 * personne ne pouvait savoir ce qui s'etait dit.
 *
 * ⚠ Regle absolue : **un echec d'ecriture ne doit JAMAIS casser une
 * conversation**. Le visiteur attend une reponse ; un journal en panne n'est
 * pas une raison de la lui refuser. Tout est donc en try/catch silencieux,
 * comme le compteur qui existait deja.
 */
class JournalConversation
{
    /** Au-dela, le texte est tronque : un journal n'est pas une archive. */
    private const LONGUEUR_MAX = 4000;

    public function enregistrer(
        string $canal,
        ?string $identifiant,
        string $question,
        string $reponse,
        ?string $nom = null
    ): void {
        if (blank($identifiant)) {
            return;
        }

        try {
            DB::transaction(function () use ($canal, $identifiant, $question, $reponse, $nom) {
                $conversation = Conversation::firstOrCreate(
                    ['canal' => $canal, 'identifiant' => mb_substr($identifiant, 0, 191)],
                    ['nombre_messages' => 0]
                );

                MessageConversation::insert([
                    [
                        'conversation_id' => $conversation->id,
                        'role' => 'visiteur',
                        'contenu' => mb_substr($question, 0, self::LONGUEUR_MAX),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ],
                    [
                        'conversation_id' => $conversation->id,
                        'role' => 'agent',
                        'contenu' => mb_substr($reponse, 0, self::LONGUEUR_MAX),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ],
                ]);

                $conversation->forceFill([
                    // Un nom deja connu n'est pas ecrase par un appel qui n'en
                    // porte pas : on ne perd pas une information acquise.
                    'nom' => $nom ?: $conversation->nom,
                    'nombre_messages' => $conversation->nombre_messages + 2,
                    'dernier_message_le' => now(),
                    // Tout nouvel echange redevient « a lire » : c'est ce qui
                    // fait vivre la pastille du menu.
                    'lu' => false,
                ])->save();
            });
        } catch (\Throwable $e) {
            Log::warning('Journal des conversations : ecriture impossible', [
                'canal' => $canal,
                'message' => $e->getMessage(),
            ]);
        }
    }
}
