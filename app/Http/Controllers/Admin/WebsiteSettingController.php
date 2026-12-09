<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WebsiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WebsiteSettingController extends Controller
{
    /**
     * Predefined settings shown on the settings page.
     *
     * @var array<string, string>
     */
    private array $fields = [
        'site_name' => 'Nama Situs',
        'site_tagline' => 'Tagline Situs',
        'meta_description' => 'Meta Description (SEO)',
        'footer_note' => 'Catatan Footer',
        'default_og_image' => 'URL Gambar OG Default',
    ];

    public function edit(): View
    {
        $settings = WebsiteSetting::query()->pluck('value', 'key');

        return view('admin.settings.index', [
            'fields' => $this->fields,
            'settings' => $settings,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $rules = [];
        foreach (array_keys($this->fields) as $key) {
            $rules[$key] = ['nullable', 'string'];
        }

        $data = $request->validate($rules);

        foreach (array_keys($this->fields) as $key) {
            WebsiteSetting::query()->updateOrCreate(
                ['key' => $key],
                ['value' => $data[$key] ?? null],
            );
        }

        return redirect()
            ->route('admin.settings.edit')
            ->with('status', 'Pengaturan website berhasil disimpan.');
    }
}
