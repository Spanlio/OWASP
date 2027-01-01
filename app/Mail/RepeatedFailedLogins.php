<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

// Email that warns administrators about a possible password guessing attack.
class RepeatedFailedLogins extends Mailable
{
    public function __construct(public string $ip, public int $attempts) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Drošības brīdinājums: neveiksmīgi pieteikšanās mēģinājumi');
    }

    public function content(): Content
    {
        return new Content(text: 'mail.repeated-failed-logins');
    }
}
