<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAuthFoundationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_guest_is_redirected_to_admin_login(): void
    {
        $response = $this->get('/admin');

        $response->assertRedirect(route('admin.login'));
    }

    public function test_admin_login_page_is_accessible(): void
    {
        $response = $this->get('/admin/login');

        $response->assertOk();
        $response->assertSee('ROBOTIC INDIA');
    }

    public function test_super_admin_can_login_access_dashboard_and_logout(): void
    {
        $role = Role::where('slug', 'super-admin')->firstOrFail();

        $user = User::factory()->create([
            'email' => 'superadmin@roboticindia29.com',
            'password' => 'Secret@123',
            'is_active' => true,
        ]);
        $user->roles()->attach($role);

        $loginResponse = $this->post('/admin/login', [
            'email' => 'superadmin@roboticindia29.com',
            'password' => 'Secret@123',
        ]);

        $loginResponse->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($user);

        $this->get('/admin')->assertOk()->assertSeeText('Total Products');

        $this->assertTrue(
            ActivityLog::where('user_id', $user->id)->where('action', 'admin.login')->exists()
        );

        $logoutResponse = $this->post('/admin/logout');
        $logoutResponse->assertRedirect(route('admin.login'));
        $this->assertGuest();
    }

    public function test_inactive_user_cannot_login_to_admin(): void
    {
        $role = Role::where('slug', 'admin')->firstOrFail();

        $user = User::factory()->create([
            'email' => 'inactive@roboticindia29.com',
            'password' => 'Secret@123',
            'is_active' => false,
        ]);
        $user->roles()->attach($role);

        $response = $this->post('/admin/login', [
            'email' => 'inactive@roboticindia29.com',
            'password' => 'Secret@123',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_user_without_roles_cannot_access_admin_dashboard(): void
    {
        $user = User::factory()->create([
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->get('/admin');

        $response->assertForbidden();
    }
}
