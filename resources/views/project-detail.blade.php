@extends('layouts.portfolio')

@section('title', $project['title'].' — Bits of Me')

@php($detail = $project['detail'])

@section('content')
    <section class="bg-cream py-14 lg:py-20">
        <div class="mx-auto w-full max-w-[1000px] px-5 sm:px-8">
            <a href="{{ route('projects') }}" class="text-sm font-medium hover:underline">← Back to Projects</a>

            <header class="mt-8 border-b border-line pb-8">
                <p class="font-mono text-xs uppercase text-brown-soft">Case Study · {{ $project['category'] }}</p>
                <h1 class="mt-3 font-display text-[28px] font-medium leading-tight sm:text-[34px]">{{ $detail['heading'] ?? $project['title'] }}</h1>
                <p class="mt-3 text-base leading-[26px] text-muted">{{ $detail['overview'] ?? $project['short_description'] }}</p>
            </header>

            @if ($detail)
                <dl class="mt-10 grid gap-6 rounded-lg border border-line bg-white p-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach (['My Role' => $detail['role'], 'Timeline' => $detail['timeline'], 'Impact' => $detail['impact'], 'Technologies' => $project['tools']] as $label => $value)
                        <div>
                            <dt class="text-xs font-medium uppercase text-muted">{{ $label }}</dt>
                            <dd class="mt-2 text-sm font-medium">{{ $value }}</dd>
                        </div>
                    @endforeach
                </dl>

                <div class="mt-8 grid gap-8 md:grid-cols-2">
                    @foreach (['Background & Problem Statement' => $detail['problem'], 'Objectives & Business Requirements' => $detail['objectives'], 'Analysis & Proposed Solution' => $detail['solution'], 'Results & Evaluation' => $detail['results']] as $title => $text)
                        <article class="rounded-lg border border-line bg-white p-6">
                            <h2 class="font-display text-2xl font-medium leading-8">{{ $title }}</h2>
                            <p class="mt-3 text-sm leading-[22px] text-muted">{{ $text }}</p>
                        </article>
                    @endforeach
                </div>
            @else
                <p class="mt-10 rounded-lg border border-line bg-white p-6 text-sm text-muted">The full case study for this project is coming soon.</p>
            @endif
        </div>
    </section>
@endsection