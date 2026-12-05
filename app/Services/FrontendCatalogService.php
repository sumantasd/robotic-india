<?php

namespace App\Services;

use App\Models\HeroSlide;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Testimonial;
use App\Models\WebsiteSetting;
use Illuminate\Support\Facades\Cache;

class FrontendCatalogService
{
    public static function clearCache(): void
    {
        foreach ([
            'robotic.hero_slides',
            'robotic.settings',
            'robotic.categories',
            'robotic.products',
        ] as $key) {
            Cache::forget($key);
        }
    }

    /**
     * Active hero slides from database (cached).
     *
     * @return list<array<string, mixed>>
     */
    public function heroSlides(): array
    {
        return Cache::remember('robotic.hero_slides', now()->addHour(), fn (): array => HeroSlide::query()
            ->active()
            ->with('product')
            ->ordered()
            ->get()
            ->map(fn (HeroSlide $slide): array => [
                'slug' => $slide->product?->slug ?? 'robotic-galaxy',
                'eyebrow' => $slide->eyebrow,
                'title' => $slide->title,
                'highlight' => $slide->highlight ?? '',
                'description' => $slide->description ?? '',
                'cta_label' => $slide->cta_label,
                'cta_url' => $slide->cta_url ?: ($slide->product ? route('products.show', $slide->product->slug) : route('products.index')),
                'secondary_cta_label' => $slide->secondary_cta_label,
                'secondary_cta_url' => $slide->secondary_cta_url ?: route('contact'),
                'desktop_img' => $slide->desktop_image,
                'mobile_img' => $slide->mobile_image ?: $slide->desktop_image,
                'alt' => $slide->alt_text ?: $slide->title,
                'product_name' => $slide->product?->name ?? 'ROBOTIC INDIA Kitchen Chimney',
            ])
            ->all());
    }

    /**
     * Key-value website settings map from database (cached).
     *
     * @return array<string, string|null>
     */
    public function settings(): array
    {
        return Cache::remember('robotic.settings', now()->addHour(), fn (): array => WebsiteSetting::query()->pluck('value', 'key')->all());
    }

    /**
     * Active product categories from database (cached).
     *
     * @return list<array<string, mixed>>
     */
    public function categories(): array
    {
        return Cache::remember('robotic.categories', now()->addHour(), fn (): array => ProductCategory::query()
            ->active()
            ->ordered()
            ->get()
            ->map(fn (ProductCategory $cat): array => [
                'id' => $cat->id,
                'slug' => $cat->slug,
                'name' => $cat->name,
                'short_name' => $cat->name,
                'tagline' => $cat->tagline,
                'description' => $cat->description,
                'icon' => $cat->icon ?: 'wind',
                'featured' => $cat->is_featured,
                'seo_title' => $cat->seo_title,
                'seo_description' => $cat->seo_description,
            ])
            ->all());
    }

    public function findCategory(string $slug): ?array
    {
        $cat = ProductCategory::query()->active()->where('slug', $slug)->first();
        if (! $cat) {
            return null;
        }

        return [
            'id' => $cat->id,
            'slug' => $cat->slug,
            'name' => $cat->name,
            'short_name' => $cat->name,
            'tagline' => $cat->tagline,
            'description' => $cat->description,
            'icon' => $cat->icon ?: 'wind',
            'featured' => $cat->is_featured,
            'seo_title' => $cat->seo_title,
            'seo_description' => $cat->seo_description,
        ];
    }

    /**
     * Active kitchen chimney products from database with eager-loaded relations.
     *
     * @return list<array<string, mixed>>
     */
    public function products(): array
    {
        return Cache::remember('robotic.products', now()->addHour(), fn (): array => Product::query()
            ->active()
            ->with(['category', 'images', 'features', 'specifications', 'variants'])
            ->ordered()
            ->get()
            ->map(fn (Product $product): array => $this->mapProduct($product))
            ->all());
    }

