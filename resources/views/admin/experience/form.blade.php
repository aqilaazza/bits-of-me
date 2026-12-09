@extends('layouts.admin')

@section('title', $experience->exists ? 'Edit Experience' : 'Tambah Experience')
@section('heading', $experience->exists ? 'Edit Experience' : 'Tambah Experience')

@section('content')
    @php
        $input = 'mt-1 w-full rounded-md border border-line bg-white px-3 py-2 text-sm focus:border-brown focus:outline-none';
        $label = 'block text-xs font-medium text-brown';
    @endphp

    <form method="POST"
          action="{{ $experience->exists ? route('admin.experiences.update', $experience) : route('admin.experiences.store') }}"
          enctype="multipart/form-data" class="space-y-6">
        @csrf
        @if ($experience->exists)
            @method('PUT')
        @endif

        <section class="rounded-lg border border-line bg-white p-6">
            <div class="grid gap-4 sm:grid-cols-2">
                <label class="{{ $label }}">Judul / Posisi *
                    <input type="text" name="title" value="{{ old('title', $experience->title) }}" required class="{{ $input }}">
                </label>
                <label class="{{ $label }}">Organisasi *
                    <input type="text" name="organization" value="{{ old('organization', $experience->organization) }}" required class="{{ $input }}">
                </label>
                @php
                    $currentCategory = old('category', $experience->category);
                    $isCustomCategory = $currentCategory !== null
                        && $currentCategory !== ''
                        && ! in_array($currentCategory, $categories, true);
                @endphp
                <div>
                    <label class="{{ $label }}">Kategori *
                        <select data-category-select class="{{ $input }}">
                            <option value="">— Pilih kategori —</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category }}" @selected($currentCategory === $category)>{{ $category }}</option>
                            @endforeach
                            <option value="__other" @selected($isCustomCategory)>Lainnya (isi manual)</option>
                        </select>
                        <input type="text" name="category" data-category-input value="{{ $currentCategory }}"
                               placeholder="Ketik kategori baru" class="{{ $input }} mt-2 {{ $isCustomCategory ? '' : 'hidden' }}">
                    </label>
                </div>
                <label class="{{ $label }}">Lokasi / Catatan
                    <input type="text" name="location" value="{{ old('location', $experience->location) }}" class="{{ $input }}">
                </label>
                <label class="{{ $label }}">Tanggal Mulai *
                    <input type="date" name="start_date" value="{{ old('start_date', $experience->start_date?->format('Y-m-d')) }}" required class="{{ $input }}">
                </label>
                <label class="{{ $label }}">Tanggal Selesai (kosongkan jika berlanjut)
                    <input type="date" name="end_date" value="{{ old('end_date', $experience->end_date?->format('Y-m-d')) }}" class="{{ $input }}">
                </label>
                <label class="{{ $label }}">Urutan Tampil
                    <input type="number" min="0" name="display_order" value="{{ old('display_order', $experience->display_order ?? 0) }}" class="{{ $input }}">
                </label>
                <div>
                    <label class="{{ $label }}">Gambar
                        <input type="file" name="image" accept="image/*" class="{{ $input }}">
                    </label>
                    @if ($experience->image)
                        <img src="{{ \Illuminate\Support\Facades\Storage::url($experience->image) }}" alt="Gambar" class="mt-2 h-16 w-28 rounded border border-line object-cover">
                    @endif
                </div>
            </div>

            <label class="{{ $label }} mt-4">Deskripsi
                <textarea name="description" rows="3" class="{{ $input }}">{{ old('description', $experience->description) }}</textarea>
            </label>

            <label class="{{ $label }} mt-4">Kontribusi (satu per baris)
                <textarea name="contributions_text" rows="3" class="{{ $input }}">{{ old('contributions_text', $contributionsText) }}</textarea>
            </label>

            <label class="{{ $label }} mt-4">Tags (satu per baris)
                <textarea name="tags_text" rows="2" class="{{ $input }}">{{ old('tags_text', $tagsText) }}</textarea>
            </label>

            <label class="{{ $label }} mt-4">Detail Tambahan
                <textarea name="details" rows="2" class="{{ $input }}">{{ old('details', $experience->details) }}</textarea>
            </label>
        </section>

        <div class="flex items-center justify-between">
            <a href="{{ route('admin.experiences.index') }}" class="text-sm font-medium text-muted hover:underline">← Kembali</a>
            <button type="submit" class="rounded-full bg-brown px-6 py-3 text-sm font-medium text-white hover:opacity-85">Simpan</button>
        </div>
    </form>
@endsection
