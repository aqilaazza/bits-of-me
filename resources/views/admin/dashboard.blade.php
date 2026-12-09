@extends('layouts.admin')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')
    @php
        $cards = [
            ['label' => 'Projects', 'value' => $stats['projects'], 'route' => route('admin.projects.index')],
            ['label' => 'Experience', 'value' => $stats['experiences'], 'route' => route('admin.experiences.index')],
            ['label' => 'Skills', 'value' => $stats['skills'], 'route' => route('admin.skills.index')],
            ['label' => 'Education', 'value' => $stats['education'], 'route' => route('admin.education.index')],
            ['label' => 'Certifications', 'value' => $stats['certifications'], 'route' => route('admin.certifications.index')],
            ['label' => 'Awards', 'value' => $stats['awards'], 'route' => route('admin.awards.index')],
            ['label' => 'Pesan Baru', 'value' => $stats['messages'], 'route' => route('admin.messages.index')],
        ];
    @endphp

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($cards as $card)
            <a href="{{ $card['route'] }}" class="rounded-lg border border-line bg-white p-5 transition-colors hover:border-brown">
                <p class="font-mono text-[11px] uppercase tracking-wide text-muted">{{ $card['label'] }}</p>
                <p class="mt-2 font-display text-4xl font-medium">{{ $card['value'] }}</p>
            </a>
        @endforeach
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-2">
        <section class="rounded-lg border border-line bg-white p-6">
            <div class="flex items-center justify-between">
                <h2 class="font-display text-xl font-medium">Pesan Terbaru</h2>
                <a href="{{ route('admin.messages.index') }}" class="text-sm font-medium hover:underline">Lihat semua →</a>
            </div>

            @if ($recentMessages->isEmpty())
                <p class="mt-4 rounded-md border border-dashed border-line bg-cream p-4 text-sm text-muted">
                    Belum ada pesan masuk. Form kontak guest akan terhubung ke database pada tahap integrasi.
                </p>
            @else
                <ul class="mt-4 divide-y divide-line">
                    @foreach ($recentMessages as $message)
                        <li class="py-3">
                            <a href="{{ route('admin.messages.show', $message) }}" class="flex items-start justify-between gap-3 hover:underline">
                                <span>
                                    <span class="block text-sm font-medium">{{ $message->subject ?: '(Tanpa subjek)' }}</span>
                                    <span class="block text-xs text-muted">{{ $message->name }} · {{ $message->email }}</span>
                                </span>
                                <span class="whitespace-nowrap rounded-full bg-cream px-2 py-0.5 text-[11px] uppercase text-brown-soft">{{ $message->status }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        <section class="rounded-lg border border-line bg-white p-6">
            <h2 class="font-display text-xl font-medium">Akses Cepat</h2>
            <div class="mt-4 grid gap-2 sm:grid-cols-2">
                <a href="{{ route('admin.profile.edit') }}" class="rounded-md border border-line px-4 py-3 text-sm font-medium hover:bg-cream">Edit Profile</a>
                <a href="{{ route('admin.education.create') }}" class="rounded-md border border-line px-4 py-3 text-sm font-medium hover:bg-cream">+ Education</a>
                <a href="{{ route('admin.experiences.create') }}" class="rounded-md border border-line px-4 py-3 text-sm font-medium hover:bg-cream">+ Experience</a>
                <a href="{{ route('admin.projects.create') }}" class="rounded-md border border-line px-4 py-3 text-sm font-medium hover:bg-cream">+ Project</a>
                <a href="{{ route('admin.certifications.create') }}" class="rounded-md border border-line px-4 py-3 text-sm font-medium hover:bg-cream">+ Certification</a>
                <a href="{{ route('admin.awards.create') }}" class="rounded-md border border-line px-4 py-3 text-sm font-medium hover:bg-cream">+ Award</a>
            </div>
        </section>
    </div>
@endsection
