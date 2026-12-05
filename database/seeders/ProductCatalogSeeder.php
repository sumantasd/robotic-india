<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;

class ProductCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $category = ProductCategory::updateOrCreate(
            ['slug' => 'kitchen-chimneys'],
            [
                'name' => 'Kitchen Chimneys',
                'tagline' => 'AI Autoclean and Filterless Technology kitchen chimneys designed for modern Indian cooking.',
                'description' => 'Explore ROBOTIC INDIA Kitchen Chimneys: SAFARY, NEXON, RIVA, GALAXY, and LUXARY.',
                'icon' => 'wind',
                'display_order' => 1,
                'is_featured' => true,
                'is_active' => true,
                'seo_title' => 'Kitchen Chimneys — ROBOTIC INDIA',
                'seo_description' => 'Explore ROBOTIC INDIA kitchen chimneys including SAFARY, NEXON, RIVA, GALAXY, and LUXARY with 25% launch discount.',
            ]
        );

        // Reconcile the old temporary 3rd product slug into robotic-safary without breaking existing enquiries
        $legacyThird = Product::where('slug', 'robotic-nexon-series-2')->first();
        if ($legacyThird && ! Product::where('slug', 'robotic-safary')->exists()) {
            $legacyThird->update([
                'slug' => 'robotic-safary',
                'name' => 'ROBOTIC SAFARY',
                'model_number' => 'SAFARY',
            ]);
        }

        $products = [
            [
                'slug' => 'robotic-safary',
                'name' => 'ROBOTIC SAFARY',
                'model_number' => 'SAFARY',
                'short_description' => '1800 ± 50 m³/hr suction, AI Auto Clean, Filterless Technology, and Touch Control with wave Sensor in 90 cm and 75 cm sizes.',
                'full_description' => 'ROBOTIC SAFARY is a flat-fascia AI Autoclean kitchen chimney engineered for modern Indian cooking. Available in 90 cm and 75 cm sizes, it features 1800 ± 50 m³/hr suction capacity, a 3-Speed Controller, Touch Control with wave Sensor, dual LED illumination (2 × Max 1.50 W), and Filterless Technology.',
                'main_image' => 'images/products/banner-safary.webp',
                'main_image_fallback' => 'images/products/banner-safary.jpg',
                'gallery' => [
                    ['path' => 'images/products/brochure-safary-main.webp', 'alt' => 'ROBOTIC SAFARY Kitchen Chimney front view', 'primary' => true],
                    ['path' => 'images/products/brochure-safary-angle-1.webp', 'alt' => 'ROBOTIC SAFARY Kitchen Chimney angled front view', 'primary' => false],
                    ['path' => 'images/products/brochure-safary-angle-2.webp', 'alt' => 'ROBOTIC SAFARY Kitchen Chimney underside view', 'primary' => false],
                ],
                'available_sizes' => '90 / 75 cm',
                'warranty_info' => 'Confirmed per official product warranty documentation upon enquiry.',
                'installation_info' => '150 mm outlet diameter; installation requirements shared upon enquiry.',
                'reference_note' => 'Specifications sourced from official SAFARY brochure. Note: Brochure headline lists 38 dB while specification table lists 32 dB (editable in Admin Panel pending verification); 75 cm unit dimensions pending verification.',
                'display_order' => 1,
                'is_featured' => true,
                'is_active' => true,
                'seo_title' => 'ROBOTIC SAFARY Kitchen Chimney | ROBOTIC INDIA',
                'seo_description' => 'Explore ROBOTIC SAFARY Kitchen Chimney (90 / 75 cm) with 1800 ± 50 m³/hr suction, AI Auto Clean, and 25% OFF MRP.',
                'variants' => [
                    ['size_label' => '90 cm', 'variant_name' => 'SAFARY - 90', 'mrp' => 41999.00, 'discount_percent' => 25],
                    ['size_label' => '75 cm', 'variant_name' => 'SAFARY - 75', 'mrp' => 39999.00, 'discount_percent' => 25],
                ],
                'features' => [
                    '1800 ± 50 m³/hr Suction',
                    'AI Auto Clean',
                    'Filterless Technology',
                    'Touch Control with wave Sensor',
                    '3-Speed Controller',
                    '2 × Max 1.50 W LED',
                ],
                'specifications' => [
                    ['group' => 'General', 'key' => 'Category', 'value' => 'Kitchen Chimneys'],
                    ['group' => 'General', 'key' => 'Model Name', 'value' => 'SAFARY'],
                    ['group' => 'General', 'key' => 'Available Sizes', 'value' => '90 / 75 cm'],
                    ['group' => 'Performance', 'key' => 'Suction Capacity', 'value' => '1800 ± 50 m³/hr'],
                    ['group' => 'Performance', 'key' => 'Speed Levels', 'value' => '3-Speed Controller'],
                    ['group' => 'Performance', 'key' => 'Auto Clean', 'value' => 'AI Auto Clean'],
                    ['group' => 'Performance', 'key' => 'Filter Type', 'value' => 'Filterless Technology'],
                    ['group' => 'Performance', 'key' => 'Noise Level', 'value' => '32 dB (Spec table) / 38 dB (Brochure headline) — Pending admin verification'],
                    ['group' => 'Controls & Lighting', 'key' => 'Control Type', 'value' => 'Touch Control with wave Sensor'],
                    ['group' => 'Controls & Lighting', 'key' => 'Illumination', 'value' => 'LED (2 × Max 1.50 W)'],
                    ['group' => 'Dimensions & Power', 'key' => 'Outlet Diameter', 'value' => '150 mm'],
                    ['group' => 'Dimensions & Power', 'key' => 'Unit Dimensions', 'value' => '965 × 560 × 510 mm (Brochure reference; size-wise dimensions pending verification)'],
                    ['group' => 'Dimensions & Power', 'key' => 'Voltage / Frequency', 'value' => 'AC 230 V / 50 Hz'],
                    ['group' => 'Dimensions & Power', 'key' => 'Total Power', 'value' => '200 W'],
                ],
            ],
            [
                'slug' => 'robotic-nexon',
                'name' => 'ROBOTIC NEXON',
                'model_number' => 'NEXON',
                'short_description' => 'BLDC Motor, 1800 ± 50 m³/hr suction, 10 Speed Controller, AI Auto Clean, and angled black-glass design in 90 cm and 75 cm.',
                'full_description' => 'ROBOTIC NEXON pairs an angled black-glass hood with a BLDC Motor, 1800 ± 50 m³/hr suction capacity, and a 10 Speed Controller. Available in 90 cm and 75 cm sizes, it offers AI Auto Clean, Filterless Technology, Touch Control with wave Sensor, and dual LED task lighting.',
                'main_image' => 'images/products/banner-nexon.webp',
                'main_image_fallback' => 'images/products/banner-nexon.jpg',
                'gallery' => [
                    ['path' => 'images/products/brochure-nexon-main.webp', 'alt' => 'ROBOTIC NEXON Kitchen Chimney front view', 'primary' => true],
                    ['path' => 'images/products/brochure-nexon-angle-1.webp', 'alt' => 'ROBOTIC NEXON Kitchen Chimney angled front view', 'primary' => false],
                    ['path' => 'images/products/brochure-nexon-angle-2.webp', 'alt' => 'ROBOTIC NEXON Kitchen Chimney underside view', 'primary' => false],
                ],
                'available_sizes' => '90 / 75 cm',
                'warranty_info' => 'Confirmed per official product warranty documentation upon enquiry.',
                'installation_info' => '150 mm outlet diameter; installation requirements shared upon enquiry.',
                'reference_note' => 'Specifications sourced from official NEXON brochure. Note: Brochure headline lists 38 dB while specification table lists 32 dB (editable in Admin Panel pending verification); 75 cm unit dimensions pending verification.',
                'display_order' => 2,
                'is_featured' => true,
                'is_active' => true,
                'seo_title' => 'ROBOTIC NEXON Kitchen Chimney | ROBOTIC INDIA',
                'seo_description' => 'Discover ROBOTIC NEXON Kitchen Chimney (90 / 75 cm) with BLDC Motor, 1800 ± 50 m³/hr suction, 10 Speed Controller, and 25% OFF MRP.',
                'variants' => [
                    ['size_label' => '90 cm', 'variant_name' => 'NEXON - 90', 'mrp' => 43599.00, 'discount_percent' => 25],
                    ['size_label' => '75 cm', 'variant_name' => 'NEXON - 75', 'mrp' => 41599.00, 'discount_percent' => 25],
                ],
                'features' => [
                    'BLDC Motor',
                    '1800 ± 50 m³/hr Suction',
                    '10 Speed Controller',
                    'AI Auto Clean',
                    'Filterless Technology',
                    'Touch Control with wave Sensor',
                ],
                'specifications' => [
                    ['group' => 'General', 'key' => 'Category', 'value' => 'Kitchen Chimneys'],
                    ['group' => 'General', 'key' => 'Model Name', 'value' => 'NEXON'],
                    ['group' => 'General', 'key' => 'Available Sizes', 'value' => '90 / 75 cm'],
                    ['group' => 'Performance', 'key' => 'Motor Type', 'value' => 'BLDC Motor'],
                    ['group' => 'Performance', 'key' => 'Suction Capacity', 'value' => '1800 ± 50 m³/hr'],
                    ['group' => 'Performance', 'key' => 'Speed Levels', 'value' => '10 Speed Controller'],
                    ['group' => 'Performance', 'key' => 'Auto Clean', 'value' => 'AI Auto Clean'],
                    ['group' => 'Performance', 'key' => 'Filter Type', 'value' => 'Filterless Technology'],
                    ['group' => 'Performance', 'key' => 'Noise Level', 'value' => '32 dB (Spec table) / 38 dB (Brochure headline) — Pending admin verification'],
                    ['group' => 'Controls & Lighting', 'key' => 'Control Type', 'value' => 'Touch Control with wave Sensor'],
                    ['group' => 'Controls & Lighting', 'key' => 'Illumination', 'value' => 'LED (2 × Max 1.5 W)'],
                    ['group' => 'Dimensions & Power', 'key' => 'Outlet Diameter', 'value' => '150 mm'],
                    ['group' => 'Dimensions & Power', 'key' => 'Unit Dimensions', 'value' => '965 × 560 × 510 mm (Brochure reference; size-wise dimensions pending verification)'],
                    ['group' => 'Dimensions & Power', 'key' => 'Voltage / Frequency', 'value' => 'AC 230 V / 50 Hz'],
                    ['group' => 'Dimensions & Power', 'key' => 'Total Power', 'value' => '100 W'],
                ],
            ],
            [
                'slug' => 'robotic-riva',
                'name' => 'ROBOTIC RIVA',
                'model_number' => 'RIVA',
                'short_description' => 'BLDC Motor, 1800 ± 50 m³/hr suction, AI Auto Clean, Filterless Technology, and 100 W efficiency in 90 cm and 75 cm sizes.',
                'full_description' => 'ROBOTIC RIVA brings BLDC Motor efficiency (100 W total power) together with 1800 ± 50 m³/hr suction capacity, AI Auto Clean, and Filterless Technology. Designed in a sleek straight-line profile for 90 cm and 75 cm kitchens, it includes a 3-Speed Controller, Touch Control with wave Sensor, and dual LED lighting.',
                'main_image' => 'images/products/banner-riva.webp',
                'main_image_fallback' => 'images/products/banner-riva.jpg',
                'gallery' => [
                    ['path' => 'images/products/brochure-riva-main.webp', 'alt' => 'ROBOTIC RIVA Kitchen Chimney front view', 'primary' => true],
                    ['path' => 'images/products/brochure-riva-angle-1.webp', 'alt' => 'ROBOTIC RIVA Kitchen Chimney angled front view', 'primary' => false],
                    ['path' => 'images/products/brochure-riva-angle-2.webp', 'alt' => 'ROBOTIC RIVA Kitchen Chimney underside view', 'primary' => false],
                ],
                'available_sizes' => '90 / 75 cm',
                'warranty_info' => 'Confirmed per official product warranty documentation upon enquiry.',
                'installation_info' => '150 mm outlet diameter; installation requirements shared upon enquiry.',
                'reference_note' => 'Specifications sourced from official RIVA brochure. Note: Brochure headline lists 38 dB while specification table lists 32 dB (editable in Admin Panel pending verification); 75 cm unit dimensions pending verification.',
                'display_order' => 3,
                'is_featured' => true,
                'is_active' => true,
                'seo_title' => 'ROBOTIC RIVA Kitchen Chimney | ROBOTIC INDIA',
                'seo_description' => 'Explore ROBOTIC RIVA Kitchen Chimney (90 / 75 cm) with BLDC Motor, 1800 ± 50 m³/hr suction, AI Auto Clean, and 25% OFF MRP.',
                'variants' => [
                    ['size_label' => '90 cm', 'variant_name' => 'RIVA - 90', 'mrp' => 39999.00, 'discount_percent' => 25],
                    ['size_label' => '75 cm', 'variant_name' => 'RIVA - 75', 'mrp' => 37999.00, 'discount_percent' => 25],
                ],
                'features' => [
                    'BLDC Motor',
                    '1800 ± 50 m³/hr Suction',
                    'AI Auto Clean',
                    'Filterless Technology',
                    'Touch Control with wave Sensor',
                    '3-Speed Controller',
                ],
                'specifications' => [
                    ['group' => 'General', 'key' => 'Category', 'value' => 'Kitchen Chimneys'],
                    ['group' => 'General', 'key' => 'Model Name', 'value' => 'RIVA'],
                    ['group' => 'General', 'key' => 'Available Sizes', 'value' => '90 / 75 cm'],
                    ['group' => 'Performance', 'key' => 'Motor Type', 'value' => 'BLDC Motor'],
                    ['group' => 'Performance', 'key' => 'Suction Capacity', 'value' => '1800 ± 50 m³/hr'],
                    ['group' => 'Performance', 'key' => 'Speed Levels', 'value' => '3-Speed Controller'],
                    ['group' => 'Performance', 'key' => 'Auto Clean', 'value' => 'AI Auto Clean'],
                    ['group' => 'Performance', 'key' => 'Filter Type', 'value' => 'Filterless Technology'],
                    ['group' => 'Performance', 'key' => 'Noise Level', 'value' => '32 dB (Spec table) / 38 dB (Brochure headline) — Pending admin verification'],
                    ['group' => 'Controls & Lighting', 'key' => 'Control Type', 'value' => 'Touch Control with wave Sensor'],
                    ['group' => 'Controls & Lighting', 'key' => 'Illumination', 'value' => 'LED (2 × Max 1.50 W)'],
                    ['group' => 'Dimensions & Power', 'key' => 'Outlet Diameter', 'value' => '150 mm'],
                    ['group' => 'Dimensions & Power', 'key' => 'Unit Dimensions', 'value' => '965 × 560 × 510 mm (Brochure reference; size-wise dimensions pending verification)'],
                    ['group' => 'Dimensions & Power', 'key' => 'Voltage / Frequency', 'value' => 'AC 230 V / 50 Hz'],
                    ['group' => 'Dimensions & Power', 'key' => 'Total Power', 'value' => '100 W'],
                ],
            ],
            [
                'slug' => 'robotic-galaxy',
                'name' => 'ROBOTIC GALAXY',
                'model_number' => 'GALAXY',
                'short_description' => 'BLDC Motor, 1900 ± 50 m³/hr suction, 10 Speed Controller, AI Auto Clean, and Filterless Technology in 90, 75, and 60 cm.',
                'full_description' => 'ROBOTIC GALAXY is the flagship model in the ROBOTIC INDIA kitchen chimney collection, featuring 1900 ± 50 m³/hr suction capacity, a BLDC Motor (100 W total power), and a 10 Speed Controller. Available across 90 cm, 75 cm, and 60 cm sizes, it includes AI Auto Clean, Filterless Technology, Touch Control with wave Sensor, and dual LED lamps.',
                'main_image' => 'images/products/banner-galaxy.webp',
                'main_image_fallback' => 'images/products/banner-galaxy.jpg',
                'gallery' => [
                    ['path' => 'images/products/brochure-galaxy-main.webp', 'alt' => 'ROBOTIC GALAXY Kitchen Chimney front view', 'primary' => true],
                    ['path' => 'images/products/brochure-galaxy-angle-1.webp', 'alt' => 'ROBOTIC GALAXY Kitchen Chimney angled front view', 'primary' => false],
                    ['path' => 'images/products/brochure-galaxy-angle-2.webp', 'alt' => 'ROBOTIC GALAXY Kitchen Chimney underside view', 'primary' => false],
                ],
                'available_sizes' => '90 / 75 / 60 cm',
                'warranty_info' => 'Confirmed per official product warranty documentation upon enquiry.',
                'installation_info' => '150 mm outlet diameter; installation requirements shared upon enquiry.',
                'reference_note' => 'Specifications sourced from official GALAXY brochure. Note: Brochure headline lists 38 dB while specification table lists 32 dB (editable in Admin Panel pending verification); 75 cm and 60 cm unit dimensions pending verification.',
                'display_order' => 4,
                'is_featured' => true,
                'is_active' => true,
                'seo_title' => 'ROBOTIC GALAXY Kitchen Chimney | ROBOTIC INDIA',
                'seo_description' => 'Explore ROBOTIC GALAXY Kitchen Chimney (90 / 75 / 60 cm) with 1900 ± 50 m³/hr suction, BLDC Motor, 10 Speed Controller, and 25% OFF MRP.',
                'variants' => [
                    ['size_label' => '90 cm', 'variant_name' => 'GALAXY - 90', 'mrp' => 47599.00, 'discount_percent' => 25],
                    ['size_label' => '75 cm', 'variant_name' => 'GALAXY - 75', 'mrp' => 45599.00, 'discount_percent' => 25],
                    ['size_label' => '60 cm', 'variant_name' => 'GALAXY - 60', 'mrp' => 44599.00, 'discount_percent' => 25],
                ],
                'features' => [
                    'BLDC Motor',
                    '1900 ± 50 m³/hr Suction',
                    '10 Speed Controller',
                    'AI Auto Clean',
                    'Filterless Technology',
                    'Touch Control with wave Sensor',
                ],
                'specifications' => [
                    ['group' => 'General', 'key' => 'Category', 'value' => 'Kitchen Chimneys'],
                    ['group' => 'General', 'key' => 'Model Name', 'value' => 'GALAXY'],
                    ['group' => 'General', 'key' => 'Available Sizes', 'value' => '90 / 75 / 60 cm'],
                    ['group' => 'Performance', 'key' => 'Motor Type', 'value' => 'BLDC Motor'],
                    ['group' => 'Performance', 'key' => 'Suction Capacity', 'value' => '1900 ± 50 m³/hr'],
                    ['group' => 'Performance', 'key' => 'Speed Levels', 'value' => '10 Speed Controller'],
                    ['group' => 'Performance', 'key' => 'Auto Clean', 'value' => 'AI Auto Clean'],
                    ['group' => 'Performance', 'key' => 'Filter Type', 'value' => 'Filterless Technology'],
                    ['group' => 'Performance', 'key' => 'Noise Level', 'value' => '32 dB (Spec table) / 38 dB (Brochure headline) — Pending admin verification'],
                    ['group' => 'Controls & Lighting', 'key' => 'Control Type', 'value' => 'Touch Control with wave Sensor'],
                    ['group' => 'Controls & Lighting', 'key' => 'Illumination', 'value' => 'LED (2 × Max 1.5 W)'],
                    ['group' => 'Dimensions & Power', 'key' => 'Outlet Diameter', 'value' => '150 mm'],
                    ['group' => 'Dimensions & Power', 'key' => 'Unit Dimensions', 'value' => '965 × 560 × 510 mm (Brochure reference; size-wise dimensions pending verification)'],
                    ['group' => 'Dimensions & Power', 'key' => 'Voltage / Frequency', 'value' => 'AC 230 V / 50 Hz'],
                    ['group' => 'Dimensions & Power', 'key' => 'Total Power', 'value' => '100 W'],
                ],
            ],
            [
                'slug' => 'robotic-luxary',
                'name' => 'ROBOTIC LUXARY',
                'model_number' => 'LUXARY',
                'short_description' => 'Curved-glass AI Autoclean chimney with 1800 ± 50 m³/hr suction, Filterless Technology, and Touch Control with wave Sensor.',
                'full_description' => 'ROBOTIC LUXARY features a sculpted curved-glass canopy paired with 1800 ± 50 m³/hr suction capacity, AI Auto Clean, and Filterless Technology. Offered in 90 cm and 75 cm sizes, it includes a 3-Speed Controller, Touch Control with wave Sensor, and dual LED cooktop lighting (2 × Max 1.50 W).',
                'main_image' => 'images/products/banner-luxary.webp',
                'main_image_fallback' => 'images/products/banner-luxary.jpg',
                'gallery' => [
                    ['path' => 'images/products/brochure-luxary-main.webp', 'alt' => 'ROBOTIC LUXARY Kitchen Chimney front view', 'primary' => true],
                    ['path' => 'images/products/brochure-luxary-angle-1.webp', 'alt' => 'ROBOTIC LUXARY Kitchen Chimney angled front view', 'primary' => false],
                    ['path' => 'images/products/brochure-luxary-angle-2.webp', 'alt' => 'ROBOTIC LUXARY Kitchen Chimney underside view', 'primary' => false],
                ],
                'available_sizes' => '90 / 75 cm',
                'warranty_info' => 'Confirmed per official product warranty documentation upon enquiry.',
                'installation_info' => '150 mm outlet diameter; installation requirements shared upon enquiry.',
                'reference_note' => 'Specifications sourced from official LUXARY brochure. Note: Brochure headline lists 38 dB while specification table lists 32 dB (editable in Admin Panel pending verification); 75 cm unit dimensions pending verification.',
                'display_order' => 5,
                'is_featured' => true,
                'is_active' => true,
                'seo_title' => 'ROBOTIC LUXARY Kitchen Chimney | ROBOTIC INDIA',
                'seo_description' => 'Explore ROBOTIC LUXARY Kitchen Chimney (90 / 75 cm) with 1800 ± 50 m³/hr suction, AI Auto Clean, curved glass design, and 25% OFF MRP.',
                'variants' => [
                    ['size_label' => '90 cm', 'variant_name' => 'LUXARY - 90', 'mrp' => 41599.00, 'discount_percent' => 25],
                    ['size_label' => '75 cm', 'variant_name' => 'LUXARY - 75', 'mrp' => 39599.00, 'discount_percent' => 25],
                ],
                'features' => [
                    '1800 ± 50 m³/hr Suction',
                    'AI Auto Clean',
                    'Filterless Technology',
                    'Touch Control with wave Sensor',
                    '3-Speed Controller',
                    '2 × Max 1.50 W LED',
                ],
                'specifications' => [
                    ['group' => 'General', 'key' => 'Category', 'value' => 'Kitchen Chimneys'],
                    ['group' => 'General', 'key' => 'Model Name', 'value' => 'LUXARY'],
                    ['group' => 'General', 'key' => 'Available Sizes', 'value' => '90 / 75 cm'],
                    ['group' => 'Performance', 'key' => 'Suction Capacity', 'value' => '1800 ± 50 m³/hr'],
                    ['group' => 'Performance', 'key' => 'Speed Levels', 'value' => '3-Speed Controller'],
                    ['group' => 'Performance', 'key' => 'Auto Clean', 'value' => 'AI Auto Clean'],
                    ['group' => 'Performance', 'key' => 'Filter Type', 'value' => 'Filterless Technology'],
                    ['group' => 'Performance', 'key' => 'Noise Level', 'value' => '32 dB (Spec table) / 38 dB (Brochure headline) — Pending admin verification'],
                    ['group' => 'Controls & Lighting', 'key' => 'Control Type', 'value' => 'Touch Control with wave Sensor'],
                    ['group' => 'Controls & Lighting', 'key' => 'Illumination', 'value' => 'LED (2 × Max 1.50 W)'],
                    ['group' => 'Dimensions & Power', 'key' => 'Outlet Diameter', 'value' => '150 mm'],
                    ['group' => 'Dimensions & Power', 'key' => 'Unit Dimensions', 'value' => '965 × 560 × 510 mm (Brochure reference; size-wise dimensions pending verification)'],
                    ['group' => 'Dimensions & Power', 'key' => 'Voltage / Frequency', 'value' => 'AC 230 V / 50 Hz'],
                    ['group' => 'Dimensions & Power', 'key' => 'Total Power', 'value' => '200 W'],
                ],
            ],
        ];

        $approvedSlugs = [];

        foreach ($products as $data) {
            $approvedSlugs[] = $data['slug'];

            $variantsWithSale = array_map(function (array $v): array {
                $discount = (int) ($v['discount_percent'] ?? 25);
                $mrp = (float) $v['mrp'];

                return [
                    'size_label' => $v['size_label'],
                    'variant_name' => $v['variant_name'],
                    'mrp' => $mrp,
                    'sale_price' => ProductVariant::calculateSalePrice($mrp, $discount),
                    'discount_percent' => $discount,
                ];
            }, $data['variants']);

            $startingVariant = collect($variantsWithSale)->sortBy('mrp')->first();

            $product = Product::updateOrCreate(
                ['slug' => $data['slug']],
                [
                    'product_category_id' => $category->id,
                    'name' => $data['name'],
                    'model_number' => $data['model_number'],
                    'mrp' => $startingVariant['mrp'],
                    'sale_price' => $startingVariant['sale_price'],
                    'discount_percent' => $startingVariant['discount_percent'],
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

            $product->variants()->delete();
            foreach ($variantsWithSale as $idx => $variant) {
                $product->variants()->create([
                    'size_label' => $variant['size_label'],
                    'variant_name' => $variant['variant_name'],
                    'mrp' => $variant['mrp'],
                    'sale_price' => $variant['sale_price'],
                    'discount_percent' => $variant['discount_percent'],
                    'display_order' => $idx + 1,
                    'is_active' => true,
                ]);
            }

            $product->images()->delete();
            foreach ($data['gallery'] as $idx => $img) {
                $product->images()->create([
                    'image_path' => $img['path'],
                    'alt_text' => $img['alt'],
                    'display_order' => $idx + 1,
                    'is_primary' => $img['primary'],
                ]);
            }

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

        // Deactivate any stray non-approved products without deleting enquiry references
        Product::whereNotIn('slug', $approvedSlugs)->update(['is_active' => false]);
    }
}
