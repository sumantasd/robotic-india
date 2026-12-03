<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Database\Seeder;

class ProductCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $category = ProductCategory::updateOrCreate(
            ['slug' => 'kitchen-chimneys'],
            [
                'name' => 'Kitchen Chimneys',
                'tagline' => 'AI Autoclean and high-efficiency kitchen chimneys engineered for Indian cooking.',
                'description' => 'ROBOTIC INDIA exclusively offers kitchen chimneys crafted for modern Indian kitchens.',
                'icon' => 'wind',
                'display_order' => 1,
                'is_featured' => true,
                'is_active' => true,
                'seo_title' => 'Kitchen Chimneys — ROBOTIC INDIA',
                'seo_description' => 'Explore ROBOTIC INDIA kitchen chimneys including ROBOTIC GALAXY and ROBOTIC NEXON.',
            ]
        );

        $products = [
            [
                'slug' => 'robotic-galaxy',
                'name' => 'ROBOTIC GALAXY',
                'model_number' => 'GALAXY',
                'short_description' => 'A refined black-glass curved horizontal kitchen chimney with front touch controls, digital display, dual LED task lighting, and slotted baffle intake.',
                'full_description' => 'ROBOTIC GALAXY is designed for homeowners who appreciate clean horizontal lines and straightforward front-facing operation. Its black-glass fascia pairs with a central digital display, touch controls, dual integrated LED lamps over the cooktop, and slotted baffle intake to complement contemporary Indian kitchen layouts.',
                'main_image' => 'images/products/robotic-galaxy.webp',
                'main_image_fallback' => 'images/products/robotic-galaxy.jpg',
                'available_sizes' => 'Pending verification (editable in Admin Panel)',
                'warranty_info' => 'Confirmed per official product warranty documentation upon enquiry.',
                'installation_info' => 'Installation requirements and ducting guidance are shared upon product enquiry.',
                'reference_note' => 'Model name GALAXY verified from supplied artwork. Exact sizes, suction rating, pricing, and warranty terms remain editable in Admin Panel.',
                'display_order' => 1,
                'is_featured' => true,
                'is_active' => true,
                'seo_title' => 'ROBOTIC GALAXY Kitchen Chimney | ROBOTIC INDIA',
                'seo_description' => 'Explore ROBOTIC GALAXY kitchen chimney by ROBOTIC INDIA. Curved black-glass fascia, digital display, dual LED lighting, and slotted intake for modern kitchens.',
                'features' => [
                    'AI Autoclean Chimney',
                    'Digital Display',
                    'Dual LED Lighting',
                    'Slotted Baffle Intake',
                    'Touch Control',
                ],
                'specifications' => [
                    ['group' => 'General', 'key' => 'Category', 'value' => 'Kitchen Chimneys'],
                    ['group' => 'General', 'key' => 'Model Name', 'value' => 'GALAXY (Verified from artwork)'],
                    ['group' => 'Design & Control', 'key' => 'Display & Control', 'value' => 'Front touch panel with digital display'],
                    ['group' => 'Lighting & Intake', 'key' => 'Lighting', 'value' => 'Dual integrated LED lamps'],
                    ['group' => 'Lighting & Intake', 'key' => 'Filter / Intake', 'value' => 'Slotted baffle-style intake'],
                    ['group' => 'Pending Verification', 'key' => 'Available Sizes', 'value' => 'Editable via Admin Panel'],
                    ['group' => 'Pending Verification', 'key' => 'Suction Capacity & Noise Level', 'value' => 'Editable via Admin Panel (pending verification)'],
                ],
            ],
            [
                'slug' => 'robotic-nexon',
                'name' => 'ROBOTIC NEXON',
                'model_number' => 'NEXON',
                'short_description' => 'An angled black-glass kitchen chimney featuring an L1 speed display, front touch controls, dual rectangular LED lamps, and a perforated intake grille.',
                'full_description' => 'ROBOTIC NEXON brings an angled black-glass profile suited to modern modular kitchens. Equipped with an L1 digital speed indicator, front-access touch controls, dual LED cooktop lamps, and a dark perforated intake grille, it offers a balanced look above everyday cooking zones.',
                'main_image' => 'images/products/robotic-nexon-1.webp',
                'main_image_fallback' => 'images/products/robotic-nexon-1.jpg',
                'available_sizes' => 'Pending verification (editable in Admin Panel)',
                'warranty_info' => 'Confirmed per official product warranty documentation upon enquiry.',
                'installation_info' => 'Installation requirements and ducting guidance are shared upon product enquiry.',
                'reference_note' => 'Model name NEXON verified from supplied artwork. Exact sizes, suction rating, pricing, and warranty terms remain editable in Admin Panel.',
                'display_order' => 2,
                'is_featured' => true,
                'is_active' => true,
                'seo_title' => 'ROBOTIC NEXON Kitchen Chimney | ROBOTIC INDIA',
                'seo_description' => 'Discover ROBOTIC NEXON kitchen chimney by ROBOTIC INDIA. Angled black-glass design, L1 display, dual LED lighting, and perforated intake for modern kitchens.',
                'features' => [
                    'AI Autoclean Chimney',
                    'L1 Speed Display',
                    'Dual LED Lighting',
                    'Perforated Intake',
                    'Touch Control',
                ],
                'specifications' => [
                    ['group' => 'General', 'key' => 'Category', 'value' => 'Kitchen Chimneys'],
                    ['group' => 'General', 'key' => 'Model Name', 'value' => 'NEXON (Verified from artwork)'],
                    ['group' => 'Design & Control', 'key' => 'Display & Control', 'value' => 'Touch control panel with L1 indicator'],
                    ['group' => 'Lighting & Intake', 'key' => 'Lighting', 'value' => 'Dual integrated LED lamps'],
                    ['group' => 'Lighting & Intake', 'key' => 'Filter / Intake', 'value' => 'Perforated black intake grille'],
                    ['group' => 'Pending Verification', 'key' => 'Available Sizes', 'value' => 'Editable via Admin Panel'],
                    ['group' => 'Pending Verification', 'key' => 'Suction Capacity & Noise Level', 'value' => 'Editable via Admin Panel (pending verification)'],
                ],
            ],
            [
                'slug' => 'robotic-nexon-series-2',
                'name' => 'ROBOTIC KITCHEN CHIMNEY',
                'model_number' => 'Pending Verification',
                'short_description' => 'A curved-glass kitchen chimney featuring a central digital display, touch and sensor icons, dual LED task lamps, and stainless slotted intake.',
                'full_description' => 'This third approved entry in the ROBOTIC INDIA kitchen chimney collection pairs a curved-glass canopy with a central digital display, touch and sensor icons, dual LED lamps, and a stainless slotted intake. Its exact model designation remains editable in the Admin Panel.',
                'main_image' => 'images/products/robotic-nexon-2.webp',
                'main_image_fallback' => 'images/products/robotic-nexon-2.jpg',
                'available_sizes' => 'Pending verification (editable in Admin Panel)',
                'warranty_info' => 'Confirmed per official product warranty documentation upon enquiry.',
                'installation_info' => 'Installation requirements and ducting guidance are shared upon product enquiry.',
                'reference_note' => 'Neutral label used pending final sub-model confirmation in Admin Panel. Visual design preserved from supplied artwork.',
                'display_order' => 3,
                'is_featured' => true,
                'is_active' => true,
                'seo_title' => 'ROBOTIC Kitchen Chimney (Curved-Glass Series) | ROBOTIC INDIA',
                'seo_description' => 'Explore this curved-glass ROBOTIC INDIA kitchen chimney featuring a central digital display, dual LED lighting, and stainless slotted intake.',
                'features' => [
                    'Dual LED Lighting',
                    'Slotted Baffle Intake',
                    'Digital Display',
                    'Touch Control',
                ],
                'specifications' => [
                    ['group' => 'General', 'key' => 'Category', 'value' => 'Kitchen Chimneys'],
                    ['group' => 'General', 'key' => 'Model Name', 'value' => 'Pending Verification (Editable in Admin Panel)'],
                    ['group' => 'Design & Control', 'key' => 'Display & Control', 'value' => 'Central digital display with touch & sensor icons'],
                    ['group' => 'Lighting & Intake', 'key' => 'Lighting', 'value' => 'Dual integrated LED lamps'],
                    ['group' => 'Lighting & Intake', 'key' => 'Filter / Intake', 'value' => 'Stainless slotted baffle intake'],
                    ['group' => 'Pending Verification', 'key' => 'Available Sizes', 'value' => 'Editable via Admin Panel'],
                    ['group' => 'Pending Verification', 'key' => 'Suction Capacity & Noise Level', 'value' => 'Editable via Admin Panel (pending verification)'],
                ],
            ],
        ];

        foreach ($products as $data) {
            $product = Product::updateOrCreate(
                ['slug' => $data['slug']],
                [
                    'product_category_id' => $category->id,
                    'name' => $data['name'],
                    'model_number' => $data['model_number'],
                    'short_description' => $data['short_description'],
                    'full_description' => $data['full_description'],
                    'main_image' => $data['main_image'],
                    'main_image_fallback' => $data['main_image_fallback'],
                    'available_sizes' => $data['available_sizes'],
                    'warranty_info' => $data['warranty_info'],
                    'installation_info' => $data['installation_info'],
                    'reference_note' => $data['reference_note'],
                    'display_order' => $data['display_order'],
                    'is_featured' => $data['is_featured'],
                    'is_active' => $data['is_active'],
                    'seo_title' => $data['seo_title'],
                    'seo_description' => $data['seo_description'],
                ]
            );

            $product->images()->delete();
            $product->images()->create([
                'image_path' => $data['main_image'],
                'alt_text' => $data['name'].' Kitchen Chimney',
                'display_order' => 1,
                'is_primary' => true,
            ]);

            $product->features()->delete();
            foreach ($data['features'] as $idx => $featName) {
                $product->features()->create([
                    'name' => $featName,
                    'is_highlight' => $idx < 3,
                    'display_order' => $idx + 1,
                ]);
            }

            $product->specifications()->delete();
            foreach ($data['specifications'] as $idx => $spec) {
                $product->specifications()->create([
                    'group_name' => $spec['group'],
                    'spec_key' => $spec['key'],
                    'spec_value' => $spec['value'],
                    'display_order' => $idx + 1,
                ]);
            }
        }
    }
}
