@php
    // Experience otomatis aktif setelah route-nya dibuat.
    $links = [
        'Home' => [route('home'), 'home'],
        'About' => [route('home').'#about', null],
        'Projects' => [route('projects'), 'projects*'],
        'Skills' => [route('skills'), 'skills'],
        'Experience' => [Route::has('experience') ? route('experience') : null, 'experience'],
        'Achievements' => [route('achievements'), 'achievements'],
        'Contact' => [Route::has('contact') ? route('contact') : '#contact', 'contact'],
    ];

    $adminUrl = auth()->user()?->is_admin ? route('admin.home') : route('admin.login');
@endphp

<header class="sticky top-0 z-50 border-b border-line bg-white">
    <div class="mx-auto flex h-20 w-full max-w-[1200px] items-center justify-between px-5 sm:px-8">
        <a href="{{ route('home') }}" class="font-display text-2xl font-medium tracking-tight">Bits of Me</a>

        <button type="button" class="rounded-full border border-line px-4 py-2 text-xs font-medium lg:hidden"
                data-menu-toggle aria-controls="main-menu" aria-expanded="false">
            Menu
        </button>

        <nav id="main-menu" data-menu aria-label="Primary"
             class="absolute inset-x-0 top-20 hidden flex-col gap-4 border-b border-line bg-white p-5 lg:static lg:flex lg:flex-row lg:items-center lg:gap-8 lg:border-0 lg:p-0">
            @foreach ($links as $label => [$url, $pattern])
                @if ($url)
                    <a href="{{ $url }}"
                       class="w-fit border-b-2 pb-1 text-sm font-medium transition-colors hover:text-brown {{ $pattern && request()->routeIs($pattern) ? 'border-brown text-brown' : 'border-transparent text-muted' }}">
                        {{ $label }}
                    </a>
                @else
                    <span class="w-fit border-b-2 border-transparent pb-1 text-sm font-medium text-muted/50" title="Coming soon">{{ $label }}</span>
                @endif
            @endforeach

            <a href="{{ $adminUrl }}" class="w-fit rounded-full border border-line px-4 py-2 text-xs font-medium lg:hidden">Admin</a>
        </nav>

        <a href="{{ $adminUrl }}" class="hidden items-center gap-1.5 rounded-full border border-line px-4 py-2 text-xs font-medium hover:bg-cream lg:flex">
            <svg class="size-4" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <rect x="5" y="11" width="14" height="9" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/>
            </svg>
            Admin
        </a>
    </div>
</header>