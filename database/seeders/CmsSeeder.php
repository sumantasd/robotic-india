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
                'eyebrow' => 'ROBOTIC INDIA KITCHEN CHIMNEYS',
                'title' => 'A Better Kitchen Begins',
                'highlight' => 'With a Better Chimney.',
                'description' => 'Bring a more comfortable and thoughtfully designed cooking environment into your home with ROBOTIC GALAXY. Explore a kitchen chimney designed to complement modern kitchen spaces and everyday cooking routines.',
                'cta_label' => 'EXPLORE GALAXY',
                'cta_url' => '/products/robotic-galaxy',
                'secondary_cta_label' => 'ENQUIRE NOW',
                'secondary_cta_url' => '/contact-us?product=ROBOTIC+GALAXY',
                'desktop_image' => 'images/hero/robotic-galaxy-hero.webp',
                'mobile_image' => 'images/hero/robotic-galaxy-hero-mobile.webp',
                'alt_text' => 'ROBOTIC GALAXY kitchen chimney mounted above a modern cooking area',
                'display_order' => 1,
                'is_active' => true,
            ],
            [
                'product_id' => $nexon?->id,
                'eyebrow' => 'DESIGNED FOR MODERN KITCHENS',
                'title' => 'A Cleaner-Looking Kitchen.',
                'highlight' => 'A More Enjoyable Cooking Space.',
                'description' => 'Discover ROBOTIC NEXON, part of the ROBOTIC INDIA kitchen chimney collection. Find a design that complements your kitchen and supports a more comfortable everyday cooking experience.',
                'cta_label' => 'EXPLORE NEXON',
                'cta_url' => '/products/robotic-nexon',
                'secondary_cta_label' => 'ENQUIRE NOW',
                'secondary_cta_url' => '/contact-us?product=ROBOTIC+NEXON',
                'desktop_image' => 'images/hero/robotic-nexon-hero.webp',
                'mobile_image' => 'images/hero/robotic-nexon-hero-mobile.webp',
                'alt_text' => 'ROBOTIC NEXON kitchen chimney in a contemporary Indian kitchen',
                'display_order' => 2,
                'is_active' => true,
            ],
            [
                'product_id' => $third?->id,
                'eyebrow' => 'EXPLORE THE COLLECTION',
                'title' => 'Thoughtful Kitchen Chimney',
                'highlight' => 'Choices for Modern Homes.',
                'description' => 'Every kitchen has its own layout, cooking habits and design preferences. Explore the ROBOTIC INDIA collection and find the kitchen chimney that suits your space.',
                'cta_label' => 'VIEW ALL CHIMNEYS',
                'cta_url' => '/products',
                'secondary_cta_label' => 'TALK TO OUR TEAM',
                'secondary_cta_url' => '/contact-us',
                'desktop_image' => 'images/hero/robotic-third-chimney-hero.webp',
                'mobile_image' => 'images/hero/robotic-third-chimney-hero-mobile.webp',
                'alt_text' => 'ROBOTIC INDIA kitchen chimney collection for modern homes',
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
            ['group' => 'homepage', 'key' => 'home_collection_heading', 'value' => 'Explore Kitchen Chimneys by ROBOTIC INDIA.', 'type' => 'text', 'label' => 'Homepage Collection Heading'],
            ['group' => 'homepage', 'key' => 'home_collection_subtitle', 'value' => 'Choosing a kitchen chimney is an important part of planning a comfortable cooking space. Explore our collection to compare available models and find the option that matches your kitchen design and preferences.', 'type' => 'textarea', 'label' => 'Homepage Collection Subtitle'],
            ['group' => 'homepage', 'key' => 'home_technology_heading', 'value' => 'Thoughtful Design for the Modern Kitchen.', 'type' => 'text', 'label' => 'Technology Section Heading'],
            ['group' => 'homepage', 'key' => 'home_technology_subtitle', 'value' => 'A kitchen chimney should be considered as part of the overall kitchen design, not simply as an isolated appliance.', 'type' => 'textarea', 'label' => 'Technology Section Subtitle'],
            ['group' => 'brand', 'key' => 'brand_intro', 'value' => 'ROBOTIC INDIA focuses exclusively on kitchen chimneys, helping customers explore products that complement modern kitchen designs and everyday cooking needs.', 'type' => 'textarea', 'label' => 'Brand Introduction'],
            ['group' => 'brand', 'key' => 'why_robotic_summary', 'value' => 'Dedicated kitchen chimney focus, clear product information, and responsive customer enquiry support from Purba Medinipur, West Bengal.', 'type' => 'textarea', 'label' => 'Why Robotic Summary'],
            ['group' => 'contact', 'key' => 'contact_phone', 'value' => config('robotic.brand.phone'), 'type' => 'text', 'label' => 'Contact Phone 1'],
            ['group' => 'contact', 'key' => 'contact_phone_secondary', 'value' => config('robotic.brand.phone_secondary'), 'type' => 'text', 'label' => 'Contact Phone 2'],
            ['group' => 'contact', 'key' => 'contact_email', 'value' => config('robotic.brand.email'), 'type' => 'text', 'label' => 'Contact Email'],
            ['group' => 'contact', 'key' => 'contact_address', 'value' => config('robotic.brand.address'), 'type' => 'textarea', 'label' => 'Registered Address'],
            ['group' => 'footer', 'key' => 'footer_description', 'value' => 'Thoughtful design meets modern technology. ROBOTIC INDIA brings innovative kitchen chimney solutions designed for modern Indian homes.', 'type' => 'textarea', 'label' => 'Footer Brand Description'],
            ['group' => 'social', 'key' => 'social_facebook', 'value' => 'https://www.facebook.com/profile.php?id=61594870197982', 'type' => 'url', 'label' => 'Facebook URL'],
            ['group' => 'social', 'key' => 'social_instagram', 'value' => 'https://www.instagram.com/robotic.2025847/', 'type' => 'url', 'label' => 'Instagram URL'],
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
