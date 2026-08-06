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
            'whatsapp:+'.ltrim($numeroDestinataire, '+'),
            [
                'from' => $this->from,
                'body' => $message,
            ]
        );
    }
}
