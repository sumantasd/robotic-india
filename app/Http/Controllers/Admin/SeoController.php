<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\SeoPage;
use App\Models\WebsiteSetting;
use App\Services\SeoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SeoController extends Controller
{
    public function index(): View
    {
        return view('admin.seo.index', [
            'globalSettings' => WebsiteSetting::where('group', 'seo')->orderBy('id')->get(),
            'pages' => SeoPage::orderBy('id')->get(),
        ]);
    }

    public function updateGlobal(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'settings' => ['required', 'array'],
            'settings.*' => ['nullable', 'string', 'max:5000'],
        ]);

        foreach ($validated['settings'] as $key => $value) {
            if (! str_starts_with($key, 'seo_')) {
                continue;
            }

            $clean = $value !== null ? trim(strip_tags($value)) : null;

            if ($key === 'seo_robots_txt' && $clean !== null) {
                $clean = preg_replace('/<\?(php)?/i', '', $clean);
            }

            WebsiteSetting::where('key', $key)->where('group', 'seo')->update(['value' => $clean]);
        }

        SeoService::clearCache();
        ActivityLog::record('seo.global_updated', 'Updated global SEO settings');

        return redirect()->route('admin.seo.index')->with('success', 'Global SEO settings updated.');
    }

    public function updatePage(Request $request, SeoPage $seoPage): RedirectResponse
    {
        $validated = $request->validate([
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'meta_keywords' => ['nullable', 'string', 'max:500'],
            'canonical_url' => ['nullable', 'url', 'max:255'],
            'og_title' => ['nullable', 'string', 'max:255'],
            'og_description' => ['nullable', 'string', 'max:500'],
            'og_image' => ['nullable', 'string', 'max:255'],
        ]);

        foreach ($validated as $k => $v) {
            $validated[$k] = $v !== null ? trim(strip_tags($v)) : null;
        }
        $validated['is_indexable'] = $request->boolean('is_indexable');

        $seoPage->update($validated);
        SeoService::clearCache();

        ActivityLog::record('seo.page_updated', 'Updated SEO metadata for page: '.$seoPage->page_name, $seoPage);

        return redirect()->route('admin.seo.index')->with('success', 'SEO metadata updated for '.$seoPage->page_name.'.');
    }
}
