<?php

namespace App\Mail;

use App\Models\Reservation;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/**
 * Reçu de paiement final, envoyé quand la réservation est soldée après un
 * acompte : il récapitule chaque versement et confirme qu'il ne reste rien.
 */
class RecuSoldeClient extends Mailable
{
    public function __construct(public Reservation $reservation) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Paiement soldé · reçu '.$this->reservation->reference);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.recu-solde');
    }
}
