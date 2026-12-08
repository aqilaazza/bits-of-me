<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_the_admin_login_page(): void
    {
        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSee('Admin Login');
    }

    public function test_admin_can_log_in_and_is_redirected_to_the_admin_landing_page(): void
    {
        $admin = $this->createAdmin();

        $response = $this->post(route('admin.login.store'), [
            'email' => $admin->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('admin.home'));
        $this->assertAuthenticatedAs($admin);
    }

    public function test_non_admin_cannot_log_in_even_with_valid_credentials(): void
    {
        $user = User::factory()->create();

        $response = $this->from(route('admin.login'))->post(route('admin.login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('admin.login'));
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_admin_cannot_log_in_with_an_invalid_password(): void
    {
        $admin = $this->createAdmin();

        $response = $this->from(route('admin.login'))->post(route('admin.login.store'), [
            'email' => $admin->email,
            'password' => 'wrong-password',
        ]);

        $response->assertRedirect(route('admin.login'));
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_authenticated_admin_is_redirected_away_from_the_login_page(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin)
            ->get(route('admin.login'))
            ->assertRedirect(route('admin.home'));
    }

    public function test_guest_is_redirected_to_the_admin_login_page(): void
    {
        $this->get(route('admin.home'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_authenticated_non_admin_cannot_access_the_admin_landing_page(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('admin.home'))
            ->assertForbidden();
    }

    public function test_authenticated_admin_can_access_the_admin_landing_page(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin)
            ->get(route('admin.home'))
            ->assertOk()
            ->assertSee($admin->name);
    }

    public function test_admin_landing_page_is_not_cached(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)->get(route('admin.home'));

        $response->assertOk();
        $this->assertStringContainsString('no-store', (string) $response->headers->get('Cache-Control'));
        $response->assertHeader('Pragma', 'no-cache');
    }

    private function createAdmin(): User
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();

        return $admin;
    }
}
