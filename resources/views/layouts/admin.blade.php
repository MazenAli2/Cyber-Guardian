<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="rtl">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $header ?? 'لوحة المدير' }} - سايبر جارديان</title>
        <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    </head>
    <body class="font-sans antialiased bg-slate-950 text-gray-100" x-data="{ sidebarOpen: false, showLogoutModal: false }">
        <div class="h-screen flex overflow-hidden bg-slate-950">
            
            <!-- Mobile Sidebar Overlay -->
            <div x-show="sidebarOpen" @click="sidebarOpen = false" x-transition:enter="transition-opacity ease-linear duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition-opacity ease-linear duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 z-40 bg-gray-900/80 backdrop-blur-sm lg:hidden"></div>

            <!-- Sidebar -->
            <aside :class="sidebarOpen ? 'translate-x-0' : 'translate-x-full lg:translate-x-0'" class="fixed lg:static inset-y-0 right-0 z-50 w-72 bg-gray-900 border-l border-gray-800 transition-transform duration-300 ease-in-out lg:transform-none flex flex-col shrink-0">
                <!-- Logo -->
                <div class="h-20 flex items-center justify-center border-b border-gray-800">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-gradient-to-br from-red-600 to-orange-500 rounded-lg flex items-center justify-center shadow-lg shadow-red-500/20">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <span class="font-bold text-xl tracking-tight">لوحة <span class="text-red-500">المدير</span></span>
                    </div>
                </div>

                <!-- Nav Links -->
                <nav class="p-4 space-y-2 overflow-y-auto h-full">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-400 hover:text-white hover:bg-gray-800 transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-gray-800 text-white' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                           <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                        </svg>
                        <span class="font-medium">الرئيسية</span>
                    </a>

                    <!-- Add more links here later (Users, Reports, etc) -->
                    <!-- Users Link -->
                    <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-400 hover:text-white hover:bg-gray-800 transition-colors {{ request()->routeIs('admin.users.*') ? 'bg-gray-800 text-white' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        <span class="font-medium">المستخدمين</span>
                    </a>

                    <!-- Reports Link -->
                    <a href="{{ route('admin.reports.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-400 hover:text-white hover:bg-gray-800 transition-colors {{ request()->routeIs('admin.reports.*') ? 'bg-gray-800 text-white' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 011.414.414l5 5a1 1 0 01.414 1.414V19a2 2 0 01-2 2z" />
                        </svg>
                        <span class="font-medium">البلاغات</span>
                    </a>

                    <!-- Educational Content Link -->
                    <a href="{{ route('admin.articles.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-400 hover:text-white hover:bg-gray-800 transition-colors {{ request()->routeIs('admin.articles.*') ? 'bg-gray-800 text-white' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 6.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 6.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 6.253" />
                        </svg>
                        <span class="font-medium">المحتوى التعليمي</span>
                    </a>
                </nav>
            </aside>

            <!-- Main Content -->
            <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
                
                <!-- Admin Header -->
                <header class="bg-gray-900/50 backdrop-blur-sm border-b border-gray-800 h-20 flex items-center justify-between px-6">
                    <button @click="sidebarOpen = true" class="lg:hidden text-gray-400 hover:text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    </button>

                    <h1 class="text-lg font-semibold text-white hidden sm:block">
                        {{ $header ?? 'لوحة التحكم' }}
                    </h1>

                    <div class="flex items-center gap-4">
                        <livewire:notification-bell />

                         <!-- User Dropdown (Simplified) -->
                        <div x-data="{ open: false }" class="relative">
                            <button @click="open = !open" class="flex items-center gap-3 text-sm text-gray-300 hover:text-white transition-colors focus:outline-none">
                                <div class="flex flex-col items-end">
                                    <span class="font-medium">{{ Auth::user()->name }}</span>
                                    <span class="text-xs text-gray-500">مدير النظام</span>
                                </div>
                                
                                @if (Auth::user()->profile_photo_path)
                                    <img src="{{ asset('storage/' . Auth::user()->profile_photo_path) }}" alt="{{ Auth::user()->name }}" class="rounded-full h-10 w-10 object-cover border-2 border-gray-700">
                                @else
                                    <div class="rounded-full h-10 w-10 bg-gray-800 flex items-center justify-center border-2 border-gray-700 text-sm font-bold text-gray-400">
                                        {{ substr(Auth::user()->name, 0, 1) }}
                                    </div>
                                @endif
                            </button>

                            <div x-show="open" @click.away="open = false" class="absolute left-0 mt-2 w-48 bg-gray-900 border border-gray-700 rounded-lg shadow-xl py-1 z-50" style="display: none;">
                                <button @click="showLogoutModal = true; open = false" class="block w-full text-right px-4 py-2 text-sm text-red-400 hover:bg-gray-800 hover:text-red-300 transition-colors">
                                    تسجيل خروج
                                </button>
                            </div>
                        </div>
                    </div>
                </header>

                <!-- Page Content -->
                <main class="flex-1 overflow-y-auto p-6 md:p-8">
                    {{ $slot }}
                </main>
            </div>
        </div>

        <!-- Logout Confirmation Modal -->
        <div x-show="showLogoutModal" 
             x-cloak
             @click.self="showLogoutModal = false"
             @keydown.escape.window="showLogoutModal = false"
             class="fixed inset-0 z-[100] overflow-y-auto" 
             aria-labelledby="modal-title" 
             role="dialog" 
             aria-modal="true"
             style="display: none;">
            
            <div class="flex items-center justify-center min-h-screen px-4 py-8">
                <!-- Enhanced Backdrop with blur -->
                <div x-show="showLogoutModal"
                     x-transition:enter="ease-out duration-300"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="ease-in duration-200"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="fixed inset-0 bg-black/80 backdrop-blur-sm transition-opacity" 
                     aria-hidden="true"></div>

                <!-- Modal Content with improved design -->
                <div x-show="showLogoutModal"
                     x-transition:enter="ease-out duration-300"
                     x-transition:enter-start="opacity-0 translate-y-8 scale-95"
                     x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                     x-transition:leave="ease-in duration-200"
                     x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                     x-transition:leave-end="opacity-0 translate-y-8 scale-95"
                     class="relative bg-gradient-to-br from-gray-900 via-gray-900 to-gray-950 rounded-3xl text-right overflow-hidden shadow-2xl transform transition-all sm:max-w-md w-full border border-gray-800/50"
                     style="box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5), 0 0 0 1px rgba(255, 255, 255, 0.05);">
                    
                    <!-- Decorative gradient background -->
                    <div class="absolute inset-0 overflow-hidden pointer-events-none">
                        <div class="absolute -top-24 -right-24 w-48 h-48 bg-red-500/10 rounded-full blur-3xl"></div>
                        <div class="absolute -bottom-24 -left-24 w-48 h-48 bg-orange-500/10 rounded-full blur-3xl"></div>
                    </div>

                    <!-- Header -->
                    <div class="relative px-8 pt-8 pb-6">
                        <div class="flex items-start gap-4">
                            <!-- Icon -->
                            <div class="flex-shrink-0 w-14 h-14 bg-gradient-to-br from-red-500/20 to-orange-500/20 rounded-2xl flex items-center justify-center border border-red-500/20 shadow-lg shadow-red-900/20">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                            </div>
                            
                            <!-- Title & Description -->
                            <div class="flex-1">
                                <h3 class="text-xl font-bold text-white mb-2" id="modal-title">
                                    تأكيد تسجيل الخروج
                                </h3>
                                <p class="text-gray-400 text-sm leading-relaxed">
                                    هل أنت متأكد من رغبتك في تسجيل الخروج من لوحة التحكم؟ سيتم توجيهك إلى الصفحة الرئيسية.
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Actions Footer -->
                    <div class="relative px-8 py-6 bg-gray-950/50 backdrop-blur-sm border-t border-gray-800/50 flex flex-row-reverse gap-3">
                        <!-- Confirm Logout Button -->
                        <form method="POST" action="{{ route('logout') }}" class="flex-1">
                            @csrf
                            <button type="submit" 
                                    class="w-full inline-flex justify-center items-center gap-2 px-5 py-3 bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 border border-red-600/50 rounded-xl font-bold text-white focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 focus:ring-offset-gray-900 transition-all duration-200 shadow-lg shadow-red-900/30 hover:shadow-red-900/50 hover:-translate-y-0.5">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                                <span>تسجيل الخروج</span>
                            </button>
                        </form>
                        
                        <!-- Cancel Button -->
                        <button @click="showLogoutModal = false" 
                                type="button" 
                                class="flex-1 inline-flex justify-center items-center px-5 py-3 bg-gray-800/80 hover:bg-gray-700 border border-gray-700 rounded-xl font-bold text-gray-300 hover:text-white focus:outline-none focus:ring-2 focus:ring-gray-600 focus:ring-offset-2 focus:ring-offset-gray-900 transition-all duration-200 backdrop-blur-sm">
                            إلغاء
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
