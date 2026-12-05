<?php

namespace App\Providers;

use App\Services\FrontendCatalogService;
use App\Services\SeoService;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Blade::anonymousComponentPath(resource_path('views/frontend/components'), 'frontend');

        View::composer('frontend.*', function ($view): void {
            $catalog = app(FrontendCatalogService::class);
            if (! array_key_exists('navCategories', $view->getData())) {
                $view->with('navCategories', $catalog->categories());
            }
            if (! array_key_exists('navProducts', $view->getData())) {
                $view->with('navProducts', $catalog->products());
            }
            if (! array_key_exists('siteSettings', $view->getData()) && Schema::hasTable('website_settings')) {
                $view->with('siteSettings', $catalog->settings());
            }
            if (! array_key_exists('seoMeta', $view->getData()) && Schema::hasTable('seo_pages') && Schema::hasTable('website_settings')) {
                $view->with('seoMeta', app(SeoService::class)->resolveForRoute(request()->route()?->getName()));
            }
        });
    }
}
