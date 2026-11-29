<?php

namespace App\Mail;

use App\Models\Inquiry;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** Sent to the owner whenever someone uses the contact form or the chat widget. */
class NewInquiryNotification extends Mailable
{
    use SerializesModels;

    /** Branded mail theme: resources/views/vendor/mail/html/themes/jr.css */
    public $theme = 'jr';

    public function __construct(public Inquiry $inquiry)
    {
    }

    public function envelope(): Envelope
    {
        $package = $this->inquiry->package?->name ?? 'General';

        return new Envelope(
            // "Reply" in Gmail goes straight to the visitor.
            replyTo: [new Address($this->inquiry->email, $this->inquiry->name)],
            subject: "New inquiry from {$this->inquiry->name}: {$package}",
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.new-inquiry',
            with: [
                'inquiry' => $this->inquiry->loadMissing('package'),
                'source' => $this->inquiry->source === 'chat_widget' ? 'Chat widget' : 'Contact form',
                'adminUrl' => config('site.url')."/admin/inquiries/{$this->inquiry->id}",
            ],
        );
    }
}
