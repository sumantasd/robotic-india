<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Services\FrontendCatalogService;
use Illuminate\Database\Seeder;

class CookTopProductSeeder extends Seeder
{
    public function run(): void
    {
        $category = ProductCategory::updateOrCreate(
            ['slug' => 'cook-top'],
            [
                'name' => 'Cook Top',
                'tagline' => 'Sleek black toughened glass cook tops designed for modern Indian kitchens.',
                'description' => 'Explore ROBOTIC INDIA Cook Tops crafted for everyday cooking convenience and modern kitchen aesthetics.',
                'icon' => 'flame',
                'display_order' => 2,
                'is_featured' => true,
                'is_active' => true,
                'seo_title' => 'Cook Top — ROBOTIC INDIA',
                'seo_description' => 'Explore ROBOTIC INDIA Cook Tops including the ROBOTIC Two Burner Glass Top Gas Stove (Model: 2BRN GLASS SMART).',
            ]
        );

        $imagePath = 'images/products/robotic-two-burner-glass-top-gas-stove.png';

        $product = Product::updateOrCreate(
            ['slug' => 'robotic-two-burner-glass-top-gas-stove'],
            [
                'product_category_id' => $category->id,
                'name' => 'ROBOTIC Two Burner Glass Top Gas Stove',
                'model_number' => '2BRN GLASS SMART',
                'mrp' => 5353.00,
                'sale_price' => null,
                'discount_percent' => 0,
                'short_description' => 'Premium black toughened glass top gas stove featuring two brass burners and a sleek, modern design.',
                'full_description' => 'ROBOTIC INDIA Two Burner Glass Top Gas Stove (Model: 2BRN GLASS SMART) combines a sleek black toughened glass surface with two brass burners, stainless-steel burner surrounds and convenient front control knobs. Designed for everyday kitchen use with a clean and modern appearance.',
                'main_image' => $imagePath,
                'main_image_fallback' => $imagePath,
                'available_sizes' => null,
                'warranty_info' => null,
                'installation_info' => null,
                'reference_note' => 'Specifications sourced from the official ROBOTIC INDIA product label. Selling price remains configurable via the Admin Panel.',
                'display_order' => 1,
                'is_featured' => false,
                'is_active' => true,
                'seo_title' => 'ROBOTIC Two Burner Glass Top Gas Stove (2BRN GLASS SMART) | ROBOTIC INDIA',
                'seo_description' => 'ROBOTIC Two Burner Glass Top Gas Stove (Model: 2BRN GLASS SMART) — MRP ₹5,353.00 (Incl. of all taxes). Manufactured & marketed by SAROD ENTERPRISES.',
            ]
        );

        $product->images()->delete();
        $product->images()->create([
            'image_path' => $imagePath,
            'alt_text' => 'ROBOTIC Two Burner Glass Top Gas Stove (2BRN GLASS SMART)',
            'display_order' => 1,
            'is_primary' => true,
        ]);

        $specifications = [
            ['group' => 'General', 'key' => 'Brand', 'value' => 'ROBOTIC INDIA'],
            ['group' => 'General', 'key' => 'Model Number', 'value' => '2BRN GLASS SMART'],
            ['group' => 'General', 'key' => 'Product Type', 'value' => 'Two Burner Glass Top Gas Stove'],
            ['group' => 'Pricing & Packaging', 'key' => 'MRP', 'value' => '₹5,353.00'],
            ['group' => 'Pricing & Packaging', 'key' => 'MRP Includes', 'value' => 'All Taxes'],
            ['group' => 'Pricing & Packaging', 'key' => 'Quantity', 'value' => '1 Unit'],
            ['group' => 'Dimensions & Weight', 'key' => 'Gross Weight', 'value' => '5.5 KG Approx.'],
            ['group' => 'Dimensions & Weight', 'key' => 'External Dimensions', 'value' => '570 × 275 × 160 mm'],
            ['group' => 'Manufacturing', 'key' => 'Month & Year of Manufacturing', 'value' => 'November 2026'],
            ['group' => 'Manufacturing', 'key' => 'Manufactured & Marketed By', 'value' => 'SAROD ENTERPRISES'],
        ];

        $product->specifications()->delete();
        foreach ($specifications as $idx => $spec) {
            $product->specifications()->create([
                'group_name' => $spec['group'],
                'spec_key' => $spec['key'],
                'spec_value' => $spec['value'],
                'display_order' => $idx + 1,
            ]);
        }

        FrontendCatalogService::clearCache();
    }
}
