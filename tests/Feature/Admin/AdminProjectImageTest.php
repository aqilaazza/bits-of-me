<?php

namespace Tests\Feature\Admin;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminProjectImageTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_replace_a_gallery_image_with_a_cropped_version(): void
    {
        Storage::fake('public');

        $admin = $this->admin();
        $project = $this->project();
        $oldPath = UploadedFile::fake()->image('old.jpg')->store('projects/gallery', 'public');
        $image = $project->images()->create([
            'image_path' => $oldPath,
            'caption' => 'Galeri lama',
            'display_order' => 0,
        ]);

        $response = $this->actingAs($admin)->put(route('admin.projects.images.update', [$project, $image]), [
            'image' => UploadedFile::fake()->image('cropped.jpg', 1200, 675),
        ]);

        $response->assertRedirect(route('admin.projects.edit', $project));

        $image->refresh();

        $this->assertNotSame($oldPath, $image->image_path);
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($image->image_path);
    }

    public function test_project_edit_page_renders_the_crop_fields(): void
    {
        Storage::fake('public');

        $admin = $this->admin();
        $project = $this->project();

        $this->actingAs($admin)
            ->get(route('admin.projects.edit', $project))
            ->assertOk()
            ->assertSee('data-image-crop-field', false)
            ->assertSee('data-aspect="2/1"', false)
            ->assertSee('data-aspect="16/9"', false)
            ->assertSee('accept="image/*" required', false);
    }

    public function test_all_forms_with_image_crop_fields_render(): void
    {
        $admin = $this->admin();

        foreach ([
            'admin.profile.edit',
            'admin.projects.create',
            'admin.awards.create',
            'admin.experiences.create',
        ] as $route) {
            $this->actingAs($admin)
                ->get(route($route))
                ->assertOk()
                ->assertSee('data-image-crop-field', false);
        }
    }

    private function admin(): User
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();

        return $admin;
    }

    private function project(): Project
    {
        return Project::query()->create([
            'title' => 'Project Galeri',
            'slug' => 'project-galeri',
            'category' => 'Data Analytics',
            'status' => 'draft',
        ]);
    }
}