    public function findProduct(string $slug): ?array
    {
        $product = Product::query()
            ->active()
            ->with(['category', 'images', 'features', 'specifications', 'variants'])
            ->where('slug', $slug)
            ->first();

        return $product ? $this->mapProduct($product) : null;
    }

    public function productsByCategory(string $categorySlug): array
    {
        return Product::query()
            ->active()
            ->whereHas('category', fn ($q) => $q->where('slug', $categorySlug)->where('is_active', true))
            ->with(['category', 'images', 'features', 'specifications', 'variants'])
            ->ordered()
            ->get()
            ->map(fn (Product $product): array => $this->mapProduct($product))
            ->all();
    }

    /**
     * Approved genuine testimonials from database.
     *
     * @return list<array<string, mixed>>
     */
    public function testimonials(): array
    {
        return Testimonial::query()
            ->active()
            ->genuine()
            ->orderBy('display_order')
            ->orderBy('id')
            ->get()
            ->map(fn (Testimonial $item): array => [
                'id' => $item->id,
                'name' => $item->customer_name,
                'location' => $item->location,
                'quote' => $item->content,
                'image' => $item->image,
                'rating' => $item->rating,
            ])
            ->all();
    }

    /**
     * Kitchen Chimney technologies (applicable to selected chimney models).
     *
     * @return list<array<string, mixed>>
     */
    public function technologies(): array
    {
        return [
            [
                'name' => 'AI Autoclean Chimney',
                'icon' => 'sparkles',
                'applicability' => 'GALAXY & NEXON',
                'description' => 'Automated thermal oil-cleaning cycle designed to simplify routine chimney maintenance on applicable models.',
            ],
            [
                'name' => 'Powerful Suction',
                'icon' => 'wind',
                'applicability' => 'Kitchen Chimneys',
                'description' => 'Effective airflow engineering built to clear smoke, steam, and cooking aromas from Indian kitchens.',
            ],
            [
                'name' => 'Low Noise Operation',
                'icon' => 'shield-check',
                'applicability' => 'Selected Chimney Models',
                'description' => 'Balanced motor and airflow acoustics for a calmer cooking environment.',
            ],
            [
                'name' => 'Energy Efficiency',
                'icon' => 'leaf',
                'applicability' => 'Kitchen Chimneys',
                'description' => 'Thoughtful power management for everyday kitchen ventilation.',
            ],
            [
                'name' => 'Touch & Motion Control',
                'icon' => 'hand',
                'applicability' => 'Selected Chimney Models',
                'description' => 'Intuitive front touch panel with digital display and gesture-sensor icons on applicable models.',
            ],
            [
                'name' => 'Dual LED Lighting',
                'icon' => 'lightbulb',
                'applicability' => 'Approved Chimney Range',
                'description' => 'Bright, energy-saving dual LED lamps illuminating the cooktop surface.',
            ],
        ];
    }

    /**
     * Dynamic FAQ groups (Kitchen Chimneys exclusive).
     *
     * @return list<array<string, mixed>>
     */
    public function faqs(): array
    {
        return [
            [
                'category' => 'Product Range',
                'question' => 'What types of products does ROBOTIC INDIA offer?',
                'answer' => 'ROBOTIC INDIA focuses exclusively on kitchen chimneys for modern Indian homes. Our website is dedicated to helping homeowners and businesses explore our kitchen chimney collection without unrelated appliance categories.',
            ],
            [
                'category' => 'Available Models',
                'question' => 'Which kitchen chimney models are available?',
                'answer' => 'Our approved collection currently includes ROBOTIC GALAXY, ROBOTIC NEXON, and our third curved-glass kitchen chimney model. You can view each model on the Kitchen Chimneys page and enquire for full verified specifications.',
            ],
            [
                'category' => 'Buying Guidance',
                'question' => 'How do I choose a kitchen chimney for my kitchen?',
                'answer' => 'Start by measuring the available space above your cooktop, considering your daily cooking habits, and reviewing the verified specifications of each model. Our team is also available via the Contact Us page to answer model-specific questions.',
            ],
            [
                'category' => 'Installation',
                'question' => 'What should I consider before installation?',
                'answer' => 'Before installation, check the wall or cabinet space above your cooking area, the available power point, and the planned ducting or ventilation route. Confirm exact dimensional and installation requirements with our team before purchase.',
            ],
            [
                'category' => 'Product Enquiry',
                'question' => 'How can I enquire about a specific model?',
                'answer' => 'Every product detail page includes a direct Enquire Now option, or you can submit your requirements on the Contact Us page or reach us on 99329 08036 / roboticindia29@gmail.com.',
            ],
            [
                'category' => 'Warranty & Service',
                'question' => 'How can I contact ROBOTIC INDIA for warranty and service information?',
                'answer' => 'Visit our Warranty & Service page to submit a service or warranty enquiry, or contact us directly on 99329 08036 / roboticindia29@gmail.com so our team can confirm the applicable terms for your model.',
            ],
        ];
    }

