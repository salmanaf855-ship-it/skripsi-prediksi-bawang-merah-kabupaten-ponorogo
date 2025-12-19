<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="{ 
    darkMode: localStorage.getItem('darkMode') === 'true', 
    sidebarOpen: false,
    isMobile: true,
    isTablet: false,
    isLaptop: false,
    init() {
        this.checkScreenSize();
        this.$watch('darkMode', val => localStorage.setItem('darkMode', val));
        window.addEventListener('resize', () => {
            this.checkScreenSize();
        });
    },
    checkScreenSize() {
        const width = window.innerWidth;
        this.isMobile = width < 768;      // < 768px = Mobile
        this.isTablet = width >= 768 && width < 1280;  // 768px - 1279px = Tablet
        this.isLaptop = width >= 1280;    // >= 1280px = Laptop/Desktop
        
        if (this.isLaptop) {
            this.sidebarOpen = true;
        } else {
            this.sidebarOpen = false;
        }
    },
    toggleSidebar() {
        this.sidebarOpen = !this.sidebarOpen;
    },
    closeSidebar() {
        if (this.isMobile || this.isTablet) {
            this.sidebarOpen = false;
        }
    }
}" x-init="init()" :class="{ 'dark': darkMode }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name'))</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Styles -->
    <style>
        [x-cloak] { display: none !important; }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { 
            background: rgba(156, 163, 175, 0.3); 
            border-radius: 3px; 
        }
        ::-webkit-scrollbar-thumb:hover { background: rgba(156, 163, 175, 0.5); }
        .dark ::-webkit-scrollbar-thumb { background: rgba(75, 85, 99, 0.3); }
        .dark ::-webkit-scrollbar-thumb:hover { background: rgba(75, 85, 99, 0.5); }
        
        /* Simplified transitions */
        .transition-smooth {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        /* Gradient backgrounds */
        .gradient-primary {
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
        }
    </style>
    
    <!-- Scripts -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                    },
                    screens: {
                        'mobile': '320px',
                        'tablet': '768px', 
                        'laptop': '1280px',
                        'desktop': '1536px',
                    }
                }
            }
        }
    </script>
</head>
<body class="font-sans antialiased bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-gray-100 min-h-screen">
    <div class="flex h-screen">
        <!-- Mobile/Tablet Backdrop -->
        <div 
            x-show="(isMobile || isTablet) && sidebarOpen" 
            x-transition:enter="transition-opacity ease-out duration-300" 
            x-transition:enter-start="opacity-0" 
            x-transition:enter-end="opacity-100" 
            x-transition:leave="transition-opacity ease-in duration-200" 
            x-transition:leave-start="opacity-100" 
            x-transition:leave-end="opacity-0" 
            class="fixed inset-0 bg-black/50 z-40" 
            @click="closeSidebar()"
            x-cloak
        ></div>
        
        <!-- Sidebar -->
        <div 
            :class="{
                'fixed': isMobile || isTablet,
                'relative': isLaptop,
                'inset-y-0 left-0 z-50': isMobile || isTablet,
                'w-72': (isMobile && sidebarOpen) || (isTablet && sidebarOpen) || (isLaptop && sidebarOpen),
                'w-20': isLaptop && !sidebarOpen,
                'translate-x-0': ((isMobile || isTablet) && sidebarOpen) || isLaptop,
                '-translate-x-full': (isMobile || isTablet) && !sidebarOpen
            }"
            class="transition-smooth bg-white dark:bg-gray-800 border-r border-gray-200 dark:border-gray-700 shadow-lg flex flex-col"
        >
            <!-- Sidebar Header -->
            <div class="flex items-center justify-between h-16 px-4 border-b border-gray-200 dark:border-gray-700 flex-shrink-0">
                <!-- Logo - show when expanded or mobile/tablet -->
                <div x-show="(isMobile || isTablet || (isLaptop && sidebarOpen))" class="flex items-center space-x-3">
                    <div class="w-10 h-10 gradient-primary rounded-lg flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <h1 class="text-lg font-bold text-gray-900 dark:text-white truncate">Admin Panel</h1>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Dashboard v2.0</p>
                    </div>
                </div>
                
                <!-- Collapsed logo for laptop -->
                <div x-show="isLaptop && !sidebarOpen" class="w-10 h-10 gradient-primary rounded-lg flex items-center justify-center mx-auto">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                
                <!-- Mobile/Tablet close button -->
                <button x-show="isMobile || isTablet" @click="closeSidebar()" class="p-2 rounded-lg text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            
            <!-- Navigation Menu -->
            <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
                <!-- Dashboard -->
                <a href="{{ route('admin.dashboard') }}" 
                   @click="closeSidebar()"
                   class="group flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-colors duration-200 {{ request()->routeIs('admin.dashboard') ? 'bg-blue-100 dark:bg-blue-900/50 text-blue-700 dark:text-blue-300' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700/50' }}"
                   :title="isLaptop && !sidebarOpen ? 'Dashboard' : ''"
                >
                    <div class="flex items-center justify-center w-8 h-8 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-blue-200 dark:bg-blue-800' : 'group-hover:bg-gray-200 dark:group-hover:bg-gray-600' }} flex-shrink-0 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
  <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
