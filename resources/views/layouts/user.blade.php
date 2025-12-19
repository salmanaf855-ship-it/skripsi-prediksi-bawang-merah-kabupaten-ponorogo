<!DOCTYPE html>
<html lang="id" class="scroll-smooth" x-data="{ darkMode: localStorage.getItem('darkMode') === 'true' }" x-init="$watch('darkMode', val => localStorage.setItem('darkMode', val))" :class="{ 'dark': darkMode }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sistem prediksi harga bawang merah untuk membantu petani dan pedagang">
    <meta name="keywords" content="prediksi harga, bawang merah, pertanian">
    <title>@yield('title', 'Prediksi Harga Bawang Merah')</title>
    
    <!-- Preload critical resources -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Alpine.js -->
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- Tailwind Config -->
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        'inter': ['Inter', 'sans-serif'],
                        'poppins': ['Poppins', 'sans-serif'],
                    },
                    colors: {
                        primary: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            200: '#bfdbfe',
                            300: '#93c5fd',
                            400: '#60a5fa',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            800: '#1e40af',
                            900: '#1e3a8a',
                        },
                        secondary: {
                            50: '#f8fafc',
                            100: '#f1f5f9',
                            200: '#e2e8f0',
                            300: '#cbd5e1',
                            400: '#94a3b8',
                            500: '#64748b',
                            600: '#475569',
                            700: '#334155',
                            800: '#1e293b',
                            900: '#0f172a',
                        },
                        accent: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            200: '#bae6fd',
                            300: '#7dd3fc',
                            400: '#38bdf8',
                            500: '#0ea5e9',
                            600: '#0284c7',
                            700: '#0369a1',
                            800: '#075985',
                            900: '#0c4a6e',
                        }
                    },
                    screens: {
                        'xs': '475px',
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.6s ease-out',
                        'fade-in-up': 'fadeInUp 0.6s ease-out',
                        'slide-in-left': 'slideInLeft 0.5s ease-out',
                        'slide-in-right': 'slideInRight 0.5s ease-out',
                        'bounce-in': 'bounceIn 0.8s ease-out',
                        'float': 'float 6s ease-in-out infinite',
                        'pulse-slow': 'pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                        'spin-slow': 'spin 3s linear infinite',
                        'wiggle': 'wiggle 1s ease-in-out infinite',
                        'scale-in': 'scaleIn 0.5s ease-out',
                        'gradient-x': 'gradient-x 15s ease infinite',
                        'gradient-y': 'gradient-y 15s ease infinite',
                        'gradient-xy': 'gradient-xy 15s ease infinite',
                    },
                    backgroundSize: {
                        '300%': '300%',
                    }
                }
            }
        }
    </script>
    
    <!-- Custom Styles -->
    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes slideInLeft {
            from { opacity: 0; transform: translateX(-50px); }
            to { opacity: 1; transform: translateX(0); }
        }
        
        @keyframes slideInRight {
            from { opacity: 0; transform: translateX(50px); }
            to { opacity: 1; transform: translateX(0); }
        }
        
        @keyframes bounceIn {
            0% { transform: scale(0.3); opacity: 0; }
            50% { transform: scale(1.1); }
            70% { transform: scale(0.9); }
            100% { transform: scale(1); opacity: 1; }
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            33% { transform: translateY(-20px) rotate(1deg); }
            66% { transform: translateY(-10px) rotate(-1deg); }
        }
        
        @keyframes wiggle {
            0%, 7% { transform: rotateZ(0); }
            15% { transform: rotateZ(-15deg); }
            20% { transform: rotateZ(10deg); }
            25% { transform: rotateZ(-10deg); }
            30% { transform: rotateZ(6deg); }
            35% { transform: rotateZ(-4deg); }
            40%, 100% { transform: rotateZ(0); }
        }
        
        @keyframes scaleIn {
            from { transform: scale(0); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }
        
        @keyframes gradient-x {
            0%, 100% { transform: translateX(0%); }
            50% { transform: translateX(100%); }
        }
        
        @keyframes gradient-y {
            0%, 100% { transform: translateY(0%); }
            50% { transform: translateY(100%); }
        }
        
        @keyframes gradient-xy {
            0%, 100% { transform: translate(0%, 0%); }
            25% { transform: translate(100%, 0%); }
            50% { transform: translate(100%, 100%); }
            75% { transform: translate(0%, 100%); }
        }
        
        .glass-effect {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
        }
        
        .glass-dark {
            background: rgba(0, 0, 0, 0.15);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .gradient-bg {
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
        }
        
        .gradient-text {
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .hover-lift {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .hover-lift:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }
        
        .btn-primary {
            @apply inline-flex items-center justify-center px-4 py-2 sm:px-6 sm:py-3 bg-gradient-to-r from-primary-600 to-accent-600 text-white font-semibold rounded-xl hover:from-primary-700 hover:to-accent-700 focus:outline-none focus:ring-4 focus:ring-primary-300 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1 text-sm sm:text-base;
        }
        
        .btn-secondary {
            @apply inline-flex items-center justify-center px-4 py-2 sm:px-6 sm:py-3 bg-white dark:bg-gray-800 text-primary-700 dark:text-primary-300 font-semibold rounded-xl hover:bg-primary-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-4 focus:ring-primary-300 transition-all duration-300 shadow-lg hover:shadow-xl border border-primary-200 dark:border-gray-600 text-sm sm:text-base;
        }
        
        .card {
            @apply bg-white dark:bg-gray-800 rounded-xl sm:rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 border border-gray-100 dark:border-gray-700;
        }
        
        .card-hover {
            @apply hover-lift;
        }
        
        /* Loading animation */
        .loading {
            position: relative;
            overflow: hidden;
        }
        
        .loading::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
            animation: loading 1.5s infinite;
        }
        
        @keyframes loading {
            0% { left: -100%; }
            100% { left: 100%; }
        }
        
        /* Smooth scrolling */
        html {
            scroll-behavior: smooth;
        }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        
        .dark ::-webkit-scrollbar-track {
            background: #374151;
        }
        
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            border-radius: 3px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #2563eb, #1e40af);
        }
        
        /* Mobile optimizations */
        @media (max-width: 640px) {
            .mobile-padding {
                padding-left: 1rem;
                padding-right: 1rem;
            }
            
            .mobile-text {
                font-size: 0.875rem;
                line-height: 1.25rem;
            }
        }
    </style>
</head>

<body class="bg-white dark:bg-gray-900 font-inter antialiased transition-colors duration-300">
    <!-- Navigation -->
    <nav class="bg-white/95 dark:bg-gray-900/95 backdrop-blur-md shadow-lg sticky top-0 z-50 border-b border-gray-200 dark:border-gray-700 transition-colors duration-300" 
         x-data="{ mobileMenuOpen: false, scrolled: false }"
         x-init="window.addEventListener('scroll', () => { scrolled = window.pageYOffset > 10 })"
         :class="{ 'shadow-xl': scrolled }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16 sm:h-20">
                <!-- Logo -->
                <div class="flex items-center space-x-3 sm:space-x-4 animate-fade-in">
                    <div class="w-12 h-12 sm:w-14 sm:h-14 bg-gradient-to-br from-primary-500 to-accent-600 rounded-xl sm:rounded-2xl flex items-center justify-center shadow-lg hover:shadow-xl transition-all duration-300 hover:scale-110">
                        <i class="fas fa-seedling text-white text-lg sm:text-xl"></i>
                    </div>
                    <div class="flex flex-col">
                        <h1 class="text-xl sm:text-2xl font-bold bg-gradient-to-r from-primary-600 to-accent-600 bg-clip-text text-transparent leading-tight">
                            Prediksi Harga
                        </h1>
                        <p class="text-sm sm:text-base text-gray-600 dark:text-gray-300 font-medium leading-tight">
                            Bawang Merah
                        </p>
                    </div>
                </div>

                <!-- Desktop Navigation -->
                <div class="hidden md:flex items-center space-x-1 lg:space-x-2">
                    <a href="{{ route('user.index') }}" 
                       class="flex items-center space-x-2 px-4 lg:px-5 py-2.5 lg:py-3 rounded-xl lg:rounded-2xl transition-all duration-300 group {{ request()->is('/') || request()->routeIs('user.index') ? 'bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-300 shadow-md' : 'text-gray-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-gray-800' }}">
                        <i class="fas fa-home group-hover:scale-110 transition-transform duration-300 text-sm lg:text-base"></i>
                        <span class="font-medium text-sm lg:text-base">Beranda</span>
                    </a>
                    <a href="{{ route('user.prediksi') }}" 
                       class="flex items-center space-x-2 px-4 lg:px-5 py-2.5 lg:py-3 rounded-xl lg:rounded-2xl transition-all duration-300 group {{ request()->is('prediksi') || request()->routeIs('user.prediksi') ? 'bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-300 shadow-md' : 'text-gray-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-gray-800' }}">
                        <i class="fas fa-brain group-hover:scale-110 transition-transform duration-300 text-sm lg:text-base"></i>
                        <span class="font-medium text-sm lg:text-base">Prediksi</span>
                    </a>
                    <a href="{{ route('admin.login') }}" 
                       class="flex items-center space-x-2 px-4 lg:px-5 py-2.5 lg:py-3 rounded-xl lg:rounded-2xl transition-all duration-300 group text-gray-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-gray-800">
                        <i class="fas fa-user-shield group-hover:scale-110 transition-transform duration-300 text-sm lg:text-base"></i>
                        <span class="font-medium text-sm lg:text-base">Admin</span>
                    </a>
                    
                    <!-- Dark Mode Toggle -->
                    <button @click="darkMode = !darkMode" 
                            class="p-2.5 lg:p-3 text-gray-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-gray-800 rounded-xl lg:rounded-2xl transition-all duration-300 ml-2">
                        <i class="fas fa-sun text-sm lg:text-base" x-show="darkMode"></i>
                        <i class="fas fa-moon text-sm lg:text-base" x-show="!darkMode"></i>
                    </button>
                </div>

                <!-- Mobile menu button -->
                <div class="md:hidden flex items-center space-x-2">
                    <!-- Dark Mode Toggle Mobile -->
                    <button @click="darkMode = !darkMode" 
                            class="p-2 text-gray-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-gray-800 rounded-lg transition-all duration-300">
                        <i class="fas fa-sun text-lg" x-show="darkMode"></i>
                        <i class="fas fa-moon text-lg" x-show="!darkMode"></i>
                    </button>
                    
                    <button @click="mobileMenuOpen = !mobileMenuOpen" 
                            class="text-gray-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 focus:outline-none p-2 rounded-lg hover:bg-primary-50 dark:hover:bg-gray-800 transition-all duration-300">
                        <i class="fas fa-bars text-lg" x-show="!mobileMenuOpen"></i>
                        <i class="fas fa-times text-lg" x-show="mobileMenuOpen" x-cloak></i>
                    </button>
                </div>
            </div>

            <!-- Mobile Navigation -->
            <div x-show="mobileMenuOpen" 
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 transform -translate-y-4"
                 x-transition:enter-end="opacity-100 transform translate-y-0"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 transform translate-y-0"
                 x-transition:leave-end="opacity-0 transform -translate-y-4"
                 class="md:hidden pb-6 border-t border-gray-100 dark:border-gray-700 mt-4" x-cloak>
                <div class="flex flex-col space-y-3 pt-6">
                    <a href="{{ route('user.index') }}" 
                       class="flex items-center space-x-3 px-4 py-3 rounded-xl transition-all duration-300 {{ request()->is('/') || request()->routeIs('user.index') ? 'bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-300' : 'text-gray-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-gray-800' }}">
                        <i class="fas fa-home"></i>
                        <span class="font-medium">Beranda</span>
                    </a>
                    <a href="{{ route('user.prediksi') }}" 
                       class="flex items-center space-x-3 px-4 py-3 rounded-xl transition-all duration-300 {{ request()->is('prediksi') || request()->routeIs('user.prediksi') ? 'bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-300' : 'text-gray-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-gray-800' }}">
                        <i class="fas fa-brain"></i>
                        <span class="font-medium">Prediksi</span>
                    </a>
                    <a href="{{ route('admin.login') }}" 
                       class="flex items-center space-x-3 px-4 py-3 rounded-xl transition-all duration-300 text-gray-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-gray-800">
                        <i class="fas fa-user-shield"></i>
                        <span class="font-medium">Admin Login</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="min-h-screen">
        @yield('content')
    </main>

    <!-- Enhanced Footer -->
    <footer class="bg-secondary-900 dark:bg-black text-white relative overflow-hidden transition-colors duration-300 mt-16 sm:mt-20 lg:mt-24">
        <!-- Background Pattern -->
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-0 left-0 w-full h-full bg-gradient-to-br from-primary-600 to-accent-600"></div>
            <div class="absolute top-0 left-0 w-full h-full" style="background-image: url('data:image/svg+xml,&lt;svg width=&quot;60&quot; height=&quot;60&quot; viewBox=&quot;0 0 60 60&quot; xmlns=&quot;http://www.w3.org/2000/svg&quot;&gt;&lt;g fill=&quot;none&quot; fill-rule=&quot;evenodd&quot;&gt;&lt;g fill=&quot;%23ffffff&quot; fill-opacity=&quot;0.1&quot;&gt;&lt;circle cx=&quot;30&quot; cy=&quot;30&quot; r=&quot;2&quot;/&gt;&lt;/g&gt;&lt;/g&gt;&lt;/svg&gt;');"></div>
        </div>
        
        <!-- Floating Elements -->
        <div class="absolute top-20 left-20 w-3 h-3 bg-white/10 rounded-full animate-float"></div>
        <div class="absolute top-40 right-32 w-4 h-4 bg-white/15 rounded-full animate-float delay-300"></div>
        <div class="absolute bottom-32 left-1/4 w-2 h-2 bg-white/20 rounded-full animate-float delay-700"></div>
        <div class="absolute bottom-20 right-20 w-3 h-3 bg-white/15 rounded-full animate-float delay-1000"></div>
        
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-12">
            <!-- Bottom Footer -->
                <div class="text-center">
                    <p class="text-gray-400 text-sm sm:text-base">
                        &copy; {{ date('Y') }} <span class="font-semibold text-white">Prediksi Harga Bawang Merah</span>. All rights reserved.
                    </p>
                </div>
        </div>
    </footer>

    <!-- Back to Top Button -->
    <button id="backToTop" 
            class="fixed bottom-4 right-4 sm:bottom-8 sm:right-8 w-12 h-12 sm:w-14 sm:h-14 bg-gradient-to-r from-primary-600 to-accent-600 text-white rounded-full shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:scale-110 opacity-0 invisible z-50"
            onclick="window.scrollTo({top: 0, behavior: 'smooth'})">
        <i class="fas fa-arrow-up text-sm sm:text-lg"></i>
    </button>

    <!-- Loading Overlay -->
    <div id="loadingOverlay" class="fixed inset-0 bg-white dark:bg-gray-900 z-50 flex items-center justify-center opacity-0 invisible transition-all duration-300">
        <div class="text-center">
            <div class="w-12 h-12 sm:w-16 sm:h-16 bg-gradient-to-r from-primary-600 to-accent-600 rounded-full flex items-center justify-center mb-4 animate-spin-slow mx-auto">
                <i class="fas fa-seedling text-white text-lg sm:text-xl"></i>
            </div>
            <p class="text-gray-600 dark:text-gray-300 font-medium text-sm sm:text-base">Loading...</p>
        </div>
    </div>

    <!-- Scripts -->
    <script>
        // Back to top button functionality
        window.addEventListener('scroll', function() {
            const backToTop = document.getElementById('backToTop');
            if (window.pageYOffset > 300) {
                backToTop.classList.remove('opacity-0', 'invisible');
                backToTop.classList.add('opacity-100', 'visible');
            } else {
                backToTop.classList.add('opacity-0', 'invisible');
                backToTop.classList.remove('opacity-100', 'visible');
            }
        });

        // Loading overlay
        function showLoading() {
            const overlay = document.getElementById('loadingOverlay');
            overlay.classList.remove('opacity-0', 'invisible');
            overlay.classList.add('opacity-100', 'visible');
        }

        function hideLoading() {
            const overlay = document.getElementById('loadingOverlay');
            overlay.classList.add('opacity-0', 'invisible');
            overlay.classList.remove('opacity-100', 'visible');
        }

        // Auto-hide loading on page load
        window.addEventListener('load', function() {
            hideLoading();
        });

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Add animation classes when elements come into view
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-fade-in-up');
                }
            });
        }, observerOptions);

        // Observe all elements with animation classes
        document.addEventListener('DOMContentLoaded', function() {
            const animatedElements = document.querySelectorAll('.card, .hover-lift, [class*="animate-"]');
            animatedElements.forEach(el => observer.observe(el));
        });
    </script>

    @stack('scripts')
</body>
</html>
