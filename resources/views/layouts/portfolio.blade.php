<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Bits of Me')</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white font-body text-brown antialiased">
    <x-portfolio.navbar />

    <main>
        @yield('content')
    </main>

    <x-portfolio.footer :profile="$profile" />
</body>
</html>