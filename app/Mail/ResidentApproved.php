<?php

namespace App\Mail;

use App\Models\Resident;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ResidentApproved extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Resident $resident) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Your E-Barangay Account Has Been Approved');
    }

    public function content(): Content
    {
        return new Content(markdown: 'emails.account-approved', with: [
            'user' => (object)['name' => $this->resident->full_name],
        ]);
    }
}
