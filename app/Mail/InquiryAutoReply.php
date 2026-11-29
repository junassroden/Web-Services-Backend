<?php

namespace App\Mail;

use App\Models\Inquiry;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** Short "we got your message" email to the visitor (turn on with INQUIRY_AUTOREPLY=true). */
class InquiryAutoReply extends Mailable
{
    use SerializesModels;

    public $theme = 'jr';

    public function __construct(public Inquiry $inquiry)
    {
    }

    public function envelope(): Envelope
    {
        $replyTo = config('admin.notify_email');

        return new Envelope(
            replyTo: $replyTo ? [new Address($replyTo, config('site.name'))] : [],
            subject: 'Thanks! JR Web Services received your message',
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.inquiry-autoreply',
            with: [
                'inquiry' => $this->inquiry,
                'siteUrl' => config('site.url'),
                'messenger' => config('site.messenger'),
            ],
        );
    }
}
