<?php

namespace App\Mail;

use App\Models\Conversation;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/**
 * Alerte interne : un client attend un conseiller, ou une nouvelle
 * conversation commence (WhatsApp ou webchat). Porte les derniers messages du
 * fil, pour que l'équipe sache de quoi il s'agit avant d'ouvrir le back-office.
 */
class AlerteConseiller extends Mailable
{
    /** Motifs : nouveau (conversation qui commence), bouton, bot (demande écrite), panne, message (relance). */
    public const MOTIFS = [
        'nouveau' => "Un visiteur vient d'écrire. L'assistant lui répond ; vous pouvez prendre la main à tout moment.",
        'bouton' => 'Le client a touché « Parler à un conseiller ».',
        'bot' => "Le client a demandé à parler à quelqu'un.",
        'panne' => "L'assistant n'a pas pu répondre : un conseiller doit prendre le relais.",
        'message' => 'Le client a écrit de nouveau et attend toujours une réponse.',
    ];

    public function __construct(
        public Conversation $conversation,
        public string $motif,
    ) {}

    public function envelope(): Envelope
    {
        $canal = $this->conversation->canalLibelle();
        $sujet = match ($this->motif) {
            'nouveau' => $canal.' · nouvelle conversation avec '.$this->conversation->titre(),
            'message' => $canal.' · nouveau message de '.$this->conversation->titre(),
            default => $canal.' · '.$this->conversation->titre().' demande un conseiller',
        };

        return new Envelope(subject: $sujet);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.alerte-conseiller', with: [
            'raison' => self::MOTIFS[$this->motif] ?? self::MOTIFS['bot'],
            'derniers' => $this->conversation->messages()->reorder()->latest('id')->limit(6)->get()->reverse()->values(),
        ]);
    }
}
