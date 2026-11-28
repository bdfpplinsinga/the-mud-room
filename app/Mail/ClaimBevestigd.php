<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Statamic\Contracts\Forms\Submission;

/** Aan de beheerder: de aanvrager heeft zijn e-mailadres bevestigd, de claim kan beoordeeld worden. */
class ClaimBevestigd extends Mailable
{
    public function __construct(public Submission $submission) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Claim bevestigd: '.$this->submission->get('studio_naam'));
    }

    public function content(): Content
    {
        $s = $this->submission;

        return new Content(view: 'emails.claim_bevestigd', with: [
            'studio_naam' => $s->get('studio_naam'),
            'naam' => $s->get('name'),
            'email' => $s->get('email'),
            'rol' => $s->get('rol'),
            'domein_klopt' => $s->get('domein_klopt'),
            'adres_op_website' => $s->get('adres_op_website'),
            'cp_url' => cp_route('forms.submissions.show', [$s->form()->handle(), $s->id()]),
        ]);
    }
}
