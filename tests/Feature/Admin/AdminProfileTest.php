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

    public function test_admin_can_upload_the_about_portrait_image(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();

        $response = $this->actingAs($admin)->put(route('admin.profile.update'), [
            'full_name' => 'Admin Name',
            'about_portrait' => UploadedFile::fake()->image('about-portrait.jpg'),
        ]);

        $response->assertRedirect(route('admin.profile.edit'));

        $profile = Profile::query()->first();
        $this->assertNotNull($profile->about_portrait);
        Storage::disk('public')->assertExists($profile->about_portrait);
    }

    public function test_profile_edit_page_renders_the_about_portrait_crop_field(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();

        $this->actingAs($admin)
            ->get(route('admin.profile.edit'))
            ->assertOk()
            ->assertSee('name="about_portrait"', false)
            ->assertSee('data-aspect="1/1"', false)
            ->assertSee('data-frame="1:1"', false);
    }
}
