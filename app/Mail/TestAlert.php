<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** Email d'essai envoyé depuis les paramètres. */
class TestAlert extends Mailable
{
    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Essai des alertes du site');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.test-alert');
    }
}
