<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Recruitment Portal') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="font-sans antialiased bg-gray-50 text-gray-900 dark:bg-gray-900 dark:text-gray-100">

    <!-- Header -->
    <header class="w-full bg-white dark:bg-gray-800 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-3 sm:py-4 flex justify-between items-center">
            <a href="/" class="text-lg sm:text-xl font-bold text-gray-800 dark:text-gray-100">
                {{ config('app.name', 'Recruitment Portal') }}
            </a>
            <nav class="space-x-3 sm:space-x-4 flex items-center">
                <a href="/" class="text-gray-600 dark:text-gray-300 hover:text-blue-600 text-sm sm:text-base">Beranda</a>
                <a href="{{ route('public.pelamar.create') }}" 
                   class="px-3 py-1.5 rounded-md bg-blue-600 text-white text-sm sm:text-base hover:bg-blue-700 transition">
                    Lamar Pekerjaan
                </a>
            </nav>
        </div>
    </header>

    <!-- Main Content --> 
    <main class="min-h-screen py-6 px-4 sm:py-10 sm:px-6 bg-gray-50 dark:bg-gray-900">
        <div class="w-full max-w-lg sm:max-w-2xl mx-auto">
            <div class="bg-white dark:bg-gray-800 shadow-md sm:shadow-lg rounded-lg sm:rounded-xl p-6 sm:p-8 border border-gray-200 dark:border-gray-700">
                @yield('content')
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-100 dark:bg-gray-800 py-4 sm:py-6 mt-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 text-center text-xs sm:text-sm text-gray-600 dark:text-gray-400">
            &copy; {{ date('Y') }} {{ config('app.name', 'Recruitment Portal') }}. All rights reserved.
        </div>
    </footer>

    @livewireScripts
</body>
</html>
