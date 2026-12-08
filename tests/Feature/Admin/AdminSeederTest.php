<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use RuntimeException;
use Tests\TestCase;

class AdminSeederTest extends TestCase
{
    use RefreshDatabase;

    private const PASSWORD = 'correct-horse-battery-staple';

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'admin.initial.name' => 'Test Administrator',
            'admin.initial.email' => 'admin@example.com',
            'admin.initial.password' => self::PASSWORD,
        ]);
    }

    public function test_it_creates_an_administrator_from_configuration(): void
    {
        $this->seed(AdminSeeder::class);

        $admin = User::where('email', 'admin@example.com')->first();

        $this->assertNotNull($admin);
        $this->assertSame('Test Administrator', $admin->name);
        $this->assertTrue($admin->is_admin);
        $this->assertTrue(Hash::check(self::PASSWORD, $admin->password));
    }

    public function test_it_does_not_create_a_duplicate_administrator(): void
    {
        $this->seed(AdminSeeder::class);
        $this->seed(AdminSeeder::class);

        $this->assertSame(1, User::where('email', 'admin@example.com')->count());
    }

    public function test_it_does_not_modify_an_existing_non_admin_account(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => 'existing-password',
        ]);

        $user->refresh();
        $this->assertFalse($user->is_admin);

        $this->seed(AdminSeeder::class);

        $user->refresh();

        $this->assertFalse($user->is_admin);
        $this->assertTrue(Hash::check('existing-password', $user->password));
    }

    public function test_it_fails_when_configuration_is_missing(): void
    {
        config([
            'admin.initial.name' => null,
            'admin.initial.email' => null,
            'admin.initial.password' => null,
        ]);

        $this->expectException(RuntimeException::class);

        $this->seed(AdminSeeder::class);
    }
}
