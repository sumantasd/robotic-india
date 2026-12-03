<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\FrontendCatalogService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function __construct(private readonly FrontendCatalogService $catalog) {}

    public function index(Request $request): View
    {
        $selectedCategory = $request->query('category');
        $blogs = collect($this->catalog->demoBlogs());

        if ($selectedCategory) {
            $blogs = $blogs->where('category', $selectedCategory);
        }

        $categories = collect($this->catalog->demoBlogs())
            ->pluck('category')
            ->unique()
            ->values()
            ->all();

        return view('frontend.blog.index', [
            'blogs' => $blogs->values()->all(),
            'categories' => $categories,
            'selectedCategory' => $selectedCategory,
        ]);
    }

    public function show(string $slug): View
    {
        $blog = $this->catalog->findDemoBlog($slug);
        abort_if(! $blog, 404);

        $related = collect($this->catalog->demoBlogs())
            ->where('slug', '!=', $slug)
            ->take(2)
            ->values()
            ->all();

        return view('frontend.blog.show', [
            'blog' => $blog,
            'related' => $related,
        ]);
    }
}
