@extends('layouts.admin')

@section('title', $education->exists ? 'Edit Education' : 'Tambah Education')
@section('heading', $education->exists ? 'Edit Education' : 'Tambah Education')

@section('content')
    @php
        $input = 'mt-1 w-full rounded-md border border-line bg-white px-3 py-2 text-sm focus:border-brown focus:outline-none';
        $label = 'block text-xs font-medium text-brown';
    @endphp

    <form method="POST"
          action="{{ $education->exists ? route('admin.education.update', $education) : route('admin.education.store') }}"
          enctype="multipart/form-data" class="space-y-6">
        @csrf
        @if ($education->exists)
            @method('PUT')
        @endif

        <section class="rounded-lg border border-line bg-white p-6">
            <div class="grid gap-4 sm:grid-cols-2">
                <label class="{{ $label }}">Institusi *
                    <input type="text" name="institution" value="{{ old('institution', $education->institution) }}" required class="{{ $input }}">
                </label>
                <label class="{{ $label }}">Jenjang / Gelar
                    <input type="text" name="degree" value="{{ old('degree', $education->degree) }}" placeholder="mis. S1" class="{{ $input }}">
                </label>
                <label class="{{ $label }}">Program Studi
                    <input type="text" name="major" value="{{ old('major', $education->major) }}" class="{{ $input }}">
                </label>
                <label class="{{ $label }}">Fakultas
                    <input type="text" name="faculty" value="{{ old('faculty', $education->faculty) }}" class="{{ $input }}">
                </label>
                <label class="{{ $label }}">Lokasi
                    <input type="text" name="location" value="{{ old('location', $education->location) }}" class="{{ $input }}">
                </label>
                <label class="{{ $label }}">IPK
                    <input type="number" step="0.01" min="0" max="4" name="gpa" value="{{ old('gpa', $education->gpa) }}" class="{{ $input }}">
                </label>
                <label class="{{ $label }}">Tanggal Mulai
                    <input type="date" name="start_date" value="{{ old('start_date', $education->start_date?->format('Y-m-d')) }}" class="{{ $input }}">
                </label>
                <label class="{{ $label }}">Tanggal Selesai (kosongkan jika masih berjalan)
                    <input type="date" name="end_date" value="{{ old('end_date', $education->end_date?->format('Y-m-d')) }}" class="{{ $input }}">
                </label>
                <label class="{{ $label }}">Urutan Tampil
                    <input type="number" min="0" name="display_order" value="{{ old('display_order', $education->display_order ?? 0) }}" class="{{ $input }}">
                </label>
                <div>
                    <label class="{{ $label }}">Logo Kampus
                        <input type="file" name="logo" accept="image/*" class="{{ $input }}">
                    </label>
                    @if ($education->logo)
                        <img src="{{ \Illuminate\Support\Facades\Storage::url($education->logo) }}" alt="Logo" class="mt-2 h-14 w-14 rounded border border-line object-contain">
                    @endif
                </div>
            </div>

            <label class="{{ $label }} mt-4">Deskripsi
                <textarea name="description" rows="3" class="{{ $input }}">{{ old('description', $education->description) }}</textarea>
            </label>

            <label class="{{ $label }} mt-4">Prestasi Akademik (satu per baris)
                <textarea name="achievements_text" rows="3" class="{{ $input }}">{{ old('achievements_text', $achievementsText) }}</textarea>
            </label>
        </section>

        <div class="flex items-center justify-between">
            <a href="{{ route('admin.education.index') }}" class="text-sm font-medium text-muted hover:underline">← Kembali</a>
            <button type="submit" class="rounded-full bg-brown px-6 py-3 text-sm font-medium text-white hover:opacity-85">Simpan</button>
        </div>
    </form>
@endsection
