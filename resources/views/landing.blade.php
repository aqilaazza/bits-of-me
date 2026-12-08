@extends('layouts.portfolio')

@section('title', 'Bits of Me — '.$profile['full_name'])

@php
    $wrap = 'mx-auto w-full max-w-[1200px] px-5 sm:px-8';
    $eyebrow = 'font-mono text-xs uppercase tracking-[0.6px] text-brown-soft';
    $heading = 'font-display text-[28px] font-medium leading-tight sm:text-[34px]';
    $button = 'inline-flex items-center gap-2 rounded-full px-6 py-3 text-sm font-medium transition-opacity hover:opacity-85';
    $names = explode(' ', $profile['full_name']);
@endphp

@section('content')
    {{-- Hero --}}
    <section class="border-b border-line bg-cream py-14 lg:py-20">
        <div class="{{ $wrap }} grid items-center gap-12 lg:grid-cols-2">
            <div class="space-y-6">
                <p class="inline-flex items-center gap-2 rounded-full border border-line bg-white px-3 py-1 font-mono text-xs uppercase text-brown-soft">
                    <span class="size-2 rounded-full bg-mocha"></span> Business Information Systems
                </p>

                <h1 class="font-display text-[42px] font-medium leading-[1.07] tracking-tight sm:text-[64px]">
                    Business &amp;<br>Technology<br>Enthusiast
                </h1>

                <p class="max-w-xl text-base leading-[26px] text-muted">
                    I translate complex organizational challenges into structured requirements, resilient systems architecture, and clear analytical insights. Focused on Business Analysis, System Analysis, and Data Analytics.
                </p>

                <div class="flex flex-wrap gap-4 pt-2">
                    <a href="#projects" class="{{ $button }} bg-brown text-white">Explore My Projects</a>

                    @if (file_exists(public_path($profile['cv_file'])))
                        <a href="{{ asset($profile['cv_file']) }}" download class="{{ $button }} border border-line bg-white">↓ Download CV</a>
                    @else
                        <span class="inline-flex cursor-not-allowed items-center gap-2 rounded-full border border-line bg-white px-6 py-3 text-sm font-medium text-muted/60" title="CV belum tersedia">↓ Download CV</span>
                    @endif
                </div>
            </div>

            <figure class="rounded-lg border border-line bg-white p-4 sm:p-6">
                <div class="relative h-[420px] overflow-hidden rounded">
                    <x-portfolio.image src="images/portfolio/hero-backdrop.png" alt="" class="absolute inset-0 size-full" />
                    <div class="absolute inset-0 flex flex-col items-center justify-center bg-[#1a120d]/35 font-display text-[44px] font-medium uppercase leading-[50px] tracking-wide text-white">
                        <span class="pb-2">{{ $names[0] }}</span>
                        <div class="h-56 w-44 overflow-hidden rounded border-2 border-white">
                            <x-portfolio.image :src="$profile['profile_photo']" :alt="$profile['full_name']" class="size-full" />
                        </div>
                        <span class="pt-2">{{ end($names) }}.</span>
                    </div>
                </div>
                <figcaption class="flex flex-wrap justify-between gap-2 px-1 pt-4 font-mono text-xs uppercase text-muted">
                    <span>B.Sc. Information Systems</span>
                    <span class="text-brown-soft">{{ $profile['location'] }}</span>
                </figcaption>
            </figure>
        </div>
    </section>

    {{-- Statement --}}
    <section class="bg-brown py-16 text-center text-white">
        <div class="mx-auto max-w-[900px] space-y-4 px-8">
            <h2 class="{{ $heading }}">The analytical rigor behind modern<br class="hidden md:block"> <em>business systems</em> and data clarity.</h2>
            <p class="mx-auto max-w-[622px] text-sm leading-[22px] text-[#efe8e1]">Combining process modeling, SQL &amp; Python analytics, and human-centered system design to help teams make confident, measurable decisions.</p>
        </div>
    </section>

    {{-- Skills --}}
    <section id="skills" class="scroll-mt-20 border-b border-line bg-cream py-14 lg:py-20">
        <div class="{{ $wrap }} grid items-center gap-12 lg:grid-cols-12">
            <div class="grid grid-cols-2 items-start gap-4 lg:col-span-5">
                <div class="rounded-lg border border-line bg-white p-2 pb-8">
                    <x-portfolio.image src="images/portfolio/interest-desk.png" alt="Desk with laptop and notebook" class="h-56 w-full rounded" />
                </div>
                <div class="mt-6 rounded-lg border border-line bg-white p-2">
                    <x-portfolio.image src="images/portfolio/interest-tablet.png" alt="Analyzing business data on a tablet" class="h-56 w-full rounded" />
                </div>
            </div>

            <div class="lg:col-span-7">
                <p class="{{ $eyebrow }}">Areas of Focus</p>
                <h2 class="{{ $heading }} mt-2">Professional Interests</h2>

                <ol class="mt-6 divide-y divide-line border-y border-line">
                    @foreach ($skills as $skill)
                        <li class="flex gap-5 py-5">
                            <span class="font-display text-2xl italic text-brown-soft">{{ sprintf('%02d', $loop->iteration) }}</span>
                            <div class="flex-1">
                                <h3 class="font-display text-xl font-medium sm:text-2xl">{{ $skill['name'] }}</h3>
                                <p class="mt-1 text-sm leading-[22px] text-muted">{{ $skill['description'] }}</p>
                            </div>
                            <span class="hidden whitespace-nowrap pt-3 font-mono text-xs text-brown-soft sm:block">{{ $skill['tools'] }}</span>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </section>

    {{-- Projects --}}
    <section id="projects" class="scroll-mt-20 border-b border-line bg-white py-14 lg:py-20">
        <div class="{{ $wrap }}">
            <p class="{{ $eyebrow }}">Selected Work</p>
            <h2 class="{{ $heading }} mt-2">Featured Case Studies</h2>

            <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($projects as $project)
                    <article class="flex flex-col overflow-hidden rounded-lg border border-line bg-white">
                        <x-portfolio.image :src="$project['thumbnail']" :alt="$project['title']" class="h-48 w-full border-b border-line" />
                        <div class="flex-1 p-6">
                            <p class="font-mono text-xs uppercase text-brown-soft">{{ $project['category'] }}</p>
                            <h3 class="mt-1 font-display text-2xl font-medium leading-8">{{ $project['title'] }}</h3>
                            <p class="mt-3 text-sm leading-[22px] text-muted">{{ $project['short_description'] }}</p>
                        </div>
                        <div class="border-t border-line bg-cream px-6 py-4 font-mono text-xs text-muted">{{ $project['tools'] }}</div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- About --}}
    <section id="about" class="scroll-mt-20 bg-cream py-14 lg:py-20">
        <div class="{{ $wrap }} grid items-center gap-12 lg:grid-cols-2">
            <div class="space-y-5">
                <p class="{{ $eyebrow }}">About Me</p>
                <h2 class="font-display text-[32px] font-medium leading-tight sm:text-[44px] sm:leading-[50px]">
                    Hi, I’m {{ $names[0] }}.<br>Business Information<br>Systems Specialist.
                </h2>
                <p class="max-w-xl text-base leading-[26px] text-muted">{{ $profile['biography'] }}</p>
                <a href="#contact" class="{{ $button }} bg-brown text-white">Get in Touch</a>
            </div>

            <div class="w-full max-w-[448px] rounded-lg border border-line bg-white p-3 lg:justify-self-end">
                <x-portfolio.image src="images/portfolio/about.png" :alt="$profile['full_name'].' working at a desk'" class="h-72 w-full rounded" />
            </div>
        </div>
    </section>
@endsection