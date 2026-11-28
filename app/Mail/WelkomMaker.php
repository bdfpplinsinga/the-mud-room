<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Statamic\Contracts\Auth\User;
use Statamic\Contracts\Entries\Entry;

/** Aan de maker na goedkeuring: je studio is van jou, zo log je in. */
class WelkomMaker extends Mailable
{
    public function __construct(public User $user, public Entry $studio, public string $url, public bool $nieuw) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Je studio op The Mud Room is van jou');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.welkom_maker', with: [
            'naam' => $this->user->get('name'),
            'studio_naam' => $this->studio->get('title'),
            'studio_url' => $this->studio->absoluteUrl(),
            'url' => $this->url,
            'nieuw' => $this->nieuw,
            'email' => $this->user->email(),
        ]);
    }
}
