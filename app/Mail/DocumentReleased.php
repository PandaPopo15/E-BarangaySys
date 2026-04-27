<?php

namespace App\Mail;

use App\Models\DocumentRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DocumentReleased extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public DocumentRequest $documentRequest) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Your Document Is Ready — ' . $this->documentRequest->control_number);
    }

    public function content(): Content
    {
        return new Content(markdown: 'emails.document-released', with: ['req' => $this->documentRequest]);
    }
}
