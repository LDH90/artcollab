<?php

namespace App\Mail;

use App\Models\ClientRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ClientRequestReceived extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public ClientRequest $clientRequest)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            to: $this->clientRequest->email,
            subject: 'Request Received - Seawear Studio',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.client-request-received',
            with: [
                'clientRequest' => $this->clientRequest,
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
