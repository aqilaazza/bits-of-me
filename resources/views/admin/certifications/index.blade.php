@extends('layouts.admin')

@section('title', 'Certifications')
@section('heading', 'Certifications')

@section('content')
    <div class="flex items-center justify-between">
        <p class="text-sm text-muted">Sertifikasi dan pelatihan profesional.</p>
        <a href="{{ route('admin.certifications.create') }}" class="rounded-full bg-brown px-5 py-2.5 text-sm font-medium text-white hover:opacity-85">+ Tambah Sertifikasi</a>
    </div>

    <div class="mt-5 overflow-hidden rounded-lg border border-line bg-white">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-line bg-cream text-xs uppercase tracking-wide text-muted">
                <tr>
                    <th class="px-4 py-3">Judul</th>
                    <th class="px-4 py-3">Penerbit</th>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3">Credential ID</th>
                    <th class="px-4 py-3">Urutan</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line">
                @forelse ($certifications as $certification)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $certification->title }}</td>
                        <td class="px-4 py-3 text-muted">{{ $certification->issuer }}</td>
                        <td class="px-4 py-3 text-muted">{{ $certification->issue_date?->format('M Y') ?? '—' }}</td>
                        <td class="px-4 py-3 text-muted">{{ $certification->credential_id ?? '—' }}</td>
                        <td class="px-4 py-3 text-muted">{{ $certification->display_order }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.certifications.edit', $certification) }}" class="rounded-md border border-line px-3 py-1.5 text-xs font-medium hover:bg-cream">Edit</a>
                                <form method="POST" action="{{ route('admin.certifications.destroy', $certification) }}" data-confirm="Hapus sertifikasi ini?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-md border border-[#efc9c4] px-3 py-1.5 text-xs font-medium text-[#b91c1c] hover:bg-[#fdf2f0]">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-10 text-center text-sm text-muted">Belum ada sertifikasi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $certifications->links() }}</div>
@endsection
