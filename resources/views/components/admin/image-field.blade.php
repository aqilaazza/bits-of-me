@props([
    'name',
    'label',
    'aspect' => '1/1',
    'frame' => null,
    'current' => null,
    'required' => false,
    'previewWidth' => 'w-40',
    'autoSubmit' => false,
    'cropTitle' => 'Sesuaikan gambar',
])

@php
    $input = 'mt-1 w-full rounded-md border border-line bg-white px-3 py-2 text-sm focus:border-brown focus:outline-none file:mr-3 file:rounded-md file:border-0 file:bg-cream file:px-3 file:py-1.5 file:text-xs file:font-medium file:text-brown';
    $labelClass = 'block text-xs font-medium text-brown';
@endphp

<div data-image-crop-field
     data-aspect="{{ $aspect }}"
     data-frame="{{ $frame }}"
     data-auto-submit="{{ $autoSubmit ? '1' : '0' }}"
     data-crop-title="{{ $cropTitle }}">
    <label class="{{ $labelClass }}">{{ $label }} @if ($required)<span aria-hidden="true">*</span>@endif
        <input type="file" name="{{ $name }}" accept="image/*" @required($required)
               class="{{ $input }}" data-image-crop-input>
    </label>

    @if ($frame)
        <p class="mt-1 text-[11px] text-muted">Rasio bingkai: {{ $frame }}</p>
    @endif

    <div class="mt-3 flex items-start gap-3" data-image-crop-preview-wrap @if (! $current) hidden @endif>
        <div class="overflow-hidden rounded-md border border-line bg-cream {{ $previewWidth }}"
             style="aspect-ratio: {{ $aspect }};">
            <img data-image-crop-preview
                 @if ($current) src="{{ $current }}" @endif
                 alt="Pratinjau {{ $label }}"
                 class="h-full w-full object-cover">
        </div>
        <button type="button" data-image-crop-existing @if (! $current) hidden @endif
                class="rounded-md border border-line px-3 py-1.5 text-xs font-medium hover:bg-cream">
            Sesuaikan
        </button>
    </div>
</div>
