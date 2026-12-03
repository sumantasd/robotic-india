<?php

namespace Database\Seeders;

use App\Models\SeoPage;
use App\Models\WebsiteSetting;
use Illuminate\Database\Seeder;

class SeoSeeder extends Seeder
{
    public function run(): void
    {
        $globalSeo = [
            ['group' => 'seo', 'key' => 'seo_default_title', 'value' => 'ROBOTIC INDIA | Kitchen Chimneys — Smarter Kitchens, Inspired Living', 'type' => 'text', 'label' => 'Default Meta Title'],
            ['group' => 'seo', 'key' => 'seo_default_description', 'value' => 'Explore ROBOTIC INDIA Kitchen Chimneys designed for modern Indian kitchens.', 'type' => 'textarea', 'label' => 'Default Meta Description'],
            ['group' => 'seo', 'key' => 'seo_default_keywords', 'value' => 'ROBOTIC INDIA, Kitchen Chimneys, AI Autoclean Chimney, GALAXY Chimney, NEXON Chimney', 'type' => 'text', 'label' => 'Default Meta Keywords'],
            ['group' => 'seo', 'key' => 'seo_default_og_title', 'value' => 'ROBOTIC INDIA — Kitchen Chimneys', 'type' => 'text', 'label' => 'Default Open Graph Title'],
            ['group' => 'seo', 'key' => 'seo_default_og_description', 'value' => 'Discover ROBOTIC INDIA Kitchen Chimneys for cleaner, smarter Indian kitchens.', 'type' => 'textarea', 'label' => 'Default Open Graph Description'],
            ['group' => 'seo', 'key' => 'seo_default_og_image', 'value' => 'images/brand/robotic-india-logo.png', 'type' => 'text', 'label' => 'Default Open Graph Image Path'],
            ['group' => 'seo', 'key' => 'seo_twitter_card', 'value' => 'summary_large_image', 'type' => 'text', 'label' => 'Twitter Card Type'],
            ['group' => 'seo', 'key' => 'seo_canonical_base', 'value' => 'https://roboticindia29.com', 'type' => 'url', 'label' => 'Canonical Base URL'],
            ['group' => 'seo', 'key' => 'seo_google_verification', 'value' => '', 'type' => 'text', 'label' => 'Google Search Console Verification Code'],
            ['group' => 'seo', 'key' => 'seo_ga_measurement_id', 'value' => '', 'type' => 'text', 'label' => 'Google Analytics Measurement ID (e.g. G-XXXXXXXXXX)'],
            ['group' => 'seo', 'key' => 'seo_sitemap_enabled', 'value' => '1', 'type' => 'text', 'label' => 'XML Sitemap Enabled (1/0)'],
            ['group' => 'seo', 'key' => 'seo_robots_txt', 'value' => "User-agent: *\nDisallow: /admin\nDisallow: /admin/*\n\nSitemap: https://roboticindia29.com/sitemap.xml", 'type' => 'textarea', 'label' => 'Robots.txt Content'],

            // Email Notification Preferences (non-secret; SMTP credentials remain in .env)
            ['group' => 'email', 'key' => 'email_admin_notification', 'value' => config('robotic.brand.email'), 'type' => 'text', 'label' => 'Admin Notification Email'],
            ['group' => 'email', 'key' => 'email_from_address', 'value' => config('mail.from.address'), 'type' => 'text', 'label' => 'From Email Address'],
            ['group' => 'email', 'key' => 'email_from_name', 'value' => 'ROBOTIC INDIA', 'type' => 'text', 'label' => 'From Name'],
            ['group' => 'email', 'key' => 'email_notify_admin_enabled', 'value' => '1', 'type' => 'text', 'label' => 'Send Admin Notifications (1/0)'],
            ['group' => 'email', 'key' => 'email_ack_customer_enabled', 'value' => '1', 'type' => 'text', 'label' => 'Send Customer Acknowledgements (1/0)'],
        ];

        foreach ($globalSeo as $item) {
            WebsiteSetting::updateOrCreate(['key' => $item['key']], $item);
        }

        $pages = [
            [
                'page_key' => 'home',
                'page_name' => 'Homepage',
                'route_name' => 'home',
                'meta_title' => 'ROBOTIC INDIA | Kitchen Chimneys — Smarter Kitchens, Inspired Living',
                'meta_description' => 'Explore ROBOTIC INDIA Kitchen Chimneys: ROBOTIC GALAXY, ROBOTIC NEXON, and our signature chimney collection.',
                'is_indexable' => true,
            ],
            [
                'page_key' => 'about',
                'page_name' => 'About Us',
                'route_name' => 'about',
                'meta_title' => 'About ROBOTIC INDIA — Kitchen Chimneys',
                'meta_description' => 'Learn about ROBOTIC INDIA, our kitchen chimney focus, quality commitment, and business leadership.',
                'is_indexable' => true,
            ],
            [
                'page_key' => 'technology',
                'page_name' => 'Technology',
                'route_name' => 'technology',
                'meta_title' => 'Kitchen Chimney Technology — ROBOTIC INDIA',
                'meta_description' => 'Explore AI Autoclean, suction airflow, LED lighting, and touch control features on applicable ROBOTIC INDIA chimneys.',
                'is_indexable' => true,
            ],
            [
                'page_key' => 'why-robotic',
                'page_name' => 'Why Robotic',
                'route_name' => 'why-robotic',
                'meta_title' => 'Why Choose ROBOTIC INDIA — Kitchen Chimneys',
                'meta_description' => 'Discover why Indian homes and dealers trust ROBOTIC INDIA for kitchen chimneys.',
                'is_indexable' => true,
            ],
            [
                'page_key' => 'contact',
                'page_name' => 'Contact Us',
                'route_name' => 'contact',
                'meta_title' => 'Contact Us — ROBOTIC INDIA',
                'meta_description' => 'Contact ROBOTIC INDIA for kitchen chimney enquiries, product guidance, and support.',
                'is_indexable' => true,
            ],
            [
                'page_key' => 'dealer-enquiry',
                'page_name' => 'Dealer Enquiry',
                'route_name' => 'dealer-enquiry',
                'meta_title' => 'Dealer Enquiry — Become a ROBOTIC INDIA Dealer',
                'meta_description' => 'Apply to become an authorized ROBOTIC INDIA Kitchen Chimney dealer or distributor.',
                'is_indexable' => true,
            ],
        ];

        foreach ($pages as $page) {
            SeoPage::updateOrCreate(['page_key' => $page['page_key']], $page);
        }
    }
}
