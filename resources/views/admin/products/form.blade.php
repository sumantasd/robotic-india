@php
    $isEdit = $product->exists;
    $action = $isEdit ? route('admin.products.update', $product) : route('admin.products.store');
@endphp

@component('admin.layouts.app', [
    'title' => ($isEdit ? 'Edit Product' : 'Add Product').' — ROBOTIC INDIA Admin',
    'heading' => $isEdit ? 'Edit: '.$product->name : 'Add Kitchen Chimney Product',
    'breadcrumbs' => [['label' => 'Products', 'url' => route('admin.products.index')], ['label' => $isEdit ? 'Edit' : 'Create']],
])
    <form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="space-y-6 max-w-5xl">
        @csrf
        @if ($isEdit) @method('PUT') @endif

        <div class="bg-white rounded-[4px] border border-slate-200 p-6 space-y-5">
            <h2 class="text-sm font-bold uppercase tracking-wider text-[#062B59] pb-2 border-b border-slate-100">Core Information</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Product Name *</label>
                    <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="w-full rounded-[4px] border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Model Number</label>
                    <input type="text" name="model_number" value="{{ old('model_number', $product->model_number) }}" class="w-full rounded-[4px] border border-slate-300 px-3.5 py-2 text-sm">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Category *</label>
                    <select name="product_category_id" required class="w-full rounded-[4px] border border-slate-300 px-3.5 py-2 text-sm">
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" @selected(old('product_category_id', $product->product_category_id) == $cat->id)>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Slug</label>
                    <input type="text" name="slug" value="{{ old('slug', $product->slug) }}" class="w-full rounded-[4px] border border-slate-300 px-3.5 py-2 text-sm" placeholder="auto-generated-if-empty">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Display Order</label>
                    <input type="number" name="display_order" value="{{ old('display_order', $product->display_order) }}" class="w-full rounded-[4px] border border-slate-300 px-3.5 py-2 text-sm">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Short Description</label>
                <textarea name="short_description" rows="2" class="w-full rounded-[4px] border border-slate-300 px-3.5 py-2 text-sm">{{ old('short_description', $product->short_description) }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Full Description</label>
                <textarea name="full_description" rows="4" class="w-full rounded-[4px] border border-slate-300 px-3.5 py-2 text-sm">{{ old('full_description', $product->full_description) }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Available Sizes</label>
                    <input type="text" name="available_sizes" value="{{ old('available_sizes', $product->available_sizes) }}" class="w-full rounded-[4px] border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Warranty Information</label>
                    <input type="text" name="warranty_info" value="{{ old('warranty_info', $product->warranty_info) }}" class="w-full rounded-[4px] border border-slate-300 px-3.5 py-2 text-sm">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-2 border-t border-slate-100">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Base MRP (₹)</label>
                    <input type="number" step="0.01" name="mrp" value="{{ old('mrp', $product->mrp) }}" class="w-full rounded-[4px] border border-slate-300 px-3.5 py-2 text-sm" placeholder="e.g. 39999.00">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Discount (%)</label>
                    <input type="number" min="0" max="99" name="discount_percent" value="{{ old('discount_percent', $product->discount_percent ?? 25) }}" class="w-full rounded-[4px] border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Base Sale Price (₹, auto if blank)</label>
                    <input type="number" step="0.01" name="sale_price" value="{{ old('sale_price', $product->sale_price) }}" class="w-full rounded-[4px] border border-slate-300 px-3.5 py-2 text-sm" placeholder="Auto: MRP × 0.75">
                </div>
            </div>

            <div class="flex flex-wrap gap-6 pt-2">
                <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active)) class="rounded border-slate-300 text-[#062B59]">
                    <span>Active (Published)</span>
                </label>
                <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
                    <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured)) class="rounded border-slate-300 text-[#062B59]">
                    <span>Featured on Homepage</span>
                </label>
            </div>
        </div>

        <div class="bg-white rounded-[4px] border border-slate-200 p-6 space-y-4">
            <h2 class="text-sm font-bold uppercase tracking-wider text-[#062B59] pb-2 border-b border-slate-100">Images &amp; Gallery</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Main Image Path (or select below)</label>
                    <input type="text" name="main_image" value="{{ old('main_image', $product->main_image) }}" class="w-full rounded-[4px] border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Upload New Main Image</label>
                    <input type="file" name="main_image_file" accept="image/*" class="w-full text-xs text-slate-600">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Upload Additional Gallery Images</label>
                <input type="file" name="gallery_files[]" accept="image/*" multiple class="w-full text-xs text-slate-600">
            </div>
        </div>

        <div class="bg-white rounded-[4px] border border-slate-200 p-6 space-y-4">
            <h2 class="text-sm font-bold uppercase tracking-wider text-[#062B59] pb-2 border-b border-slate-100">Size Variants &amp; Pricing</h2>
            <p class="text-xs text-slate-500">Leave Sale Price blank to auto-calculate from MRP and Discount %.</p>
            @php
                $variants = $product->variants->count() ? $product->variants : collect();
            @endphp
            <div class="space-y-2">
                @foreach ($variants as $variant)
                    <div class="grid grid-cols-2 sm:grid-cols-5 gap-2">
                        <input type="text" name="variant_sizes[]" value="{{ $variant->size_label }}" placeholder="Size (e.g. 90 cm)" class="rounded-[4px] border border-slate-300 px-3 py-1.5 text-xs">
                        <input type="text" name="variant_names[]" value="{{ $variant->variant_name }}" placeholder="Variant Name" class="rounded-[4px] border border-slate-300 px-3 py-1.5 text-xs">
                        <input type="number" step="0.01" name="variant_mrps[]" value="{{ $variant->mrp }}" placeholder="MRP" class="rounded-[4px] border border-slate-300 px-3 py-1.5 text-xs">
                        <input type="number" min="0" max="99" name="variant_discounts[]" value="{{ $variant->discount_percent }}" placeholder="Disc %" class="rounded-[4px] border border-slate-300 px-3 py-1.5 text-xs">
                        <input type="number" step="0.01" name="variant_sales[]" value="{{ $variant->sale_price }}" placeholder="Sale Price" class="rounded-[4px] border border-slate-300 px-3 py-1.5 text-xs">
                    </div>
                @endforeach
                <div class="grid grid-cols-2 sm:grid-cols-5 gap-2">
                    <input type="text" name="variant_sizes[]" value="" placeholder="Add size (e.g. 60 cm)" class="rounded-[4px] border border-slate-300 px-3 py-1.5 text-xs">
                    <input type="text" name="variant_names[]" value="" placeholder="Variant name" class="rounded-[4px] border border-slate-300 px-3 py-1.5 text-xs">
                    <input type="number" step="0.01" name="variant_mrps[]" value="" placeholder="MRP" class="rounded-[4px] border border-slate-300 px-3 py-1.5 text-xs">
                    <input type="number" min="0" max="99" name="variant_discounts[]" value="25" placeholder="Disc %" class="rounded-[4px] border border-slate-300 px-3 py-1.5 text-xs">
                    <input type="number" step="0.01" name="variant_sales[]" value="" placeholder="Auto if blank" class="rounded-[4px] border border-slate-300 px-3 py-1.5 text-xs">
                </div>
            </div>
        </div>

        <div class="bg-white rounded-[4px] border border-slate-200 p-6 space-y-4">
            <h2 class="text-sm font-bold uppercase tracking-wider text-[#062B59] pb-2 border-b border-slate-100">Features &amp; Specifications</h2>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Product Features (one per line)</label>
                <textarea name="features_text" rows="4" class="w-full rounded-[4px] border border-slate-300 px-3.5 py-2 text-sm">{{ old('features_text', $product->features->pluck('name')->implode("\n")) }}</textarea>
            </div>

            <div class="space-y-2">
                <label class="block text-xs font-semibold text-slate-600">Technical Specifications (Key / Value)</label>
                @php
                    $specs = $product->specifications->count() ? $product->specifications : collect([new \App\Models\ProductSpecification(['group_name' => 'General'])]);
                @endphp
                @foreach ($specs as $spec)
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                        <input type="text" name="spec_groups[]" value="{{ $spec->group_name }}" placeholder="Group" class="rounded-[4px] border border-slate-300 px-3 py-1.5 text-xs">
                        <input type="text" name="spec_keys[]" value="{{ $spec->spec_key }}" placeholder="Specification Name" class="rounded-[4px] border border-slate-300 px-3 py-1.5 text-xs">
                        <input type="text" name="spec_values[]" value="{{ $spec->spec_value }}" placeholder="Value" class="rounded-[4px] border border-slate-300 px-3 py-1.5 text-xs">
                    </div>
                @endforeach
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                    <input type="text" name="spec_groups[]" value="General" placeholder="Group" class="rounded-[4px] border border-slate-300 px-3 py-1.5 text-xs">
                    <input type="text" name="spec_keys[]" value="" placeholder="Add new spec key..." class="rounded-[4px] border border-slate-300 px-3 py-1.5 text-xs">
                    <input type="text" name="spec_values[]" value="" placeholder="Add new spec value..." class="rounded-[4px] border border-slate-300 px-3 py-1.5 text-xs">
                </div>
            </div>
        </div>

        <div class="bg-white rounded-[4px] border border-slate-200 p-6 space-y-4">
            <h2 class="text-sm font-bold uppercase tracking-wider text-[#062B59] pb-2 border-b border-slate-100">SEO Metadata</h2>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">SEO Title</label>
                <input type="text" name="seo_title" value="{{ old('seo_title', $product->seo_title) }}" class="w-full rounded-[4px] border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">SEO Description</label>
                <textarea name="seo_description" rows="2" class="w-full rounded-[4px] border border-slate-300 px-3.5 py-2 text-sm">{{ old('seo_description', $product->seo_description) }}</textarea>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Canonical URL (optional)</label>
                    <input type="url" name="canonical_url" value="{{ old('canonical_url', $product->canonical_url) }}" placeholder="https://roboticindia29.com/products/..." class="w-full rounded-[4px] border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Open Graph Image Path (optional)</label>
                    <input type="text" name="og_image" value="{{ old('og_image', $product->og_image) }}" placeholder="images/products/..." class="w-full rounded-[4px] border border-slate-300 px-3.5 py-2 text-sm">
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="rounded-[4px] bg-[#062B59] hover:bg-[#0757A6] text-white px-6 py-2.5 text-sm font-semibold cursor-pointer">
                {{ $isEdit ? 'Save Changes' : 'Create Product' }}
            </button>
            <a href="{{ route('admin.products.index') }}" class="text-sm text-slate-600 hover:underline">Cancel</a>
        </div>
    </form>
@endcomponent
