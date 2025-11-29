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
    
    @livewireStyles  
</head>
<body class="font-sans antialiased bg-gray-100 dark:bg-[#1E1E2E] text-gray-900 dark:text-gray-100">

<div x-data="{ sidebarOpen: false }" class="flex h-screen">

    <!-- Overlay untuk Mobile -->
    <div x-show="sidebarOpen" @click="sidebarOpen = false"
         class="fixed inset-0 bg-black/50 z-40 lg:hidden"></div>

    <!-- Sidebar -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-64'"
           class="fixed lg:static z-50 lg:translate-x-0 transform top-0 left-0 h-full w-64 
           bg-gradient-to-b from-gray-800 via-gray-850 to-gray-900 
           border-r border-gray-700/50 flex flex-col transition-transform duration-300 ease-in-out rounded-r-xl shadow-lg">

        <div class="h-16 flex items-center justify-between px-4 border-b border-gray-700/50">
            <span class="text-xl font-bold text-white">{{ config('app.name') }}</span>
            <button @click="sidebarOpen = false" class="lg:hidden text-gray-300">✕</button>
        </div>

        <nav class="flex-1 p-4 space-y-2">
            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-3 p-2 rounded-lg transition-all duration-200
               hover:bg-gradient-to-r hover:from-green-500/10 hover:to-transparent
               {{ request()->routeIs('dashboard') ? 'bg-green-500/20 text-green-400 font-semibold' : 'text-gray-200' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M3 12l2-2m0 0l7-7 7 7m-9 2v8m4-8h8m-8 0H5m8 0v8"/>
                </svg>
                Dashboard
            </a>

            <a href="{{ route('pelamar.index') }}"
               class="flex items-center gap-3 p-2 rounded-lg transition-all duration-200
               hover:bg-gradient-to-r hover:from-green-500/10 hover:to-transparent
               {{ request()->routeIs('pelamar.*') ? 'bg-green-500/20 text-green-400 font-semibold' : 'text-gray-200' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 12h6m2 10H7a2 2 0 01-2-2V6a2 2 0 012-2h5l2 2h5a2 2 0 012 2v12a2 2 0 01-2 2z"/>
                </svg>
                Data Pelamar
            </a>

            <a href="{{ route('salary-slips.index') }}"
               class="flex items-center gap-3 p-2 rounded-lg transition-all duration-200
               hover:bg-gradient-to-r hover:from-green-500/10 hover:to-transparent
               {{ request()->routeIs('salary-slips.*') ? 'bg-green-500/20 text-green-400 font-semibold' : 'text-gray-200' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 12h6m2 10H7a2 2 0 01-2-2V6a2 2 0 012-2h5l2 2h5a2 2 0 012 2v12a2 2 0 01-2 2z"/>
                </svg>
                Salary Slips
            </a>
        </nav>

        <div class="p-4 border-t border-gray-700/50">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full bg-red-600 text-white py-2 rounded-lg hover:bg-red-700 transition-colors">
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col">

        <!-- Topbar -->
        <header class="h-16 bg-white/70 dark:bg-gray-900/60 backdrop-blur-md border-b border-gray-200/30 dark:border-gray-700/40 flex items-center justify-between px-6 shadow-sm">
            <div class="flex items-center gap-4">
                <!-- Toggle Button (Mobile) -->
                <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden text-gray-600 dark:text-gray-300">☰</button>
                <h1 class="text-lg font-bold text-gray-800 dark:text-gray-100">@yield('title', 'Dashboard')</h1>
            </div>

            <div class="relative group">
                <button class="flex items-center gap-2 focus:outline-none">
                    <img class="h-8 w-8 rounded-full"
                         src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}" alt="Avatar">
                    <span class="text-sm font-medium text-gray-800 dark:text-gray-100">{{ Auth::user()->name }}</span>
                </button>
                <div class="absolute right-0 mt-2 w-40 bg-white dark:bg-gray-800 shadow-lg rounded-md hidden group-hover:block">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="w-full text-left px-4 py-2 text-sm hover:bg-gray-100 dark:hover:bg-gray-700">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </header>
 
       <!-- Content Area -->
        <main class="flex-1 overflow-y-auto p-8 bg-gray-100 dark:bg-gray-900">
            <div class="max-w-7xl mx-auto">
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5">
                    @yield('content')
                </div>
            </div>
        </main>

    </div>
</div>
 
@livewireScripts
</body>
</html>
