<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Enquiry;
use App\Models\HeroSlide;
use App\Models\Media;
use App\Models\NewsletterSubscriber;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Role;
use App\Models\Testimonial;
use App\Models\User;
use Database\Seeders\CmsSeeder;
use Database\Seeders\ProductCatalogSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class Phase4AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    private User $superAdmin;

    private User $editor;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([
            RolePermissionSeeder::class,
            ProductCatalogSeeder::class,
            CmsSeeder::class,
        ]);

        $superRole = Role::where('slug', 'super-admin')->firstOrFail();
        $editorRole = Role::where('slug', 'editor')->firstOrFail();

        $this->superAdmin = User::factory()->create(['is_active' => true]);
        $this->superAdmin->roles()->attach($superRole);

        $this->editor = User::factory()->create(['is_active' => true]);
        $this->editor->roles()->attach($editorRole);
    }

    public function test_dashboard_displays_real_metrics_and_enforces_auth(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));

        $this->actingAs($this->superAdmin)
            ->get('/admin')
            ->assertOk()
            ->assertSeeText('Total Products')
            ->assertSeeText('Quick Actions');
    }

    public function test_product_crud_and_permission_restrictions(): void
    {
        $this->actingAs($this->editor)
            ->get(route('admin.products.index'))
            ->assertForbidden();

        $category = ProductCategory::firstOrFail();

        $this->actingAs($this->superAdmin)
            ->post(route('admin.products.store'), [
                'product_category_id' => $category->id,
                'name' => 'ROBOTIC TEST CHIMNEY',
                'model_number' => 'TEST-01',
                'short_description' => 'Test summary.',
                'display_order' => 4,
                'is_active' => '1',
                'features_text' => "Feature A\nFeature B",
                'spec_groups' => ['General'],
                'spec_keys' => ['Category'],
                'spec_values' => ['Kitchen Chimneys'],
            ])
            ->assertRedirect(route('admin.products.index'));

        $product = Product::where('name', 'ROBOTIC TEST CHIMNEY')->firstOrFail();
        $this->assertSame(2, $product->features()->count());
        $this->assertSame(1, $product->specifications()->count());

        $this->actingAs($this->superAdmin)
            ->put(route('admin.products.update', $product), [
                'product_category_id' => $category->id,
                'name' => 'ROBOTIC TEST UPDATED',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseHas('products', ['id' => $product->id, 'name' => 'ROBOTIC TEST UPDATED']);

        $this->actingAs($this->superAdmin)
            ->delete(route('admin.products.destroy', $product))
            ->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_category_crud_and_non_empty_delete_guard(): void
    {
        $existing = ProductCategory::where('slug', 'kitchen-chimneys')->firstOrFail();

        $this->actingAs($this->superAdmin)
            ->delete(route('admin.categories.destroy', $existing))
            ->assertSessionHas('error');

        $this->actingAs($this->superAdmin)
            ->post(route('admin.categories.store'), [
                'name' => 'Built-in Chimneys',
                'display_order' => 2,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.categories.index'));

        $created = ProductCategory::where('slug', 'built-in-chimneys')->firstOrFail();

        $this->actingAs($this->superAdmin)
            ->delete(route('admin.categories.destroy', $created))
            ->assertRedirect(route('admin.categories.index'));
    }

    public function test_enquiry_crm_filtering_status_assignment_notes_and_csv(): void
    {
        $enquiry = Enquiry::create([
            'enquiry_code' => 'ENQ-TEST-001',
            'enquiry_type' => Enquiry::TYPE_DEALER,
            'customer_name' => 'Vikram Roy',
            'phone' => '9876543210',
            'email' => 'vikram@example.com',
            'status' => Enquiry::STATUS_NEW,
        ]);

        $this->actingAs($this->superAdmin)
            ->get(route('admin.enquiries.index', ['search' => 'Vikram', 'type' => Enquiry::TYPE_DEALER]))
            ->assertOk()
            ->assertSeeText('ENQ-TEST-001');

        $this->actingAs($this->superAdmin)
            ->put(route('admin.enquiries.update', $enquiry), [
                'status' => Enquiry::STATUS_IN_PROGRESS,
                'assigned_user_id' => $this->superAdmin->id,
                'follow_up_date' => now()->addDays(2)->format('Y-m-d'),
                'follow_up_reminder' => 'Call at 3 PM',
                'remarks' => 'Qualified lead',
            ])
            ->assertRedirect(route('admin.enquiries.show', $enquiry));

        $this->assertDatabaseHas('enquiries', [
            'id' => $enquiry->id,
            'status' => Enquiry::STATUS_IN_PROGRESS,
            'assigned_user_id' => $this->superAdmin->id,
        ]);
        $this->assertDatabaseHas('enquiry_status_histories', [
            'enquiry_id' => $enquiry->id,
            'to_status' => Enquiry::STATUS_IN_PROGRESS,
        ]);

        $this->actingAs($this->superAdmin)
            ->post(route('admin.enquiries.notes.store', $enquiry), ['note' => 'Discussed territory.'])
            ->assertRedirect(route('admin.enquiries.show', $enquiry));

        $this->assertDatabaseHas('enquiry_notes', ['enquiry_id' => $enquiry->id, 'note' => 'Discussed territory.']);

        $this->actingAs($this->superAdmin)
            ->get(route('admin.enquiries.export'))
            ->assertOk();
    }

    public function test_media_upload_validation_and_safe_deletion(): void
    {
        Storage::fake('public');

        $this->actingAs($this->superAdmin)
            ->post(route('admin.media.store'), [
                'file' => UploadedFile::fake()->create('malware.php', 10, 'application/x-php'),
            ])
            ->assertSessionHasErrors('file');

        $this->actingAs($this->superAdmin)
            ->post(route('admin.media.store'), [
                'file' => UploadedFile::fake()->image('chimney.png', 400, 300),
                'title' => 'Chimney Shot',
                'folder' => 'chimneys',
            ])
            ->assertRedirect(route('admin.media.index'));

        $media = Media::firstOrFail();
        Storage::disk('public')->assertExists($media->file_path);

        // Reference it on a product -> should block deletion
        $product = Product::firstOrFail();
        $product->update(['main_image' => 'storage/'.$media->file_path]);

        $this->actingAs($this->superAdmin)
            ->delete(route('admin.media.destroy', $media))
            ->assertSessionHas('error');

        // Unreference -> allow deletion
        $product->update(['main_image' => 'images/products/robotic-galaxy.webp']);

        $this->actingAs($this->superAdmin)
            ->delete(route('admin.media.destroy', $media))
            ->assertRedirect(route('admin.media.index'));

        $this->assertDatabaseMissing('media', ['id' => $media->id]);
    }

    public function test_cms_slide_and_settings_update_reflect_on_homepage(): void
    {
        $slide = HeroSlide::firstOrFail();

        $this->actingAs($this->superAdmin)
            ->put(route('admin.cms.slides.update', $slide), [
                'product_id' => $slide->product_id,
                'eyebrow' => 'UPDATED EYEBROW',
                'title' => 'UPDATED TITLE.',
                'highlight' => 'UPDATED GOLD.',
                'description' => 'Updated description.',
                'cta_label' => 'EXPLORE GALAXY',
                'secondary_cta_label' => 'MAKE AN ENQUIRY',
                'desktop_image' => $slide->desktop_image,
                'mobile_image' => $slide->mobile_image,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.cms.index'));

        $this->get('/')->assertOk()->assertSeeText('UPDATED EYEBROW');
    }

    public function test_testimonials_newsletter_users_and_rbac_protections(): void
    {
        $this->actingAs($this->superAdmin)
            ->post(route('admin.testimonials.store'), [
                'customer_name' => 'Suman Ghosh',
                'location' => 'Kolkata',
                'content' => 'Great chimney design.',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.testimonials.index'));

        $this->assertDatabaseHas('testimonials', ['customer_name' => 'Suman Ghosh']);

        $sub = NewsletterSubscriber::create([
            'email' => 'news@example.com',
            'status' => NewsletterSubscriber::STATUS_SUBSCRIBED,
            'subscribed_at' => now(),
        ]);

        $this->actingAs($this->superAdmin)
            ->patch(route('admin.newsletter.toggle', $sub))
            ->assertRedirect();

        $this->assertSame(NewsletterSubscriber::STATUS_UNSUBSCRIBED, $sub->fresh()->status);

        // Non-super-admin cannot edit super-admin or assign super-admin role
        $adminRole = Role::where('slug', 'admin')->firstOrFail();
        $adminUser = User::factory()->create(['is_active' => true]);
        $adminUser->roles()->attach($adminRole);

        $this->actingAs($adminUser)
            ->get(route('admin.users.edit', $this->superAdmin))
            ->assertForbidden();

        $superRole = Role::where('slug', 'super-admin')->firstOrFail();
        $this->actingAs($adminUser)
            ->post(route('admin.users.store'), [
                'name' => 'Privilege Escalation',
                'email' => 'esc@example.com',
                'password' => 'StrongPass123',
                'password_confirmation' => 'StrongPass123',
                'role_id' => $superRole->id,
            ])
            ->assertForbidden();

        $this->assertTrue(ActivityLog::where('action', 'testimonial.created')->exists());
        $this->assertTrue(ActivityLog::where('action', 'newsletter.status_updated')->exists());
    }
}
