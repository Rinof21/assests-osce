<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-extrabold text-2xl text-slate-900 leading-tight flex items-center gap-2.5">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
                <span>Pengaturan Profil</span>
            </h2>
            <span class="text-xs font-semibold text-slate-500 bg-slate-100 px-3 py-1.5 rounded-full border border-slate-200">
                Akun Saya
            </span>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            <!-- User Overview Banner Card -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-6">
                <div class="flex items-center gap-5">
                    <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-gradient-to-br from-blue-600 via-indigo-600 to-blue-700 text-white font-black text-2xl sm:text-3xl flex items-center justify-center shadow-lg shadow-blue-500/25 shrink-0">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="space-y-1 text-center sm:text-left">
                        <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2">
                            <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900">{{ auth()->user()->name }}</h1>
                            <span class="px-2.5 py-0.5 text-xs font-extrabold bg-blue-100 text-blue-700 rounded-md uppercase tracking-wider">
                                {{ auth()->user()->roles->pluck('name')->first() ?? 'User' }}
                            </span>
                        </div>
                        <p class="text-sm font-medium text-slate-500">{{ auth()->user()->email }}</p>
                        <p class="text-xs text-slate-400">Terdaftar sejak {{ auth()->user()->created_at->format('d M Y') }}</p>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <div class="px-4 py-2 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-700 text-xs font-bold flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span>Akun Aktif</span>
                    </div>
                </div>
            </div>

            <!-- Profile Form Sections -->
            <div class="grid grid-cols-1 gap-8">
                <!-- Update Profile Information -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm">
                    <livewire:profile.update-profile-information-form />
                </div>

                <!-- Update Password -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm">
                    <livewire:profile.update-password-form />
                </div>

                <!-- Delete Account Section -->
                <div class="bg-rose-50/50 rounded-3xl p-6 sm:p-8 border border-rose-200/80 shadow-sm">
                    <livewire:profile.delete-user-form />
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
