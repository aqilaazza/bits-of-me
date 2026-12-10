@extends('layouts.admin')

@section('title', 'Profile')
@section('heading', 'Profile / About Me')

@section('content')
    @php
        $input = 'mt-1 w-full rounded-md border border-line bg-white px-3 py-2 text-sm focus:border-brown focus:outline-none';
        $label = 'block text-xs font-medium text-brown';
        $socialLinks = $profile->social_links ?? [];
        $facts = $profile->about_facts ?? [];
        $interests = $profile->interests ?? [];
        $paragraphsText = implode("\n", $profile->about_paragraphs ?? []);
        $photoUrl = $profile->profile_photo
            ? (\Illuminate\Support\Facades\Storage::disk('public')->exists($profile->profile_photo)
                ? \Illuminate\Support\Facades\Storage::url($profile->profile_photo)
                : asset($profile->profile_photo))
            : null;
        $aboutUrl = $profile->about_image
            ? (\Illuminate\Support\Facades\Storage::disk('public')->exists($profile->about_image)
                ? \Illuminate\Support\Facades\Storage::url($profile->about_image)
                : asset($profile->about_image))
            : null;
        $aboutPortraitUrl = $profile->about_portrait
            ? (\Illuminate\Support\Facades\Storage::disk('public')->exists($profile->about_portrait)
                ? \Illuminate\Support\Facades\Storage::url($profile->about_portrait)
                : asset($profile->about_portrait))
            : (file_exists(public_path('images/portfolio/about-portrait.png'))
                ? asset('images/portfolio/about-portrait.png')
                : null);
        $cvUrl = $profile->cv_file
            ? (\Illuminate\Support\Facades\Storage::disk('public')->exists($profile->cv_file)
                ? \Illuminate\Support\Facades\Storage::url($profile->cv_file)
                : asset($profile->cv_file))
            : null;
    @endphp

    <form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <section class="rounded-lg border border-line bg-white p-6">
            <h2 class="font-display text-xl font-medium">Data Diri</h2>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <label class="{{ $label }}">Nama Lengkap
                    <input type="text" name="full_name" value="{{ old('full_name', $profile->full_name) }}" class="{{ $input }}">
                </label>
                <label class="{{ $label }}">Headline
                    <input type="text" name="headline" value="{{ old('headline', $profile->headline) }}" class="{{ $input }}">
                </label>
                <label class="{{ $label }}">Email
                    <input type="email" name="email" value="{{ old('email', $profile->email) }}" class="{{ $input }}">
                </label>
                <label class="{{ $label }}">Lokasi
                    <input type="text" name="location" value="{{ old('location', $profile->location) }}" class="{{ $input }}">
                </label>
                <label class="{{ $label }}">WhatsApp (format 62...)
                    <input type="text" name="whatsapp" value="{{ old('whatsapp', $profile->whatsapp) }}" class="{{ $input }}">
                </label>
                <label class="{{ $label }}">Status Ketersediaan
                    <input type="text" name="availability" value="{{ old('availability', $profile->availability) }}" class="{{ $input }}">
                </label>
            </div>

            <label class="{{ $label }} mt-4">Biografi Singkat
                <textarea name="biography" rows="4" class="{{ $input }}">{{ old('biography', $profile->biography) }}</textarea>
            </label>
        </section>

        <section class="rounded-lg border border-line bg-white p-6">
            <h2 class="font-display text-xl font-medium">Foto & CV</h2>
            <div class="mt-4 grid gap-6 sm:grid-cols-2">
                <div>
                    <x-admin.image-field name="profile_photo" label="Foto Profil" aspect="11/14" frame="11:14"
                                          :current="$photoUrl" preview-width="w-28" />
                </div>
                <div>
                    <label class="{{ $label }}">File CV (PDF/DOC)
                        <input type="file" name="cv_file" accept=".pdf,.doc,.docx" class="{{ $input }}">
                    </label>
                    @if ($cvUrl)
                        <a href="{{ $cvUrl }}" target="_blank" rel="noopener" class="mt-3 inline-block text-sm font-medium text-brown-soft hover:underline">Lihat CV saat ini ↗</a>
                    @endif
                </div>
                <div>
                    <x-admin.image-field name="about_image" label="Foto About (landing page)"
                                          aspect="3/2" frame="3:2" :current="$aboutUrl" preview-width="w-40" />
                </div>
                <div>
                    <x-admin.image-field name="about_portrait" label="Foto Halaman About"
                                          aspect="1/1" frame="1:1" :current="$aboutPortraitUrl"
                                          preview-width="w-32" crop-title="Sesuaikan foto halaman About" />
                </div>
            </div>
        </section>

        <section class="rounded-lg border border-line bg-white p-6">
            <h2 class="font-display text-xl font-medium">Tentang Saya</h2>
            <label class="{{ $label }} mt-4">Paragraf About (satu paragraf per baris)
                <textarea name="about_paragraphs_text" rows="5" class="{{ $input }}">{{ old('about_paragraphs_text', $paragraphsText) }}</textarea>
            </label>

            <div class="mt-6" data-repeater>
                <p class="text-xs font-semibold uppercase tracking-wide text-muted">Facts</p>
                <div data-repeater-items class="mt-2 space-y-2">
                    @foreach ($facts as $i => $fact)
                        <div data-repeater-item class="grid gap-2 sm:grid-cols-[1fr_2fr_auto]">
                            <input type="text" name="about_facts[{{ $i }}][label]" value="{{ $fact['label'] ?? '' }}" placeholder="Label" class="{{ $input }}">
                            <input type="text" name="about_facts[{{ $i }}][value]" value="{{ $fact['value'] ?? '' }}" placeholder="Nilai" class="{{ $input }}">
                            <button type="button" data-repeater-remove class="rounded-md border border-line px-3 py-2 text-xs hover:bg-cream">Hapus</button>
                        </div>
                    @endforeach
                </div>
                <template data-repeater-template>
                    <div data-repeater-item class="grid gap-2 sm:grid-cols-[1fr_2fr_auto]">
                        <input type="text" name="about_facts[__INDEX__][label]" placeholder="Label" class="{{ $input }}">
                        <input type="text" name="about_facts[__INDEX__][value]" placeholder="Nilai" class="{{ $input }}">
                        <button type="button" data-repeater-remove class="rounded-md border border-line px-3 py-2 text-xs hover:bg-cream">Hapus</button>
                    </div>
                </template>
                <button type="button" data-repeater-add class="mt-2 rounded-md border border-line px-3 py-2 text-xs font-medium hover:bg-cream">+ Tambah Fact</button>
            </div>

            <div class="mt-6" data-repeater>
                <p class="text-xs font-semibold uppercase tracking-wide text-muted">Interests</p>
                <div data-repeater-items class="mt-2 space-y-2">
                    @foreach ($interests as $i => $interest)
                        <div data-repeater-item class="grid gap-2 sm:grid-cols-[1fr_2fr_auto]">
                            <input type="text" name="interests[{{ $i }}][title]" value="{{ $interest['title'] ?? '' }}" placeholder="Judul" class="{{ $input }}">
                            <input type="text" name="interests[{{ $i }}][text]" value="{{ $interest['text'] ?? '' }}" placeholder="Deskripsi" class="{{ $input }}">
                            <button type="button" data-repeater-remove class="rounded-md border border-line px-3 py-2 text-xs hover:bg-cream">Hapus</button>
                        </div>
                    @endforeach
                </div>
                <template data-repeater-template>
                    <div data-repeater-item class="grid gap-2 sm:grid-cols-[1fr_2fr_auto]">
                        <input type="text" name="interests[__INDEX__][title]" placeholder="Judul" class="{{ $input }}">
                        <input type="text" name="interests[__INDEX__][text]" placeholder="Deskripsi" class="{{ $input }}">
                        <button type="button" data-repeater-remove class="rounded-md border border-line px-3 py-2 text-xs hover:bg-cream">Hapus</button>
                    </div>
                </template>
                <button type="button" data-repeater-add class="mt-2 rounded-md border border-line px-3 py-2 text-xs font-medium hover:bg-cream">+ Tambah Interest</button>
            </div>
        </section>

        <section class="rounded-lg border border-line bg-white p-6" data-repeater>
            <h2 class="font-display text-xl font-medium">Social Links</h2>
            <div data-repeater-items class="mt-4 space-y-2">
                @foreach ($socialLinks as $labelName => $url)
                    <div data-repeater-item class="grid gap-2 sm:grid-cols-[1fr_2fr_auto]">
                        <input type="text" name="social_links[{{ $loop->index }}][label]" value="{{ $labelName }}" placeholder="Label (mis. LinkedIn)" class="{{ $input }}">
                        <input type="url" name="social_links[{{ $loop->index }}][url]" value="{{ $url }}" placeholder="https://..." class="{{ $input }}">
                        <button type="button" data-repeater-remove class="rounded-md border border-line px-3 py-2 text-xs hover:bg-cream">Hapus</button>
                    </div>
                @endforeach
            </div>
            <template data-repeater-template>
                <div data-repeater-item class="grid gap-2 sm:grid-cols-[1fr_2fr_auto]">
                    <input type="text" name="social_links[__INDEX__][label]" placeholder="Label (mis. LinkedIn)" class="{{ $input }}">
                    <input type="url" name="social_links[__INDEX__][url]" placeholder="https://..." class="{{ $input }}">
                    <button type="button" data-repeater-remove class="rounded-md border border-line px-3 py-2 text-xs hover:bg-cream">Hapus</button>
                </div>
            </template>
            <button type="button" data-repeater-add class="mt-2 rounded-md border border-line px-3 py-2 text-xs font-medium hover:bg-cream">+ Tambah Social Link</button>
        </section>

        <div class="flex justify-end">
            <button type="submit" class="rounded-full bg-brown px-6 py-3 text-sm font-medium text-white hover:opacity-85">Simpan Profil</button>
        </div>
    </form>
@endsection
