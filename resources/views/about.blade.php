@extends('layouts.portfolio')

@section('title', 'About — Bits of Me')

@php
    $wrap = 'mx-auto w-full max-w-[1200px] px-5 sm:px-8';
    $eyebrow = 'font-mono text-xs uppercase tracking-[0.6px] text-brown-soft';
    $heading = 'mt-2 font-display text-[28px] font-medium leading-tight sm:text-[34px]';
    $button = 'inline-flex items-center gap-2 rounded-full px-6 py-3 text-sm font-medium transition-opacity hover:opacity-85';
    $format = fn ($date) => \Illuminate\Support\Carbon::parse($date)->format('M Y');

    $isCertification = fn (array $item) => ($item['type'] ?? null) === 'certification' || ($item['badge'] ?? null) === 'Certification';

    // Sertifikasi selalu di atas, lalu penghargaan / winner di bawahnya.
    $milestones = collect($milestones)
        ->sortBy(fn (array $item) => $isCertification($item) ? 0 : 1)
        ->values();
@endphp

@section('content')
    {{-- Intro --}}
    <section class="border-b border-line bg-cream py-14 lg:py-20">
        <div class="{{ $wrap }} grid items-center gap-12 lg:grid-cols-12">
            <figure class="lg:col-span-5">
                <div class="rounded-lg border border-line bg-white p-3">
                    <x-portfolio.image :src="$profile['about_portrait'] ?? 'images/portfolio/about-portrait.png'" :alt="$profile['full_name']" class="h-[420px] w-full rounded" />
                </div>
                <figcaption class="mt-3 flex justify-between px-1 font-mono text-xs uppercase text-muted">
                    <span>{{ $profile['full_name'] }}</span>
                    <span class="text-brown-soft">{{ $profile['location'] }}</span>
                </figcaption>
            </figure>

            <div class="lg:col-span-7">
                <p class="{{ $eyebrow }}">{{ $about['eyebrow'] }}</p>
                <h1 class="mt-3 font-display text-[36px] font-medium leading-tight sm:text-[48px]">Hi, I’m {{ $profile['full_name'] }}.</h1>

                <div class="mt-5 space-y-4 text-base leading-[26px] text-muted">
                    @foreach ($about['paragraphs'] as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>

                <dl class="mt-8 grid gap-4 sm:grid-cols-3">
                    @foreach ($about['facts'] as $fact)
                        <div class="rounded-lg border border-line bg-white p-4">
                            <dt class="font-mono text-[11px] uppercase text-brown-soft">{{ $fact['label'] }}</dt>
                            <dd class="mt-1 text-sm font-medium">{{ $fact['value'] }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        </div>
    </section>

    {{-- Academic journey --}}
    <section class="border-b border-line bg-white py-14 lg:py-16">
        <div class="mx-auto w-full max-w-[1000px] px-5 sm:px-8">
            <p class="{{ $eyebrow }}">Education</p>
            <h2 class="{{ $heading }}">My Academic Journey</h2>

            @php
                $educationFacts = array_filter([
                    'GPA' => $about['education']['gpa'] !== null ? number_format($about['education']['gpa'], 2).' / 4.00' : null,
                    'Major' => $about['education']['major'] ?: null,
                    'Faculty' => $about['education']['faculty'] ?: null,
                    'Location' => $about['education']['location'] ?: null,
                ]);

                $hasCoursework = ! empty($about['education']['coursework']);
                $hasActivities = ! empty($about['education']['activities']);
            @endphp

            <article class="mt-8 rounded-lg border border-line bg-cream p-6 sm:p-8">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div class="flex items-center gap-4">
                        @if ($about['education']['logo'])
                            <img src="{{ asset($about['education']['logo']) }}"
                                 alt="Logo {{ $about['education']['school'] }}"
                                 loading="lazy"
                                 class="h-16 w-16 shrink-0 object-contain">
                        @endif
                        <div>
                            <h3 class="font-display text-2xl font-medium leading-8">{{ $about['education']['degree'] }}</h3>
                            <p class="mt-1 text-sm text-muted">{{ $about['education']['school'] }}</p>
                        </div>
                    </div>
                    <span class="font-mono text-xs text-muted">{{ $about['education']['period'] }}</span>
                </div>

                @if ($educationFacts)
                    <dl class="mt-5 flex flex-wrap gap-x-6 gap-y-2 border-t border-line pt-4">
                        @foreach ($educationFacts as $label => $value)
                            <div class="flex items-baseline gap-1.5">
                                <dt class="font-mono text-[10px] uppercase tracking-wide text-brown-soft">{{ $label }}</dt>
                                <dd class="text-[13px] font-medium leading-5">{{ $value }}</dd>
                            </div>
                        @endforeach
                    </dl>
                @endif

                @if ($hasCoursework || $hasActivities)
                    <div class="mt-6 grid gap-6 {{ $hasCoursework && $hasActivities ? 'md:grid-cols-2' : '' }}">
                        @if ($hasCoursework)
                            <div>
                                <h4 class="text-xs font-semibold uppercase tracking-wide">Relevant Coursework</h4>
                                <ul class="mt-3 flex flex-wrap gap-2">
                                    @foreach ($about['education']['coursework'] as $course)
                                        <li class="rounded-full border border-line bg-white px-3 py-1 text-xs">{{ $course }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        @if ($hasActivities)
                            <div>
                                <h4 class="text-xs font-semibold uppercase tracking-wide">Academic Activities</h4>
                                <ul class="mt-3 list-disc space-y-1.5 pl-5 text-[13px] leading-[19px] text-muted">
                                    @foreach ($about['education']['activities'] as $activity)
                                        <li>{{ $activity }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                @endif
            </article>
        </div>
    </section>

    {{-- Where I've grown --}}
    <section class="border-b border-line bg-cream py-14 lg:py-16">
        <div class="mx-auto w-full max-w-[1000px] px-5 sm:px-8">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <div>
                    <p class="{{ $eyebrow }}">Experience</p>
                    <h2 class="{{ $heading }}">Where I’ve Grown</h2>
                </div>
                <a href="{{ route('experience') }}" class="text-sm font-medium hover:underline">View Full Timeline →</a>
            </div>

            <ul class="mt-8 space-y-4">
                @foreach ($experiences as $item)
                    <li class="rounded-lg border border-line bg-white p-5 sm:p-6">
                        <div class="flex flex-wrap items-start justify-between gap-2">
                            <div>
                                <h3 class="font-display text-xl font-medium leading-7">{{ $item['title'] }}</h3>
                                <p class="mt-0.5 text-sm font-semibold text-brown-soft">{{ $item['organization'] }}</p>
                            </div>
                            <span class="font-mono text-xs text-muted">{{ $format($item['start_date']) }}{{ $item['end_date'] ? ' – '.$format($item['end_date']) : '' }}</span>
                        </div>
                        <div class="mt-4 flex flex-col gap-6 md:flex-row md:items-center">
                            <p class="flex-1 text-sm leading-[22px] text-muted">{{ $item['description'] }}</p>
                            @isset($item['image'])
                                <x-portfolio.image :src="$item['image']" :alt="$item['organization']" class="h-40 w-full shrink-0 rounded border border-line md:w-72" />
                            @endisset
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- Milestones --}}
    <section class="border-b border-line bg-white py-14 lg:py-16">
        <div class="mx-auto w-full max-w-[1000px] px-5 sm:px-8">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <div>
                    <p class="{{ $eyebrow }}">Achievements</p>
                    <h2 class="{{ $heading }}">Milestones Along the Way</h2>
                </div>
                <a href="{{ route('achievements') }}" class="text-sm font-medium hover:underline">All Achievements →</a>
            </div>

            <div class="mt-8 grid gap-4 md:grid-cols-2">
                @foreach ($milestones as $milestone)
                    @if ($isCertification($milestone))
                        <article class="overflow-hidden rounded-lg border border-line bg-cream md:col-span-2 md:grid md:grid-cols-2">
                            @if (! empty($milestone['image']))
                                <div class="aspect-[19/10] w-full overflow-hidden border-b border-line bg-white md:border-b-0 md:border-r">
                                    <x-portfolio.image :src="$milestone['image']" :alt="$milestone['title']" class="h-full w-full" />
                                </div>
                            @endif
                            <div class="flex flex-col justify-center p-5 sm:p-6">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="rounded-full bg-white px-2.5 py-0.5 text-[11px] font-medium">{{ $milestone['badge'] }}</span>
                                    <span class="font-mono text-xs text-muted">{{ $milestone['year'] }}</span>
                                </div>
                                <h3 class="mt-3 font-display text-xl font-medium leading-7">{{ $milestone['title'] }}</h3>
                                <p class="mt-2 text-sm leading-[22px] text-muted">{{ $milestone['description'] }}</p>
                            </div>
                        </article>
                    @else
                        <article class="overflow-hidden rounded-lg border border-line bg-cream">
                            @if (! empty($milestone['image']))
                                <div class="aspect-[4/1] w-full overflow-hidden border-b border-line bg-white">
                                    <x-portfolio.image :src="$milestone['image']" :alt="$milestone['title']" class="h-full w-full" />
                                </div>
                            @endif
                            <div class="p-5">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="rounded-full bg-white px-2.5 py-0.5 text-[11px] font-medium">{{ $milestone['badge'] }}</span>
                                    <span class="font-mono text-xs text-muted">{{ $milestone['year'] }}</span>
                                </div>
                                <h3 class="mt-3 font-display text-xl font-medium leading-7">{{ $milestone['title'] }}</h3>
                                <p class="mt-2 text-sm leading-[22px] text-muted">{{ $milestone['description'] }}</p>
                            </div>
                        </article>
                    @endif
                @endforeach
            </div>
        </div>
    </section>

    {{-- Interests --}}
    <section class="border-b border-line bg-cream py-14 lg:py-16">
        <div class="mx-auto w-full max-w-[1000px] px-5 sm:px-8">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <div>
                    <p class="{{ $eyebrow }}">Curiosity &amp; Growth</p>
                    <h2 class="{{ $heading }}">Things I Love Exploring</h2>
                </div>
                <a href="{{ route('skills') }}" class="text-sm font-medium hover:underline">Explore Skills Page →</a>
            </div>

            <div class="mt-8 grid gap-4 md:grid-cols-3">
                @foreach ($about['interests'] as $interest)
                    <article class="rounded-lg border border-line bg-white p-5">
                        <h3 class="font-display text-xl font-medium leading-7">{{ $interest['title'] }}</h3>
                        <p class="mt-2 text-sm leading-[22px] text-muted">{{ $interest['text'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Closing band --}}
    <section class="bg-brown py-16 text-center text-white">
        <div class="mx-auto max-w-[760px] px-6">
            <p class="font-mono text-xs uppercase tracking-[0.6px] text-[#d8c8b8]">A Little More To Say</p>
            <h2 class="mt-3 font-display text-[30px] font-medium leading-tight sm:text-[40px]">Always learning, always building with intention.</h2>
            <p class="mx-auto mt-4 max-w-xl text-sm leading-[22px] text-[#efe8e1]">I’m excited to keep growing alongside thoughtful teams in Business Analysis, System Analysis, and Data Analytics. If our paths could cross, I would love to connect.</p>

            <div class="mt-8 flex flex-wrap justify-center gap-4">
                @if (file_exists(public_path($profile['cv_file'])))
                    <a href="{{ asset($profile['cv_file']) }}" download class="{{ $button }} bg-white text-brown">↓ Download CV</a>
                @endif
                <a href="{{ route('contact') }}" class="{{ $button }} border border-[#d8c8b8] text-white">Get in Touch</a>
            </div>
        </div>
    </section>
@endsection