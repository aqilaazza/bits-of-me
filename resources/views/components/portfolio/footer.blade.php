@props(['profile'])

<footer id="contact" class="border-t border-line bg-white py-10">
    <div class="mx-auto flex w-full max-w-[1200px] flex-col gap-6 px-5 sm:px-8 md:flex-row md:items-center md:justify-between">
        <div>
            <p class="font-display text-2xl font-medium">Bits of Me</p>
            <p class="mt-1 text-[13px] text-muted">{{ $profile['headline'] }} · © {{ date('Y') }} {{ $profile['full_name'] }}</p>
        </div>

        <ul class="flex flex-wrap gap-6 text-xs font-medium text-muted">
            @foreach ($profile['social_links'] as $label => $url)
                @continue ($url === '')
                <li><a href="{{ $url }}" target="_blank" rel="noopener" class="hover:text-brown">{{ $label }}</a></li>
            @endforeach
            <li><a href="mailto:{{ $profile['email'] }}" class="hover:text-brown">{{ $profile['email'] }}</a></li>
        </ul>
    </div>
</footer>