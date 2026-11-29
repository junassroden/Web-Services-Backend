<?php

namespace App\Mail;

use App\Models\Inquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** Sent to the owner whenever someone submits the contact form. */
class InquiryReceived extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Inquiry $inquiry)
    {
    }

    public function envelope(): Envelope
    {
        $from = $this->inquiry->business_name
            ? "{$this->inquiry->name} ({$this->inquiry->business_name})"
            : $this->inquiry->name;

        return new Envelope(
            // "Reply" in your email app goes straight to the visitor.
            replyTo: [new Address($this->inquiry->email, $this->inquiry->name)],
            subject: "New inquiry from {$from}",
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.inquiry-received',
            with: [
                'inquiry' => $this->inquiry->loadMissing('package'),
                'adminUrl' => rtrim(config('admin.frontend_url'), '/')."/admin/inquiries/{$this->inquiry->id}",
            ],
        );
    }
}
