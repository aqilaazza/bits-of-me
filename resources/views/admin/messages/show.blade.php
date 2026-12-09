@extends('layouts.admin')

@section('title', 'Detail Pesan')
@section('heading', 'Detail Pesan')

@section('content')
    <div class="grid gap-6 lg:grid-cols-[2fr_1fr]">
        <section class="rounded-lg border border-line bg-white p-6">
            <p class="font-mono text-xs uppercase text-muted">Subjek</p>
            <h2 class="mt-1 font-display text-2xl font-medium">{{ $message->subject ?: '(Tanpa subjek)' }}</h2>

            <div class="mt-4 flex flex-wrap gap-x-6 gap-y-1 text-sm text-muted">
                <span>Dari: <span class="font-medium text-brown">{{ $message->name }}</span></span>
                <span>Email: <a href="mailto:{{ $message->email }}" class="font-medium text-brown hover:underline">{{ $message->email }}</a></span>
                <span>{{ $message->created_at->format('d M Y H:i') }}</span>
            </div>

            <div class="mt-5 whitespace-pre-line rounded-md border border-line bg-cream p-4 text-sm leading-relaxed">
                {{ $message->message }}
            </div>
        </section>

        <aside class="space-y-4">
            <section class="rounded-lg border border-line bg-white p-6">
                <h3 class="font-display text-lg font-medium">Status</h3>
                <form method="POST" action="{{ route('admin.messages.update', $message) }}" class="mt-3 space-y-3">
                    @csrf
                    @method('PUT')
                    <select name="status" class="w-full rounded-md border border-line bg-white px-3 py-2 text-sm focus:border-brown focus:outline-none">
                        @foreach (['new' => 'New', 'read' => 'Read', 'replied' => 'Replied', 'archived' => 'Archived'] as $value => $label)
                            <option value="{{ $value }}" @selected($message->status === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="w-full rounded-md bg-brown px-4 py-2 text-sm font-medium text-white hover:opacity-85">Simpan Status</button>
                </form>
            </section>

            <section class="rounded-lg border border-line bg-white p-6">
                <h3 class="font-display text-lg font-medium">Aksi</h3>
                <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" data-confirm="Hapus pesan ini?" class="mt-3">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full rounded-md border border-[#efc9c4] px-4 py-2 text-sm font-medium text-[#b91c1c] hover:bg-[#fdf2f0]">Hapus Pesan</button>
                </form>
                <a href="{{ route('admin.messages.index') }}" class="mt-3 block text-center text-sm font-medium text-muted hover:underline">← Kembali ke daftar</a>
            </section>
        </aside>
    </div>
@endsection
