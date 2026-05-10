<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=outfit:400,500,600,700|instrument-sans:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-['Instrument_Sans'] text-slate-900 antialiased">
        <div class="relative flex min-h-screen flex-col items-center justify-center px-4 py-10">
            <div class="absolute inset-0 -z-10 bg-[radial-gradient(circle_at_top,rgba(14,116,144,0.15),transparent_30%),radial-gradient(circle_at_bottom_right,rgba(245,158,11,0.12),transparent_24%)]"></div>

            <div class="mb-6 text-center">
                <a href="/">
                    <x-application-logo class="mx-auto h-16 w-auto text-slate-800" />
                </a>
                <p class="mt-4 max-w-md text-sm text-slate-600">
                    {{ __('A guided platform for managing international university applications with clarity and support.') }}
                </p>
            </div>

            <div class="app-glass-card w-full overflow-hidden px-6 py-6 sm:max-w-md">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