    /**
     * Demonstration journal articles focused exclusively on Kitchen Chimneys.
     *
     * @return list<array<string, mixed>>
     */
    public function demoBlogs(): array
    {
        return [
            [
                'slug' => 'choosing-between-galaxy-and-nexon-kitchen-chimneys',
                'title' => 'Choosing Between GALAXY and NEXON Kitchen Chimneys for Your Indian Kitchen',
                'category' => 'Chimney Guide',
                'image' => 'images/blog/blog-chimney-guide.webp',
                'image_alt' => 'Modern Indian kitchen with sleek black-glass wall-mounted kitchen chimney',
                'published_at' => 'Demonstration Article',
                'author' => 'ROBOTIC INDIA Editorial',
                'is_demo' => true,
                'excerpt' => 'Compare intake styles, front fascia designs, digital displays, and AI Autoclean convenience across ROBOTIC INDIA chimneys.',
                'content' => [
                    'Selecting the right kitchen chimney starts with understanding your cooktop layout, ventilation path, and daily cooking habits.',
                    'The ROBOTIC GALAXY and ROBOTIC NEXON series offer sleek black-glass aesthetics, dual LED cooktop illumination, and intuitive digital displays.',
                    'Note: This article is demonstration journal content and will be managed dynamically from the Admin Panel in a later phase.',
                ],
            ],
            [
                'slug' => 'how-ai-autoclean-kitchen-chimneys-simplify-maintenance',
                'title' => 'How AI Autoclean Kitchen Chimneys Simplify Everyday Maintenance',
                'category' => 'Technology',
                'image' => 'images/blog/blog-chimney-technology.webp',
                'image_alt' => 'Close-up of kitchen chimney baffle intake, touch panel, and LED task lighting',
                'published_at' => 'Demonstration Article',
                'author' => 'ROBOTIC INDIA Editorial',
                'is_demo' => true,
                'excerpt' => 'Learn how automated thermal oil-cleaning helps keep your kitchen chimney performing cleanly with less manual scrubbing.',
                'content' => [
                    'Indian cooking involves rich tempering, frying, and aromatic spices that naturally release oil vapour.',
                    'AI Autoclean chimney technology helps loosen collected grease into a removable tray, reducing routine manual effort.',
                    'Note: This article is demonstration journal content and will be managed dynamically from the Admin Panel in a later phase.',
                ],
            ],
            [
                'slug' => 'understanding-iso-9001-2015-quality-management',
                'title' => 'What ISO 9001:2015 Quality Management Means for Chimney Buyers',
                'category' => 'Quality & Standards',
                'image' => 'images/blog/blog-quality-standards.webp',
                'image_alt' => 'Precision black tempered-glass and brushed stainless-steel kitchen chimney finish',
                'published_at' => 'Demonstration Article',
                'author' => 'ROBOTIC INDIA Editorial',
                'is_demo' => true,
                'excerpt' => 'An inside look at structured quality management systems, customer focus, and reliable service standards.',
                'content' => [
                    'ISO 9001:2015 is an internationally recognized standard for Quality Management Systems (QMS), emphasizing documented processes and customer satisfaction.',
                    'Note: This article is demonstration journal content and will be managed dynamically from the Admin Panel in a later phase.',
                ],
            ],
        ];
    }

