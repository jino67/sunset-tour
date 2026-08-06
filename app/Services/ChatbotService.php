<?php

namespace App\Services;

use Anthropic\Client;
use App\Models\Croisiere;
use App\Models\Offre;
use Illuminate\Support\Facades\Log;
use OpenAI;
use OpenAI\Client as OpenAIClient;

class ChatbotService
{
    private Client $client;

    private ?OpenAIClient $clientSecours = null;

    public function __construct()
    {
        $this->client = new Client(apiKey: config('services.anthropic.key'));

        if (config('services.openai.key')) {
            $this->clientSecours = OpenAI::client(config('services.openai.key'));
        }
    }

    /**
     * @param  array<int, array{role: string, content: string}>  $historique
     */
    public function repondre(string $message, array $historique = []): string
    {
        try {
            return $this->repondreAvecClaude($message, $historique);
        } catch (\Throwable $e) {
            if (! $this->clientSecours) {
                throw $e;
            }

            Log::warning('Claude indisponible pour le chatbot WhatsApp, bascule sur OpenAI', ['exception' => $e]);

            return $this->repondreAvecOpenAI($message, $historique);
        }
    }

    /**
     * @param  array<int, array{role: string, content: string}>  $historique
     */
    private function repondreAvecClaude(string $message, array $historique): string
    {
        $messages = $historique;
        $messages[] = ['role' => 'user', 'content' => $message];

        $response = $this->client->messages->create(
            maxTokens: 500,
            messages: $messages,
            model: 'claude-opus-5',
            system: $this->contexte(),
        );

        foreach ($response->content as $bloc) {
            if ($bloc->type === 'text') {
                return $bloc->text;
            }
        }

        throw new \RuntimeException('Réponse Claude sans bloc texte.');
    }

    /**
     * @param  array<int, array{role: string, content: string}>  $historique
     */
    private function repondreAvecOpenAI(string $message, array $historique): string
    {
        $messages = [['role' => 'system', 'content' => $this->contexte()]];

        foreach ($historique as $tour) {
            $messages[] = $tour;
        }

        $messages[] = ['role' => 'user', 'content' => $message];

        $response = $this->clientSecours->chat()->create([
            'model' => 'gpt-4o',
            'max_tokens' => 500,
            'messages' => $messages,
        ]);

        $texte = $response->choices[0]->message->content ?? null;

        if (! $texte) {
            return "Désolé, je n'ai pas pu traiter votre demande. Un conseiller Sunset Tour va prendre le relais.";
        }

        return $texte;
    }

    private function contexte(): string
    {
        $croisieres = Croisiere::aVenir()->get()->map(fn (Croisiere $c) => sprintf(
            '- %s (%s) le %s, départ %s : %s',
            $c->titre,
            $c->theme ?: 'sans thème précisé',
            $c->date_heure->translatedFormat('d F Y, H\hi'),
            $c->lieu_depart ?: 'lieu à confirmer',
            $c->estComplete()
                ? 'complet'
                : ($c->affichage_places_restantes
                    ? $c->placesRestantes().' places restantes sur '.$c->capacite_totale
                    : 'places disponibles'),
        ))->implode("\n") ?: 'Aucune croisière programmée pour le moment.';

        $offres = Offre::actives()->get()->map(fn (Offre $o) => sprintf(
            '- %s : à partir de %s FCFA, %s',
            $o->titre,
            number_format($o->prix_a_partir_de, 0, ',', ' '),
            $o->accroche,
        ))->implode("\n") ?: 'Aucune offre active pour le moment.';

        return <<<SYSTEM
            Tu es l'assistant WhatsApp de Sunset Tour, une entreprise de croisières lagunaires festives et exclusives sur la lagune Ébrié (Abidjan, Assinie, Jacqueville), en Côte d'Ivoire, active depuis 2023.

            Réponds en français, sur un ton chaleureux et concis (3-4 phrases maximum, adapté à WhatsApp). Ne jamais inventer de prix, de date ou de disponibilité qui ne figurent pas ci-dessous.

            Croisières à venir :
            {$croisieres}

            Offres actives :
            {$offres}

            Si la question sort de ce périmètre (réclamation, cas particulier, négociation, question sans réponse ici), invite poliment la personne à patienter : un conseiller humain va prendre le relais. Ne confirme jamais une réservation toi-même, oriente vers la page de réservation du site ou vers un conseiller.
            SYSTEM;
    }
}
