<?php

namespace App\Mail;

use App\Models\Family;
use App\Models\Invite;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class InviteMail extends Mailable
{
    /**
     * Create a new message instance.
     */
    public function __construct(private Invite $invite) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(subject: __('Join your family on :app', ['app' => config('app.name')]));
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(markdown: 'mail.invite', with: [
            'sender' => $this->invite->sender->name,
            'url' => $this->invite->url(),
            'expiresOn' => $this->invite->expires_at->setTimezone(Family::current()->timezone)->format('l j F'),
        ]);
    }
}
