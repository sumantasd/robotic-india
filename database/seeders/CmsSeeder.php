<?php

namespace Database\Seeders;

use App\Models\HeroSlide;
use App\Models\Product;
use App\Models\WebsiteSetting;
use Illuminate\Database\Seeder;

class CmsSeeder extends Seeder
{
    public function run(): void
    {
        $galaxy = Product::where('slug', 'robotic-galaxy')->first();
        $nexon = Product::where('slug', 'robotic-nexon')->first();
        $third = Product::where('slug', 'robotic-nexon-series-2')->first();

        $slides = [
            [
                'product_id' => $galaxy?->id,
                'eyebrow' => 'EXCLUSIVE KITCHEN CHIMNEYS',
                'title' => 'POWERFUL PERFORMANCE.',
                'highlight' => 'SMARTER KITCHENS.',
                'description' => 'Discover ROBOTIC INDIA GALAXY Kitchen Chimney, thoughtfully designed to bring modern styling and a comfortable cooking experience to Indian homes.',
                'cta_label' => 'EXPLORE GALAXY',
                'cta_url' => '/products/robotic-galaxy',
                'secondary_cta_label' => 'MAKE AN ENQUIRY',
                'secondary_cta_url' => '/contact-us?product=ROBOTIC+GALAXY',
                'desktop_image' => 'images/hero/robotic-galaxy-hero.webp',
                'mobile_image' => 'images/hero/robotic-galaxy-hero-mobile.webp',
                'alt_text' => 'ROBOTIC GALAXY Kitchen Chimney in a luxury navy and marble kitchen',
                'display_order' => 1,
                'is_active' => true,
            ],
            [
                'product_id' => $nexon?->id,
                'eyebrow' => 'DESIGNED FOR MODERN KITCHENS',
                'title' => 'ELEVATE YOUR',
                'highlight' => 'KITCHEN EXPERIENCE.',
                'description' => 'Discover ROBOTIC INDIA NEXON Kitchen Chimney, combining elegant design with practical convenience for modern Indian kitchens.',
                'cta_label' => 'EXPLORE NEXON',
                'cta_url' => '/products/robotic-nexon',
                'secondary_cta_label' => 'MAKE AN ENQUIRY',
                'secondary_cta_url' => '/contact-us?product=ROBOTIC+NEXON',
                'desktop_image' => 'images/hero/robotic-nexon-hero.webp',
                'mobile_image' => 'images/hero/robotic-nexon-hero-mobile.webp',
                'alt_text' => 'ROBOTIC NEXON Kitchen Chimney in a charcoal and walnut luxury kitchen',
                'display_order' => 2,
                'is_active' => true,
            ],
            [
                'product_id' => $third?->id,
                'eyebrow' => 'ROBOTIC INDIA COLLECTION',
                'title' => 'SMART DESIGN.',
                'highlight' => 'EVERYDAY COMFORT.',
                'description' => 'Explore the ROBOTIC INDIA kitchen chimney collection, created to complement contemporary kitchens with thoughtful design.',
                'cta_label' => 'EXPLORE PRODUCT',
                'cta_url' => '/products/robotic-nexon-series-2',
                'secondary_cta_label' => 'MAKE AN ENQUIRY',
                'secondary_cta_url' => '/contact-us?product=ROBOTIC+KITCHEN+CHIMNEY',
                'desktop_image' => 'images/hero/robotic-third-chimney-hero.webp',
                'mobile_image' => 'images/hero/robotic-third-chimney-hero-mobile.webp',
                'alt_text' => 'ROBOTIC INDIA Kitchen Chimney in a dark espresso and brass luxury kitchen',
                'display_order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($slides as $slide) {
            HeroSlide::updateOrCreate(
                ['display_order' => $slide['display_order']],
                $slide
            );
        }

        $settings = [
            ['group' => 'homepage', 'key' => 'home_collection_heading', 'value' => 'OUR KITCHEN CHIMNEY COLLECTION', 'type' => 'text', 'label' => 'Homepage Collection Heading'],
            ['group' => 'homepage', 'key' => 'home_collection_subtitle', 'value' => 'Explore our three signature kitchen chimney models engineered for Indian cooking.', 'type' => 'textarea', 'label' => 'Homepage Collection Subtitle'],
            ['group' => 'homepage', 'key' => 'home_technology_heading', 'value' => 'SMART FEATURES. MORE ROOM TO LIVE.', 'type' => 'text', 'label' => 'Technology Section Heading'],
            ['group' => 'homepage', 'key' => 'home_technology_subtitle', 'value' => 'Each kitchen chimney feature is clearly mapped to the models where it is available.', 'type' => 'textarea', 'label' => 'Technology Section Subtitle'],
            ['group' => 'brand', 'key' => 'brand_intro', 'value' => 'ROBOTIC INDIA is committed to delivering reliable, thoughtfully engineered Kitchen Chimneys that bring cleaner air, modern convenience, and dependable service to Indian homes.', 'type' => 'textarea', 'label' => 'Brand Introduction'],
            ['group' => 'brand', 'key' => 'why_robotic_summary', 'value' => 'ISO 9001:2015 quality management, dedicated kitchen chimney focus, and responsive dealer & service support.', 'type' => 'textarea', 'label' => 'Why Robotic Summary'],
            ['group' => 'contact', 'key' => 'contact_phone', 'value' => config('robotic.brand.phone'), 'type' => 'text', 'label' => 'Contact Phone'],
            ['group' => 'contact', 'key' => 'contact_email', 'value' => config('robotic.brand.email'), 'type' => 'text', 'label' => 'Contact Email'],
            ['group' => 'contact', 'key' => 'contact_address', 'value' => config('robotic.brand.address'), 'type' => 'textarea', 'label' => 'Registered Address'],
            ['group' => 'footer', 'key' => 'footer_description', 'value' => 'Thoughtful design meets modern technology. ROBOTIC INDIA brings innovative kitchen chimney solutions designed for modern Indian homes.', 'type' => 'textarea', 'label' => 'Footer Brand Description'],
            ['group' => 'social', 'key' => 'social_facebook', 'value' => '', 'type' => 'url', 'label' => 'Facebook URL (optional)'],
            ['group' => 'social', 'key' => 'social_instagram', 'value' => '', 'type' => 'url', 'label' => 'Instagram URL (optional)'],
            ['group' => 'social', 'key' => 'social_youtube', 'value' => '', 'type' => 'url', 'label' => 'YouTube URL (optional)'],
        ];

        foreach ($settings as $item) {
            WebsiteSetting::updateOrCreate(
                ['key' => $item['key']],
                $item
            );
        }
    }
}
