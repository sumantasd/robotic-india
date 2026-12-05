<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\SeoPage;
use App\Models\WebsiteSetting;
use App\Services\FrontendCatalogService;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;

class PageController extends Controller
{
    public function __construct(private readonly FrontendCatalogService $catalog) {}

    public function home(): View
    {
        return view('frontend.pages.home', [
            'heroSlides' => $this->catalog->heroSlides(),
            'cmsSettings' => $this->catalog->settings(),
            'categories' => $this->catalog->categories(),
            'featuredProducts' => collect($this->catalog->products())->where('is_featured', true)->values()->all(),
            'technologies' => $this->catalog->technologies(),
            'testimonials' => $this->catalog->testimonials(),
            'faqs' => $this->catalog->faqs(),
            'latestBlogs' => $this->catalog->demoBlogs(),
        ]);
    }

    public function about(): View
    {
        return view('frontend.pages.about', [
            'categories' => $this->catalog->categories(),
        ]);
    }

    public function homeAppliances(): View
    {
        return view('frontend.pages.home-appliances', [
            'categories' => $this->catalog->categories(),
        ]);
    }

    public function technology(): View
    {
        return view('frontend.pages.technology', [
            'technologies' => $this->catalog->technologies(),
            'products' => $this->catalog->products(),
        ]);
    }

    public function whyRobotic(): View
    {
        return view('frontend.pages.why-robotic', [
            'categories' => $this->catalog->categories(),
            'products' => $this->catalog->products(),
        ]);
    }

    public function warrantyService(): View
    {
        return view('frontend.pages.warranty-service');
    }

    public function dealerEnquiry(): View
    {
        return view('frontend.pages.dealer-enquiry', [
            'categories' => $this->catalog->categories(),
        ]);
    }

    public function customerStories(): View
    {
        return view('frontend.pages.customer-stories', [
            'testimonials' => $this->catalog->testimonials(),
        ]);
    }

    public function faq(): View
    {
        return view('frontend.pages.faq', [
            'faqs' => $this->catalog->faqs(),
        ]);
    }

    public function contact(): View
    {
        return view('frontend.pages.contact');
    }

    public function isoCertification(): View
    {
        return view('frontend.pages.iso-certification');
    }

    public function privacyPolicy(): View
    {
        return view('frontend.pages.privacy-policy');
    }

    public function termsConditions(): View
    {
        return view('frontend.pages.terms-conditions');
    }

    public function returnsPolicy(): View
    {
        return view('frontend.pages.returns-policy');
    }

    public function roWaterPurifier(): View
    {
        return view('frontend.pages.ro-water-purifier');
    }

    public function cookTop(): View
    {
        return view('frontend.pages.cook-top', [
            'products' => $this->catalog->productsByCategory('cook-top'),
        ]);
    }

    public function sitemap(): Response
    {
        $enabled = WebsiteSetting::getValue('seo_sitemap_enabled', '1');
        abort_if($enabled === '0', 404);

        $urls = [];

        $indexablePages = SeoPage::where('is_indexable', true)->get();
        foreach ($indexablePages as $page) {
            if (Route::has($page->route_name)) {
                $urls[] = route($page->route_name);
            }
        }

        $urls[] = route('products.index');
        $urls[] = route('products.category', 'kitchen-chimneys');

        foreach (Product::active()->ordered()->get() as $product) {
            $urls[] = route('products.show', $product->slug);
        }

        return response()
            ->view('frontend.partials.sitemap-xml', ['urls' => array_values(array_unique($urls))])
            ->header('Content-Type', 'application/xml; charset=utf-8');
    }

    public function robots(): Response
    {
        $content = WebsiteSetting::getValue('seo_robots_txt')
            ?: "User-agent: *\nDisallow: /admin\nDisallow: /admin/*\n\nSitemap: ".url('/sitemap.xml');

        return response($content, 200, ['Content-Type' => 'text/plain; charset=utf-8']);
    }
}