</svg>

                    </div>
                    <span x-show="(isMobile || isTablet || (isLaptop && sidebarOpen))" class="ml-3 truncate">Dashboard</span>
                </a>
                
                <!-- Dataset -->
                <a href="{{ route('admin.datasets.index') }}" 
                   @click="closeSidebar()"
                   class="group flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-colors duration-200 {{ request()->routeIs('admin.datasets.*') ? 'bg-green-100 dark:bg-green-900/50 text-green-700 dark:text-green-300' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700/50' }}"
                   :title="isLaptop && !sidebarOpen ? 'Dataset' : ''"
                >
                    <div class="flex items-center justify-center w-8 h-8 rounded-lg {{ request()->routeIs('admin.datasets.*') ? 'bg-green-200 dark:bg-green-800' : 'group-hover:bg-gray-200 dark:group-hover:bg-gray-600' }} flex-shrink-0 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4"/>
                        </svg>
                    </div>
                    <span x-show="(isMobile || isTablet || (isLaptop && sidebarOpen))" class="ml-3 truncate">Data Harga</span>
                </a>
                
                <!-- Regresi Linear -->
                <a href="{{ route('admin.regresi.index') }}" 
                   @click="closeSidebar()"
                   class="group flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-colors duration-200 {{ request()->routeIs('admin.regresi.*') ? 'bg-purple-100 dark:bg-purple-900/50 text-purple-700 dark:text-purple-300' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700/50' }}"
                   :title="isLaptop && !sidebarOpen ? 'Regresi Linear' : ''"
                >
                    <div class="flex items-center justify-center w-8 h-8 rounded-lg {{ request()->routeIs('admin.regresi.*') ? 'bg-purple-200 dark:bg-purple-800' : 'group-hover:bg-gray-200 dark:group-hover:bg-gray-600' }} flex-shrink-0 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                    </div>
                    <span x-show="(isMobile || isTablet || (isLaptop && sidebarOpen))" class="ml-3 truncate">Perhitungan</span>
                </a>
                
                <!-- Prediksi Harga -->
                <a href="{{ route('admin.prediksi.index') }}" 
                   @click="closeSidebar()"
                   class="group flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-colors duration-200 {{ request()->routeIs('admin.prediksi.*') ? 'bg-orange-100 dark:bg-orange-900/50 text-orange-700 dark:text-orange-300' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700/50' }}"
                   :title="isLaptop && !sidebarOpen ? 'Prediksi Harga' : ''"
                >
                    <div class="flex items-center justify-center w-8 h-8 rounded-lg {{ request()->routeIs('admin.prediksi.*') ? 'bg-orange-200 dark:bg-orange-800' : 'group-hover:bg-gray-200 dark:group-hover:bg-gray-600' }} flex-shrink-0 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                        </svg>
                    </div>
                    <span x-show="(isMobile || isTablet || (isLaptop && sidebarOpen))" class="ml-3 truncate">Prediksi Harga</span>
                </a>
                
                <!-- Pengujian Sistem -->
                <a href="{{ route('admin.pengujian') }}" 
                   @click="closeSidebar()"
                   class="group flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-colors duration-200 {{ request()->routeIs('admin.pengujian') ? 'bg-indigo-100 dark:bg-indigo-900/50 text-indigo-700 dark:text-indigo-300' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700/50' }}"
                   :title="isLaptop && !sidebarOpen ? 'Pengujian Sistem' : ''"
                >
                    <div class="flex items-center justify-center w-8 h-8 rounded-lg {{ request()->routeIs('admin.pengujian') ? 'bg-indigo-200 dark:bg-indigo-800' : 'group-hover:bg-gray-200 dark:group-hover:bg-gray-600' }} flex-shrink-0 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                        </svg>
                    </div>
                    <span x-show="(isMobile || isTablet || (isLaptop && sidebarOpen))" class="ml-3 truncate">Pengujian Sistem</span>
                </a>
                
                <!-- Kelola User -->
                <a href="{{ route('admin.users.index') }}" 
                   @click="closeSidebar()"
                   class="group flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-colors duration-200 {{ request()->routeIs('admin.users.*') ? 'bg-teal-100 dark:bg-teal-900/50 text-teal-700 dark:text-teal-300' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700/50' }}"
                   :title="isLaptop && !sidebarOpen ? 'Kelola User' : ''"
                >
                    <div class="flex items-center justify-center w-8 h-8 rounded-lg {{ request()->routeIs('admin.users.*') ? 'bg-teal-200 dark:bg-teal-800' : 'group-hover:bg-gray-200 dark:group-hover:bg-gray-600' }} flex-shrink-0 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </div>
                    <span x-show="(isMobile || isTablet || (isLaptop && sidebarOpen))" class="ml-3 truncate">Kelola User</span>
                </a>
            </nav>
            
            <!-- User Profile & Logout -->
            <!-- Footer -->
