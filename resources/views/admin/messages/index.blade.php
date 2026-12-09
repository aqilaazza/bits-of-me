@extends('layouts.admin')

@section('title', 'Contact Messages')
@section('heading', 'Contact Messages')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-muted">Pesan yang masuk melalui form kontak (aktif setelah integrasi frontend).</p>

        <form method="GET" action="{{ route('admin.messages.index') }}" class="flex items-center gap-2">
            <select name="status" class="rounded-md border border-line bg-white px-3 py-2 text-sm focus:border-brown focus:outline-none">
                <option value="">Semua status</option>
                @foreach (['new' => 'New', 'read' => 'Read', 'replied' => 'Replied', 'archived' => 'Archived'] as $value => $label)
                    <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="rounded-md border border-line px-3 py-2 text-xs font-medium hover:bg-cream">Filter</button>
        </form>
    </div>

    <div class="mt-5 overflow-hidden rounded-lg border border-line bg-white">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-line bg-cream text-xs uppercase tracking-wide text-muted">
                <tr>
                    <th class="px-4 py-3">Pengirim</th>
                    <th class="px-4 py-3">Subjek</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line">
                @forelse ($messages as $message)
                    <tr>
                        <td class="px-4 py-3">
                            <span class="block font-medium">{{ $message->name }}</span>
                            <span class="block text-xs text-muted">{{ $message->email }}</span>
                        </td>
                        <td class="px-4 py-3 text-muted">{{ $message->subject ?: '(Tanpa subjek)' }}</td>
                        <td class="px-4 py-3">
                            <span class="rounded-full bg-cream px-2 py-0.5 text-[11px] uppercase text-brown-soft">{{ $message->status }}</span>
                        </td>
                        <td class="px-4 py-3 text-muted">{{ $message->created_at->format('d M Y H:i') }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.messages.show', $message) }}" class="rounded-md border border-line px-3 py-1.5 text-xs font-medium hover:bg-cream">Lihat</a>
                                <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" data-confirm="Hapus pesan ini?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-md border border-[#efc9c4] px-3 py-1.5 text-xs font-medium text-[#b91c1c] hover:bg-[#fdf2f0]">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-10 text-center text-sm text-muted">Belum ada pesan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $messages->links() }}</div>
@endsection
