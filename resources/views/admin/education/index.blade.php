@extends('layouts.admin')

@section('title', 'Education')
@section('heading', 'Education')

@section('content')
    <div class="flex items-center justify-between">
        <p class="text-sm text-muted">Riwayat pendidikan yang tampil di halaman About.</p>
        <a href="{{ route('admin.education.create') }}" class="rounded-full bg-brown px-5 py-2.5 text-sm font-medium text-white hover:opacity-85">+ Tambah Education</a>
    </div>

    <div class="mt-5 overflow-hidden rounded-lg border border-line bg-white">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-line bg-cream text-xs uppercase tracking-wide text-muted">
                <tr>
                    <th class="px-4 py-3">Institusi</th>
                    <th class="px-4 py-3">Jenjang / Prodi</th>
                    <th class="px-4 py-3">Periode</th>
                    <th class="px-4 py-3">IPK</th>
                    <th class="px-4 py-3">Urutan</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line">
                @forelse ($educations as $education)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $education->institution }}</td>
                        <td class="px-4 py-3 text-muted">{{ $education->degree }}{{ $education->major ? ' · '.$education->major : '' }}</td>
                        <td class="px-4 py-3 text-muted">
                            {{ $education->start_date?->format('M Y') ?? '—' }} – {{ $education->end_date?->format('M Y') ?? 'Sekarang' }}
                        </td>
                        <td class="px-4 py-3 text-muted">{{ $education->gpa ?? '—' }}</td>
                        <td class="px-4 py-3 text-muted">{{ $education->display_order }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.education.edit', $education) }}" class="rounded-md border border-line px-3 py-1.5 text-xs font-medium hover:bg-cream">Edit</a>
                                <form method="POST" action="{{ route('admin.education.destroy', $education) }}" data-confirm="Hapus riwayat pendidikan ini?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-md border border-[#efc9c4] px-3 py-1.5 text-xs font-medium text-[#b91c1c] hover:bg-[#fdf2f0]">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-10 text-center text-sm text-muted">Belum ada data pendidikan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $educations->links() }}</div>
@endsection
