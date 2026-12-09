@extends('layouts.portfolio')

@section('title', 'Achievements — Bits of Me')

@php
    $wrap = 'mx-auto w-full max-w-[1200px] px-5 sm:px-8';
    $eyebrow = 'font-mono text-xs uppercase tracking-[0.6px] text-brown-soft';
    $sectionTitle = 'mt-2 font-display text-[28px] font-medium leading-tight sm:text-[34px]';
    $tabs = ['all' => 'All Milestones', 'certifications' => 'Certifications', 'awards' => 'Awards & Achievements'];
@endphp

@section('content')
    <section class="border-b border-line bg-cream py-14">
        <div class="{{ $wrap }}">
            <p class="{{ $eyebrow }}">Continuous Learning &amp; Milestones</p>
            <h1 class="mt-2 font-display text-[32px] font-medium leading-tight sm:text-[44px]">Achievements &amp; Certifications</h1>
            <p class="mt-2 max-w-2xl text-base leading-[26px] text-muted">A curated record of professional training certificates, analytical competitions, and academic recognitions that reflect my commitment to steady growth in Business Information Systems and Data Analytics.</p>

            <div class="mt-6 flex flex-wrap gap-2" role="group" aria-label="Milestone types">
                @foreach ($tabs as $key => $label)
                    <button type="button" data-filter="{{ $key }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}"
                            class="cursor-pointer rounded-full border border-line bg-white px-4 py-2 text-xs font-medium aria-pressed:border-brown aria-pressed:bg-brown aria-pressed:text-white">
                        {{ $label }}
                    </button>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Certifications --}}
    <section data-category="certifications" class="border-b border-line bg-white py-14 lg:py-16">
        <div class="{{ $wrap }}">
            <p class="{{ $eyebrow }}">01 · Portfolio Training</p>
            <h2 class="{{ $sectionTitle }}">Certifications</h2>

            <div class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($certifications as $certificate)
                    <article class="flex flex-col overflow-hidden rounded-lg border border-line bg-white">
                        <x-portfolio.image :src="$certificate['image']" :alt="$certificate['title']" class="h-48 w-full border-b border-line" />

                        <div class="flex-1 p-6">
                            <div class="flex justify-between gap-2 font-mono text-xs text-muted">
                                <span>{{ \Illuminate\Support\Carbon::parse($certificate['issue_date'])->format('Y') }}</span>
                                <span>ID: {{ $certificate['credential_id'] }}</span>
                            </div>
                            <h3 class="mt-3 font-display text-xl font-medium leading-7">{{ $certificate['title'] }}</h3>
                            <p class="mt-1 text-sm leading-[22px] text-muted">{{ $certificate['issuer'] }}</p>
                        </div>

                        <div class="border-t border-line bg-cream px-6 py-4">
                            @if ($certificate['credential_url'])
                                <a href="{{ $certificate['credential_url'] }}" target="_blank" rel="noopener" class="text-sm font-medium hover:underline">View Certificate ↗</a>
                            @else
                                <span class="text-sm font-medium text-muted/60" title="Link belum tersedia">View Certificate ↗</span>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Awards --}}
    <section data-category="awards" class="bg-cream py-14 lg:py-16">
        <div class="{{ $wrap }}">
            <p class="{{ $eyebrow }}">02 · Competitions &amp; Recognitions</p>
            <h2 class="{{ $sectionTitle }}">Awards &amp; Achievements</h2>

            <div class="mt-8 grid gap-6 md:grid-cols-2">
                @foreach ($awards as $award)
                    <article class="flex flex-col rounded-lg border border-line bg-white p-6">
                        <div class="flex items-center justify-between gap-2">
                            <span class="rounded-full bg-[#f2ece5] px-2.5 py-0.5 text-[11px] font-medium">{{ $award['badge'] }}</span>
                            <span class="font-mono text-xs text-muted">{{ $award['year'] }}</span>
                        </div>

                        <h3 class="mt-4 font-display text-2xl font-medium leading-8">{{ $award['title'] }}</h3>
                        <p class="mt-1 text-sm font-semibold text-brown-soft">{{ $award['organization'] }}</p>
                        <p class="mt-3 text-sm leading-[22px] text-muted">{{ $award['description'] }}</p>

                        @if ($award['image'])
                            <x-portfolio.image :src="$award['image']" :alt="$award['title']" class="mt-5 h-36 w-full rounded border border-line" />
                        @endif
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection