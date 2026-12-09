@extends('layouts.admin')

@section('title', 'Website Settings')
@section('heading', 'Website Settings')

@section('content')
    @php
        $input = 'mt-1 w-full rounded-md border border-line bg-white px-3 py-2 text-sm focus:border-brown focus:outline-none';
        $label = 'block text-xs font-medium text-brown';
        $longFields = ['meta_description', 'footer_note'];
    @endphp

    <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-6 rounded-lg border border-line bg-white p-6">
        @csrf
        @method('PUT')

        <p class="text-sm text-muted">Pengaturan umum situs. Nilai ini akan dipakai saat frontend diintegrasikan ke database.</p>

        <div class="grid gap-4 sm:grid-cols-2">
            @foreach ($fields as $key => $fieldLabel)
                <label class="{{ $label }} {{ in_array($key, $longFields, true) ? 'sm:col-span-2' : '' }}">{{ $fieldLabel }}
                    @if (in_array($key, $longFields, true))
                        <textarea name="{{ $key }}" rows="2" class="{{ $input }}">{{ old($key, $settings[$key] ?? '') }}</textarea>
                    @else
                        <input type="text" name="{{ $key }}" value="{{ old($key, $settings[$key] ?? '') }}" class="{{ $input }}">
                    @endif
                </label>
            @endforeach
        </div>

        <div class="flex justify-end">
            <button type="submit" class="rounded-full bg-brown px-6 py-3 text-sm font-medium text-white hover:opacity-85">Simpan Pengaturan</button>
        </div>
    </form>
@endsection
