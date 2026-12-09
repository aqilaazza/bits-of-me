@extends('layouts.admin')

@section('title', $category->exists ? 'Edit Kategori' : 'Tambah Kategori')
@section('heading', $category->exists ? 'Edit Kategori Skill' : 'Tambah Kategori Skill')

@section('content')
    @php
        $input = 'mt-1 w-full rounded-md border border-line bg-white px-3 py-2 text-sm focus:border-brown focus:outline-none';
        $label = 'block text-xs font-medium text-brown';
    @endphp

    <form method="POST"
          action="{{ $category->exists ? route('admin.skill-categories.update', $category) : route('admin.skill-categories.store') }}"
          class="space-y-6 rounded-lg border border-line bg-white p-6">
        @csrf
        @if ($category->exists)
            @method('PUT')
        @endif

        <div class="grid gap-4 sm:grid-cols-2">
            <label class="{{ $label }}">Nama Kategori *
                <input type="text" name="name" value="{{ old('name', $category->name) }}" required class="{{ $input }}">
            </label>
            <label class="{{ $label }}">Label (opsional)
                <input type="text" name="label" value="{{ old('label', $category->label) }}" placeholder="mis. Core Discipline" class="{{ $input }}">
            </label>
            <label class="{{ $label }}">Tools Label (untuk Home)
                <input type="text" name="tools_label" value="{{ old('tools_label', $category->tools_label) }}" placeholder="mis. BRD · BPMN" class="{{ $input }}">
            </label>
            <label class="{{ $label }}">Urutan Tampil
                <input type="number" min="0" name="display_order" value="{{ old('display_order', $category->display_order ?? 0) }}" class="{{ $input }}">
            </label>
        </div>

        <label class="{{ $label }}">Deskripsi
            <textarea name="description" rows="3" class="{{ $input }}">{{ old('description', $category->description) }}</textarea>
        </label>

        <label class="flex items-center gap-2 text-sm font-medium">
            <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $category->is_featured))>
            Tampilkan sebagai fokus di Home
        </label>

        <div class="flex items-center justify-between">
            <a href="{{ route('admin.skill-categories.index') }}" class="text-sm font-medium text-muted hover:underline">← Kembali</a>
            <button type="submit" class="rounded-full bg-brown px-6 py-3 text-sm font-medium text-white hover:opacity-85">Simpan</button>
        </div>
    </form>
@endsection
