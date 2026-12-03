<?php

namespace Tests\Feature;

use App\Mail\AdminEnquiryNotificationMail;
use App\Mail\AdminTestMail;
use App\Mail\CustomerEnquiryAcknowledgementMail;
use App\Models\Enquiry;
use App\Models\Product;
use App\Models\Role;
use App\Models\SeoPage;
use App\Models\User;
use Database\Seeders\CmsSeeder;
use Database\Seeders\ProductCatalogSeeder;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\SeoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class Phase5SeoAndEmailTest extends TestCase
{
    use RefreshDatabase;

    private User $superAdmin;

    private User $salesManager;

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
        $salesRole = Role::where('slug', 'sales-manager')->firstOrFail();

        $this->superAdmin = User::factory()->create(['is_active' => true]);
        $this->superAdmin->roles()->attach($superRole);

        $this->salesManager = User::factory()->create(['is_active' => true]);
        $this->salesManager->roles()->attach($salesRole);
    }

    public function test_global_seo_settings_and_robots_txt_output(): void
    {
        $this->actingAs($this->superAdmin)
            ->put(route('admin.seo.global.update'), [
                'settings' => [
                    'seo_google_verification' => 'verify-token-123',
                    'seo_robots_txt' => "User-agent: *\nDisallow: /admin\nSitemap: https://roboticindia29.com/sitemap.xml",
                ],
            ])
            ->assertRedirect(route('admin.seo.index'));

        $this->get('/')
            ->assertOk()
            ->assertSee('google-site-verification', false)
            ->assertSee('verify-token-123', false)
            ->assertSee('rel="canonical"', false)
            ->assertSee('property="og:title"', false)
            ->assertSee('name="twitter:card"', false)
            ->assertSee('"@type":"Organization"', false);

        $this->get(route('robots'))
            ->assertOk()
            ->assertHeader('Content-Type', 'text/plain; charset=utf-8')
            ->assertSee('Disallow: /admin', false);
    }

    public function test_page_wise_seo_and_sitemap_respect_indexable_flag(): void
    {
        $aboutSeo = SeoPage::where('page_key', 'about')->firstOrFail();

        $this->actingAs($this->superAdmin)
            ->put(route('admin.seo.pages.update', $aboutSeo), [
                'meta_title' => 'About ROBOTIC INDIA Chimneys',
                'meta_description' => 'Updated about meta description.',
                'canonical_url' => 'https://roboticindia29.com/about-us',
                'is_indexable' => '0',
            ])
            ->assertRedirect(route('admin.seo.index'));

        $this->get(route('about'))
            ->assertOk()
            ->assertSee('noindex, nofollow', false);

        $sitemap = $this->get(route('sitemap'))->assertOk()->getContent();
        $this->assertStringNotContainsString(route('about'), $sitemap);
        $this->assertStringContainsString('robotic-galaxy', $sitemap);
        $this->assertStringNotContainsString('/journal', $sitemap);
        $this->assertStringNotContainsString('/faq', $sitemap);
        $this->assertStringNotContainsString('/iso-certification', $sitemap);
    }

    public function test_product_seo_metadata_and_json_ld_render(): void
    {
        $galaxy = Product::where('slug', 'robotic-galaxy')->firstOrFail();
        $galaxy->update([
            'seo_title' => 'GALAXY Chimney Custom SEO Title',
            'seo_description' => 'Custom GALAXY SEO description.',
            'canonical_url' => 'https://roboticindia29.com/products/robotic-galaxy',
        ]);

        $this->get(route('products.show', 'robotic-galaxy'))
            ->assertOk()
            ->assertSee('GALAXY Chimney Custom SEO Title', false)
            ->assertSee('https://roboticindia29.com/products/robotic-galaxy', false)
            ->assertSee('"@type":"Product"', false);
    }

    public function test_rbac_blocks_unauthorized_seo_and_email_settings_access(): void
    {
        $this->actingAs($this->salesManager)->get(route('admin.seo.index'))->assertForbidden();
        $this->actingAs($this->salesManager)->get(route('admin.email-settings.index'))->assertForbidden();
    }

    public function test_enquiry_queues_admin_and_customer_emails_and_handles_failure(): void
    {
        Mail::fake();

        $this->post(route('forms.contact'), [
            'name' => 'Ananya Roy',
            'mobile' => '9876543210',
            'email' => 'ananya@example.com',
            'subject' => 'GALAXY Enquiry',
            'message' => 'Please send brochure.',
            'consent' => '1',
        ])->assertSessionHas('contact_success');

        Mail::assertQueued(AdminEnquiryNotificationMail::class);
        Mail::assertQueued(CustomerEnquiryAcknowledgementMail::class);

        $enquiry = Enquiry::firstOrFail();
        $customerHtml = (new CustomerEnquiryAcknowledgementMail($enquiry))->render();
        $this->assertStringContainsString($enquiry->enquiry_code, $customerHtml);
        $this->assertStringNotContainsString('admin_notes', $customerHtml);
    }

    public function test_email_failure_does_not_block_enquiry_submission(): void
    {
        Mail::shouldReceive('to')->andThrow(new \RuntimeException('SMTP connection refused'));

        $this->post(route('forms.contact'), [
            'name' => 'Resilient User',
            'mobile' => '9876543211',
            'email' => 'resilient@example.com',
            'subject' => 'Test Subject',
            'message' => 'Testing mail resilience.',
            'consent' => '1',
        ])->assertSessionHas('contact_success');

        $this->assertDatabaseHas('enquiries', ['customer_name' => 'Resilient User']);
    }

    public function test_admin_test_email_and_smtp_secret_protection(): void
    {
        config(['mail.mailers.smtp.password' => 'SuperSecretSmtpPass999']);

        $response = $this->actingAs($this->superAdmin)->get(route('admin.email-settings.index'));
        $response->assertOk();
        $response->assertDontSee('SuperSecretSmtpPass999');

        Mail::fake();

        $this->actingAs($this->superAdmin)
            ->post(route('admin.email-settings.test'), ['test_recipient' => 'admin@roboticindia29.com'])
            ->assertRedirect(route('admin.email-settings.index'))
            ->assertSessionHas('success');

        Mail::assertSent(AdminTestMail::class);
    }
}
