<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'Laravel') }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-700 dark:text-gray-300 antialiased bg-gradient-to-br from-gray-50 to-gray-100 dark:from-neutral-950 dark:to-neutral-900">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 px-4">
            {{-- Logo --}}
            <div class="mb-12 flex justify-center">
                <a href="/" class="text-2xl font-bold text-blue-600 dark:text-blue-400 flex items-center gap-2">
                    <div class="p-2 rounded-xl bg-blue-100 dark:bg-blue-900/30">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2z"/>
                        </svg>
                    </div>
                    <span>{{ config('app.name', 'Laravel') }}</span>
                </a>
            </div>

            {{-- Auth Card --}}
            <div class="w-full sm:max-w-md">
                <div class="bg-white dark:bg-neutral-900 rounded-2xl border border-gray-200 dark:border-neutral-800 shadow-lg p-8">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
