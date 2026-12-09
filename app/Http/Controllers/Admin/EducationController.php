<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Education;
use App\Support\AdminInput;
use App\Support\HandlesUploads;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EducationController extends Controller
{
    use HandlesUploads;

    public function index(): View
    {
        $educations = Education::query()
            ->orderBy('display_order')
            ->orderByDesc('start_date')
            ->paginate(10);

        return view('admin.education.index', [
            'educations' => $educations,
        ]);
    }

    public function create(): View
    {
        return view('admin.education.form', [
            'education' => new Education(['display_order' => 0]),
            'achievementsText' => '',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['achievements'] = AdminInput::lines($request->input('achievements_text'));
        $data['logo'] = $this->storeUpload($request->file('logo'), 'education');

        Education::query()->create($data);

        return redirect()
            ->route('admin.education.index')
            ->with('status', 'Riwayat pendidikan berhasil ditambahkan.');
    }

    public function edit(Education $education): View
    {
        return view('admin.education.form', [
            'education' => $education,
            'achievementsText' => implode("\n", $education->achievements ?? []),
        ]);
    }

    public function update(Request $request, Education $education): RedirectResponse
    {
        $data = $this->validated($request);
        $data['achievements'] = AdminInput::lines($request->input('achievements_text'));
        $data['logo'] = $this->storeUpload($request->file('logo'), 'education', $education->logo);

        $education->update($data);

        return redirect()
            ->route('admin.education.index')
            ->with('status', 'Riwayat pendidikan berhasil diperbarui.');
    }

    public function destroy(Education $education): RedirectResponse
    {
        $this->deleteUpload($education->logo);
        $education->delete();

        return redirect()
            ->route('admin.education.index')
            ->with('status', 'Riwayat pendidikan berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'institution' => ['required', 'string', 'max:255'],
            'degree' => ['nullable', 'string', 'max:255'],
            'major' => ['nullable', 'string', 'max:255'],
            'faculty' => ['nullable', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'gpa' => ['nullable', 'numeric', 'between:0,4'],
            'description' => ['nullable', 'string'],
            'display_order' => ['nullable', 'integer', 'min:0'],
            'logo' => ['nullable', 'image', 'max:4096'],
        ]);
    }
}
