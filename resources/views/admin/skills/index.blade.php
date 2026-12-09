@extends('layouts.admin')

@section('title', 'Skills')
@section('heading', 'Skills')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <form method="GET" action="{{ route('admin.skills.index') }}" class="flex items-center gap-2">
            <select name="category" class="rounded-md border border-line bg-white px-3 py-2 text-sm focus:border-brown focus:outline-none">
                <option value="">Semua kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->name }}" @selected($selectedCategory === $category->name)>{{ $category->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="rounded-md border border-line px-3 py-2 text-xs font-medium hover:bg-cream">Filter</button>
        </form>

        <div class="flex gap-2">
            <a href="{{ route('admin.skill-categories.index') }}" class="rounded-md border border-line px-4 py-2 text-xs font-medium hover:bg-cream">Kategori</a>
            <a href="{{ route('admin.skills.create') }}" class="rounded-full bg-brown px-5 py-2.5 text-sm font-medium text-white hover:opacity-85">+ Tambah Skill</a>
        </div>
    </div>

    <div class="mt-5 overflow-hidden rounded-lg border border-line bg-white">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-line bg-cream text-xs uppercase tracking-wide text-muted">
                <tr>
                    <th class="px-4 py-3">Nama Skill</th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3">Deskripsi</th>
                    <th class="px-4 py-3">Urutan</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line">
                @forelse ($skills as $skill)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $skill->name }}</td>
                        <td class="px-4 py-3 text-muted">{{ $skill->category }}</td>
                        <td class="px-4 py-3 text-muted">{{ \Illuminate\Support\Str::limit($skill->description, 60) }}</td>
                        <td class="px-4 py-3 text-muted">{{ $skill->display_order }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.skills.edit', $skill) }}" class="rounded-md border border-line px-3 py-1.5 text-xs font-medium hover:bg-cream">Edit</a>
                                <form method="POST" action="{{ route('admin.skills.destroy', $skill) }}" data-confirm="Hapus skill ini?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-md border border-[#efc9c4] px-3 py-1.5 text-xs font-medium text-[#b91c1c] hover:bg-[#fdf2f0]">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-10 text-center text-sm text-muted">Belum ada skill.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $skills->links() }}</div>
@endsection
