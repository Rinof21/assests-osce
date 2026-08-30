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

<nav x-data="{ open: false }" class="bg-white border-b border-slate-200/80 sticky top-0 z-30 shadow-sm">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" wire:navigate class="flex items-center">
                        <x-application-logo />
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-2 sm:-my-px sm:ms-8 sm:flex items-center">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" wire:navigate class="px-3 py-2 text-xs font-bold rounded-xl transition-all">
                        {{ __('Dashboard') }}
                    </x-nav-link>

                    <x-nav-link :href="route('master.laptop-units')" :active="request()->routeIs('master.laptop-units')" wire:navigate class="px-3 py-2 text-xs font-bold rounded-xl transition-all">
                        {{ __('Aset Laptop') }}
                    </x-nav-link>

                    <x-nav-link :href="route('loans.list')" :active="request()->routeIs('loans.*')" wire:navigate class="px-3 py-2 text-xs font-bold rounded-xl transition-all">
                        {{ __('Peminjaman') }}
                    </x-nav-link>

                    @if(auth()->user()->hasRole(['Super Admin', 'Staff IT']))
                        <x-nav-link :href="route('audit.incomplete')" :active="request()->routeIs('audit.incomplete')" wire:navigate class="px-3 py-2 text-xs font-bold rounded-xl transition-all">
                            {{ __('Kehilangan') }}
                        </x-nav-link>
                        <x-nav-link :href="route('audit.history')" :active="request()->routeIs('audit.history')" wire:navigate class="px-3 py-2 text-xs font-bold rounded-xl transition-all">
                            {{ __('Riwayat Audit') }}
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center gap-2.5 px-3.5 py-1.5 border border-slate-200 rounded-xl text-xs font-bold text-slate-700 bg-slate-50 hover:bg-slate-100 hover:text-slate-900 focus:outline-none transition duration-150 shadow-sm">
                            <div class="w-6 h-6 rounded-full bg-blue-600 text-white font-bold flex items-center justify-center text-[11px]">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                            <div x-data="{{ json_encode(['name' => auth()->user()->name]) }}" x-text="name" x-on:profile-updated.window="name = $event.detail.name"></div>
                            
                            <span class="px-1.5 py-0.5 text-[10px] font-extrabold bg-blue-100 text-blue-700 rounded uppercase">
                                {{ auth()->user()->roles->pluck('name')->first() ?? 'User' }}
                            </span>

                            <svg class="fill-current h-3.5 w-3.5 text-slate-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile')" wire:navigate class="text-xs font-semibold">
                            {{ __('Profil Saya') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <button wire:click="logout" class="w-full text-start">
                            <x-dropdown-link class="text-xs font-semibold text-rose-600 hover:text-rose-700 hover:bg-rose-50">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </button>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-xl text-slate-500 hover:text-slate-700 hover:bg-slate-100 focus:outline-none transition duration-150">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-slate-50 border-t border-slate-200 px-4 py-3 space-y-2">
        <div class="space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" wire:navigate>
                {{ __('Dashboard') }}
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('master.laptop-units')" :active="request()->routeIs('master.laptop-units')" wire:navigate>
                {{ __('Aset Laptop') }}
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('loans.list')" :active="request()->routeIs('loans.*')" wire:navigate>
                {{ __('Peminjaman') }}
            </x-responsive-nav-link>

            @if(auth()->user()->hasRole(['Super Admin', 'Staff IT']))
                <x-responsive-nav-link :href="route('audit.incomplete')" :active="request()->routeIs('audit.incomplete')" wire:navigate>
                    {{ __('Kehilangan') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('audit.history')" :active="request()->routeIs('audit.history')" wire:navigate>
                    {{ __('Riwayat Audit') }}
                </x-responsive-nav-link>
            @endif
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-3 border-t border-slate-200">
            <div class="px-2 mb-2">
                <div class="font-bold text-sm text-slate-800" x-data="{{ json_encode(['name' => auth()->user()->name]) }}" x-text="name" x-on:profile-updated.window="name = $event.detail.name"></div>
                <div class="font-medium text-xs text-slate-500">{{ auth()->user()->email }}</div>
            </div>

            <div class="space-y-1">
                <x-responsive-nav-link :href="route('profile')" wire:navigate>
                    {{ __('Profil') }}
                </x-responsive-nav-link>

                <button wire:click="logout" class="w-full text-start">
                    <x-responsive-nav-link class="text-rose-600 font-semibold">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </button>
            </div>
        </div>
    </div>
</nav>
