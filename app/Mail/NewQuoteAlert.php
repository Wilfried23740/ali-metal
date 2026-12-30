<?php

namespace App\Mail;

use App\Models\QuoteRequest;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Support\Str;

/** Prévient l'entreprise d'une demande de devis ou d'une « Ma liste ». La pièce jointe reste dans l'administration. */
class NewQuoteAlert extends Mailable
{
    public function __construct(public QuoteRequest $quote) {}

    public function envelope(): Envelope
    {
        $title = $this->quote->items ? 'Nouvelle liste de matériaux' : 'Nouvelle demande de devis';

        return new Envelope(
            // « Répondre » écrit directement au client, s'il a laissé un email.
            replyTo: $this->quote->email ? [new Address($this->quote->email, Str::squish($this->quote->full_name))] : [],
            subject: Str::squish("$title : {$this->quote->full_name}, {$this->quote->city}"),
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.new-quote');
    }
}
