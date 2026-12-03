<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\HeroSlide;
use App\Models\Product;
use App\Models\WebsiteSetting;
use App\Services\FrontendCatalogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CmsController extends Controller
{
    public function index(): View
    {
        return view('admin.cms.index', [
            'slides' => HeroSlide::with('product')->ordered()->get(),
            'products' => Product::ordered()->get(['id', 'name']),
            'settingsGroups' => WebsiteSetting::orderBy('id')->get()->groupBy('group'),
        ]);
    }

    public function updateSlide(Request $request, HeroSlide $slide): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['nullable', 'integer', 'exists:products,id'],
            'eyebrow' => ['required', 'string', 'max:120'],
            'title' => ['required', 'string', 'max:160'],
            'highlight' => ['nullable', 'string', 'max:160'],
            'description' => ['nullable', 'string', 'max:1000'],
            'cta_label' => ['required', 'string', 'max:80'],
            'cta_url' => ['nullable', 'string', 'max:255'],
            'secondary_cta_label' => ['required', 'string', 'max:80'],
            'secondary_cta_url' => ['nullable', 'string', 'max:255'],
            'desktop_image' => ['required', 'string', 'max:255'],
            'mobile_image' => ['nullable', 'string', 'max:255'],
            'alt_text' => ['nullable', 'string', 'max:255'],
            'display_order' => ['nullable', 'integer', 'min:0', 'max:99'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['display_order'] = $validated['display_order'] ?? $slide->display_order;

        $slide->update($validated);
        FrontendCatalogService::clearCache();

        ActivityLog::record('cms.slide_updated', 'Updated hero slide #'.$slide->id.' ('.$slide->eyebrow.')', $slide);

        return redirect()->route('admin.cms.index')->with('success', 'Hero slide updated successfully.');
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'settings' => ['required', 'array'],
            'settings.*' => ['nullable', 'string', 'max:5000'],
        ]);

        foreach ($validated['settings'] as $key => $value) {
            WebsiteSetting::where('key', $key)->update(['value' => $value]);
        }

        FrontendCatalogService::clearCache();
        ActivityLog::record('cms.settings_updated', 'Updated website CMS settings');

        return redirect()->route('admin.cms.index')->with('success', 'Website CMS settings updated successfully.');
    }
}
