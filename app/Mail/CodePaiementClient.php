<?php

namespace App\Mail;

use App\Models\Reservation;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/**
 * Code de paiement envoyé dès que l'acompte est encaissé : il permet au client
 * de solder lui-même en ligne, y compris depuis son téléphone à bord.
 */
class CodePaiementClient extends Mailable
{
    public function __construct(public Reservation $reservation) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Votre acompte est bien reçu · code '.$this->reservation->code_paiement);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.code-paiement');
    }
}
