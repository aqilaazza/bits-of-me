<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectImage;
use App\Support\AdminInput;
use App\Support\HandlesUploads;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProjectController extends Controller
{
    use HandlesUploads;

    public function index(): View
    {
        $projects = Project::query()
            ->withCount('images')
            ->orderBy('display_order')
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('admin.projects.index', [
            'projects' => $projects,
        ]);
    }

    public function create(): View
    {
        return view('admin.projects.form', [
            'project' => new Project(['status' => 'draft', 'display_order' => 0]),
            'technologiesText' => '',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $projectData = $this->projectAttributes($request, $data);
        $projectData['slug'] = $this->uniqueSlug($request->input('slug') ?: $request->input('title'));
        $projectData['thumbnail'] = $this->storeUpload($request->file('thumbnail'), 'projects');
        $projectData['technologies'] = AdminInput::lines($request->input('technologies_text'));

        $project = Project::query()->create($projectData);
        $this->syncDetail($project, $request);

        return redirect()
            ->route('admin.projects.edit', $project)
            ->with('status', 'Project berhasil ditambahkan. Anda bisa menambahkan gambar galeri di bawah.');
    }

    public function edit(Project $project): View
    {
        $project->load(['detail', 'images' => fn ($query) => $query->orderBy('display_order')]);

        return view('admin.projects.form', [
            'project' => $project,
            'technologiesText' => implode("\n", $project->technologies ?? []),
        ]);
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        $data = $this->validated($request);
        $projectData = $this->projectAttributes($request, $data);
        $projectData['slug'] = $this->uniqueSlug(
            $request->input('slug') ?: $request->input('title'),
            $project->id,
        );
        $projectData['thumbnail'] = $this->storeUpload($request->file('thumbnail'), 'projects', $project->thumbnail);
        $projectData['technologies'] = AdminInput::lines($request->input('technologies_text'));

        $project->update($projectData);
        $this->syncDetail($project, $request);

        return redirect()
            ->route('admin.projects.edit', $project)
            ->with('status', 'Project berhasil diperbarui.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        foreach ($project->images as $image) {
            $this->deleteUpload($image->image_path);
        }

        $this->deleteUpload($project->thumbnail);
        $project->delete();

        return redirect()
            ->route('admin.projects.index')
            ->with('status', 'Project berhasil dihapus.');
    }

    public function storeImage(Request $request, Project $project): RedirectResponse
    {
        $data = $request->validate([
            'image' => ['required', 'image', 'max:4096'],
            'caption' => ['nullable', 'string', 'max:255'],
        ]);

        $path = $this->storeUpload($data['image'], 'projects/gallery');

        $project->images()->create([
            'image_path' => $path,
            'caption' => $data['caption'] ?? null,
            'display_order' => (int) $project->images()->max('display_order') + 1,
        ]);

        return redirect()
            ->route('admin.projects.edit', $project)
            ->with('status', 'Gambar galeri berhasil diunggah.');
    }

    public function updateImage(Request $request, Project $project, ProjectImage $image): RedirectResponse
    {
        abort_unless($image->project_id === $project->id, 404);

        $data = $request->validate([
            'image' => ['required', 'image', 'max:4096'],
        ]);

        $image->image_path = $this->storeUpload($data['image'], 'projects/gallery', $image->image_path);
        $image->save();

        return redirect()
            ->route('admin.projects.edit', $project)
            ->with('status', 'Gambar galeri berhasil disesuaikan.');
    }

    public function destroyImage(Project $project, ProjectImage $image): RedirectResponse
    {
        abort_unless($image->project_id === $project->id, 404);

        $this->deleteUpload($image->image_path);
        $image->delete();

        return redirect()
            ->route('admin.projects.edit', $project)
            ->with('status', 'Gambar galeri berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:255'],
            'short_description' => ['nullable', 'string'],
            'full_description' => ['nullable', 'string'],
            'project_url' => ['nullable', 'url', 'max:2048'],
            'github_url' => ['nullable', 'url', 'max:2048'],
            'status' => ['required', 'in:draft,published'],
            'is_featured' => ['nullable', 'boolean'],
            'display_order' => ['nullable', 'integer', 'min:0'],
            'thumbnail' => ['nullable', 'image', 'max:4096'],
            'detail_heading' => ['nullable', 'string', 'max:255'],
            'detail_role' => ['nullable', 'string', 'max:255'],
            'detail_timeline' => ['nullable', 'string', 'max:255'],
            'detail_impact' => ['nullable', 'string', 'max:255'],
            'detail_overview' => ['nullable', 'string'],
            'detail_problem' => ['nullable', 'string'],
            'detail_objectives' => ['nullable', 'string'],
            'detail_solution' => ['nullable', 'string'],
            'detail_development_process' => ['nullable', 'string'],
            'detail_results' => ['nullable', 'string'],
        ]);
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function projectAttributes(Request $request, array $data): array
    {
        return [
            'title' => $data['title'],
            'category' => $data['category'],
            'short_description' => $data['short_description'] ?? null,
            'full_description' => $data['full_description'] ?? null,
            'project_url' => $data['project_url'] ?? null,
            'github_url' => $data['github_url'] ?? null,
            'status' => $data['status'],
            'is_featured' => $request->boolean('is_featured'),
            'display_order' => $data['display_order'] ?? 0,
        ];
    }

    private function syncDetail(Project $project, Request $request): void
    {
        $fields = [
            'heading' => 'detail_heading',
            'role' => 'detail_role',
            'timeline' => 'detail_timeline',
            'impact' => 'detail_impact',
            'overview' => 'detail_overview',
            'problem' => 'detail_problem',
            'objectives' => 'detail_objectives',
            'solution' => 'detail_solution',
            'development_process' => 'detail_development_process',
            'results' => 'detail_results',
        ];

        $values = [];
        foreach ($fields as $column => $input) {
            $value = $request->input($input);
            $values[$column] = is_string($value) && trim($value) === '' ? null : $value;
        }

        if (collect($values)->filter(fn ($value) => $value !== null)->isEmpty()) {
            $project->detail()->delete();

            return;
        }

        $project->detail()->updateOrCreate([], $values);
    }

    private function uniqueSlug(string $value, ?int $ignoreId = null): string
    {
        $base = Str::slug($value) ?: 'project';
        $slug = $base;
        $counter = 2;

        while (Project::query()
            ->where('slug', $slug)
            ->when($ignoreId !== null, fn ($query) => $query->whereKeyNot($ignoreId))
            ->exists()) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
