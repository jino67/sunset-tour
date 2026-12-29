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

    /**
     * Consigne le message du visiteur et, s'il y en a une, la réponse de
     * l'assistant. Sans réponse (`null`), c'est qu'un conseiller a la main :
     * seul le message du visiteur est gardé.
     *
     * Rend le fil, ou null si l'écriture a échoué.
     */
    public function enregistrer(
        string $canal,
        ?string $identifiant,
        string $question,
        ?string $reponse,
        ?string $nom = null
    ): ?Conversation {
        if (blank($identifiant)) {
            return null;
        }

        try {
            return DB::transaction(function () use ($canal, $identifiant, $question, $reponse, $nom) {
                $conversation = Conversation::firstOrCreate(
                    ['canal' => $canal, 'identifiant' => mb_substr($identifiant, 0, 191)],
                    ['nombre_messages' => 0]
                );

                $lignes = [$this->ligne($conversation, 'visiteur', $question)];
                if ($reponse !== null) {
                    $lignes[] = $this->ligne($conversation, 'agent', $reponse);
                }
                MessageConversation::insert($lignes);

                $conversation->forceFill([
                    // Un nom deja connu n'est pas ecrase par un appel qui n'en
                    // porte pas : on ne perd pas une information acquise.
                    'nom' => $nom ?: $conversation->nom,
                    'nombre_messages' => $conversation->nombre_messages + count($lignes),
                    'dernier_message_le' => now(),
                    // Tout nouvel echange redevient « a lire » : c'est ce qui
                    // fait vivre la pastille du menu.
                    'lu' => false,
                ])->save();

                return $conversation;
            });
        } catch (\Throwable $e) {
            Log::warning('Journal des conversations : ecriture impossible', [
                'canal' => $canal,
                'message' => $e->getMessage(),
            ]);

            return null;
        }
    }

    /**
     * Message écrit par un conseiller depuis le back-office. Ici l'échec n'est
     * pas silencieux : le message est déjà parti chez le client, l'équipe doit
     * savoir s'il manque au fil.
     */
    public function enregistrerConseiller(Conversation $conversation, string $texte, string $auteur): void
    {
        MessageConversation::insert([$this->ligne($conversation, MessageConversation::ROLE_CONSEILLER, $texte, $auteur)]);

        $conversation->forceFill([
            'nombre_messages' => $conversation->nombre_messages + 1,
            'dernier_message_le' => now(),
        ])->save();
    }

    private function ligne(Conversation $conversation, string $role, string $contenu, ?string $auteur = null): array
    {
        return [
            'conversation_id' => $conversation->id,
            'role' => $role,
            'auteur' => $auteur,
            'contenu' => mb_substr($contenu, 0, self::LONGUEUR_MAX),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