    public function findDemoBlog(string $slug): ?array
    {
        return collect($this->demoBlogs())->firstWhere('slug', $slug);
    }

    private function mapProduct(Product $product): array
    {
        $specs = [];
        foreach ($product->specifications as $spec) {
            $specs[$spec->spec_key] = $spec->spec_value;
        }

        $variants = $product->variants
            ->where('is_active', true)
            ->values()
            ->map(function ($variant): array {
                $mrp = (float) $variant->mrp;
                $sale = (float) $variant->sale_price;

                return [
                    'id' => $variant->id,
                    'size_label' => $variant->size_label,
                    'variant_name' => $variant->variant_name ?: $variant->size_label,
                    'mrp' => $mrp,
                    'sale_price' => $sale,
                    'discount_percent' => (int) $variant->discount_percent,
                    'mrp_formatted' => $this->formatInr($mrp),
                    'sale_price_formatted' => $this->formatInr($sale),
                ];
            })
            ->all();

        $startingVariant = collect($variants)->sortBy('sale_price')->first();
        $mrp = $startingVariant['mrp'] ?? ($product->mrp !== null ? (float) $product->mrp : null);
        $salePrice = $startingVariant['sale_price'] ?? ($product->sale_price !== null ? (float) $product->sale_price : null);
        $discountPercent = $startingVariant['discount_percent'] ?? (int) ($product->discount_percent ?? 25);

        $primarySrc = $product->main_image ?: $product->main_image_fallback;
        $gallery = [];
        $seenSrcs = [];

        if ($primarySrc) {
            $gallery[] = [
                'label' => $product->name.' Kitchen Chimney',
                'src' => $primarySrc,
            ];
            $seenSrcs[] = $primarySrc;
            if ($product->main_image_fallback) {
                $seenSrcs[] = $product->main_image_fallback;
            }
        }

        foreach ($product->images as $img) {
            if ($img->image_path && ! in_array($img->image_path, $seenSrcs, true)) {
                $gallery[] = [
                    'label' => $img->alt_text ?: $product->name,
                    'src' => $img->image_path,
                ];
                $seenSrcs[] = $img->image_path;
            }
        }

        return [
            'id' => $product->id,
            'slug' => $product->slug,
            'name' => $product->name,
            'model' => $product->model_number ?: 'Pending Verification',
            'mrp' => $mrp,
            'sale_price' => $salePrice,
            'discount_percent' => $discountPercent,
            'mrp_formatted' => $mrp !== null ? $this->formatInr($mrp) : null,
            'sale_price_formatted' => $salePrice !== null ? $this->formatInr($salePrice) : null,
            'variants' => $variants,
            'category_slug' => $product->category?->slug ?? 'kitchen-chimneys',
            'category_name' => $product->category?->name ?? 'Kitchen Chimneys',
            'is_featured' => $product->is_featured,
            'image' => $product->main_image,
            'image_fallback' => $product->main_image_fallback ?: $product->main_image,
            'gallery' => $gallery,
            'reference_note' => $product->reference_note,
            'summary' => $product->short_description,
            'full_description' => $product->full_description,
            'available_sizes' => $product->available_sizes ?: 'Pending verification',
            'features' => $product->features->pluck('name')->all(),
            'specifications' => $specs,
            'warranty' => $product->warranty_info ?: 'Pending verification',
            'installation' => $product->installation_info ?: 'Professional installation guidance provided upon enquiry.',
            'seo_title' => $product->seo_title ?: ($product->name.' — ROBOTIC INDIA'),
            'seo_description' => $product->seo_description ?: $product->short_description,
            'canonical_url' => $product->canonical_url,
            'og_image' => $product->og_image ?: ($product->main_image_fallback ?: $product->main_image),
        ];
    }

    private function formatInr(float $amount): string
    {
        $decimals = abs($amount - round($amount)) > 0.001 ? 2 : 0;

        return '₹'.number_format($amount, $decimals);
    }
}
