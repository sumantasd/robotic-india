@component('admin.layouts.app', [
    'title' => 'Homepage & CMS — ROBOTIC INDIA Admin',
    'heading' => 'Homepage & Website CMS',
    'breadcrumbs' => [['label' => 'Homepage & CMS']],
])
    <div class="space-y-6">
        <div class="bg-white rounded-[4px] border border-slate-200 p-6 space-y-6">
            <h2 class="text-sm font-bold uppercase tracking-wider text-[#062B59] pb-2 border-b border-slate-100">Hero Slider Banners</h2>

            @foreach ($slides as $slide)
                <form method="POST" action="{{ route('admin.cms.slides.update', $slide) }}" class="rounded-[4px] border border-slate-200 p-5 space-y-4 bg-[#F7F8FA]">
                    @csrf @method('PUT')
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="text-xs font-bold uppercase text-[#062B59]">Slide #{{ $slide->display_order }}</span>
                        <label class="inline-flex items-center gap-2 text-xs font-semibold cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" @checked($slide->is_active) class="rounded border-slate-300 text-[#062B59]">
                            <span>Active</span>
                        </label>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Linked Product</label>
                            <select name="product_id" class="w-full rounded-[4px] border border-slate-300 bg-white px-3 py-1.5 text-xs">
                                <option value="">None</option>
                                @foreach ($products as $prod)
                                    <option value="{{ $prod->id }}" @selected($slide->product_id == $prod->id)>{{ $prod->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Eyebrow *</label>
                            <input type="text" name="eyebrow" value="{{ $slide->eyebrow }}" required class="w-full rounded-[4px] border border-slate-300 bg-white px-3 py-1.5 text-xs">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Display Order</label>
                            <input type="number" name="display_order" value="{{ $slide->display_order }}" class="w-full rounded-[4px] border border-slate-300 bg-white px-3 py-1.5 text-xs">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Heading Title *</label>
                            <input type="text" name="title" value="{{ $slide->title }}" required class="w-full rounded-[4px] border border-slate-300 bg-white px-3 py-1.5 text-xs">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Gold Highlight Text</label>
                            <input type="text" name="highlight" value="{{ $slide->highlight }}" class="w-full rounded-[4px] border border-slate-300 bg-white px-3 py-1.5 text-xs">
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Description</label>
                        <textarea name="description" rows="2" class="w-full rounded-[4px] border border-slate-300 bg-white px-3 py-1.5 text-xs">{{ $slide->description }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Primary CTA Label *</label>
                            <input type="text" name="cta_label" value="{{ $slide->cta_label }}" required class="w-full rounded-[4px] border border-slate-300 bg-white px-3 py-1.5 text-xs">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Primary CTA URL</label>
                            <input type="text" name="cta_url" value="{{ $slide->cta_url }}" class="w-full rounded-[4px] border border-slate-300 bg-white px-3 py-1.5 text-xs">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Secondary CTA Label *</label>
                            <input type="text" name="secondary_cta_label" value="{{ $slide->secondary_cta_label }}" required class="w-full rounded-[4px] border border-slate-300 bg-white px-3 py-1.5 text-xs">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Secondary CTA URL</label>
                            <input type="text" name="secondary_cta_url" value="{{ $slide->secondary_cta_url }}" class="w-full rounded-[4px] border border-slate-300 bg-white px-3 py-1.5 text-xs">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Desktop Image Path *</label>
                            <input type="text" name="desktop_image" value="{{ $slide->desktop_image }}" required class="w-full rounded-[4px] border border-slate-300 bg-white px-3 py-1.5 text-xs">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Mobile Image Path</label>
                            <input type="text" name="mobile_image" value="{{ $slide->mobile_image }}" class="w-full rounded-[4px] border border-slate-300 bg-white px-3 py-1.5 text-xs">
                        </div>
                    </div>

                    <button type="submit" class="rounded-[4px] bg-[#062B59] hover:bg-[#0757A6] text-white px-4 py-2 text-xs font-semibold cursor-pointer">Update Slide</button>
                </form>
            @endforeach
        </div>

        <form method="POST" action="{{ route('admin.cms.settings.update') }}" class="bg-white rounded-[4px] border border-slate-200 p-6 space-y-6">
            @csrf @method('PUT')
            <h2 class="text-sm font-bold uppercase tracking-wider text-[#062B59] pb-2 border-b border-slate-100">Website Content &amp; Contact Settings</h2>

            @foreach ($settingsGroups as $groupName => $items)
                <div class="space-y-3">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-[#D6A529]">{{ ucfirst($groupName) }}</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach ($items as $setting)
                            <div class="{{ $setting->type === 'textarea' ? 'sm:col-span-2' : '' }}">
                                <label class="block text-xs font-semibold text-slate-600 mb-1">{{ $setting->label }}</label>
                                @if ($setting->type === 'textarea')
                                    <textarea name="settings[{{ $setting->key }}]" rows="2" class="w-full rounded-[4px] border border-slate-300 px-3 py-2 text-xs">{{ $setting->value }}</textarea>
                                @else
                                    <input type="text" name="settings[{{ $setting->key }}]" value="{{ $setting->value }}" class="w-full rounded-[4px] border border-slate-300 px-3 py-2 text-xs">
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach

            <button type="submit" class="rounded-[4px] bg-[#062B59] hover:bg-[#0757A6] text-white px-6 py-2.5 text-sm font-semibold cursor-pointer">Save Website Settings</button>
        </form>
    </div>
@endcomponent
