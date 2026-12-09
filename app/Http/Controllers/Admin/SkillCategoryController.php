<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SkillCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SkillCategoryController extends Controller
{
    public function index(): View
    {
        $categories = SkillCategory::query()
            ->withCount('skills')
            ->orderBy('display_order')
            ->orderBy('name')
            ->paginate(10);

        return view('admin.skills.categories.index', [
            'categories' => $categories,
        ]);
    }

    public function create(): View
    {
        return view('admin.skills.categories.form', [
            'category' => new SkillCategory(['display_order' => 0]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        SkillCategory::query()->create($this->validated($request));

        return redirect()
            ->route('admin.skill-categories.index')
            ->with('status', 'Kategori skill berhasil ditambahkan.');
    }

    public function edit(SkillCategory $skillCategory): View
    {
        return view('admin.skills.categories.form', [
            'category' => $skillCategory,
        ]);
    }

    public function update(Request $request, SkillCategory $skillCategory): RedirectResponse
    {
        $skillCategory->update($this->validated($request, $skillCategory));

        return redirect()
            ->route('admin.skill-categories.index')
            ->with('status', 'Kategori skill berhasil diperbarui.');
    }

    public function destroy(SkillCategory $skillCategory): RedirectResponse
    {
        $skillCategory->delete();

        return redirect()
            ->route('admin.skill-categories.index')
            ->with('status', 'Kategori skill berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?SkillCategory $category = null): array
    {
        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('skill_categories', 'name')->ignore($category?->id),
            ],
            'label' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'tools_label' => ['nullable', 'string', 'max:255'],
            'display_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_featured'] = $request->boolean('is_featured');

        return $data;
    }
}
