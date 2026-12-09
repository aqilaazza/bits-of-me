<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Award;
use App\Support\HandlesUploads;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AwardController extends Controller
{
    use HandlesUploads;

    public function index(): View
    {
        $awards = Award::query()
            ->orderBy('display_order')
            ->orderByDesc('year')
            ->paginate(10);

        return view('admin.awards.index', [
            'awards' => $awards,
        ]);
    }

    public function create(): View
    {
        return view('admin.awards.form', [
            'award' => new Award(['display_order' => 0]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['image'] = $this->storeUpload($request->file('image'), 'awards');

        Award::query()->create($data);

        return redirect()
            ->route('admin.awards.index')
            ->with('status', 'Penghargaan berhasil ditambahkan.');
    }

    public function edit(Award $award): View
    {
        return view('admin.awards.form', [
            'award' => $award,
        ]);
    }

    public function update(Request $request, Award $award): RedirectResponse
    {
        $data = $this->validated($request);
        $data['image'] = $this->storeUpload($request->file('image'), 'awards', $award->image);

        $award->update($data);

        return redirect()
            ->route('admin.awards.index')
            ->with('status', 'Penghargaan berhasil diperbarui.');
    }

    public function destroy(Award $award): RedirectResponse
    {
        $this->deleteUpload($award->image);
        $award->delete();

        return redirect()
            ->route('admin.awards.index')
            ->with('status', 'Penghargaan berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'organizer' => ['required', 'string', 'max:255'],
            'level' => ['nullable', 'string', 'max:255'],
            'badge' => ['nullable', 'string', 'max:255'],
            'year' => ['nullable', 'integer', 'between:1900,2100'],
            'description' => ['nullable', 'string'],
            'display_order' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'max:4096'],
        ]);

        $data['is_featured'] = $request->boolean('is_featured');

        return $data;
    }
}
