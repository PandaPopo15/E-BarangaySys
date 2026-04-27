<?php

namespace App\Mail;

use App\Models\Resident;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ResidentRejected extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Resident $resident, public string $reason = '') {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Update on Your E-Barangay Registration');
    }

    public function content(): Content
    {
        return new Content(markdown: 'emails.account-rejected', with: [
            'user'   => (object)['name' => $this->resident->full_name],
            'reason' => $this->reason,
        ]);
    }
}
