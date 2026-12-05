<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Media;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductVariant;
use App\Services\FrontendCatalogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::with('category')->ordered();

        if ($search = $request->string('search')->trim()->toString()) {
            $query->where(function ($q) use ($search): void {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('model_number', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->string('status')->toString() === 'active');
        }

        $products = $query->paginate(15)->withQueryString();

        return view('admin.products.index', compact('products'));
    }

    public function create(): View
    {
        return view('admin.products.form', [
            'product' => new Product(['is_active' => true, 'is_featured' => true, 'display_order' => 1]),
            'categories' => ProductCategory::ordered()->get(),
            'mediaItems' => Media::latest()->limit(24)->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateProduct($request);

        $product = DB::transaction(function () use ($request, $data): Product {
            if ($request->hasFile('main_image_file')) {
                $path = $request->file('main_image_file')->store('products', 'public');
                $data['main_image'] = 'storage/'.$path;
                $data['main_image_fallback'] = 'storage/'.$path;
            }

            $product = Product::create($data);
            $this->syncRelations($request, $product);

            return $product;
        });

        FrontendCatalogService::clearCache();
        ActivityLog::record('product.created', 'Created product: '.$product->name, $product);

        return redirect()->route('admin.products.index')->with('success', 'Product created successfully.');
    }

    public function show(Product $product): View
    {
        $product->load(['category', 'images', 'features', 'specifications', 'variants']);

        return view('admin.products.show', compact('product'));
    }

    public function edit(Product $product): View
    {
        $product->load(['images', 'features', 'specifications', 'variants']);

        return view('admin.products.form', [
            'product' => $product,
            'categories' => ProductCategory::ordered()->get(),
            'mediaItems' => Media::latest()->limit(24)->get(),
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $this->validateProduct($request, $product->id);

        DB::transaction(function () use ($request, $product, $data): void {
            if ($request->hasFile('main_image_file')) {
                $path = $request->file('main_image_file')->store('products', 'public');
                $data['main_image'] = 'storage/'.$path;
                $data['main_image_fallback'] = 'storage/'.$path;
            }

            $product->update($data);
            $this->syncRelations($request, $product);
        });

        FrontendCatalogService::clearCache();
        ActivityLog::record('product.updated', 'Updated product: '.$product->name, $product);

        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $name = $product->name;
        $product->delete();
        FrontendCatalogService::clearCache();

        ActivityLog::record('product.deleted', 'Deleted product: '.$name);

        return redirect()->route('admin.products.index')->with('success', 'Product deleted successfully.');
    }

    private function validateProduct(Request $request, ?int $ignoreId = null): array
    {
        $validated = $request->validate([
            'product_category_id' => ['required', 'integer', 'exists:product_categories,id'],
            'name' => ['required', 'string', 'max:160'],
            'slug' => ['nullable', 'string', 'max:160', Rule::unique('products', 'slug')->ignore($ignoreId)],
            'model_number' => ['nullable', 'string', 'max:100'],
            'mrp' => ['nullable', 'numeric', 'min:0', 'max:9999999'],
            'sale_price' => ['nullable', 'numeric', 'min:0', 'max:9999999'],
            'discount_percent' => ['nullable', 'integer', 'min:0', 'max:99'],
            'short_description' => ['nullable', 'string', 'max:1000'],
            'full_description' => ['nullable', 'string', 'max:5000'],
            'main_image' => ['nullable', 'string', 'max:255'],
            'main_image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'gallery_files.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'available_sizes' => ['nullable', 'string', 'max:255'],
            'warranty_info' => ['nullable', 'string', 'max:1000'],
            'installation_info' => ['nullable', 'string', 'max:1000'],
            'reference_note' => ['nullable', 'string', 'max:1000'],
            'display_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'seo_title' => ['nullable', 'string', 'max:255'],
            'seo_description' => ['nullable', 'string', 'max:500'],
            'canonical_url' => ['nullable', 'url', 'max:255'],
            'og_image' => ['nullable', 'string', 'max:255'],
        ]);

        $validated['slug'] = ($validated['slug'] ?? null) ?: Str::slug($validated['name']);
        $validated['discount_percent'] = $validated['discount_percent'] ?? 25;
        if (isset($validated['mrp']) && $validated['mrp'] !== null && ($validated['sale_price'] ?? null) === null && (int) $validated['discount_percent'] > 0) {
            $validated['sale_price'] = ProductVariant::calculateSalePrice((float) $validated['mrp'], (int) $validated['discount_percent']);
        }
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_active'] = $request->boolean('is_active');
        $validated['display_order'] = $validated['display_order'] ?? 0;
        unset($validated['main_image_file'], $validated['gallery_files']);

        return $validated;
    }

    private function syncRelations(Request $request, Product $product): void
    {
        if ($request->has('variant_sizes') && $request->has('variant_mrps')) {
            $product->variants()->delete();
            $sizes = $request->input('variant_sizes', []);
            $names = $request->input('variant_names', []);
            $mrps = $request->input('variant_mrps', []);
            $discounts = $request->input('variant_discounts', []);
            $sales = $request->input('variant_sales', []);
            $order = 1;
            foreach ($sizes as $idx => $size) {
                $sizeLabel = trim((string) $size);
                $mrpRaw = $mrps[$idx] ?? null;
                if ($sizeLabel !== '' && is_numeric($mrpRaw)) {
                    $mrp = (float) $mrpRaw;
                    $discount = isset($discounts[$idx]) && is_numeric($discounts[$idx])
                        ? (int) $discounts[$idx]
                        : (int) ($product->discount_percent ?? 25);
                    $sale = isset($sales[$idx]) && is_numeric($sales[$idx])
                        ? (float) $sales[$idx]
                        : ProductVariant::calculateSalePrice($mrp, $discount);

                    $product->variants()->create([
                        'size_label' => mb_substr($sizeLabel, 0, 40),
                        'variant_name' => trim((string) ($names[$idx] ?? '')) ?: null,
                        'mrp' => $mrp,
                        'sale_price' => $sale,
                        'discount_percent' => max(0, min(99, $discount)),
                        'display_order' => $order++,
                        'is_active' => true,
                    ]);
                }
            }
        }

        if ($request->has('features_text')) {
            $product->features()->delete();
            $lines = preg_split('/\r\n|\r|\n/', (string) $request->input('features_text')) ?: [];
            $order = 1;
            foreach ($lines as $line) {
                $trimmed = trim($line);
                if ($trimmed !== '') {
                    $product->features()->create([
                        'name' => mb_substr($trimmed, 0, 120),
                        'is_highlight' => $order <= 3,
                        'display_order' => $order++,
                    ]);
                }
            }
        }

        if ($request->has('spec_keys') && $request->has('spec_values')) {
            $product->specifications()->delete();
            $keys = $request->input('spec_keys', []);
            $vals = $request->input('spec_values', []);
            $groups = $request->input('spec_groups', []);
            $order = 1;
            foreach ($keys as $idx => $key) {
                $k = trim((string) $key);
                $v = trim((string) ($vals[$idx] ?? ''));
                if ($k !== '' && $v !== '') {
                    $product->specifications()->create([
                        'group_name' => trim((string) ($groups[$idx] ?? 'General')) ?: 'General',
                        'spec_key' => mb_substr($k, 0, 120),
                        'spec_value' => mb_substr($v, 0, 255),
                        'display_order' => $order++,
                    ]);
                }
            }
        }

        if ($request->hasFile('gallery_files')) {
            $nextOrder = ($product->images()->max('display_order') ?? 0) + 1;
            foreach ($request->file('gallery_files') as $file) {
                $path = $file->store('products/gallery', 'public');
                $product->images()->create([
                    'image_path' => 'storage/'.$path,
                    'alt_text' => $product->name,
                    'display_order' => $nextOrder++,
                    'is_primary' => false,
                ]);
            }
        }
    }
}
