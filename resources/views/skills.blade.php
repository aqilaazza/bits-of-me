@extends('layouts.portfolio')

@section('title', 'Skills — Bits of Me')

@section('content')
    <section class="border-b border-line bg-cream py-14">
        <div class="mx-auto w-full max-w-[1200px] px-5 sm:px-8">
            <p class="font-mono text-xs uppercase tracking-[0.6px] text-brown-soft">Capabilities &amp; Toolkit</p>
            <h1 class="mt-3 font-display text-[32px] font-medium leading-tight sm:text-[44px] sm:leading-[50px]">
                Bridging Business Understanding<br class="hidden md:block"> &amp; Technical Problem-Solving
            </h1>
            <p class="mt-4 max-w-4xl text-base leading-[26px] text-muted">
                My background in Business Information Systems equips me to translate stakeholder goals into structured requirements, clean data pipelines, and practical software solutions—moving comfortably between process modeling, analytics, and implementation.
            </p>
        </div>
    </section>

    <section class="bg-white py-14 lg:py-16">
        <div class="mx-auto grid w-full max-w-[1200px] gap-8 px-5 sm:px-8 md:grid-cols-2">
            @foreach ($groups as $group)
                <article class="rounded-lg border border-line bg-white p-6 sm:p-8">
                    <header class="border-b border-line pb-5">
                        <p class="font-mono text-xs uppercase text-brown-soft">{{ sprintf('%02d', $loop->iteration) }} · {{ $group['label'] }}</p>
                        <h2 class="mt-2 font-display text-2xl font-medium leading-8">{{ $group['category'] }}</h2>
                    </header>

                    <p class="mt-5 text-sm leading-[22px] text-muted">{{ $group['description'] }}</p>

                    <ul class="mt-4 flex flex-wrap gap-2">
                        @foreach ($group['skills'] as $skill)
                            <li class="rounded-full border border-line bg-cream px-3 py-1.5 text-xs font-medium">{{ $skill }}</li>
                        @endforeach
                    </ul>
                </article>
            @endforeach
        </div>
    </section>

    <section class="border-t border-line bg-cream py-10">
        <div class="mx-auto flex w-full max-w-[1200px] flex-col gap-5 px-5 sm:px-8 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="font-display text-2xl font-medium">See these capabilities in practice</h2>
                <p class="mt-1 text-sm text-muted">Explore real case studies across Business Analysis, System Analysis, and Data Analytics.</p>
            </div>
            <a href="{{ route('projects') }}" class="w-fit rounded-full bg-brown px-6 py-3 text-sm font-medium text-white hover:opacity-85">Explore Projects →</a>
        </div>
    </section>
@endsection