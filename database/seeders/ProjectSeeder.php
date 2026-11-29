<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Earlier sample names -> current names. Existing rows are renamed in place
     * (nothing is deleted), so running this seeder again is safe.
     */
    private const RENAMED = [
        'kapehan-sa-kanto' => 'brewlune-coffee',
        'bloom-nail-studio' => 'nailora-studio',
        'smilecare-dental' => 'dentara-family-dental',
        'tibay-builders' => 'ironvale-builders',
        'merienda-box' => 'mirabake-merienda',
        'lakbay-tours' => 'islavia-travel',
        'habi-and-co' => 'telaya-atelier',
        'stockwise-inventory' => 'stoklio-inventory',
    ];

    /**
     * Concept designs for clearly invented businesses. They are always flagged is_sample = true
     * and shown with a "Sample Design" badge. They are not real clients.
     */
    public function run(): void
    {
        foreach (self::RENAMED as $old => $new) {
            if (! Project::where('slug', $new)->exists()) {
                Project::where('slug', $old)->update(['slug' => $new]);
            }
        }

        $projects = [
            ['title' => 'Brewlune Coffee', 'slug' => 'brewlune-coffee', 'category' => 'website', 'industry' => 'Coffee Shop',
                'description' => 'A warm one-page site for a specialty coffee shop: the menu, opening hours and quick contact buttons. An example of the Starter plan.',
                'tech_stack' => ['HTML', 'CSS', 'Starter plan']],
            ['title' => 'Nailora Studio', 'slug' => 'nailora-studio', 'category' => 'website', 'industry' => 'Nail Salon',
                'description' => 'A soft, elegant site for a nail salon with services, a photo gallery, a map and a booking inquiry form. An example of the Basic plan.',
                'tech_stack' => ['HTML', 'CSS', 'JavaScript', 'Basic plan']],
            ['title' => 'Dentara Family Dental', 'slug' => 'dentara-family-dental', 'category' => 'website', 'industry' => 'Dental Clinic',
                'description' => 'A calm, trustworthy clinic website with services, clinic hours and appointment requests. An example of the Standard plan.',
                'tech_stack' => ['HTML', 'CSS', 'JavaScript', 'Basic SEO', 'Standard plan']],
            ['title' => 'Ironvale Builders', 'slug' => 'ironvale-builders', 'category' => 'website', 'industry' => 'Construction',
                'description' => 'A bold, hand-coded site for a construction company, with services, featured projects and a quote request.',
                'tech_stack' => ['HTML', 'CSS', 'JavaScript', 'PHP', 'Custom coded']],
            ['title' => 'Mirabake Merienda', 'slug' => 'mirabake-merienda', 'category' => 'store', 'industry' => 'Snack Shop',
                'description' => 'A cheerful online store for homemade snacks with a product menu, cart and checkout. An example of a custom-coded store.',
                'tech_stack' => ['HTML', 'CSS', 'JavaScript', 'PHP', 'Custom online store']],
            ['title' => 'Islavia Travel Co.', 'slug' => 'islavia-travel', 'category' => 'website', 'industry' => 'Travel Agency',
                'description' => 'A travel agency site with tour packages and big, inviting photos, designed to be easy to edit and blog-ready. An example of a WordPress website.',
                'tech_stack' => ['WordPress-style design', 'Tour packages', 'Blog ready']],
            ['title' => 'Telaya Atelier', 'slug' => 'telaya-atelier', 'category' => 'store', 'industry' => 'Handwoven Bags',
                'description' => 'A clean storefront for handwoven bags with a product catalog and online payments. An example of a Shopify / WooCommerce store.',
                'tech_stack' => ['E-commerce design', 'Product catalog', 'Shopify / WooCommerce-style']],
            ['title' => 'Stoklio Inventory', 'slug' => 'stoklio-inventory', 'category' => 'system', 'industry' => 'Inventory System',
                'description' => 'A web-based inventory dashboard: stock levels, low-stock alerts, products and sales at a glance. An example of a custom system.',
                'tech_stack' => ['HTML', 'CSS', 'JavaScript', 'PHP', 'MySQL', 'Custom system']],
        ];

        foreach ($projects as $i => $data) {
            Project::updateOrCreate(['slug' => $data['slug']], $data + [
                'desktop_image' => "images/projects/{$data['slug']}-d.webp",
                'mobile_image' => "images/projects/{$data['slug']}-m.webp",
                'live_url' => null,
                'is_sample' => true,
                'sort_order' => ($i + 1) * 10,
                'is_published' => true,
            ]);
        }
    }
}
