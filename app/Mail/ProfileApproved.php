<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ProfileApproved extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $userName,
        public string $profileType,
        public ?string $userEmail = null
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your Profile Has Been Approved',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.profile-approved',
            with: [
                'userName' => $this->userName,
                'profileType' => $this->profileType,
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
