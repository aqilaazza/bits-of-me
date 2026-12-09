<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Experience;
use App\Support\AdminInput;
use App\Support\HandlesUploads;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExperienceController extends Controller
{
    use HandlesUploads;

    public function index(): View
    {
        $experiences = Experience::query()
            ->orderBy('display_order')
            ->orderByDesc('start_date')
            ->paginate(10);

        return view('admin.experience.index', [
            'experiences' => $experiences,
        ]);
    }

    public function create(): View
    {
        return view('admin.experience.form', [
            'experience' => new Experience(['display_order' => 0]),
            'contributionsText' => '',
            'tagsText' => '',
            'categories' => $this->categories(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['contributions'] = AdminInput::lines($request->input('contributions_text'));
        $data['tags'] = AdminInput::lines($request->input('tags_text'));
        $data['image'] = $this->storeUpload($request->file('image'), 'experiences');

        Experience::query()->create($data);

        return redirect()
            ->route('admin.experiences.index')
            ->with('status', 'Pengalaman berhasil ditambahkan.');
    }

    public function edit(Experience $experience): View
    {
        return view('admin.experience.form', [
            'experience' => $experience,
            'contributionsText' => implode("\n", $experience->contributions ?? []),
            'tagsText' => implode("\n", $experience->tags ?? []),
            'categories' => $this->categories(),
        ]);
    }

    public function update(Request $request, Experience $experience): RedirectResponse
    {
        $data = $this->validated($request);
        $data['contributions'] = AdminInput::lines($request->input('contributions_text'));
        $data['tags'] = AdminInput::lines($request->input('tags_text'));
        $data['image'] = $this->storeUpload($request->file('image'), 'experiences', $experience->image);

        $experience->update($data);

        return redirect()
            ->route('admin.experiences.index')
            ->with('status', 'Pengalaman berhasil diperbarui.');
    }

    public function destroy(Experience $experience): RedirectResponse
    {
        $this->deleteUpload($experience->image);
        $experience->delete();

        return redirect()
            ->route('admin.experiences.index')
            ->with('status', 'Pengalaman berhasil dihapus.');
    }

    /**
     * Build the list of category options for the form.
     *
     * @return list<string>
     */
    private function categories(): array
    {
        $existing = Experience::query()
            ->whereNotNull('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category')
            ->all();

        return array_values(array_unique(array_merge(Experience::CATEGORY_SUGGESTIONS, $existing)));
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'organization' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'location' => ['nullable', 'string', 'max:255'],
            'details' => ['nullable', 'string'],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'display_order' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'max:4096'],
        ]);
    }
}
