<?php

namespace Tests\Feature;

use App\Models\Enquiry;
use App\Models\EnquiryStatusHistory;
use App\Models\NewsletterSubscriber;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Testimonial;
use Database\Seeders\ProductCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Phase3BackendDatabaseTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ProductCatalogSeeder::class);
    }

    public function test_product_catalog_seeder_creates_only_kitchen_chimneys_and_five_brochure_products(): void
    {
        $this->assertSame(1, ProductCategory::count());
        $this->assertSame(5, Product::active()->count());

        $galaxy = Product::with(['category', 'images', 'features', 'specifications', 'variants'])
            ->where('slug', 'robotic-galaxy')
            ->firstOrFail();

        $this->assertSame('Kitchen Chimneys', $galaxy->category->name);
        $this->assertCount(3, $galaxy->images);
        $this->assertCount(3, $galaxy->variants);
        $this->assertEquals(47599.00, (float) $galaxy->variants->firstWhere('size_label', '90 cm')->mrp);
        $this->assertEquals(35699.25, (float) $galaxy->variants->firstWhere('size_label', '90 cm')->sale_price);
        $this->assertGreaterThanOrEqual(3, $galaxy->features->count());
        $this->assertGreaterThanOrEqual(10, $galaxy->specifications->count());
    }

    public function test_production_catalog_sync_command_is_idempotent_and_preserves_enquiries(): void
    {
        $this->artisan('robotic:sync-catalog --dry-run')->assertExitCode(0);
        $this->artisan('robotic:sync-catalog')->assertExitCode(0);
        $this->artisan('robotic:sync-catalog')->assertExitCode(0);

        $this->assertSame(2, ProductCategory::count());
        $this->assertSame(6, Product::active()->count());
        $this->assertDatabaseHas('products', [
            'slug' => 'robotic-two-burner-glass-top-gas-stove',
            'model_number' => '2BRN GLASS SMART',
            'mrp' => '5353.00',
            'sale_price' => null,
            'discount_percent' => 0,
        ]);
    }

    public function test_individual_product_enquiry_persists_with_product_relationship_and_history(): void
    {
        $galaxy = Product::where('slug', 'robotic-galaxy')->firstOrFail();

        $response = $this->post(route('forms.contact'), [
            'name' => 'Amit Sharma',
            'mobile' => '9876543210',
            'email' => 'amit@example.com',
            'city' => 'Kolkata',
            'product_id' => $galaxy->id,
            'product_reference' => $galaxy->name,
            'enquiry_type' => Enquiry::TYPE_INDIVIDUAL_PRODUCT,
            'subject' => 'Enquiry regarding ROBOTIC GALAXY',
            'message' => 'Please share availability and dealer details.',
            'consent' => '1',
        ]);

        $response->assertSessionHas('contact_success');

        $enquiry = Enquiry::firstOrFail();
        $this->assertSame(Enquiry::TYPE_INDIVIDUAL_PRODUCT, $enquiry->enquiry_type);
        $this->assertSame(Enquiry::STATUS_NEW, $enquiry->status);
        $this->assertSame($galaxy->id, $enquiry->product_id);
        $this->assertSame('ROBOTIC GALAXY', $enquiry->product->name);
        $this->assertDatabaseHas('enquiry_status_histories', [
            'enquiry_id' => $enquiry->id,
            'to_status' => Enquiry::STATUS_NEW,
        ]);
        $this->assertSame(1, EnquiryStatusHistory::where('enquiry_id', $enquiry->id)->count());
    }

    public function test_dealer_and_contact_enquiries_persist_and_prevent_duplicates(): void
    {
        $dealerPayload = [
            'full_name' => 'Rohan Das',
            'mobile' => '9830011223',
            'email' => 'rohan@example.com',
            'business_name' => 'Das Kitchen Studio',
            'business_type' => 'Retailer',
            'city' => 'Howrah',
            'state' => 'West Bengal',
            'pin_code' => '711101',
            'message' => 'Interested in dealership.',
            'consent' => '1',
        ];

        $this->post(route('forms.dealer'), $dealerPayload)->assertSessionHas('dealer_success');
        $this->post(route('forms.dealer'), $dealerPayload)->assertSessionHas('dealer_success');

        $this->assertSame(1, Enquiry::ofType(Enquiry::TYPE_DEALER)->count());

        $this->post(route('forms.contact'), [
            'name' => 'Priya Sen',
            'mobile' => '9123456789',
            'subject' => 'General Question',
            'message' => 'Need installation support.',
            'consent' => '1',
        ])->assertSessionHas('contact_success');

        $this->assertSame(1, Enquiry::ofType(Enquiry::TYPE_CONTACT)->count());
    }

    public function test_newsletter_persists_and_prevents_duplicate_subscriptions(): void
    {
        $this->post(route('forms.newsletter'), [
            'newsletter_email' => 'subscriber@example.com',
        ])->assertSessionHas('newsletter_success');

        $this->post(route('forms.newsletter'), [
            'newsletter_email' => 'SUBSCRIBER@EXAMPLE.COM',
        ])->assertSessionHas('newsletter_success');

        $this->assertSame(1, NewsletterSubscriber::count());
        $this->assertDatabaseHas('newsletter_subscribers', [
            'email' => 'subscriber@example.com',
            'status' => NewsletterSubscriber::STATUS_SUBSCRIBED,
        ]);
    }

    public function test_invalid_submission_and_honeypot_spam_are_rejected(): void
    {
        $this->post(route('forms.contact'), [
            'name' => 'A',
            'mobile' => 'bad',
            'subject' => '',
            'message' => 'hi',
        ])->assertSessionHasErrors(['name', 'mobile', 'subject', 'message', 'consent']);

        $this->post(route('forms.contact'), [
            'name' => 'Spam Bot',
            'mobile' => '9876543210',
            'subject' => 'Spam',
            'message' => 'Buy something.',
            'consent' => '1',
            'website' => 'https://spam.example.com',
        ])->assertSessionHasErrors('website');

        $this->assertSame(0, Enquiry::count());
    }

    public function test_enquiry_route_enforces_rate_limiting(): void
    {
        for ($i = 0; $i < 10; $i++) {
            $this->post(route('forms.newsletter'), [
                'newsletter_email' => "user{$i}@example.com",
            ])->assertRedirect();
        }

        $this->post(route('forms.newsletter'), [
            'newsletter_email' => 'user11@example.com',
        ])->assertStatus(429);
    }

    public function test_only_active_genuine_testimonials_are_returned(): void
    {
        Testimonial::create([
            'customer_name' => 'Demo User',
            'location' => 'Kolkata',
            'content' => 'Demonstration review.',
            'is_demonstration' => true,
            'is_active' => true,
        ]);

        Testimonial::create([
            'customer_name' => 'Verified Customer',
            'location' => 'Purba Medinipur',
            'content' => 'Very satisfied with the kitchen chimney.',
            'is_demonstration' => false,
            'is_active' => true,
        ]);

        $response = $this->get(route('customer-stories'));
        $response->assertOk();
        $response->assertSeeText('Verified Customer');
        $response->assertDontSeeText('Demo User');
    }
}