<div class="border-t border-gray-200 dark:border-gray-700 p-3 flex-shrink-0">
    <!-- User Profile -->
    <div x-show="(isMobile || isTablet || (isLaptop && sidebarOpen))" class="flex items-center px-3 py-2 mb-2 rounded-lg bg-gray-50 dark:bg-gray-700/50">
        <div class="w-8 h-8 gradient-primary rounded-lg flex items-center justify-center text-white font-semibold text-sm flex-shrink-0">
            {{ substr(Auth::user()->name ?? 'A', 0, 1) }}
        </div>
        <div class="ml-3 flex-1 min-w-0">
            <p class="text-sm font-medium text-gray-900 dark:text-white truncate">
                {{ Auth::user()->name ?? 'Admin' }}
            </p>
            <p class="text-xs text-gray-500 dark:text-gray-400">Administrator</p>
        </div>
    </div>

    <!-- Logout -->
    <form method="POST" action="{{ route('admin.logout') }}">
        @csrf
        <button type="submit" 
            :class="{
                'w-full justify-start px-3 py-2.5': (isMobile || isTablet || (isLaptop && sidebarOpen)),
                'w-12 h-12 p-0 mx-auto': isLaptop && !sidebarOpen
            }"
            class="flex items-center text-sm font-medium rounded-lg text-red-600 hover:text-red-700 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors duration-200"
            :title="isLaptop && !sidebarOpen ? 'Logout' : ''"
        >
            <!-- Fix: Tambah flex + center di semua kondisi -->
            <div 
                class="flex items-center justify-center flex-shrink-0"
                :class="{
                    'w-8 h-8 rounded-lg bg-red-100 dark:bg-red-900/20': (isMobile || isTablet || (isLaptop && sidebarOpen)),
                    'w-12 h-12': isLaptop && !sidebarOpen
                }"
            >
                <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
            </div>

            <span x-show="(isMobile || isTablet || (isLaptop && sidebarOpen))" class="ml-3">Logout</span>
        </button>
    </form>
</div>


            <!-- Laptop toggle button -->
            <button x-show="isLaptop" @click="toggleSidebar()" 
                    class="absolute -right-3 top-20 w-6 h-6 rounded-full p-0 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 shadow-md z-10 flex items-center justify-center hover:shadow-lg transition-shadow">
                <svg :class="{ 'rotate-180': !sidebarOpen }" class="w-3 h-3 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </button>
        </div>
        
        <!-- Main Content -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Top Header -->
            <header class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 px-4 tablet:px-6 laptop:px-8 py-4 flex-shrink-0">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4 min-w-0">
                        <!-- Mobile/Tablet menu button -->
                        <button x-show="isMobile || isTablet" @click="toggleSidebar()" class="p-2 rounded-lg text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-700">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
  <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12H12m-8.25 5.25h16.5" />
</svg>

                        </button>

                        <div class="min-w-0">
                            <h1 class="text-xl tablet:text-2xl laptop:text-2xl font-bold text-gray-900 dark:text-white truncate">
                                @yield('page-title', 'Dashboard')
                            </h1>
                            <p class="text-sm tablet:text-base laptop:text-base text-gray-600 dark:text-gray-400 hidden tablet:block">
                                @yield('page-description', 'Kelola sistem prediksi harga dengan mudah dan efisien')
                            </p>
                        </div>
                    </div>
                    
                    <div class="flex items-center space-x-3 flex-shrink-0">
                        <!-- Dark Mode Toggle -->
                        <button @click="darkMode = !darkMode" class="p-2 tablet:p-3 rounded-lg text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                            <svg x-show="!darkMode" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                            </svg>
                            <svg x-show="darkMode" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" x-cloak>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>
                        </button>
                        
                        <!-- Profile Menu -->
                        <div class="flex items-center space-x-2 px-3 py-1.5 rounded-lg bg-gray-100 dark:bg-gray-700">
                            <div class="w-8 h-8 gradient-primary rounded-md flex items-center justify-center text-white font-semibold text-xs flex-shrink-0">
                                {{ substr(Auth::user()->name ?? 'A', 0, 1) }}
                            </div>
                            <div class="hidden tablet:block">
                                <p class="text-sm font-medium text-gray-900 dark:text-white">{{ Auth::user()->name ?? 'Admin' }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Online</p>
                            </div>
                        </div>
                    </div>
                </div>
            </header>
            
            <!-- Page Content -->
            <main class="flex-1 overflow-y-auto bg-gray-50 dark:bg-gray-900 p-4 tablet:p-6 laptop:p-6">
                <!-- Flash Messages -->
                @if (session('success'))
                    <div class="mb-6">
                        <div class="rounded-lg bg-green-50 dark:bg-green-900/20 p-4 border border-green-200 dark:border-green-800">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm font-medium text-green-800 dark:text-green-200">
                                        {{ session('success') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
                
                @if (session('error'))
                    <div class="mb-6">
                        <div class="rounded-lg bg-red-50 dark:bg-red-900/20 p-4 border border-red-200 dark:border-red-800">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm font-medium text-red-800 dark:text-red-200">
                                        {{ session('error') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
                
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
