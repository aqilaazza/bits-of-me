@extends('layouts.admin')

@section('title', $certification->exists ? 'Edit Sertifikasi' : 'Tambah Sertifikasi')
@section('heading', $certification->exists ? 'Edit Sertifikasi' : 'Tambah Sertifikasi')

@section('content')
    @php
        $input = 'mt-1 w-full rounded-md border border-line bg-white px-3 py-2 text-sm focus:border-brown focus:outline-none';
        $label = 'block text-xs font-medium text-brown';
    @endphp

    <form method="POST"
          action="{{ $certification->exists ? route('admin.certifications.update', $certification) : route('admin.certifications.store') }}"
          enctype="multipart/form-data" class="space-y-6 rounded-lg border border-line bg-white p-6">
        @csrf
        @if ($certification->exists)
            @method('PUT')
        @endif

        <div class="grid gap-4 sm:grid-cols-2">
            <label class="{{ $label }}">Judul *
                <input type="text" name="title" value="{{ old('title', $certification->title) }}" required class="{{ $input }}">
            </label>
            <label class="{{ $label }}">Penerbit / Penyelenggara *
                <input type="text" name="issuer" value="{{ old('issuer', $certification->issuer) }}" required class="{{ $input }}">
            </label>
            <label class="{{ $label }}">Kategori
                <input type="text" name="category" value="{{ old('category', $certification->category) }}" class="{{ $input }}">
            </label>
            <label class="{{ $label }}">Credential ID
                <input type="text" name="credential_id" value="{{ old('credential_id', $certification->credential_id) }}" class="{{ $input }}">
            </label>
            <label class="{{ $label }}">Tanggal Terbit *
                <input type="date" name="issue_date" value="{{ old('issue_date', $certification->issue_date?->format('Y-m-d')) }}" required class="{{ $input }}">
            </label>
            <label class="{{ $label }}">Tanggal Kedaluwarsa
                <input type="date" name="expiry_date" value="{{ old('expiry_date', $certification->expiry_date?->format('Y-m-d')) }}" class="{{ $input }}">
            </label>
            <label class="{{ $label }}">Credential URL
                <input type="url" name="credential_url" value="{{ old('credential_url', $certification->credential_url) }}" class="{{ $input }}">
            </label>
            <label class="{{ $label }}">Urutan Tampil
                <input type="number" min="0" name="display_order" value="{{ old('display_order', $certification->display_order ?? 0) }}" class="{{ $input }}">
            </label>
            <div>
                <label class="{{ $label }}">Gambar / Cover
                    <input type="file" name="image" accept="image/*" class="{{ $input }}">
                </label>
                @if ($certification->image)
                    <img src="{{ \Illuminate\Support\Facades\Storage::url($certification->image) }}" alt="Cover" class="mt-2 h-16 w-28 rounded border border-line object-cover">
                @endif
            </div>
            <div>
                <label class="{{ $label }}">File Sertifikat (PDF/Gambar)
                    <input type="file" name="certificate_file" accept=".pdf,.jpg,.jpeg,.png" class="{{ $input }}">
                </label>
                @if ($certification->certificate_file)
                    <a href="{{ \Illuminate\Support\Facades\Storage::url($certification->certificate_file) }}" target="_blank" rel="noopener" class="mt-2 inline-block text-sm font-medium text-brown-soft hover:underline">Lihat file saat ini ↗</a>
                @endif
            </div>
        </div>

        <label class="{{ $label }}">Deskripsi
            <textarea name="description" rows="3" class="{{ $input }}">{{ old('description', $certification->description) }}</textarea>
        </label>

        <div class="flex items-center justify-between">
            <a href="{{ route('admin.certifications.index') }}" class="text-sm font-medium text-muted hover:underline">← Kembali</a>
            <button type="submit" class="rounded-full bg-brown px-6 py-3 text-sm font-medium text-white hover:opacity-85">Simpan</button>
        </div>
    </form>
@endsection
