<?php

namespace Tests\Feature;

use App\Services\FrontendCatalogService;
use Database\Seeders\ProductCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicFrontendRoutesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ProductCatalogSeeder::class);
    }
    public function test_homepage_renders_kitchen_chimneys_exclusively(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSeeText('EXCLUSIVE KITCHEN CHIMNEYS');
        $response->assertSeeText('POWERFUL PERFORMANCE.');
        $response->assertSeeText('SMARTER KITCHENS.');
        $response->assertSeeText('EXPLORE GALAXY');
        $response->assertSeeText('DESIGNED FOR MODERN KITCHENS');
        $response->assertSeeText('ELEVATE YOUR');
        $response->assertSeeText('KITCHEN EXPERIENCE.');
        $response->assertSeeText('EXPLORE NEXON');
        $response->assertSeeText('ROBOTIC INDIA COLLECTION');
        $response->assertSeeText('SMART DESIGN.');
        $response->assertSeeText('EVERYDAY COMFORT.');
        $response->assertSeeText('EXPLORE PRODUCT');
        $response->assertSeeText('MAKE AN ENQUIRY');
        $response->assertSee('robotic-galaxy-hero.webp', false);
        $response->assertSee('robotic-nexon-hero.webp', false);
        $response->assertSee('robotic-third-chimney-hero.webp', false);
        $response->assertSee('blog-chimney-guide.webp', false);
        $response->assertSee('blog-chimney-technology.webp', false);
        $response->assertSee('blog-quality-standards.webp', false);
        $response->assertSee('https://techgoogly.com', false);
        $response->assertSeeText('Developed By');
        $response->assertSeeText('Tech Googly');
        $response->assertDontSeeText('Proprietor: SAROJ SAMANTA.');
        $response->assertSeeText('OUR KITCHEN CHIMNEY COLLECTION');
        $response->assertSeeText('COMPARE OUR CHIMNEY MODELS');
        $response->assertSeeText('ROBOTIC GALAXY');
        $response->assertSeeText('ROBOTIC NEXON');
        $response->assertSeeText('GROW WITH ROBOTIC INDIA.');
        $response->assertSeeText("LET'S TALK GOOD KITCHENS.");

        $response->assertDontSeeText('Water Purifiers');
        $response->assertDontSeeText('Electric Rice Cookers');
        $response->assertDontSeeText('Induction Cooktops');
        $response->assertDontSeeText('Steam Irons');
    }

    public function test_all_public_corporate_pages_return_200(): void
    {
        $routes = [
            route('about') => 'SAROJ SAMANTA',
            route('technology') => 'Smart Appliance Technology',
            route('why-robotic') => 'Why Choose ROBOTIC INDIA',
            route('warranty-service') => 'Warranty & Service Support',
            route('dealer-enquiry') => 'BECOME A ROBOTIC INDIA DEALER.',
            route('customer-stories') => 'Customer Stories',
            route('faq') => 'Frequently Asked Questions',
            route('contact') => '99329 08036',
            route('iso-certification') => 'QMS0261971',
            route('privacy-policy') => 'Privacy Policy',
            route('terms-conditions') => 'Terms & Conditions',
            route('returns-policy') => 'Returns & Replacement Policy',
        ];

        foreach ($routes as $url => $expectedText) {
            $response = $this->get($url);
            $response->assertOk();
            $response->assertSeeText($expectedText);
        }
    }

    public function test_only_kitchen_chimneys_category_and_3_chimney_products_render(): void
    {
        $this->get(route('products.index'))->assertOk();

        $catalog = app(FrontendCatalogService::class);
        $categories = $catalog->categories();
        $products = $catalog->products();

        $this->assertCount(1, $categories);
        $this->assertSame('kitchen-chimneys', $categories[0]['slug']);
        $this->assertCount(3, $products);

        $this->get(route('products.category', 'kitchen-chimneys'))
            ->assertOk()
            ->assertSeeText('Kitchen Chimneys');

        $this->get(route('products.category', 'water-purifiers'))->assertNotFound();

        foreach ($products as $product) {
            $this->get(route('products.show', $product['slug']))
                ->assertOk()
                ->assertSeeText($product['name']);
        }

        $this->get('/products/non-existent-model')->assertNotFound();
    }

    public function test_blog_listing_detail_and_sitemap_render(): void
    {
        $this->get(route('blog.index'))
            ->assertOk()
            ->assertSeeText('ROBOTIC INDIA Journal');

        $this->get(route('blog.show', 'choosing-between-galaxy-and-nexon-kitchen-chimneys'))
            ->assertOk()
            ->assertSeeText('Choosing Between GALAXY and NEXON Kitchen Chimneys');

        $this->get('/journal/non-existent-post')->assertNotFound();

        $this->get(route('sitemap'))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=utf-8')
            ->assertSee('robotic-galaxy', false);
    }

    public function test_contact_dealer_and_newsletter_forms_validate_and_respond(): void
    {
        $this->post(route('forms.contact'), [
            'name' => 'Test User',
            'mobile' => '9876543210',
            'email' => 'test@example.com',
            'subject' => 'Chimney Enquiry',
            'message' => 'Looking for details.',
            'consent' => '1',
        ])->assertSessionHas('contact_success');

        $this->post(route('forms.dealer'), [
            'full_name' => 'Dealer Applicant',
            'mobile' => '9876543210',
            'email' => 'dealer@example.com',
            'business_name' => 'Demo Appliances',
            'business_type' => 'Retailer',
            'city' => 'Kolkata',
            'state' => 'West Bengal',
            'pin_code' => '700001',
            'consent' => '1',
        ])->assertSessionHas('dealer_success');

        $this->post(route('forms.newsletter'), [
            'newsletter_email' => 'reader@example.com',
        ])->assertSessionHas('newsletter_success');
    }

    public function test_footer_navigation_contains_only_approved_links(): void
    {
        $html = $this->get(route('home'))->assertOk()->getContent();
        $this->assertSame(1, preg_match('/<footer\b[^>]*>.*?<\/footer>/s', $html, $matches));
        $footerHtml = $matches[0];

        $this->assertStringContainsString('All Kitchen Chimneys', $footerHtml);
        $this->assertStringContainsString('ROBOTIC GALAXY', $footerHtml);
        $this->assertStringContainsString('ROBOTIC NEXON', $footerHtml);
        $this->assertStringContainsString('Product Enquiry', $footerHtml);

        $this->assertStringContainsString('About Us', $footerHtml);
        $this->assertStringContainsString('Technology', $footerHtml);
        $this->assertStringContainsString('Why Robotic', $footerHtml);
        $this->assertStringContainsString('Warranty &amp; Service', $footerHtml);
        $this->assertStringContainsString('Dealer Enquiry', $footerHtml);
        $this->assertStringContainsString('Customer Stories', $footerHtml);

        $this->assertStringNotContainsString(route('blog.index'), $footerHtml);
        $this->assertStringNotContainsString(route('faq'), $footerHtml);
        $this->assertStringNotContainsString(route('iso-certification'), $footerHtml);
    }
}
