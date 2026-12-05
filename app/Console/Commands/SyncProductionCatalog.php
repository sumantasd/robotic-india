<?php

namespace App\Console\Commands;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\SeoPage;
use App\Services\FrontendCatalogService;
use App\Services\SeoService;
use Database\Seeders\CookTopProductSeeder;
use Database\Seeders\ProductCatalogSeeder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class SyncProductionCatalog extends Command
{
    protected $signature = 'robotic:sync-catalog {--dry-run : Preview catalog changes without writing to the database}';

    protected $description = 'Idempotently synchronize the 6 approved ROBOTIC INDIA products (5 Kitchen Chimneys + 1 Cook Top) without touching users, enquiries, or settings.';

    public function handle(): int
    {
        $expectedSlugs = [
            'robotic-safary',
            'robotic-nexon',
            'robotic-riva',
            'robotic-galaxy',
            'robotic-luxary',
            'robotic-two-burner-glass-top-gas-stove',
        ];

        $existingSlugs = Product::pluck('slug')->all();
        $existingCategories = ProductCategory::pluck('slug')->all();

        $this->info('ROBOTIC INDIA — Production Catalog Sync');
        $this->line('Existing categories: '.(implode(', ', $existingCategories) ?: 'none'));
        $this->line('Existing products: '.(implode(', ', $existingSlugs) ?: 'none'));

        foreach ($expectedSlugs as $slug) {
            $action = in_array($slug, $existingSlugs, true) ? 'UPDATE' : 'INSERT';
            $this->line("  [{$action}] {$slug}");
        }

        if ($this->option('dry-run')) {
            $this->warn('Dry run complete. No database changes were written.');

            return self::SUCCESS;
        }

        DB::transaction(function (): void {
            app(ProductCatalogSeeder::class)->run();
            app(CookTopProductSeeder::class)->run();

            SeoPage::updateOrCreate(
                ['page_key' => 'home-appliances'],
                [
                    'page_name' => 'Home Appliances',
                    'route_name' => 'home-appliances',
                    'meta_title' => 'Home Appliances | ROBOTIC INDIA',
                    'meta_description' => 'Discover ROBOTIC INDIA Home Appliances — smart solutions for better everyday living focused on quality, thoughtful innovation, and customer satisfaction.',
                    'meta_keywords' => 'ROBOTIC INDIA, home appliances, everyday living, quality, innovation',
                    'is_indexable' => true,
                ]
            );
        });

        FrontendCatalogService::clearCache();
        SeoService::clearCache();

        $this->info('Synchronized '.Product::active()->count().' active products across '.ProductCategory::where('is_active', true)->count().' active categories.');

        return self::SUCCESS;
    }
}
