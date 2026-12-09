@extends('layouts.admin')

@section('title', 'Awards')
@section('heading', 'Awards & Achievements')

@section('content')
    <div class="flex items-center justify-between">
        <p class="text-sm text-muted">Penghargaan, kompetisi, dan pencapaian.</p>
        <a href="{{ route('admin.awards.create') }}" class="rounded-full bg-brown px-5 py-2.5 text-sm font-medium text-white hover:opacity-85">+ Tambah Penghargaan</a>
    </div>

    <div class="mt-5 overflow-hidden rounded-lg border border-line bg-white">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-line bg-cream text-xs uppercase tracking-wide text-muted">
                <tr>
                    <th class="px-4 py-3">Judul</th>
                    <th class="px-4 py-3">Penyelenggara</th>
                    <th class="px-4 py-3">Badge</th>
                    <th class="px-4 py-3">Tahun</th>
                    <th class="px-4 py-3">Featured</th>
                    <th class="px-4 py-3">Urutan</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line">
                @forelse ($awards as $award)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $award->title }}</td>
                        <td class="px-4 py-3 text-muted">{{ $award->organizer }}</td>
                        <td class="px-4 py-3 text-muted">{{ $award->badge ?? '—' }}</td>
                        <td class="px-4 py-3 text-muted">{{ $award->year ?? '—' }}</td>
                        <td class="px-4 py-3 text-muted">{{ $award->is_featured ? 'Ya' : 'Tidak' }}</td>
                        <td class="px-4 py-3 text-muted">{{ $award->display_order }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.awards.edit', $award) }}" class="rounded-md border border-line px-3 py-1.5 text-xs font-medium hover:bg-cream">Edit</a>
                                <form method="POST" action="{{ route('admin.awards.destroy', $award) }}" data-confirm="Hapus penghargaan ini?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-md border border-[#efc9c4] px-3 py-1.5 text-xs font-medium text-[#b91c1c] hover:bg-[#fdf2f0]">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-10 text-center text-sm text-muted">Belum ada penghargaan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $awards->links() }}</div>
@endsection
