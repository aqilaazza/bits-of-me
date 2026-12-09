@props(['src', 'alt'])

@if (file_exists(public_path($src)))
    <img src="{{ asset($src) }}" alt="{{ $alt }}" {{ $attributes->class('object-cover') }}>
@else
    <div role="img" aria-label="{{ $alt }}" {{ $attributes->class('bg-linear-to-br from-line to-mocha') }}></div>
@endif