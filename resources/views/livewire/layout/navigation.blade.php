<?php

use App\Livewire\Actions\Logout;
use Livewire\Volt\Component;

new class extends Component
{
    /**
     * Log the current user out of the application.
     */
    public function logout(Logout $logout): void
    {
        $logout();

        $this->redirect('/', navigate: true);
    }
}; ?>

<nav x-data="{ open: false, showLogoutModal: false }" class="bg-gray-900 border-b border-gray-800 shadow-lg sticky top-0 z-50">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center gap-3">
                    <a href="{{ route('dashboard') }}" wire:navigate class="flex items-center gap-2">
                        <div class="w-10 h-10 bg-gradient-to-br from-blue-600 to-cyan-500 rounded-lg flex items-center justify-center shadow-lg shadow-blue-500/20">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                        <span class="font-bold text-xl text-white tracking-tight hidden md:block">سايبر <span class="text-secondary">جاردين</span></span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 space-x-reverse sm:-my-px sm:ms-10 sm:flex">
                    <a href="{{ route('dashboard') }}" wire:navigate class="inline-flex items-center px-1 pt-1 border-b-2 {{ request()->routeIs('dashboard') ? 'border-secondary text-white' : 'border-transparent text-gray-400 hover:text-gray-300 hover:border-gray-700' }} text-sm font-medium leading-5 transition duration-150 ease-in-out">
                        {{ __('الرئيسية') }}
                    </a>
                    <a href="{{ route('report.index') }}" wire:navigate class="inline-flex items-center px-1 pt-1 border-b-2 {{ request()->routeIs('report.*') ? 'border-secondary text-white' : 'border-transparent text-gray-400 hover:text-gray-300 hover:border-gray-700' }} text-sm font-medium leading-5 transition duration-150 ease-in-out">
                        {{ __('البلاغات') }}
                    </a>
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6 gap-4">
                <livewire:notification-bell />

                <x-dropdown align="left" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-400 bg-gray-900 border-gray-800 hover:text-white focus:outline-none transition ease-in-out duration-150 text-right gap-3">
                            <div class="flex flex-col items-end">
                                <div x-data="{{ json_encode(['name' => auth()->user()->name]) }}" x-text="name" x-on:profile-updated.window="name = $event.detail.name" class="font-bold"></div>
                                <div class="text-xs text-gray-500">{{ auth()->user()->email }}</div>
                            </div>

                            @if (auth()->user()->profile_photo_path)
                                <img src="{{ asset('storage/' . auth()->user()->profile_photo_path) }}" alt="{{ auth()->user()->name }}" class="rounded-full h-10 w-10 object-cover border-2 border-gray-700">
                            @else
                                <div class="rounded-full h-10 w-10 bg-gray-800 flex items-center justify-center border-2 border-gray-700 text-sm font-bold text-gray-400">
                                    {{ substr(auth()->user()->name, 0, 1) }}
                                </div>
                            @endif

                            <div class="ms-1 hidden">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <!-- Custom dark dropdown content style usually needs adjusting x-dropdown or writing raw standard tailwind. 
                             Assuming x-dropdown uses default white. I'll need to check x-dropdown but for now let's hope it's customizable or I'll override. 
                             Actually, Breeze components are in `resources/views/components`. 
                             I might need to edit `dropdown.blade.php` to be dark, or just hardcode the classes here if I wasn't using the component. 
                             For safety, I'll use the component but if it's white I'll fix it later. 
                             Wait, the user wants "Professional". White dropdown on Dark theme is okay but Dark is better.
                        -->
                        <x-dropdown-link :href="route('profile')" wire:navigate>
                            {{ __('الملف الشخصي') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <button @click="showLogoutModal = true" class="w-full text-start">
                            <x-dropdown-link>
                                {{ __('تسجيل خروج') }}
                            </x-dropdown-link>
                        </button>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-800 focus:outline-none focus:bg-gray-800 focus:text-gray-400 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-gray-900 border-b border-gray-800">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" wire:navigate>
                {{ __('الرئيسية') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('report.index')" :active="request()->routeIs('report.*')" wire:navigate>
                {{ __('البلاغات') }}
            </x-responsive-nav-link>
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-800">
            <div class="px-4">
                <div class="font-medium text-base text-gray-200" x-data="{{ json_encode(['name' => auth()->user()->name]) }}" x-text="name" x-on:profile-updated.window="name = $event.detail.name"></div>
                <div class="font-medium text-sm text-gray-500">{{ auth()->user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile')" wire:navigate>
                    {{ __('الملف الشخصي') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <button @click="showLogoutModal = true" class="w-full text-start">
                    <x-responsive-nav-link>
                        {{ __('تسجيل خروج') }}
                    </x-responsive-nav-link>
                </button>
            </div>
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
                                هل أنت متأكد من رغبتك في تسجيل الخروج من حسابك؟ سيتم توجيهك إلى الصفحة الرئيسية.
                            </p>
                        </div>
                    </div>
                </div>
                
                <!-- Actions Footer -->
                <div class="relative px-8 py-6 bg-gray-950/50 backdrop-blur-sm border-t border-gray-800/50 flex flex-row-reverse gap-3">
                    <!-- Confirm Logout Button -->
                    <button @click="$wire.logout(); showLogoutModal = false" 
                            type="button" 
                            class="flex-1 inline-flex justify-center items-center gap-2 px-5 py-3 bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 border border-red-600/50 rounded-xl font-bold text-white focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 focus:ring-offset-gray-900 transition-all duration-200 shadow-lg shadow-red-900/30 hover:shadow-red-900/50 hover:-translate-y-0.5">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        <span>تسجيل الخروج</span>
                    </button>
                    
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
</nav>
