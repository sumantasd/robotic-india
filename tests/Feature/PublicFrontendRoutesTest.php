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
        $response->assertSeeText('ROBOTIC INDIA KITCHEN CHIMNEYS');
        $response->assertSeeText('A Better Kitchen Begins');
        $response->assertSeeText('With a Better Chimney.');
        $response->assertSeeText('EXPLORE GALAXY');
        $response->assertSeeText('DESIGNED FOR MODERN KITCHENS');
        $response->assertSeeText('A Cleaner-Looking Kitchen.');
        $response->assertSeeText('A More Enjoyable Cooking Space.');
        $response->assertSeeText('EXPLORE NEXON');
        $response->assertSeeText('EXPLORE THE COLLECTION');
        $response->assertSeeText('Thoughtful Kitchen Chimney');
        $response->assertSeeText('Choices for Modern Homes.');
        $response->assertSeeText('VIEW ALL CHIMNEYS');
        $response->assertSeeText('ENQUIRE NOW');
        $response->assertSee('robotic-galaxy-hero.webp', false);
        $response->assertSee('robotic-nexon-hero.webp', false);
        $response->assertSee('robotic-third-chimney-hero.webp', false);
        $response->assertSee('https://techgoogly.com', false);
        $response->assertSeeText('Developed By');
        $response->assertSeeText('Tech Googly');
        $response->assertDontSeeText('Proprietor: SAROJ SAMANTA.');
        $response->assertSeeText('OUR PRODUCT COLLECTION');
        $response->assertSeeText('Explore Kitchen Chimneys by ROBOTIC INDIA.');
        $response->assertSeeText('ROBOTIC GALAXY');
        $response->assertSeeText('ROBOTIC NEXON');
        $response->assertSeeText('THE ROBOTIC INDIA DIFFERENCE');
        $response->assertSeeText('Planning Your Kitchen?');

        $response->assertDontSeeText('Water Purifiers');
        $response->assertDontSeeText('Electric Rice Cookers');
        $response->assertDontSeeText('Induction Cooktops');
        $response->assertDontSeeText('Steam Irons');
    }

    public function test_all_public_corporate_pages_return_200(): void
    {
        $routes = [
            route('about') => 'SAROJ SAMANTA',
            route('technology') => 'Understanding the Details Behind Your Kitchen Chimney.',
            route('why-robotic') => 'Choosing a Kitchen Chimney Should Feel Simple.',
            route('warranty-service') => 'Product Support Starts With Clear Information.',
            route('dealer-enquiry') => 'Explore a Business Association.',
            route('customer-stories') => 'Customer Stories',
            route('faq') => 'Frequently Asked Questions',
            route('contact') => '+91 76798 41259',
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

    public function test_only_kitchen_chimneys_category_and_5_chimney_products_render(): void
    {
        $this->get(route('products.index'))
            ->assertOk()
            ->assertSeeText('ROBOTIC SAFARY')
            ->assertSeeText('ROBOTIC NEXON')
            ->assertSeeText('ROBOTIC RIVA')
            ->assertSeeText('ROBOTIC GALAXY')
            ->assertSeeText('ROBOTIC LUXARY')
            ->assertSeeText('25% OFF')
            ->assertSee('banner-safary.webp', false)
            ->assertSee('banner-nexon.webp', false)
            ->assertSee('banner-riva.webp', false)
            ->assertSee('banner-galaxy.webp', false)
            ->assertSee('banner-luxary.webp', false)
            ->assertSee('aria-roledescription="carousel"', false)
            ->assertSee('grid-cols-2', false);

        $catalog = app(FrontendCatalogService::class);
        $categories = $catalog->categories();
        $products = $catalog->products();

        $this->assertCount(1, $categories);
        $this->assertSame('kitchen-chimneys', $categories[0]['slug']);
        $this->assertCount(5, $products);

        $this->get(route('products.category', 'kitchen-chimneys'))
            ->assertOk()
            ->assertSeeText('Kitchen Chimneys')
            ->assertSeeText('25% OFF');

        $this->get(route('products.category', 'water-purifiers'))->assertNotFound();

        foreach ($products as $product) {
            $this->assertNotEmpty($product['gallery']);
            $this->assertSame($product['image'], $product['gallery'][0]['src']);
            $srcs = array_column($product['gallery'], 'src');
            $this->assertSame(count($srcs), count(array_unique($srcs)), 'Gallery should not duplicate the primary banner.');

            $this->get(route('products.show', $product['slug']))
                ->assertOk()
                ->assertSeeText($product['name'])
                ->assertSeeText('25% OFF')
                ->assertSeeText($product['sale_price_formatted'])
                ->assertSee("activeSrc: '".asset($product['image'])."'", false);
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

    public function test_all_products_navigation_and_new_category_placeholders_render(): void
    {
        $html = $this->get(route('home'))->assertOk()->getContent();
        $this->assertSame(1, preg_match('/<header\b[^>]*>.*?<\/header>/s', $html, $matches));
        $headerHtml = $matches[0];

        $this->assertStringContainsString('All Products', $headerHtml);

        $kitchenPos = strpos($headerHtml, 'Kitchen Chimney');
        $roPos = strpos($headerHtml, 'RO Water Purifier');
        $cookTopPos = strpos($headerHtml, 'Cook Top');

        $this->assertNotFalse($kitchenPos);
        $this->assertNotFalse($roPos);
        $this->assertNotFalse($cookTopPos);
        $this->assertLessThan($roPos, $kitchenPos);
        $this->assertLessThan($cookTopPos, $roPos);

        // RO Water Purifier keeps Soon badge; Cook Top no longer has Soon badge
        $roToCookTopSegment = substr($headerHtml, $roPos, $cookTopPos - $roPos);
        $cookTopTailSegment = substr($headerHtml, $cookTopPos, 350);
        $this->assertStringContainsString('Soon', $roToCookTopSegment);
        $this->assertStringNotContainsString('Soon', $cookTopTailSegment);

        $this->get(route('categories.ro-water-purifier'))
            ->assertOk()
            ->assertSeeText('RO Water Purifier')
            ->assertSeeText('Coming Soon');

        $this->get(route('categories.cook-top'))
            ->assertOk()
            ->assertSeeText('Cook Top')
            ->assertSeeText('Coming Soon');
    }

    public function test_top_header_and_footer_render_contact_and_social_links(): void
    {
        $html = $this->get(route('home'))->assertOk()->getContent();

        $this->assertStringContainsString('tel:+917679841259', $html);
        $this->assertStringContainsString('+91 76798 41259', $html);
        $this->assertStringContainsString('tel:+919932908036', $html);
        $this->assertStringContainsString('+91 99329 08036', $html);
        $this->assertStringContainsString('mailto:roboticindia29@gmail.com', $html);
        $this->assertStringContainsString('https://www.facebook.com/profile.php?id=61594870197982', $html);
        $this->assertStringContainsString('https://www.instagram.com/robotic.2025847/', $html);
        $this->assertStringContainsString('Follow ROBOTIC INDIA on Facebook', $html);
        $this->assertStringContainsString('Follow ROBOTIC INDIA on Instagram', $html);

        $this->assertSame(1, preg_match('/<header\b[^>]*>.*?<\/header>/s', $html, $headerMatches));
        $headerHtml = $headerMatches[0];
        $allProductsPos = strpos($headerHtml, 'All Products');
        $homeAppliancesPos = strpos($headerHtml, 'Home Appliances');
        $technologyPos = strpos($headerHtml, 'Technology');

        $this->assertNotFalse($allProductsPos);
        $this->assertNotFalse($homeAppliancesPos);
        $this->assertNotFalse($technologyPos);
        $this->assertLessThan($homeAppliancesPos, $allProductsPos);
        $this->assertLessThan($technologyPos, $homeAppliancesPos);

        $this->assertSame(1, preg_match('/<footer\b[^>]*>.*?<\/footer>/s', $html, $footerMatches));
        $footerHtml = $footerMatches[0];
        $this->assertStringContainsString('tel:+917679841259', $footerHtml);
        $this->assertStringContainsString('tel:+919932908036', $footerHtml);
        $this->assertStringContainsString('mailto:roboticindia29@gmail.com', $footerHtml);
        $this->assertStringContainsString('https://www.facebook.com/profile.php?id=61594870197982', $footerHtml);
        $this->assertStringContainsString('https://www.instagram.com/robotic.2025847/', $footerHtml);
    }

    public function test_cook_top_product_renders_when_seeded(): void
    {
        $this->seed(\Database\Seeders\CookTopProductSeeder::class);

        $this->assertSame(6, \App\Models\Product::active()->count());

        $this->get(route('categories.cook-top'))
            ->assertOk()
            ->assertSeeText('ROBOTIC Two Burner Glass Top Gas Stove')
            ->assertSee('robotic-two-burner-glass-top-gas-stove.png', false);

        $this->get(route('products.category', 'cook-top'))
            ->assertOk()
            ->assertSeeText('ROBOTIC Two Burner Glass Top Gas Stove');

        $this->get(route('products.show', 'robotic-two-burner-glass-top-gas-stove'))
            ->assertOk()
            ->assertSeeText('ROBOTIC Two Burner Glass Top Gas Stove')
            ->assertSeeText('2BRN GLASS SMART')
            ->assertSeeText('₹5,353')
            ->assertSeeText('5.5 KG Approx.')
            ->assertSeeText('570 × 275 × 160 mm')
            ->assertSeeText('November 2026')
            ->assertSeeText('SAROD ENTERPRISES')
            ->assertSeeText('Premium black toughened glass top gas stove featuring two brass burners and a sleek, modern design.')
            ->assertSee('robotic-two-burner-glass-top-gas-stove.png', false)
            ->assertDontSeeText('25% OFF');
    }

    public function test_home_appliances_page_renders_brand_overview_without_product_details(): void
    {
        $html = $this->get(route('home-appliances'))
            ->assertOk()
            ->assertSeeText('Smart Solutions for Better Everyday Living')
            ->assertSeeText('Welcome to ROBOTIC INDIA')
            ->assertSeeText('Our Commitment to Better Living')
            ->assertSeeText('Quality First')
            ->assertSeeText('Thoughtful Innovation')
            ->assertSeeText('Customer Satisfaction')
            ->assertSeeText('Reliable Service')
            ->assertSeeText('Why Choose ROBOTIC INDIA?')
            ->assertSeeText('Making Everyday Living Better')
            ->getContent();

        $this->assertSame(1, preg_match('/<main\b[^>]*>.*?<\/main>/s', $html, $mainMatches));
        $mainHtml = $mainMatches[0];
        $this->assertStringNotContainsString('Kitchen Chimney', $mainHtml);
        $this->assertStringNotContainsString('RO Water Purifier', $mainHtml);
        $this->assertStringNotContainsString('Cook Top', $mainHtml);
        $this->assertStringNotContainsString('ROBOTIC GALAXY', $mainHtml);
        $this->assertStringNotContainsString('₹', $mainHtml);
    }
}
