@extends('layouts.admin')

@section('title', $project->exists ? 'Edit Project' : 'Tambah Project')
@section('heading', $project->exists ? 'Edit Project' : 'Tambah Project')

@section('content')
    @php
        $input = 'mt-1 w-full rounded-md border border-line bg-white px-3 py-2 text-sm focus:border-brown focus:outline-none';
        $label = 'block text-xs font-medium text-brown';
        $detail = $project->detail;
        $thumbUrl = $project->thumbnail
            ? (\Illuminate\Support\Facades\Storage::disk('public')->exists($project->thumbnail)
                ? \Illuminate\Support\Facades\Storage::url($project->thumbnail)
                : asset($project->thumbnail))
            : null;
    @endphp

    <form method="POST"
          action="{{ $project->exists ? route('admin.projects.update', $project) : route('admin.projects.store') }}"
          enctype="multipart/form-data" class="space-y-6">
        @csrf
        @if ($project->exists)
            @method('PUT')
        @endif

        <section class="rounded-lg border border-line bg-white p-6">
            <h2 class="font-display text-xl font-medium">Informasi Project</h2>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <label class="{{ $label }}">Judul *
                    <input type="text" name="title" value="{{ old('title', $project->title) }}" required class="{{ $input }}">
                </label>
                <label class="{{ $label }}">Slug (opsional, otomatis dari judul)
                    <input type="text" name="slug" value="{{ old('slug', $project->slug) }}" class="{{ $input }}">
                </label>
                <label class="{{ $label }}">Kategori *
                    <input type="text" name="category" value="{{ old('category', $project->category) }}" required class="{{ $input }}">
                </label>
                <label class="{{ $label }}">Status *
                    <select name="status" class="{{ $input }}">
                        <option value="draft" @selected(old('status', $project->status) === 'draft')>Draft</option>
                        <option value="published" @selected(old('status', $project->status) === 'published')>Published</option>
                    </select>
                </label>
                <label class="{{ $label }}">Project URL
                    <input type="url" name="project_url" value="{{ old('project_url', $project->project_url) }}" class="{{ $input }}">
                </label>
                <label class="{{ $label }}">GitHub URL
                    <input type="url" name="github_url" value="{{ old('github_url', $project->github_url) }}" class="{{ $input }}">
                </label>
                <label class="{{ $label }}">Urutan Tampil
                    <input type="number" min="0" name="display_order" value="{{ old('display_order', $project->display_order ?? 0) }}" class="{{ $input }}">
                </label>
                <label class="flex items-center gap-2 pt-6 text-sm font-medium">
                    <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $project->is_featured))>
                    Tampilkan sebagai Featured Project
                </label>
            </div>

            <label class="{{ $label }} mt-4">Deskripsi Singkat
                <textarea name="short_description" rows="2" class="{{ $input }}">{{ old('short_description', $project->short_description) }}</textarea>
            </label>

            <label class="{{ $label }} mt-4">Deskripsi Lengkap
                <textarea name="full_description" rows="4" class="{{ $input }}">{{ old('full_description', $project->full_description) }}</textarea>
            </label>

            <label class="{{ $label }} mt-4">Teknologi (satu per baris)
                <textarea name="technologies_text" rows="2" class="{{ $input }}">{{ old('technologies_text', $technologiesText) }}</textarea>
            </label>

            <div class="mt-4">
                <x-admin.image-field name="thumbnail" label="Thumbnail" aspect="2/1" frame="2:1"
                                      :current="$thumbUrl" preview-width="w-40" crop-title="Sesuaikan thumbnail project" />
            </div>
        </section>

        <section class="rounded-lg border border-line bg-white p-6">
            <h2 class="font-display text-xl font-medium">Detail Case Study</h2>
            <p class="mt-1 text-sm text-muted">Kosongkan semua bila belum ada detail.</p>

            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <label class="{{ $label }}">Heading
                    <input type="text" name="detail_heading" value="{{ old('detail_heading', $detail?->heading) }}" class="{{ $input }}">
                </label>
                <label class="{{ $label }}">Role
                    <input type="text" name="detail_role" value="{{ old('detail_role', $detail?->role) }}" class="{{ $input }}">
                </label>
                <label class="{{ $label }}">Timeline
                    <input type="text" name="detail_timeline" value="{{ old('detail_timeline', $detail?->timeline) }}" class="{{ $input }}">
                </label>
                <label class="{{ $label }}">Impact
                    <input type="text" name="detail_impact" value="{{ old('detail_impact', $detail?->impact) }}" class="{{ $input }}">
                </label>
            </div>

            @foreach ([
                'detail_overview' => ['Overview', 'overview'],
                'detail_problem' => ['Problem', 'problem'],
                'detail_objectives' => ['Objectives', 'objectives'],
                'detail_solution' => ['Solution', 'solution'],
                'detail_development_process' => ['Development Process', 'development_process'],
                'detail_results' => ['Results', 'results'],
            ] as $field => [$title, $column])
                <label class="{{ $label }} mt-4">{{ $title }}
                    <textarea name="{{ $field }}" rows="2" class="{{ $input }}">{{ old($field, $detail?->{$column}) }}</textarea>
                </label>
            @endforeach
        </section>

        <div class="flex items-center justify-between">
            <a href="{{ route('admin.projects.index') }}" class="text-sm font-medium text-muted hover:underline">← Kembali</a>
            <button type="submit" class="rounded-full bg-brown px-6 py-3 text-sm font-medium text-white hover:opacity-85">Simpan Project</button>
        </div>
    </form>

    @if ($project->exists)
        <section class="mt-8 rounded-lg border border-line bg-white p-6">
            <h2 class="font-display text-xl font-medium">Galeri Gambar</h2>

            <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($project->images as $image)
                    <figure class="overflow-hidden rounded-md border border-line">
                        <img src="{{ \Illuminate\Support\Facades\Storage::url($image->image_path) }}" alt="{{ $image->caption }}" class="h-36 w-full object-cover">
                        <figcaption class="flex items-center justify-between gap-2 border-t border-line bg-cream px-3 py-2 text-xs">
                            <span class="truncate text-muted">{{ $image->caption ?: 'Tanpa caption' }}</span>
                            <div class="flex items-center gap-3">
                                <form method="POST" action="{{ route('admin.projects.images.update', [$project, $image]) }}" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <div data-image-crop-field data-aspect="16/9" data-frame="16:9" data-auto-submit="1"
                                         data-crop-title="Sesuaikan gambar galeri">
                                        <input type="file" name="image" accept="image/*" class="hidden" data-image-crop-input>
                                        <button type="button" data-image-crop-existing
                                                data-image-crop-src="{{ \Illuminate\Support\Facades\Storage::url($image->image_path) }}"
                                                class="font-medium hover:underline">Sesuaikan</button>
                                    </div>
                                </form>
                                <form method="POST" action="{{ route('admin.projects.images.destroy', [$project, $image]) }}" data-confirm="Hapus gambar ini?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="font-medium text-[#b91c1c] hover:underline">Hapus</button>
                                </form>
                            </div>
                        </figcaption>
                    </figure>
                @empty
                    <p class="text-sm text-muted">Belum ada gambar galeri.</p>
                @endforelse
            </div>

            <form method="POST" action="{{ route('admin.projects.images.store', $project) }}" enctype="multipart/form-data"
                  class="mt-5 grid gap-3 rounded-md border border-dashed border-line bg-cream p-4 sm:grid-cols-[1fr_1fr_auto]">
                @csrf
                <x-admin.image-field name="image" label="Gambar" aspect="16/9" frame="16:9" :required="true"
                                      preview-width="w-32" crop-title="Sesuaikan gambar galeri" />
                <label class="{{ $label }}">Caption
                    <input type="text" name="caption" class="{{ $input }}">
                </label>
                <div class="flex items-end">
                    <button type="submit" class="rounded-md bg-brown px-4 py-2 text-sm font-medium text-white hover:opacity-85">Unggah</button>
                </div>
            </form>
        </section>
    @endif
@endsection
