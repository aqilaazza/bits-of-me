<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use App\Support\AdminInput;
use App\Support\HandlesUploads;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    use HandlesUploads;

    public function edit(): View
    {
        $profile = Profile::query()->firstOrCreate([], [
            'full_name' => auth()->user()?->name,
        ]);

        return view('admin.profile.edit', [
            'profile' => $profile,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $profile = Profile::query()->firstOrCreate([]);

        $data = $request->validate([
            'full_name' => ['nullable', 'string', 'max:255'],
            'headline' => ['nullable', 'string', 'max:255'],
            'biography' => ['nullable', 'string'],
            'email' => ['nullable', 'email', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'whatsapp' => ['nullable', 'string', 'max:30'],
            'availability' => ['nullable', 'string', 'max:255'],
            'profile_photo' => ['nullable', 'image', 'max:4096'],
            'about_image' => ['nullable', 'image', 'max:4096'],
            'about_portrait' => ['nullable', 'image', 'max:4096'],
            'cv_file' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:8192'],
            'social_links' => ['nullable', 'array'],
            'social_links.*.label' => ['nullable', 'string', 'max:100'],
            'social_links.*.url' => ['nullable', 'url', 'max:2048'],
            'about_paragraphs_text' => ['nullable', 'string'],
            'about_facts' => ['nullable', 'array'],
            'about_facts.*.label' => ['nullable', 'string', 'max:100'],
            'about_facts.*.value' => ['nullable', 'string', 'max:255'],
            'interests' => ['nullable', 'array'],
            'interests.*.title' => ['nullable', 'string', 'max:150'],
            'interests.*.text' => ['nullable', 'string'],
        ]);

        $socialLinks = [];
        foreach ($data['social_links'] ?? [] as $link) {
            $label = trim((string) ($link['label'] ?? ''));
            $url = trim((string) ($link['url'] ?? ''));

            if ($label !== '' && $url !== '') {
                $socialLinks[$label] = $url;
            }
        }

        $paragraphs = AdminInput::lines($request->input('about_paragraphs_text'));

        $facts = [];
        foreach ($data['about_facts'] ?? [] as $fact) {
            $label = trim((string) ($fact['label'] ?? ''));
            $value = trim((string) ($fact['value'] ?? ''));

            if ($label !== '' && $value !== '') {
                $facts[] = ['label' => $label, 'value' => $value];
            }
        }

        $interests = [];
        foreach ($data['interests'] ?? [] as $interest) {
            $title = trim((string) ($interest['title'] ?? ''));
            $text = trim((string) ($interest['text'] ?? ''));

            if ($title !== '') {
                $interests[] = ['title' => $title, 'text' => $text];
            }
        }

        $profile->fill([
            'full_name' => $data['full_name'] ?? null,
            'headline' => $data['headline'] ?? null,
            'biography' => $data['biography'] ?? null,
            'email' => $data['email'] ?? null,
            'location' => $data['location'] ?? null,
            'whatsapp' => $data['whatsapp'] ?? null,
            'availability' => $data['availability'] ?? null,
            'social_links' => $socialLinks,
            'about_paragraphs' => $paragraphs,
            'about_facts' => $facts,
            'interests' => $interests,
        ]);

        $profile->profile_photo = $this->storeUpload($request->file('profile_photo'), 'profiles', $profile->profile_photo);
        $profile->about_image = $this->storeUpload($request->file('about_image'), 'profiles/about', $profile->about_image);
        $profile->about_portrait = $this->storeUpload($request->file('about_portrait'), 'profiles/about', $profile->about_portrait);
        $profile->cv_file = $this->storeUpload($request->file('cv_file'), 'documents', $profile->cv_file);
        $profile->save();

        return redirect()
            ->route('admin.profile.edit')
            ->with('status', 'Profil berhasil diperbarui.');
    }
}
