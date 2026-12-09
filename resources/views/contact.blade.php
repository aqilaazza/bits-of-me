@extends('layouts.portfolio')

@section('title', 'Contact — Bits of Me')

@php
    $input = 'mt-1.5 w-full rounded-md border border-line bg-white px-4 py-3 text-sm placeholder:text-muted/60 focus:border-brown focus:outline-none';

    $channels = [
        ['label' => 'Email', 'value' => $profile['email'], 'url' => 'mailto:'.$profile['email'], 'icon' => 'M4 6h16v12H4zM4 7l8 6 8-6'],
        ['label' => 'WhatsApp', 'value' => '+'.$profile['whatsapp'], 'url' => 'https://wa.me/'.$profile['whatsapp'], 'icon' => 'M5 19l1.4-4A7.5 7.5 0 1 1 9 17.6z'],
        ['label' => 'LinkedIn', 'value' => 'linkedin.com/in/your-name', 'url' => $profile['social_links']['LinkedIn'], 'icon' => 'M4 8h16v11H4zM9 8V5h6v3'],
        ['label' => 'GitHub', 'value' => 'github.com/your-name', 'url' => $profile['social_links']['GitHub'], 'icon' => 'M9 8l-4 4 4 4M15 8l4 4-4 4'],
    ];
@endphp

@section('content')
    <section class="border-b border-line bg-cream py-14">
        <div class="mx-auto w-full max-w-[1200px] px-5 sm:px-8">
            <p class="inline-flex items-center gap-2 rounded-full border border-line bg-white px-3 py-1 font-mono text-xs text-brown-soft">
                <span class="size-2 rounded-full bg-[#2f5e41]"></span> Open to Business &amp; Systems Analyst Roles
            </p>
            <h1 class="mt-4 font-display text-[36px] font-medium leading-tight sm:text-[44px]">Let’s Connect</h1>
            <p class="mt-3 max-w-3xl text-base leading-[26px] text-muted">I’m always open to meaningful conversations, collaborations, and new opportunities in Business Analysis, System Analysis, Data Analytics, and Technology.</p>
        </div>
    </section>

    <section class="bg-white py-14 lg:py-20">
        <div class="mx-auto grid w-full max-w-[1200px] gap-12 px-5 sm:px-8 lg:grid-cols-12">
            <div class="lg:col-span-5">
                <h2 class="font-display text-2xl font-medium leading-8">Direct Channels</h2>
                <p class="mt-2 text-sm leading-[22px] text-muted">Reach out directly via email or connect on professional platforms. I typically respond within one business day.</p>

                <ul class="mt-6 space-y-4">
                    @foreach ($channels as $channel)
                        <li>
                            <a href="{{ $channel['url'] }}" @unless ($loop->first) target="_blank" rel="noopener" @endunless
                               class="flex items-center gap-4 rounded-lg border border-line bg-cream p-5 transition-colors hover:border-brown">
                                <span class="grid size-10 shrink-0 place-items-center rounded-md border border-line bg-white">
                                    <svg class="size-5" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round" aria-hidden="true"><path d="{{ $channel['icon'] }}"/></svg>
                                </span>
                                <span class="min-w-0 flex-1">
                                    <span class="block text-[11px] uppercase tracking-wide text-muted">{{ $channel['label'] }}</span>
                                    <span class="block truncate text-sm font-medium">{{ $channel['value'] }}</span>
                                </span>
                                <span aria-hidden="true" class="text-brown-soft">↗</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="lg:col-span-7">
                <form method="POST" action="{{ route('contact.store') }}" data-contact-form novalidate class="rounded-lg border border-line bg-white p-6 sm:p-10">
                    @csrf
                    <h2 class="font-display text-2xl font-medium leading-8">Send a Message</h2>
                    <p class="mt-2 text-sm text-muted">Share details about a role, analytical project, or collaboration inquiry.</p>

                    <div class="mt-6 grid gap-5 sm:grid-cols-2">
                        <label class="block text-xs font-medium">Full Name
                            <input type="text" name="name" required autocomplete="name" placeholder="Your full name" class="{{ $input }}">
                            <span data-error-for="name" class="mt-1 block text-xs font-normal text-red-700"></span>
                        </label>
                        <label class="block text-xs font-medium">Email Address
                            <input type="email" name="email" required autocomplete="email" placeholder="you@company.com" class="{{ $input }}">
                            <span data-error-for="email" class="mt-1 block text-xs font-normal text-red-700"></span>
                        </label>
                    </div>

                    <label class="mt-5 block text-xs font-medium">Subject
                        <input type="text" name="subject" placeholder="Business Analyst Opportunity / Project Collaboration" class="{{ $input }}">
                        <span data-error-for="subject" class="mt-1 block text-xs font-normal text-red-700"></span>
                    </label>

                    <label class="mt-5 block text-xs font-medium">Message
                        <textarea name="message" rows="5" required placeholder="Write your message here..." class="{{ $input }} resize-y"></textarea>
                        <span data-error-for="message" class="mt-1 block text-xs font-normal text-red-700"></span>
                    </label>

                    <button type="submit" class="mt-6 inline-flex cursor-pointer items-center gap-2 rounded-full bg-brown px-7 py-3 text-sm font-medium text-white hover:opacity-85">Send Message →</button>
                    <p data-form-status role="status" class="mt-4 text-sm text-[#2f5e41]"></p>
                </form>
            </div>
        </div>
    </section>
@endsection