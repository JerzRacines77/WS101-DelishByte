<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_login_with_valid_credentials(): void
    {
        $admin = Admin::create([
            'name' => 'admin_test',
            'password' => 'secret123',
        ]);

        $response = $this->post(route('admin.login.submit'), [
            'name' => 'admin_test',
            'password' => 'secret123',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin, 'admin');
    }

    public function test_admin_logout_invalidates_session_and_redirects(): void
    {
        $admin = Admin::create([
            'name' => 'admin_test',
            'password' => 'secret123',
        ]);

        $response = $this->actingAs($admin, 'admin')
            ->post(route('admin.logout'));

        $response->assertRedirect(route('admin.login'));
        $this->assertGuest('admin');
    }

    public function test_regular_user_gets_403_on_admin_routes(): void
    {
        $user = User::create([
            'name' => 'Normal User',
            'email' => 'normal@example.com',
            'number' => '09123456789',
            'password' => 'password123',
        ]);

        $response = $this->actingAs($user, 'web')
            ->get(route('admin.dashboard'));

        $response->assertForbidden();
    }

    public function test_unauthenticated_guest_is_redirected_to_admin_login(): void
    {
        $response = $this->get(route('admin.dashboard'));

        $response->assertRedirect(route('admin.login'));
    }
}
