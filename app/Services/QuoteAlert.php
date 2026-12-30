<?php

namespace App\Services;

use App\Mail\NewQuoteAlert;
use App\Mail\TestAlert;
use App\Models\QuoteRequest;
use App\Support\Mailer;
use Illuminate\Contracts\Mail\Mailable;
use Illuminate\Support\Facades\Mail;
use Throwable;

/** Alertes par email de l'entreprise. Un envoi impossible ne doit jamais gêner le visiteur : sa demande est déjà enregistrée. */
class QuoteAlert
{
    public function __construct(private readonly SettingsRepository $settings) {}

    /** Adresse d'alerte, sinon l'email public de l'entreprise. */
    public function recipient(): ?string
    {
        return $this->settings->get('alert_email') ?: $this->settings->get('email');
    }

    public function isActive(): bool
    {
        return Mailer::isConfigured() && $this->recipient() !== null;
    }

    public function newQuote(QuoteRequest $quote): bool
    {
        return $this->send(new NewQuoteAlert($quote));
    }

    public function test(): bool
    {
        return $this->send(new TestAlert);
    }

    private function send(Mailable $mail): bool
    {
        if (! $recipient = $this->recipient()) {
            return false;
        }

        try {
            Mail::to($recipient)->send($mail);

            return true;
        } catch (Throwable $e) {
            report($e);

            return false;
        }
    }
}
