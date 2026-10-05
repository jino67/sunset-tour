<?php

namespace App\Mail;

use App\Models\Reservation;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/**
 * Copie interne : mêmes éléments que le client, plus ses coordonnées et un
 * lien direct vers la fiche en back-office.
 */
class RecapitulatifAdmin extends Mailable
{
    public function __construct(
        public Reservation $reservation,
        public ?string $qrPng = null,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Nouvelle réservation · '.$this->reservation->reference.' · '.$this->reservation->nom,
            // La réponse part vers le client quand il a laissé une adresse :
            // l'équipe répond depuis sa boîte sans avoir à recopier l'email.
            replyTo: filter_var($this->reservation->email, FILTER_VALIDATE_EMAIL)
                ? [$this->reservation->email]
                : [],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.recapitulatif-admin');
    }
}
