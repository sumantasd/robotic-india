@component('admin.layouts.app', [
    'title' => 'SEO Management — ROBOTIC INDIA Admin',
    'heading' => 'SEO Management',
    'breadcrumbs' => [['label' => 'SEO Management']],
])
    <div class="space-y-6">
        <form method="POST" action="{{ route('admin.seo.global.update') }}" class="bg-white rounded-[4px] border border-slate-200 p-6 space-y-5">
            @csrf @method('PUT')
            <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-slate-100">
                <h2 class="text-sm font-bold uppercase tracking-wider text-[#062B59]">Global SEO &amp; Technical Settings</h2>
                <div class="flex gap-3 text-xs">
                    <a href="{{ route('sitemap') }}" target="_blank" class="text-[#0757A6] font-semibold hover:underline">View /sitemap.xml →</a>
                    <a href="{{ route('robots') }}" target="_blank" class="text-[#0757A6] font-semibold hover:underline">View /robots.txt →</a>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @foreach ($globalSettings as $setting)
                    <div class="{{ $setting->type === 'textarea' ? 'sm:col-span-2' : '' }}">
                        <label class="block text-xs font-semibold text-slate-600 mb-1">{{ $setting->label }}</label>
                        @if ($setting->type === 'textarea')
                            <textarea name="settings[{{ $setting->key }}]" rows="3" class="w-full rounded-[4px] border border-slate-300 px-3 py-2 text-xs font-mono">{{ $setting->value }}</textarea>
                        @else
                            <input type="text" name="settings[{{ $setting->key }}]" value="{{ $setting->value }}" class="w-full rounded-[4px] border border-slate-300 px-3 py-2 text-xs">
                        @endif
                    </div>
                @endforeach
            </div>

            <button type="submit" class="rounded-[4px] bg-[#062B59] hover:bg-[#0757A6] text-white px-6 py-2.5 text-xs font-bold uppercase tracking-wider cursor-pointer">Save Global SEO</button>
        </form>

        <div class="bg-white rounded-[4px] border border-slate-200 p-6 space-y-5">
            <h2 class="text-sm font-bold uppercase tracking-wider text-[#062B59] pb-3 border-b border-slate-100">Page-Wise SEO Metadata</h2>

            @foreach ($pages as $page)
                <form method="POST" action="{{ route('admin.seo.pages.update', $page) }}" class="rounded-[4px] border border-slate-200 bg-[#F7F8FA] p-5 space-y-4">
                    @csrf @method('PUT')
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h3 class="text-sm font-bold text-[#111318]">{{ $page->page_name }}</h3>
                            <p class="text-[11px] text-slate-500">Route: {{ $page->route_name }}</p>
                        </div>
                        <label class="inline-flex items-center gap-2 text-xs font-semibold cursor-pointer">
                            <input type="checkbox" name="is_indexable" value="1" @checked($page->is_indexable) class="rounded border-slate-300 text-[#062B59]">
                            <span>Indexable (Include in Sitemap)</span>
                        </label>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Meta Title</label>
                            <input type="text" name="meta_title" value="{{ $page->meta_title }}" class="w-full rounded-[4px] border border-slate-300 bg-white px-3 py-1.5 text-xs">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Canonical URL</label>
                            <input type="url" name="canonical_url" value="{{ $page->canonical_url }}" class="w-full rounded-[4px] border border-slate-300 bg-white px-3 py-1.5 text-xs">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Meta Description</label>
                            <textarea name="meta_description" rows="2" class="w-full rounded-[4px] border border-slate-300 bg-white px-3 py-1.5 text-xs">{{ $page->meta_description }}</textarea>
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Meta Keywords</label>
                            <textarea name="meta_keywords" rows="2" class="w-full rounded-[4px] border border-slate-300 bg-white px-3 py-1.5 text-xs">{{ $page->meta_keywords }}</textarea>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">OG Title</label>
                            <input type="text" name="og_title" value="{{ $page->og_title }}" class="w-full rounded-[4px] border border-slate-300 bg-white px-3 py-1.5 text-xs">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">OG Description</label>
                            <input type="text" name="og_description" value="{{ $page->og_description }}" class="w-full rounded-[4px] border border-slate-300 bg-white px-3 py-1.5 text-xs">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">OG Image Path</label>
                            <input type="text" name="og_image" value="{{ $page->og_image }}" class="w-full rounded-[4px] border border-slate-300 bg-white px-3 py-1.5 text-xs">
                        </div>
                    </div>

                    <button type="submit" class="rounded-[4px] bg-[#062B59] hover:bg-[#0757A6] text-white px-4 py-1.5 text-xs font-semibold cursor-pointer">Save Page SEO</button>
                </form>
            @endforeach
        </div>
    </div>
@endcomponent
