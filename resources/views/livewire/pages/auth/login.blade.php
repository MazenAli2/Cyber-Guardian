<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public LoginForm $form;

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        $this->validate();

        $this->form->authenticate();

        Session::regenerate();

        if (auth()->user()->is_admin) {
            $this->redirect(route('admin.dashboard', absolute: false), navigate: true);
        } else {
            $this->redirect(route('dashboard', absolute: false), navigate: true);
        }
    }
}; ?>

<div>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form wire:submit="login" x-data>
        <!-- Quick Login (Dev Tool) -->
        @if (app()->isLocal())
            <div class="mb-6 flex justify-center gap-4">
                <button type="button" 
                        @click="$wire.set('form.email', 'admin@cyber.com'); $wire.set('form.password', 'password123');"
                        class="text-xs text-gray-500 hover:text-secondary border border-gray-700 hover:border-secondary rounded-full px-3 py-1 transition-all">
                    ⚡ دخول سريع (مدير)
                </button>
                <button type="button" 
                        @click="$wire.set('form.email', 'user@cyber.com'); $wire.set('form.password', 'password123');"
                        class="text-xs text-gray-500 hover:text-green-500 border border-gray-700 hover:border-green-500 rounded-full px-3 py-1 transition-all">
                    ⚡ دخول سريع (مستخدم)
                </button>
            </div>
        @endif
        <!-- Title -->
        <h2 class="text-2xl font-bold text-center mb-6 text-white">تسجيل الدخول</h2>

        <!-- Email Address -->
        <div>
            <x-input-label for="email" value="البريد الإلكتروني" class="text-gray-300" />
            <x-text-input wire:model="form.email" id="email" class="block mt-1 w-full bg-gray-800 border-gray-700 text-white focus:border-secondary focus:ring-secondary" type="email" name="email" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('form.email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" value="كلمة المرور" class="text-gray-300" />

            <x-password-input wire:model="form.password" id="password" class="block mt-1 w-full bg-gray-800 border-gray-700 text-white focus:border-secondary focus:ring-secondary"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('form.password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember" class="inline-flex items-center">
                <input wire:model="form.remember" id="remember" type="checkbox" class="rounded border-gray-700 bg-gray-800 text-secondary shadow-sm focus:ring-secondary" name="remember">
                <span class="ms-2 text-sm text-gray-400">تذكرني</span>
            </label>
        </div>

        <div class="flex items-center justify-between mt-6">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-400 hover:text-secondary transition-colors rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}" wire:navigate>
                    نسيت كلمة المرور؟
                </a>
            @endif

            <x-primary-button class="ms-3 bg-secondary hover:bg-blue-600 focus:bg-blue-600 active:bg-blue-700 shadow-lg shadow-blue-500/20">
                تسجيل الدخول
            </x-primary-button>
        </div>
    </form>
</div>
