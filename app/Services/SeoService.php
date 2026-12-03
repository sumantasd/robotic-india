<?php

namespace App\Services;

use App\Models\SeoPage;
use App\Models\WebsiteSetting;
use Illuminate\Support\Facades\Cache;

class SeoService
{
    public static function clearCache(): void
    {
        Cache::forget('robotic.seo_settings');
        Cache::forget('robotic.seo_pages');
    }

    public function resolveForRoute(?string $routeName, array $overrides = []): array
    {
        $settings = Cache::remember('robotic.seo_settings', now()->addHour(), fn (): array => WebsiteSetting::query()
            ->where('group', 'seo')
            ->pluck('value', 'key')
            ->all());

        $pages = Cache::remember('robotic.seo_pages', now()->addHour(), fn () => SeoPage::all()->keyBy('route_name'));
        $page = $routeName ? $pages->get($routeName) : null;

        $baseUrl = rtrim((string) ($settings['seo_canonical_base'] ?? config('app.url')), '/');
        $currentPath = request()->getPathInfo();
        $defaultCanonical = $baseUrl.($currentPath === '/' ? '' : $currentPath);

        $title = $this->clean($overrides['title'] ?? null)
            ?: $this->clean($page?->meta_title)
            ?: $this->clean($settings['seo_default_title'] ?? null)
            ?: 'ROBOTIC INDIA | Kitchen Chimneys';

        $description = $this->clean($overrides['description'] ?? null)
            ?: $this->clean($page?->meta_description)
            ?: $this->clean($settings['seo_default_description'] ?? null)
            ?: 'Explore ROBOTIC INDIA Kitchen Chimneys.';

        $keywords = $this->clean($overrides['keywords'] ?? null)
            ?: $this->clean($page?->meta_keywords)
            ?: $this->clean($settings['seo_default_keywords'] ?? null);

        $canonical = $this->clean($overrides['canonical'] ?? null)
            ?: $this->clean($page?->canonical_url)
            ?: $defaultCanonical;

        $ogTitle = $this->clean($overrides['og_title'] ?? null)
            ?: $this->clean($page?->og_title)
            ?: $title;

        $ogDescription = $this->clean($overrides['og_description'] ?? null)
            ?: $this->clean($page?->og_description)
            ?: $description;

        $ogImagePath = $this->clean($overrides['og_image'] ?? null)
            ?: $this->clean($page?->og_image)
            ?: $this->clean($settings['seo_default_og_image'] ?? null)
            ?: config('robotic.brand.logo_fallback');

        $ogImage = str_starts_with($ogImagePath, 'http')
            ? $ogImagePath
            : asset($ogImagePath);

        $isIndexable = $overrides['is_indexable'] ?? ($page ? $page->is_indexable : true);
        $robots = $isIndexable ? 'index, follow' : 'noindex, nofollow';

        $gaId = $this->clean($settings['seo_ga_measurement_id'] ?? null);
        if ($gaId && ! preg_match('/^G-[A-Z0-9]+$/i', $gaId)) {
            $gaId = null;
        }

        return [
            'title' => $title,
            'description' => $description,
            'keywords' => $keywords,
            'canonical' => $canonical,
            'og_title' => $ogTitle,
            'og_description' => $ogDescription,
            'og_image' => $ogImage,
            'twitter_card' => $this->clean($settings['seo_twitter_card'] ?? null) ?: 'summary_large_image',
            'robots' => $robots,
            'google_verification' => $this->clean($settings['seo_google_verification'] ?? null),
            'ga_measurement_id' => $gaId,
        ];
    }

    private function clean(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $cleaned = trim(strip_tags($value));

        return $cleaned === '' ? null : $cleaned;
    }
}
