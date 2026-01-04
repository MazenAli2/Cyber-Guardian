<!DOCTYPE html>
<html lang="ar" dir="rtl">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>سايبر جارديان</title>
        <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-100 antialiased bg-slate-950">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-slate-950 relative overflow-hidden">
            <!-- Background Elements -->
            <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-full z-0 pointer-events-none">
                <div class="absolute top-20 left-10 w-96 h-96 bg-secondary/10 rounded-full blur-[100px]"></div>
                <div class="absolute bottom-20 right-10 w-96 h-96 bg-blue-600/10 rounded-full blur-[100px]"></div>
            </div>
            
            <!-- Home Link (Top Right) -->
            <div class="absolute top-6 right-6 z-50">
                <a href="{{ url('/') }}" class="flex items-center gap-2 text-gray-400 hover:text-white transition-all group bg-gray-900/50 hover:bg-gray-800 border border-gray-800 hover:border-gray-700 rounded-full px-4 py-2 backdrop-blur-sm shadow-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transform group-hover:-translate-x-1 transition-transform text-secondary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    <span class="text-sm font-medium">الرئيسية</span>
                </a>
            </div>

            <div class="z-10 mb-6">
                <a href="/" wire:navigate class="flex items-center gap-3">
                    <div class="w-12 h-12 bg-gradient-to-br from-blue-600 to-cyan-500 rounded-lg flex items-center justify-center shadow-lg shadow-blue-500/20">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-8 py-8 bg-gray-900 border border-gray-800 shadow-2xl overflow-hidden sm:rounded-xl relative z-10">
                {{ $slot }}
            </div>
            
            <div class="mt-8 text-center text-sm text-gray-500 relative z-10">
                &copy; {{ date('Y') }} سايبر جاردين. جميع الحقوق محفوظة.
            </div>
        </div>
    </body>
</html>
