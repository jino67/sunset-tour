<?php

namespace App\Mail;

use App\Models\Reservation;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/**
 * Récapitulatif envoyé au client, avec son QR code d'embarquement.
 */
class RecapitulatifClient extends Mailable
{
    /**
     * @param  string|null  $qrPng  PNG binaire du QR code, ou null si la
     *                              génération a échoué : l'email part quand même,
     *                              la référence écrite en toutes lettres suffit
     *                              à retrouver la réservation à l'embarquement.
     */
    public function __construct(
        public Reservation $reservation,
        public ?string $qrPng = null,
        public bool $confirmation = false,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: ($this->confirmation ? 'Réservation confirmée · ' : 'Votre réservation Sunset Tour · ')
                .$this->reservation->reference,
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.recapitulatif-client');
    }
}
