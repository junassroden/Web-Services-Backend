<?php

namespace App\Console\Commands;

use App\Mail\NewInquiryNotification;
use App\Models\Inquiry;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Throwable;

/** php artisan mail:test  -> sends a sample inquiry email to INQUIRY_NOTIFY_EMAIL. */
class SendTestMail extends Command
{
    protected $signature = 'mail:test {--to= : Send to this address instead of INQUIRY_NOTIFY_EMAIL}';

    protected $description = 'Send a test inquiry email to check your mail (Gmail SMTP) settings';

    public function handle(): int
    {
        $to = $this->option('to') ?: config('admin.notify_email');

        if (! $to) {
            $this->error('Set INQUIRY_NOTIFY_EMAIL in .env (or pass --to=you@example.com).');

            return self::FAILURE;
        }

        // A sample inquiry that is NOT saved to the database.
        $sample = new Inquiry([
            'name' => 'Test Visitor',
            'email' => $to,
            'phone' => '0917 000 0000',
            'business_name' => 'Sample Business',
            'budget' => 'Not sure yet',
            'message' => "This is a test email from php artisan mail:test.\nIf you can read this, your email settings work!",
            'source' => 'contact_form',
        ]);
        $sample->id = 0;
        $sample->created_at = now();

        $this->info('Mailer: '.config('mail.default').'   To: '.$to);

        try {
            Mail::to($to)->send(new NewInquiryNotification($sample));
        } catch (Throwable $e) {
            $this->error('Sending failed: '.$e->getMessage());
            $this->line('Check MAIL_USERNAME / MAIL_PASSWORD (Gmail App Password) in .env, then run php artisan config:clear.');

            return self::FAILURE;
        }

        if (config('mail.default') === 'log') {
            $this->warn('MAIL_MAILER=log, so the email was written to storage/logs/laravel.log (not sent).');
        } else {
            $this->info('Sent! Check the inbox (and the Spam folder) of '.$to.'.');
        }

        return self::SUCCESS;
    }
}
