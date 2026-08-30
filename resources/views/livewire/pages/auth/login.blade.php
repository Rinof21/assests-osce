<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public LoginForm $form;

    /**
     * Mount the component and autofill email/password if query parameters exist.
     */
    public function mount(): void
    {
        $email = request()->query('email');
        if ($email) {
            $this->form->email = $email;
            $this->form->password = 'password';
        }
    }

    /**
     * Quickly fill demo account credentials
     */
    public function selectDemo(string $email): void
    {
        $this->form->email = $email;
        $this->form->password = 'password';
    }

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        $this->validate();

        $this->form->authenticate();

        Session::regenerate();

        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div class="space-y-6">
    <!-- Header Logo & Back Button -->
    <div class="flex items-center justify-between">
        <a href="/" wire:navigate class="inline-flex items-center gap-2 text-slate-500 hover:text-slate-900 transition-colors text-xs font-semibold">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            <span>Kembali ke Beranda</span>
        </a>

        <span class="text-xs font-bold text-blue-600 bg-blue-50 px-2.5 py-1 rounded-full border border-blue-200">OSCE IT</span>
    </div>

    <!-- Login Card Container -->
    <div class="bg-white p-7 sm:p-8 rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/50 space-y-6">
        <!-- Title & Subtitle -->
        <div class="space-y-1 text-center sm:text-left">
            <div class="w-12 h-12 bg-blue-600 rounded-2xl flex items-center justify-center text-white shadow-md shadow-blue-500/20 mb-4 mx-auto sm:mx-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                </svg>
            </div>
            <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight">Selamat Datang</h2>
            <p class="text-xs text-slate-500">Masukkan akun Anda untuk mengelola aset & peminjaman laptop.</p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <!-- Quick Demo Selector Buttons -->
        <div class="bg-slate-50 p-3 rounded-2xl border border-slate-200 space-y-2">
            <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider text-center sm:text-left">Isi Akun Demo Cepat:</p>
            <div class="grid grid-cols-3 gap-1.5">
                <button type="button" wire:click="selectDemo('admin@osce.test')" class="px-2 py-1.5 bg-white hover:bg-rose-50 border border-slate-200 hover:border-rose-300 rounded-xl text-[11px] font-bold text-rose-700 shadow-sm transition-all text-center">
                    Super Admin
                </button>
                <button type="button" wire:click="selectDemo('staff@osce.test')" class="px-2 py-1.5 bg-white hover:bg-blue-50 border border-slate-200 hover:border-blue-300 rounded-xl text-[11px] font-bold text-blue-700 shadow-sm transition-all text-center">
                    Staff IT
                </button>
                <button type="button" wire:click="selectDemo('tendik@osce.test')" class="px-2 py-1.5 bg-white hover:bg-emerald-50 border border-slate-200 hover:border-emerald-300 rounded-xl text-[11px] font-bold text-emerald-700 shadow-sm transition-all text-center">
                    Tendik
                </button>
            </div>
        </div>

        <!-- Form -->
        <form wire:submit="login" class="space-y-4">
            <!-- Email Field -->
            <div class="space-y-1.5">
                <label for="email" class="block text-xs font-bold text-slate-700">Alamat Email</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"></path></svg>
                    </div>
                    <input wire:model="form.email" id="email" type="email" name="email" required autofocus autocomplete="username"
                           placeholder="nama@osce.test"
                           class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm font-medium text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition-all outline-none" />
                </div>
                <x-input-error :messages="$errors->get('form.email')" class="mt-1" />
            </div>

            <!-- Password Field -->
            <div class="space-y-1.5">
                <div class="flex justify-between items-center">
                    <label for="password" class="block text-xs font-bold text-slate-700">Password</label>
                    @if (Route::has('password.request'))
                        <a class="text-xs text-blue-600 hover:text-blue-700 font-semibold transition-colors" href="{{ route('password.request') }}" wire:navigate>
                            Lupa password?
                        </a>
                    @endif
                </div>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    </div>
                    <input wire:model="form.password" id="password" type="password" name="password" required autocomplete="current-password"
                           placeholder="••••••••"
                           class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm font-medium text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition-all outline-none" />
                </div>
                <x-input-error :messages="$errors->get('form.password')" class="mt-1" />
            </div>

            <!-- Remember Me -->
            <div class="flex items-center justify-between pt-1">
                <label for="remember" class="inline-flex items-center cursor-pointer">
                    <input wire:model="form.remember" id="remember" type="checkbox" class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                    <span class="ms-2 text-xs font-semibold text-slate-600">Ingat Saya</span>
                </label>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="w-full py-3 px-4 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-md shadow-blue-500/20 hover:shadow-lg hover:shadow-blue-500/30 transition-all duration-200 flex items-center justify-center gap-2 text-sm mt-2">
                <span>Masuk Sekarang</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
            </button>
        </form>
    </div>

    <!-- Register Link Footer -->
    @if (Route::has('register'))
        <p class="text-center text-xs text-slate-500 font-medium">
            Belum memiliki akun? 
            <a href="{{ route('register') }}" wire:navigate class="text-blue-600 font-bold hover:underline">
                Daftar sekarang
            </a>
        </p>
    @endif
</div>
