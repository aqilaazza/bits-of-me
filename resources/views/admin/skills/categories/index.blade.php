@extends('layouts.admin')

@section('title', 'Skill Categories')
@section('heading', 'Skill Categories')

@section('content')
    <div class="flex items-center justify-between gap-3">
        <p class="text-sm text-muted">Kategori/group untuk halaman Skills. Tandai “Featured” agar muncul sebagai fokus di Home.</p>
        <div class="flex shrink-0 gap-2">
            <a href="{{ route('admin.skills.index') }}" class="rounded-md border border-line px-4 py-2 text-xs font-medium hover:bg-cream">Daftar Skill</a>
            <a href="{{ route('admin.skill-categories.create') }}" class="rounded-full bg-brown px-5 py-2.5 text-sm font-medium text-white hover:opacity-85">+ Tambah Kategori</a>
        </div>
    </div>

    <div class="mt-5 overflow-hidden rounded-lg border border-line bg-white">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-line bg-cream text-xs uppercase tracking-wide text-muted">
                <tr>
                    <th class="px-4 py-3">Nama</th>
                    <th class="px-4 py-3">Label</th>
                    <th class="px-4 py-3">Featured</th>
                    <th class="px-4 py-3">Jumlah Skill</th>
                    <th class="px-4 py-3">Urutan</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line">
                @forelse ($categories as $category)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $category->name }}</td>
                        <td class="px-4 py-3 text-muted">{{ $category->label ?? '—' }}</td>
                        <td class="px-4 py-3 text-muted">{{ $category->is_featured ? 'Ya' : 'Tidak' }}</td>
                        <td class="px-4 py-3 text-muted">{{ $category->skills_count }}</td>
                        <td class="px-4 py-3 text-muted">{{ $category->display_order }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.skill-categories.edit', $category) }}" class="rounded-md border border-line px-3 py-1.5 text-xs font-medium hover:bg-cream">Edit</a>
                                <form method="POST" action="{{ route('admin.skill-categories.destroy', $category) }}" data-confirm="Hapus kategori ini? Skill di dalamnya juga akan terpengaruh.">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-md border border-[#efc9c4] px-3 py-1.5 text-xs font-medium text-[#b91c1c] hover:bg-[#fdf2f0]">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-10 text-center text-sm text-muted">Belum ada kategori skill.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $categories->links() }}</div>
@endsection
