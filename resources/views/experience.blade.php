@extends('layouts.portfolio')

@section('title', 'Experience — Bits of Me')

@section('content')
    <section class="border-b border-line bg-cream py-14">
        <div class="mx-auto w-full max-w-[1200px] px-5 sm:px-8">
            <p class="font-mono text-xs uppercase tracking-[0.6px] text-brown-soft">Background &amp; Milestones</p>
            <h1 class="mt-2 font-display text-[32px] font-medium leading-tight sm:text-[44px]">Experience &amp; Achievements</h1>
            <p class="mt-2 max-w-2xl text-base leading-[26px] text-muted">A chronological record of internships, organizational leadership, public speaking engagements, academic awards, and professional development.</p>

            <div class="mt-6 flex flex-wrap gap-2" role="group" aria-label="Experience categories">
                @foreach (array_merge(['all'], $categories) as $category)
                    <button type="button" data-filter="{{ $category }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}"
                            class="cursor-pointer rounded-full border border-line bg-white px-4 py-2 text-xs font-medium aria-pressed:border-brown aria-pressed:bg-brown aria-pressed:text-white">
                        {{ $category === 'all' ? 'All Experiences' : $category }}
                    </button>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-white py-14 lg:py-20">
        <div class="mx-auto w-full max-w-[1000px] px-5 sm:px-8">
            <ol class="space-y-10 border-l border-line pl-6 sm:pl-10">
                @foreach ($experiences as $item)
                    @php
                        $format = fn ($date) => \Illuminate\Support\Carbon::parse($date)->format('M Y');
                        $period = $item['period'] ?? $format($item['start_date']).($item['end_date'] ? ' – '.$format($item['end_date']) : '');
                        $isAward = $item['category'] === 'Competitions & Awards';
                    @endphp

                    <li class="relative" data-category="{{ $item['category'] }}">
                        <span class="absolute top-8 -left-8 size-4 rounded-full border-4 border-white bg-mocha sm:-left-12" aria-hidden="true"></span>

                        <article class="rounded-lg border border-line p-6 sm:p-8">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="rounded-full px-2.5 py-0.5 text-[11px] font-medium {{ $isAward ? 'bg-[#e6f0e9] text-[#2f5e41]' : 'bg-[#f2ece5] text-brown' }}">{{ $item['category'] }}</span>
                                    @isset($item['note'])
                                        <span class="font-mono text-xs text-muted">{{ $item['note'] }}</span>
                                    @endisset
                                </div>
                                <span class="font-mono text-xs text-muted">{{ $period }}</span>
                            </div>

                            <h2 class="mt-2 font-display text-2xl font-medium leading-8">{{ $item['title'] }}</h2>
                            <p class="mt-1 text-base font-semibold text-brown-soft">{{ $item['organization'] }}</p>

                            <div class="mt-4 flex flex-col gap-6 md:flex-row md:items-center">
                                <div class="flex-1">
                                    <p class="text-sm leading-[22px] text-muted">{{ $item['description'] }}</p>

                                    @if (! empty($item['contributions']))
                                        <h3 class="mt-5 text-xs font-semibold uppercase tracking-wide">Key Contributions</h3>
                                        <ul class="mt-2 list-disc space-y-1.5 pl-5 text-[13px] leading-[19px] text-muted">
                                            @foreach ($item['contributions'] as $contribution)
                                                <li>{{ $contribution }}</li>
                                            @endforeach
                                        </ul>
                                    @endif

                                    @if (! empty($item['tags']))
                                        <ul class="mt-4 flex flex-wrap gap-2">
                                            @foreach ($item['tags'] as $tag)
                                                <li class="rounded border border-line bg-cream px-2.5 py-1 font-mono text-xs">{{ $tag }}</li>
                                            @endforeach
                                        </ul>
                                    @endif

                                    @isset($item['details'])
                                        <details class="mt-4">
                                            <summary class="cursor-pointer text-xs font-semibold">View Details</summary>
                                            <p class="mt-2 text-sm text-muted">{{ $item['details'] }}</p>
                                        </details>
                                    @endisset
                                </div>

                                @isset($item['image'])
                                    <x-portfolio.image :src="$item['image']" :alt="$item['organization']" class="h-40 w-full shrink-0 rounded border border-line md:w-72" />
                                @endisset
                            </div>
                        </article>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>
@endsection