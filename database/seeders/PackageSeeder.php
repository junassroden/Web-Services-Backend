<?php

namespace Database\Seeders;

use App\Models\Package;
use Illuminate\Database\Seeder;

class PackageSeeder extends Seeder
{
    public function run(): void
    {
        $packages = [
            // Main website plans
            ['name' => 'Starter', 'slug' => 'starter', 'category' => 'website', 'price' => 199, 'price_prefix' => null,
                'description' => 'A simple, beautiful one-page website to get your business online.',
                'features' => ['1-page static website', 'Mobile friendly', 'Contact buttons (call, Messenger, email)', 'Free hosting (free subdomain)', '1 revision']],
            ['name' => 'Basic', 'slug' => 'basic', 'category' => 'website', 'price' => 499, 'price_prefix' => null, 'is_popular' => true,
                'description' => 'A small multi-page website with everything customers look for.',
                'features' => ['Up to 3 pages', 'Contact form', 'Google Map', 'Photo gallery', '2 revisions']],
            ['name' => 'Standard', 'slug' => 'standard', 'category' => 'website', 'price' => 999, 'price_prefix' => null,
                'description' => 'A complete business website, ready to be found on Google.',
                'features' => ['Up to 5 pages', 'Basic SEO', 'Domain connection', '3 revisions']],

            // Bigger builds
            ['name' => 'Custom Coded Website', 'slug' => 'custom-website', 'category' => 'website', 'price' => 1499, 'price_prefix' => 'from',
                'description' => 'Hand-coded in HTML, CSS, JavaScript and PHP. No page builder.',
                'features' => ['Custom design', 'HTML / CSS / JS / PHP', 'No page builder']],
            ['name' => 'WordPress Website', 'slug' => 'wordpress-website', 'category' => 'website', 'price' => 1999, 'price_prefix' => 'from',
                'description' => 'A WordPress site you can update yourself.',
                'features' => ['Easy to edit', 'Themes and plugins', 'Blog ready']],
            ['name' => 'Custom Coded Online Store', 'slug' => 'custom-store', 'category' => 'store', 'price' => 2499, 'price_prefix' => 'from',
                'description' => 'Your own online shop with cart, checkout and an admin panel.',
                'features' => ['Product catalog', 'Cart and checkout', 'Admin panel']],
            ['name' => 'Shopify / WooCommerce Store', 'slug' => 'shopify-woocommerce-store', 'category' => 'store', 'price' => 2999, 'price_prefix' => 'from',
                'description' => 'An online store on a trusted e-commerce platform.',
                'features' => ['Store setup', 'Products and payments', 'Easy to manage']],

            // Custom systems
            ['name' => 'Inventory System', 'slug' => 'inventory-system', 'category' => 'system', 'price' => 1499, 'price_prefix' => 'from',
                'description' => 'Track stock, products and low-stock alerts.'],
            ['name' => 'POS / Sales System', 'slug' => 'pos-system', 'category' => 'system', 'price' => 1999, 'price_prefix' => 'from',
                'description' => 'Record sales and print receipts. Software only; hardware not included.'],
            ['name' => 'Attendance System', 'slug' => 'attendance-system', 'category' => 'system', 'price' => 1499, 'price_prefix' => 'from',
                'description' => 'Time-in, time-out and attendance reports.'],
            ['name' => 'Booking / Reservation System', 'slug' => 'booking-system', 'category' => 'system', 'price' => 1999, 'price_prefix' => 'from',
                'description' => 'Let customers book appointments or reservations online.'],
            ['name' => 'Student / School Management', 'slug' => 'school-management-system', 'category' => 'system', 'price' => 2499, 'price_prefix' => 'from',
                'description' => 'Student records, enrollment and grades in one place.'],
            ['name' => 'Library System', 'slug' => 'library-system', 'category' => 'system', 'price' => 1499, 'price_prefix' => 'from',
                'description' => 'Catalog books and track borrowing and returns.'],
            ['name' => 'Employee & Payroll System', 'slug' => 'payroll-system', 'category' => 'system', 'price' => 2499, 'price_prefix' => 'from',
                'description' => 'Employee records, payroll and payslips.'],
            ['name' => 'Clinic / Patient Records', 'slug' => 'clinic-system', 'category' => 'system', 'price' => 2499, 'price_prefix' => 'from',
                'description' => 'Patient profiles, visits and appointment history.'],

            // Add-ons
            ['name' => 'Extra Page', 'slug' => 'extra-page', 'category' => 'addon', 'price' => 99, 'price_prefix' => null,
                'description' => 'Add one more page to any plan.'],
            ['name' => 'Logo Design', 'slug' => 'logo-design', 'category' => 'addon', 'price' => 149, 'price_prefix' => null,
                'description' => 'A clean, simple logo for your brand.'],
            ['name' => 'Domain & Hosting Setup', 'slug' => 'domain-hosting-setup', 'category' => 'addon', 'price' => 149, 'price_prefix' => null,
                'description' => 'I connect your own domain and hosting for you.'],
            ['name' => 'Website Updates', 'slug' => 'website-updates', 'category' => 'addon', 'price' => 199, 'price_prefix' => null, 'price_suffix' => '/mo',
                'description' => 'Monthly content and photo updates.'],
        ];

        foreach ($packages as $i => $data) {
            Package::updateOrCreate(
                ['slug' => $data['slug']],
                $data + ['features' => null, 'is_popular' => false, 'price_suffix' => null, 'sort_order' => ($i + 1) * 10, 'is_active' => true],
            );
        }
    }
}
