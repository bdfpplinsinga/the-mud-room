<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Statamic\Contracts\Forms\Submission;

/** Aan de aanvrager van een claim: bevestig je e-mailadres. */
class BevestigClaim extends Mailable
{
    public function __construct(public Submission $submission, public string $url) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Bevestig je claim op '.$this->submission->get('studio_naam'));
    }

    public function content(): Content
    {
        return new Content(view: 'emails.claim_bevestigen', with: [
            'naam' => $this->submission->get('name'),
            'studio_naam' => $this->submission->get('studio_naam'),
            'url' => $this->url,
        ]);
    }
}
