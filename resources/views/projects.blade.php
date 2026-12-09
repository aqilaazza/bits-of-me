@extends('layouts.portfolio')

@section('title', 'Projects — Bits of Me')

@section('content')
    <section class="border-b border-line bg-cream py-14">
        <div class="mx-auto w-full max-w-[1200px] px-5 sm:px-8">
            <p class="font-mono text-xs uppercase tracking-[0.6px] text-brown-soft">Portfolio Archive</p>
            <h1 class="mt-2 font-display text-[32px] font-medium leading-tight sm:text-[44px]">Projects &amp; Case Studies</h1>
            <p class="mt-2 max-w-2xl text-base leading-[26px] text-muted">Selected analytical, architectural, and product initiatives across Business Analysis, System Analysis, Data Analytics, and Application Development.</p>

            <div class="mt-6 flex flex-wrap gap-2" role="group" aria-label="Project categories">
                @foreach (array_merge(['all'], $categories) as $category)
                    <button type="button" data-filter="{{ $category }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}"
                            class="cursor-pointer rounded-full border border-line bg-white px-4 py-2 text-xs font-medium aria-pressed:border-brown aria-pressed:bg-brown aria-pressed:text-white">
                        {{ $category === 'all' ? 'All Projects' : $category }}
                    </button>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-white py-16">
        <div class="mx-auto grid w-full max-w-[1200px] gap-8 px-5 sm:px-8 md:grid-cols-2">
            @foreach ($projects as $project)
                <x-portfolio.project-card :project="$project" image-class="h-56" data-category="{{ $project['category'] }}" />
            @endforeach
        </div>
    </section>
@endsection