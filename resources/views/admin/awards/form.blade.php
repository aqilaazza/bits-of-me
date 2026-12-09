@extends('layouts.admin')

@section('title', $award->exists ? 'Edit Penghargaan' : 'Tambah Penghargaan')
@section('heading', $award->exists ? 'Edit Penghargaan' : 'Tambah Penghargaan')

@section('content')
    @php
        $input = 'mt-1 w-full rounded-md border border-line bg-white px-3 py-2 text-sm focus:border-brown focus:outline-none';
        $label = 'block text-xs font-medium text-brown';
    @endphp

    <form method="POST"
          action="{{ $award->exists ? route('admin.awards.update', $award) : route('admin.awards.store') }}"
          enctype="multipart/form-data" class="space-y-6 rounded-lg border border-line bg-white p-6">
        @csrf
        @if ($award->exists)
            @method('PUT')
        @endif

        <div class="grid gap-4 sm:grid-cols-2">
            <label class="{{ $label }}">Judul *
                <input type="text" name="title" value="{{ old('title', $award->title) }}" required class="{{ $input }}">
            </label>
            <label class="{{ $label }}">Penyelenggara *
                <input type="text" name="organizer" value="{{ old('organizer', $award->organizer) }}" required class="{{ $input }}">
            </label>
            <label class="{{ $label }}">Tingkat
                <input type="text" name="level" value="{{ old('level', $award->level) }}" placeholder="Nasional / Internasional" class="{{ $input }}">
            </label>
            <label class="{{ $label }}">Badge / Peringkat
                <input type="text" name="badge" value="{{ old('badge', $award->badge) }}" placeholder="mis. 1st Place Winner" class="{{ $input }}">
            </label>
            <label class="{{ $label }}">Tahun
                <input type="number" min="1900" max="2100" name="year" value="{{ old('year', $award->year) }}" class="{{ $input }}">
            </label>
            <label class="{{ $label }}">Urutan Tampil
                <input type="number" min="0" name="display_order" value="{{ old('display_order', $award->display_order ?? 0) }}" class="{{ $input }}">
            </label>
            <div class="sm:col-span-2">
                <label class="{{ $label }}">Dokumentasi / Gambar
                    <input type="file" name="image" accept="image/*" class="{{ $input }}">
                </label>
                @if ($award->image)
                    <img src="{{ \Illuminate\Support\Facades\Storage::url($award->image) }}" alt="Dokumentasi" class="mt-2 h-20 w-32 rounded border border-line object-cover">
                @endif
            </div>
        </div>

        <label class="{{ $label }}">Deskripsi
            <textarea name="description" rows="3" class="{{ $input }}">{{ old('description', $award->description) }}</textarea>
        </label>

        <label class="flex items-center gap-2 text-sm font-medium">
            <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $award->is_featured))>
            Tandai sebagai pencapaian unggulan
        </label>

        <div class="flex items-center justify-between">
            <a href="{{ route('admin.awards.index') }}" class="text-sm font-medium text-muted hover:underline">← Kembali</a>
            <button type="submit" class="rounded-full bg-brown px-6 py-3 text-sm font-medium text-white hover:opacity-85">Simpan</button>
        </div>
    </form>
@endsection
