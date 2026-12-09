@extends('layouts.portfolio')

@section('title', $certificate['title'].' — Bits of Me')

@php
    $wrap = 'mx-auto w-full max-w-[1000px] px-5 sm:px-8';
    $file = $certificate['certificate_file'];
@endphp

@section('content')
    <section class="bg-cream py-14 lg:py-20">
        <div class="{{ $wrap }}">
            <a href="{{ route('achievements') }}" class="text-sm font-medium hover:underline">← Back to Achievements</a>

            <header class="mt-8 border-b border-line pb-8">
                @if ($certificate['category'])
                    <p class="font-mono text-xs uppercase text-brown-soft">{{ $certificate['category'] }}</p>
                @endif
                <h1 class="mt-3 font-display text-[28px] font-medium leading-tight sm:text-[34px]">{{ $certificate['title'] }}</h1>
                <p class="mt-2 text-base font-semibold text-brown-soft">{{ $certificate['issuer'] }}</p>

                <dl class="mt-5 flex flex-wrap gap-x-8 gap-y-2 font-mono text-xs text-muted">
                    <div>
                        <dt class="inline text-brown-soft">Issued:</dt>
                        <dd class="inline">{{ $certificate['issue_date']?->format('M j, Y') }}</dd>
                    </div>
                    @if ($certificate['expiry_date'])
                        <div>
                            <dt class="inline text-brown-soft">Expires:</dt>
                            <dd class="inline">{{ $certificate['expiry_date']->format('M j, Y') }}</dd>
                        </div>
                    @endif
                    @if ($certificate['credential_id'])
                        <div>
                            <dt class="inline text-brown-soft">Credential ID:</dt>
                            <dd class="inline">{{ $certificate['credential_id'] }}</dd>
                        </div>
                    @endif
                </dl>

                @if ($certificate['credential_url'])
                    <a href="{{ $certificate['credential_url'] }}" target="_blank" rel="noopener" class="mt-5 inline-flex rounded-full bg-brown px-5 py-2.5 text-sm font-medium text-white hover:opacity-85">Verify Credential ↗</a>
                @endif
            </header>

            <article class="mt-10">
                @if ($certificate['certificate_type'] === 'image' && $file)
                    <img src="{{ asset($file) }}" alt="{{ $certificate['title'] }}" class="w-full rounded-lg border border-line bg-white object-contain">
                @elseif ($certificate['certificate_type'] === 'pdf' && $file)
                    <div class="overflow-hidden rounded-lg border border-line bg-white">
                        <object data="{{ asset($file) }}" type="application/pdf" class="block h-[80vh] w-full">
                            <div class="p-8 text-center text-sm text-muted">
                                Browser Anda tidak mendukung tampilan PDF.
                                <a href="{{ asset($file) }}" target="_blank" rel="noopener" class="font-medium text-brown-soft hover:underline">Buka PDF di tab baru ↗</a>
                            </div>
                        </object>
                    </div>
                    <a href="{{ asset($file) }}" target="_blank" rel="noopener" class="mt-3 inline-block text-sm font-medium text-brown-soft hover:underline">Buka PDF di tab baru ↗</a>
                @else
                    <div class="rounded-lg border border-line bg-white p-8 text-center text-sm text-muted">
                        File sertifikat belum diunggah.
                    </div>
                @endif

                @if ($certificate['description'])
                    <div class="mt-8 rounded-lg border border-line bg-white p-6">
                        <h2 class="font-display text-2xl font-medium leading-8">Description</h2>
                        <p class="mt-3 text-sm leading-[22px] text-muted">{{ $certificate['description'] }}</p>
                    </div>
                @endif
            </article>
        </div>
    </section>
@endsection
