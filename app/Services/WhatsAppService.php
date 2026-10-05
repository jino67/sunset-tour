<?php

namespace App\Services;

use Twilio\Rest\Client;

class WhatsAppService
{
    private Client $client;

    private string $from;

    public function __construct()
    {
        $this->client = new Client(config('services.twilio.sid'), config('services.twilio.token'));
        $this->from = 'whatsapp:+'.config('services.whatsapp.number');
    }

    public function envoyer(string $numeroDestinataire, string $message): void
    {
        $this->client->messages->create(
            $this->destinataire($numeroDestinataire),
            [
                'from' => $this->from,
                'body' => $message,
            ]
        );
    }

    /**
     * Envoie un modèle interactif (boutons à toucher) créé dans le Content Template
     * Builder de Twilio. Le TwiML ne sait envoyer que du texte : les boutons passent
     * obligatoirement par l'API REST avec un ContentSid.
     *
     * @param  array<string, string>  $variables  Valeurs des {{1}}, {{2}}… du modèle.
     */
    public function envoyerContenu(string $numeroDestinataire, string $contentSid, array $variables = []): void
    {
        $charge = [
            'from' => $this->from,
            'contentSid' => $contentSid,
        ];

        if ($variables !== []) {
            $charge['contentVariables'] = json_encode(
                array_map([$this, 'nettoyerVariable'], $variables),
                JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES,
            );
        }

        $this->client->messages->create($this->destinataire($numeroDestinataire), $charge);
    }

    /** Twilio fournit le numéro entrant préfixé ("whatsapp:+225…") : on repart du numéro nu. */
    private function destinataire(string $numero): string
    {
        $numero = preg_replace('/^whatsapp:/i', '', trim($numero));

        return 'whatsapp:+'.ltrim((string) $numero, '+');
    }

    /**
     * WhatsApp refuse une variable de modèle contenant un saut de ligne, une
     * tabulation ou plus de quatre espaces consécutifs : le message entier part
     * en erreur. On aplatit donc toute suite d'espaces en un seul.
     */
    private function nettoyerVariable(string $valeur): string
    {
        return mb_substr(trim(preg_replace('/\s+/u', ' ', $valeur) ?? $valeur), 0, 1000);
    }
}
