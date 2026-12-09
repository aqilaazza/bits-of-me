@props(['project', 'imageClass' => 'h-48'])

<article {{ $attributes->class('flex flex-col overflow-hidden rounded-lg border border-line bg-white') }}>
    <x-portfolio.image :src="$project['thumbnail']" :alt="$project['title']" class="{{ $imageClass }} w-full border-b border-line" />

    <div class="flex-1 p-6">
        <p class="font-mono text-xs uppercase text-brown-soft">{{ $project['category'] }}</p>
        <h3 class="mt-1 font-display text-2xl font-medium leading-8">{{ $project['title'] }}</h3>
        <p class="mt-3 text-sm leading-[22px] text-muted">{{ $project['short_description'] }}</p>
    </div>

    <div class="flex flex-wrap items-center justify-between gap-2 border-t border-line bg-cream px-6 py-4">
        <span class="font-mono text-xs text-muted">{{ $project['tools'] }}</span>
        <a href="{{ route('projects.show', $project['slug']) }}" class="text-sm font-medium hover:underline">View Case Study →</a>
    </div>
</article>