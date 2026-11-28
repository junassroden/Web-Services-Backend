<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        $faqs = [
            ['How much does a website cost?',
                'Websites start at ₱199 for a one-page Starter site. The Basic plan (up to 3 pages) is ₱499 and the Standard plan (up to 5 pages) is ₱999. Custom coded websites start at ₱1,499, WordPress sites at ₱1,999, and online stores at ₱2,499. Send me a message for a free quote.'],
            ['What is included in each plan?',
                'Every plan is mobile friendly and comes with contact buttons. Starter includes 1 page, free hosting on a free subdomain and 1 revision. Basic adds up to 3 pages, a contact form, Google Map, a photo gallery and 2 revisions. Standard gives you up to 5 pages, basic SEO, domain connection and 3 revisions.'],
            ['How long will it take?',
                'It depends on the plan and how quickly I receive your content (text, photos, logo). A simple Starter site is the fastest, while bigger sites, stores and systems take longer. I will give you a timeline together with your free quote.'],
            ['Do I need my own domain and hosting?',
                'No. The Starter plan includes free hosting on a free subdomain. If you want your own .com domain, it is optional and paid separately. I can set up your domain and hosting for you for ₱149.'],
            ['How do I pay?',
                'Payment details are agreed together with your quote, before any work starts. Message me on Messenger or by email and I will walk you through the options.'],
            ['How many revisions do I get?',
                'Starter includes 1 revision, Basic includes 2 and Standard includes 3. Need changes after launch? Monthly website updates are available for ₱199/mo.'],
            ['Can you build a custom system for my business?',
                'Yes. I build web-based systems such as inventory, POS, attendance, booking, school, library, payroll and clinic records, starting at ₱1,499. For POS, the price covers the software only; hardware like barcode scanners and receipt printers is not included but can be set up as a paid extra.'],
        ];

        foreach ($faqs as $i => [$question, $answer]) {
            Faq::updateOrCreate(
                ['question' => $question],
                ['answer' => $answer, 'sort_order' => ($i + 1) * 10, 'is_active' => true],
            );
        }
    }
}
