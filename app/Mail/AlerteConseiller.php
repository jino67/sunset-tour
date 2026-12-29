<?php

namespace App\Mail;

use App\Models\Conversation;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/**
 * Alerte interne : un client WhatsApp attend un conseiller. Porte les derniers
 * messages du fil, pour que l'équipe sache de quoi il s'agit avant d'ouvrir le
 * back-office.
 */
class AlerteConseiller extends Mailable
{
    /** Motifs : bouton, bot (demande écrite), panne (assistant indisponible), message (relance). */
    public const MOTIFS = [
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
        $sujet = $this->motif === 'message'
            ? 'WhatsApp · nouveau message de '.$this->conversation->titre()
            : 'WhatsApp · '.$this->conversation->titre().' demande un conseiller';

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
