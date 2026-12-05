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
                'meta_title' => 'ROBOTIC INDIA | Kitchen Chimneys for Modern Indian Homes',
                'meta_description' => 'Explore ROBOTIC INDIA kitchen chimneys including ROBOTIC GALAXY and ROBOTIC NEXON. Thoughtful kitchen chimney choices, buying guidance, and direct product enquiry.',
                'meta_keywords' => 'ROBOTIC INDIA, kitchen chimneys, ROBOTIC GALAXY, ROBOTIC NEXON, modern kitchen chimney, West Bengal',
                'is_indexable' => true,
            ],
            [
                'page_key' => 'about',
                'page_name' => 'About Us',
                'route_name' => 'about',
                'meta_title' => 'About ROBOTIC INDIA | Kitchen Chimney Brand in West Bengal',
                'meta_description' => 'Get to know ROBOTIC INDIA, a kitchen chimney brand based in Purba Medinipur, West Bengal. Explore our product collection, approach and customer-focused philosophy.',
                'meta_keywords' => 'ROBOTIC INDIA, kitchen chimney brand in West Bengal, kitchen chimneys in India, ROBOTIC INDIA kitchen chimney',
                'is_indexable' => true,
            ],
            [
                'page_key' => 'home-appliances',
                'page_name' => 'Home Appliances',
                'route_name' => 'home-appliances',
                'meta_title' => 'Home Appliances – Kitchen Chimneys, RO Purifiers & Cook Tops | ROBOTIC INDIA',
                'meta_description' => 'Explore ROBOTIC INDIA home appliances, including kitchen chimneys, upcoming RO water purifiers and cook tops. Contact us for product details and enquiries.',
                'meta_keywords' => 'ROBOTIC INDIA home appliances, kitchen chimneys, RO water purifiers, cook tops',
                'is_indexable' => true,
            ],
            [
                'page_key' => 'technology',
                'page_name' => 'Technology',
                'route_name' => 'technology',
                'meta_title' => 'Kitchen Chimney Technology | ROBOTIC INDIA',
                'meta_description' => 'Explore the design considerations, product information and technology-related details of ROBOTIC INDIA kitchen chimneys. Make an informed choice for your kitchen.',
                'meta_keywords' => 'kitchen chimney technology, kitchen chimney design, modern kitchen chimney, ROBOTIC INDIA chimney technology',
                'is_indexable' => true,
            ],
            [
                'page_key' => 'why-robotic',
                'page_name' => 'Why Robotic',
                'route_name' => 'why-robotic',
                'meta_title' => 'Why Choose ROBOTIC INDIA Kitchen Chimneys?',
                'meta_description' => 'Discover the ROBOTIC INDIA approach to kitchen chimneys, clear product information, model choices and customer enquiry support for modern homes.',
                'meta_keywords' => 'why choose ROBOTIC INDIA, ROBOTIC INDIA kitchen chimneys, kitchen chimney for modern homes, kitchen chimney selection',
                'is_indexable' => true,
            ],
            [
                'page_key' => 'warranty-service',
                'page_name' => 'Warranty & Service',
                'route_name' => 'warranty-service',
                'meta_title' => 'Kitchen Chimney Warranty & Service Information | ROBOTIC INDIA',
                'meta_description' => 'Find warranty and service enquiry information for ROBOTIC INDIA kitchen chimneys. Contact our team for applicable product terms and assistance.',
                'meta_keywords' => 'ROBOTIC INDIA chimney warranty, kitchen chimney service, kitchen chimney support, ROBOTIC INDIA customer support',
                'is_indexable' => true,
            ],
            [
                'page_key' => 'dealer-enquiry',
                'page_name' => 'Dealer Enquiry',
                'route_name' => 'dealer-enquiry',
                'meta_title' => 'Become a ROBOTIC INDIA Dealer | Kitchen Chimney Business Enquiry',
                'meta_description' => 'Interested in a business association with ROBOTIC INDIA? Submit a dealer enquiry to discuss kitchen chimney product opportunities and business requirements.',
                'meta_keywords' => 'ROBOTIC INDIA dealer enquiry, kitchen chimney dealership, kitchen chimney distributor enquiry, kitchen chimney business opportunity',
                'is_indexable' => true,
            ],
            [
                'page_key' => 'products-index',
                'page_name' => 'Kitchen Chimneys Listing',
                'route_name' => 'products.index',
                'meta_title' => 'Kitchen Chimneys in India | ROBOTIC INDIA Collection',
                'meta_description' => 'Explore the ROBOTIC INDIA kitchen chimney collection, including GALAXY and NEXON. Compare available product information and enquire about the model suited to your kitchen.',
                'meta_keywords' => 'kitchen chimneys in India, ROBOTIC INDIA collection, ROBOTIC GALAXY, ROBOTIC NEXON',
                'is_indexable' => true,
            ],
            [
                'page_key' => 'contact',
                'page_name' => 'Contact Us',
                'route_name' => 'contact',
                'meta_title' => 'Contact ROBOTIC INDIA | Kitchen Chimney Enquiries',
                'meta_description' => 'Contact ROBOTIC INDIA for kitchen chimney product enquiries, dealer opportunities, warranty information and general assistance.',
                'meta_keywords' => 'contact ROBOTIC INDIA, kitchen chimney enquiries, Purba Medinipur, West Bengal',
                'is_indexable' => true,
            ],
        ];

        foreach ($pages as $page) {
            SeoPage::updateOrCreate(['page_key' => $page['page_key']], $page);
        }
    }
}
