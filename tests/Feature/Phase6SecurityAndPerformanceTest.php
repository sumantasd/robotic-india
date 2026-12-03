<?php

namespace Tests\Feature;

use App\Mail\AdminEnquiryNotificationMail;
use App\Mail\CustomerEnquiryAcknowledgementMail;
use App\Models\Enquiry;
use App\Models\Product;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\CmsSeeder;
use Database\Seeders\ProductCatalogSeeder;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\SeoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class Phase6SecurityAndPerformanceTest extends TestCase
{
    use RefreshDatabase;

    private User $superAdmin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([
            RolePermissionSeeder::class,
            ProductCatalogSeeder::class,
            CmsSeeder::class,
            SeoSeeder::class,
        ]);

        $superRole = Role::where('slug', 'super-admin')->firstOrFail();
        $this->superAdmin = User::factory()->create(['is_active' => true]);
        $this->superAdmin->roles()->attach($superRole);
    }

    public function test_security_headers_are_present_on_public_and_admin_responses(): void
    {
        $public = $this->get('/');
        $public->assertOk();
        $public->assertHeader('X-Content-Type-Options', 'nosniff');
        $public->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $public->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $public->assertHeader('Content-Security-Policy');

        $admin = $this->actingAs($this->superAdmin)->get('/admin');
        $admin->assertOk();
        $admin->assertHeader('X-Content-Type-Options', 'nosniff');
        $admin->assertHeader('X-Frame-Options', 'SAMEORIGIN');
    }

    public function test_public_catalog_and_seo_cache_populate_and_invalidate_on_admin_update(): void
    {
        Cache::flush();

        $this->get('/')->assertOk();
        $this->assertTrue(Cache::has('robotic.products'));
        $this->assertTrue(Cache::has('robotic.hero_slides'));
        $this->assertTrue(Cache::has('robotic.seo_settings'));

        $galaxy = Product::where('slug', 'robotic-galaxy')->firstOrFail();
        $this->actingAs($this->superAdmin)->put(route('admin.products.update', $galaxy), [
            'product_category_id' => $galaxy->product_category_id,
            'name' => 'ROBOTIC GALAXY',
            'short_description' => 'Cache invalidation verified.',
            'is_active' => '1',
            'is_featured' => '1',
        ])->assertRedirect(route('admin.products.index'));

        $this->assertFalse(Cache::has('robotic.products'));

        $this->get('/')->assertOk()->assertSeeText('Cache invalidation verified.');
        $this->assertTrue(Cache::has('robotic.products'));
    }

    public function test_seo_metadata_strips_xss_scripts(): void
    {
        $this->actingAs($this->superAdmin)->put(route('admin.seo.global.update'), [
            'settings' => [
                'seo_default_keywords' => '<script>alert(1)</script>Kitchen Chimneys',
            ],
        ])->assertRedirect(route('admin.seo.index'));

        $response = $this->get('/')->assertOk();
        $response->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_end_to_end_customer_journey_from_homepage_to_product_enquiry(): void
    {
        Mail::fake();

        $this->get(route('home'))->assertOk()->assertSeeText('ROBOTIC GALAXY');
        $this->get(route('products.category', 'kitchen-chimneys'))->assertOk()->assertSeeText('ROBOTIC NEXON');

        $galaxy = Product::where('slug', 'robotic-galaxy')->firstOrFail();
        $this->get(route('products.show', $galaxy->slug))->assertOk()->assertSeeText($galaxy->name);

        $this->post(route('forms.contact'), [
            'name' => 'E2E Customer',
            'mobile' => '9876543210',
            'email' => 'e2e@example.com',
            'city' => 'Kolkata',
            'product_id' => $galaxy->id,
            'product_reference' => $galaxy->name,
            'enquiry_type' => Enquiry::TYPE_INDIVIDUAL_PRODUCT,
            'subject' => 'E2E GALAXY Enquiry',
            'message' => 'Testing full end-to-end journey.',
            'consent' => '1',
        ])->assertSessionHas('contact_success');

        $this->assertDatabaseHas('enquiries', [
            'customer_name' => 'E2E Customer',
            'product_id' => $galaxy->id,
            'enquiry_type' => Enquiry::TYPE_INDIVIDUAL_PRODUCT,
        ]);

        Mail::assertQueued(AdminEnquiryNotificationMail::class);
        Mail::assertQueued(CustomerEnquiryAcknowledgementMail::class);
    }
}
