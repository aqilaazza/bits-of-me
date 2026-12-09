@extends('layouts.admin')

@section('title', 'Experience')
@section('heading', 'Experience')

@section('content')
    <div class="flex items-center justify-between">
        <p class="text-sm text-muted">Pengalaman kerja, magang, organisasi, dan pengembangan diri.</p>
        <a href="{{ route('admin.experiences.create') }}" class="rounded-full bg-brown px-5 py-2.5 text-sm font-medium text-white hover:opacity-85">+ Tambah Experience</a>
    </div>

    <div class="mt-5 overflow-hidden rounded-lg border border-line bg-white">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-line bg-cream text-xs uppercase tracking-wide text-muted">
                <tr>
                    <th class="px-4 py-3">Judul</th>
                    <th class="px-4 py-3">Organisasi</th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3">Periode</th>
                    <th class="px-4 py-3">Urutan</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line">
                @forelse ($experiences as $experience)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $experience->title }}</td>
                        <td class="px-4 py-3 text-muted">{{ $experience->organization }}</td>
                        <td class="px-4 py-3 text-muted">{{ $experience->category }}</td>
                        <td class="px-4 py-3 text-muted">
                            {{ $experience->start_date?->format('M Y') ?? '—' }} – {{ $experience->end_date?->format('M Y') ?? 'Sekarang' }}
                        </td>
                        <td class="px-4 py-3 text-muted">{{ $experience->display_order }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.experiences.edit', $experience) }}" class="rounded-md border border-line px-3 py-1.5 text-xs font-medium hover:bg-cream">Edit</a>
                                <form method="POST" action="{{ route('admin.experiences.destroy', $experience) }}" data-confirm="Hapus pengalaman ini?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-md border border-[#efc9c4] px-3 py-1.5 text-xs font-medium text-[#b91c1c] hover:bg-[#fdf2f0]">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-10 text-center text-sm text-muted">Belum ada data pengalaman.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $experiences->links() }}</div>
@endsection
