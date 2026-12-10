<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Admin') — {{ config('app.name') }}</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/admin.js'])
</head>
<body class="bg-cream font-body text-brown antialiased">
    <div data-admin-overlay class="fixed inset-0 z-30 hidden bg-black/40 lg:hidden"></div>

    <aside data-admin-sidebar
           class="fixed inset-y-0 left-0 z-40 flex w-72 -translate-x-full flex-col border-r border-line bg-white transition-transform lg:translate-x-0">
        <div class="flex h-20 items-center justify-between border-b border-line px-6">
            <a href="{{ route('admin.home') }}" class="font-display text-2xl font-medium tracking-tight">Bits of Me</a>
            <span class="rounded-full bg-cream px-2 py-0.5 font-mono text-[10px] uppercase text-brown-soft">Admin</span>
        </div>

        <nav class="flex-1 overflow-y-auto px-3 py-4 text-sm" aria-label="Menu admin">
            @php
                $link = fn (bool $active) => 'flex items-center rounded-md px-3 py-2 font-medium transition-colors '
                    .($active ? 'bg-brown text-white' : 'text-brown-soft hover:bg-cream');
                $group = 'mt-5 mb-1 px-3 font-mono text-[10px] uppercase tracking-wide text-muted';
            @endphp

            <a href="{{ route('admin.home') }}" class="{{ $link(request()->routeIs('admin.home')) }}">Dashboard</a>

            <p class="{{ $group }}">Konten Portfolio</p>
            <div class="space-y-1">
                <a href="{{ route('admin.profile.edit') }}" class="{{ $link(request()->routeIs('admin.profile.*')) }}">Profile / About Me</a>
                <a href="{{ route('admin.education.index') }}" class="{{ $link(request()->routeIs('admin.education.*')) }}">Education</a>
                <a href="{{ route('admin.experiences.index') }}" class="{{ $link(request()->routeIs('admin.experiences.*')) }}">Experience</a>
                <a href="{{ route('admin.projects.index') }}" class="{{ $link(request()->routeIs('admin.projects.*')) }}">Projects</a>
                <a href="{{ route('admin.skills.index') }}" class="{{ $link(request()->routeIs('admin.skills.*')) }}">Skills</a>
                <a href="{{ route('admin.skill-categories.index') }}" class="{{ $link(request()->routeIs('admin.skill-categories.*')) }}">Skill Categories</a>
                <a href="{{ route('admin.certifications.index') }}" class="{{ $link(request()->routeIs('admin.certifications.*')) }}">Certifications</a>
                <a href="{{ route('admin.awards.index') }}" class="{{ $link(request()->routeIs('admin.awards.*')) }}">Awards</a>
            </div>

            <p class="{{ $group }}">Interaksi</p>
            <div class="space-y-1">
                <a href="{{ route('admin.messages.index') }}" class="{{ $link(request()->routeIs('admin.messages.*')) }}">Contact Messages</a>
            </div>

            <p class="{{ $group }}">Pengaturan</p>
            <div class="space-y-1">
                <a href="{{ route('admin.settings.edit') }}" class="{{ $link(request()->routeIs('admin.settings.*')) }}">Website Settings</a>
            </div>
        </nav>

        <div class="border-t border-line p-4">
            <div class="mb-3 px-2">
                <p class="text-xs uppercase tracking-wide text-muted">Masuk sebagai</p>
                <p class="truncate text-sm font-medium">{{ auth()->user()?->name }}</p>
            </div>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="w-full rounded-md border border-line px-3 py-2 text-sm font-medium hover:bg-cream">
                    Log out
                </button>
            </form>
        </div>
    </aside>

    <div class="lg:pl-72">
        <header class="sticky top-0 z-20 flex h-20 items-center justify-between gap-4 border-b border-line bg-white px-5 sm:px-8">
            <div class="flex items-center gap-3">
                <button type="button" data-admin-toggle class="rounded-md border border-line px-3 py-2 text-xs font-medium lg:hidden">
                    Menu
                </button>
                <div>
                    <p class="font-mono text-[10px] uppercase tracking-wide text-muted">Admin Dashboard</p>
                    <h1 class="font-display text-2xl font-medium leading-tight">@yield('heading', 'Dashboard')</h1>
                </div>
            </div>

            <a href="{{ route('home') }}" target="_blank" rel="noopener"
               class="hidden rounded-full border border-line px-4 py-2 text-xs font-medium hover:bg-cream sm:inline-flex">
                Lihat Website ↗
            </a>
        </header>

        <main class="mx-auto w-full max-w-[1100px] px-5 py-8 sm:px-8">
            @if (session('status'))
                <div class="mb-6 rounded-md border border-[#b7d7c2] bg-[#eef7f0] px-4 py-3 text-sm text-[#2f5e41]" role="status">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 rounded-md border border-[#efc9c4] bg-[#fdf2f0] px-4 py-3 text-sm text-[#b91c1c]" role="alert">
                    <p class="font-medium">Periksa kembali input Anda:</p>
                    <ul class="mt-1 list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <dialog data-image-crop-modal
            class="m-auto max-h-[92vh] w-[min(94vw,880px)] overflow-hidden rounded-lg border border-line bg-white p-0 shadow-xl backdrop:bg-black/60">
        <div class="flex max-h-[92vh] flex-col">
            <div class="flex items-start justify-between gap-4 border-b border-line px-4 py-3 sm:px-6">
                <div>
                    <p class="font-mono text-[10px] uppercase tracking-wide text-muted">Review &amp; Crop</p>
                    <h2 class="font-display text-lg font-medium" data-image-crop-title>Sesuaikan gambar</h2>
                    <p class="mt-0.5 text-xs text-muted" data-image-crop-frame></p>
                </div>
                <button type="button" data-image-crop-close
                        class="rounded-md border border-line px-3 py-1.5 text-xs font-medium hover:bg-cream">
                    Tutup
                </button>
            </div>

            <div class="min-h-0 flex-1 bg-[#2b241f] p-3 sm:p-4">
                <div class="h-[45vh] w-full overflow-hidden sm:h-[55vh]" data-image-crop-stage>
                    <img data-image-crop-image alt="Pratinjau crop" class="block max-w-full">
                </div>
            </div>

            <div class="border-t border-line bg-white px-4 py-3 sm:px-6">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                    <label class="flex flex-1 items-center gap-3 text-xs font-medium text-brown">Zoom
                        <input type="range" min="1" max="3" step="0.01" value="1" data-image-crop-zoom
                               class="w-full accent-brown">
                    </label>
                    <div class="flex flex-wrap items-center gap-2">
                        <button type="button" data-image-crop-rotate="-90"
                                class="rounded-md border border-line px-3 py-1.5 text-xs font-medium hover:bg-cream">
                            Putar kiri
                        </button>
                        <button type="button" data-image-crop-rotate="90"
                                class="rounded-md border border-line px-3 py-1.5 text-xs font-medium hover:bg-cream">
                            Putar kanan
                        </button>
                        <button type="button" data-image-crop-reset
                                class="rounded-md border border-line px-3 py-1.5 text-xs font-medium hover:bg-cream">
                            Reset
                        </button>
                    </div>
                </div>

                <div class="mt-3 flex items-center justify-end gap-2">
                    <button type="button" data-image-crop-cancel
                            class="rounded-md border border-line px-4 py-2 text-sm font-medium hover:bg-cream">
                        Batal
                    </button>
                    <button type="button" data-image-crop-apply
                            class="rounded-md bg-brown px-4 py-2 text-sm font-medium text-white hover:opacity-85">
                        Gunakan
                    </button>
                </div>
            </div>
        </div>
    </dialog>
</body>
</html>
