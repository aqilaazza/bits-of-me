@extends('layouts.admin')

@section('title', $skill->exists ? 'Edit Skill' : 'Tambah Skill')
@section('heading', $skill->exists ? 'Edit Skill' : 'Tambah Skill')

@section('content')
    @php
        $input = 'mt-1 w-full rounded-md border border-line bg-white px-3 py-2 text-sm focus:border-brown focus:outline-none';
        $label = 'block text-xs font-medium text-brown';
    @endphp

    @if ($categories->isEmpty())
        <div class="mb-4 rounded-md border border-[#efc9c4] bg-[#fdf2f0] px-4 py-3 text-sm text-[#b91c1c]">
            Belum ada kategori skill. <a href="{{ route('admin.skill-categories.create') }}" class="font-medium underline">Buat kategori dulu</a>.
        </div>
    @endif

    <form method="POST"
          action="{{ $skill->exists ? route('admin.skills.update', $skill) : route('admin.skills.store') }}"
          class="space-y-6 rounded-lg border border-line bg-white p-6">
        @csrf
        @if ($skill->exists)
            @method('PUT')
        @endif

        <div class="grid gap-4 sm:grid-cols-2">
            <label class="{{ $label }}">Nama Skill *
                <input type="text" name="name" value="{{ old('name', $skill->name) }}" required class="{{ $input }}">
            </label>
            <label class="{{ $label }}">Kategori *
                <select name="category" required class="{{ $input }}">
                    <option value="">Pilih kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->name }}" @selected(old('category', $skill->category) === $category->name)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </label>
            <label class="{{ $label }}">Urutan Tampil
                <input type="number" min="0" name="display_order" value="{{ old('display_order', $skill->display_order ?? 0) }}" class="{{ $input }}">
            </label>
        </div>

        <label class="{{ $label }}">Deskripsi
            <textarea name="description" rows="3" class="{{ $input }}">{{ old('description', $skill->description) }}</textarea>
        </label>

        <div class="flex items-center justify-between">
            <a href="{{ route('admin.skills.index') }}" class="text-sm font-medium text-muted hover:underline">← Kembali</a>
            <button type="submit" class="rounded-full bg-brown px-6 py-3 text-sm font-medium text-white hover:opacity-85">Simpan</button>
        </div>
    </form>
@endsection
