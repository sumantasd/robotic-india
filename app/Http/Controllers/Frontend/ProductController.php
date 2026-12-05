<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\FrontendCatalogService;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(private readonly FrontendCatalogService $catalog) {}

    public function index(): View
    {
        return view('frontend.products.index', [
            'categories' => $this->catalog->categories(),
            'products' => $this->catalog->productsByCategory('kitchen-chimneys'),
        ]);
    }

    public function category(string $slug): View
    {
        $category = $this->catalog->findCategory($slug);
        abort_if(! $category, 404);

        return view('frontend.products.category', [
            'category' => $category,
            'categories' => $this->catalog->categories(),
            'products' => $this->catalog->productsByCategory($slug),
        ]);
    }

    public function show(string $slug): View
    {
        $product = $this->catalog->findProduct($slug);
        abort_if(! $product, 404);

        $relatedProducts = collect($this->catalog->products())
            ->where('category_slug', $product['category_slug'])
            ->where('slug', '!=', $slug)
            ->take(3)
            ->values()
            ->all();

        return view('frontend.products.show', [
            'product' => $product,
            'relatedProducts' => $relatedProducts,
        ]);
    }
}
