<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Concept designs for made-up businesses. They are always flagged is_sample = true
     * and shown with a "Sample Design" badge. They are not real clients.
     */
    public function run(): void
    {
        $projects = [
            ['title' => 'Kapehan sa Kanto', 'slug' => 'kapehan-sa-kanto', 'category' => 'website', 'industry' => 'Coffee Shop',
                'description' => 'A warm one-page site for a neighborhood specialty coffee shop: house favorites, opening hours and quick contact buttons. Built as an example of the Starter plan.',
                'tech_stack' => ['HTML', 'CSS', 'Starter plan']],
            ['title' => 'Bloom & Polish', 'slug' => 'bloom-nail-studio', 'category' => 'website', 'industry' => 'Nail Salon',
                'description' => 'A soft, elegant site for a nail salon with services, a photo gallery, a map and a booking inquiry form. An example of the Basic plan.',
                'tech_stack' => ['HTML', 'CSS', 'JavaScript', 'Basic plan']],
            ['title' => 'SmileCare Dental Clinic', 'slug' => 'smilecare-dental', 'category' => 'website', 'industry' => 'Dental Clinic',
                'description' => 'A calm, trustworthy clinic website with services, clinic hours and appointment requests. An example of the Standard plan.',
                'tech_stack' => ['HTML', 'CSS', 'JavaScript', 'Basic SEO', 'Standard plan']],
            ['title' => 'Tibay Builders', 'slug' => 'tibay-builders', 'category' => 'website', 'industry' => 'Construction',
                'description' => 'A bold, custom-coded site for a construction and renovation company, with featured projects and a quote request.',
                'tech_stack' => ['HTML', 'CSS', 'JavaScript', 'PHP', 'Custom coded']],
            ['title' => 'Merienda Box', 'slug' => 'merienda-box', 'category' => 'store', 'industry' => 'Snack Store',
                'description' => 'A cheerful online store for homemade snacks with a product menu, cart and checkout. An example of a custom-coded store.',
                'tech_stack' => ['HTML', 'CSS', 'JavaScript', 'PHP', 'Custom online store']],
            ['title' => 'Lakbay Tours', 'slug' => 'lakbay-tours', 'category' => 'website', 'industry' => 'Travel Agency',
                'description' => 'A travel agency site showcasing Philippine tour packages with big, inviting photos. Designed as a WordPress-style website.',
                'tech_stack' => ['WordPress-style design', 'Tour packages', 'Inquiry form']],
            ['title' => 'Habi & Co.', 'slug' => 'habi-and-co', 'category' => 'store', 'industry' => 'Bag Shop',
                'description' => 'A clean storefront for handwoven bags with bestsellers and product pages. Designed as a Shopify / WooCommerce-style store.',
                'tech_stack' => ['E-commerce design', 'Product catalog', 'Shopify / WooCommerce-style']],
            ['title' => 'StockWise Inventory', 'slug' => 'stockwise-inventory', 'category' => 'system', 'industry' => 'Inventory System',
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
