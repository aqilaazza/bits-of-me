<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminLogoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_log_out(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)->post(route('admin.logout'));

        $response->assertRedirect(route('admin.login'));
        $this->assertGuest();
    }

    public function test_logout_invalidates_the_session(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin);

        $oldSessionId = session()->getId();
        $oldToken = session()->token();

        $response = $this->withSession(['admin-test-key' => 'value'])
            ->post(route('admin.logout'));

        $response->assertRedirect(route('admin.login'));
        $response->assertSessionMissing('admin-test-key');

        $this->assertGuest();
        $this->assertNotSame($oldSessionId, session()->getId());
        $this->assertNotSame($oldToken, session()->token());
    }

    public function test_guest_cannot_log_out(): void
    {
        $this->post(route('admin.logout'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_cannot_access_protected_routes_after_logout(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin)->post(route('admin.logout'));

        $this->get(route('admin.home'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_logout_route_does_not_accept_get_requests(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin)
            ->get(route('admin.logout'))
            ->assertStatus(405);
    }

    private function createAdmin(): User
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();

        return $admin;
    }
}
