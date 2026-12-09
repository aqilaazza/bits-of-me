<?php

namespace Tests\Feature\Admin;

use App\Models\Profile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_upload_the_about_image(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();

        $response = $this->actingAs($admin)->put(route('admin.profile.update'), [
            'full_name' => 'Admin Name',
            'about_image' => UploadedFile::fake()->image('about.jpg'),
        ]);

        $response->assertRedirect(route('admin.profile.edit'));

        $profile = Profile::query()->first();
        $this->assertNotNull($profile->about_image);
        Storage::disk('public')->assertExists($profile->about_image);
    }
}
