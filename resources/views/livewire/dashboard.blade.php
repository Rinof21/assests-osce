<div>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-100 leading-tight">
            {{ __('Dashboard Utama') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            <!-- Greeting & Quick Stats -->
            <div class="bg-gradient-to-r from-blue-600 to-indigo-700 rounded-3xl p-8 text-white shadow-xl flex flex-col md:flex-row justify-between items-center relative overflow-hidden">
                <div class="absolute -right-10 -bottom-10 opacity-10">
                    <svg class="w-80 h-80" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M3 5a2 2 0 012-2h10a2 2 0 012 2v8a2 2 0 01-2 2h-2.22l-.123.489.804.804A1 1 0 0113 18H7a1 1 0 01-.707-1.707l.804-.804L6.98 15H5a2 2 0 01-2-2V5zm2 0h10v8H5V5z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <div class="z-10 space-y-2">
                    <h1 class="text-3xl font-extrabold tracking-tight">Selamat Datang, {{ auth()->user()->name }}!</h1>
                    <p class="text-blue-100 max-w-xl">
                        Aplikasi Sistem Manajemen Asset Laptop & Peminjaman (OSCE & Tendik IT). Anda login sebagai 
                        <span class="px-2 py-0.5 text-xs font-bold uppercase rounded-md bg-white/20 text-white backdrop-blur-md">
                            {{ auth()->user()->roles->pluck('name')->first() ?? 'User' }}
                        </span>.
                    </p>
                </div>
                <div class="mt-6 md:mt-0 z-10 flex gap-3">
                    @if(auth()->user()->hasRole(['Super Admin', 'Staff IT']))
                        <a href="{{ route('loans.create') }}" wire:navigate class="inline-flex items-center px-5 py-3 bg-white text-blue-700 hover:bg-blue-50 font-bold rounded-2xl shadow-lg transition-all duration-300 transform hover:-translate-y-0.5">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                            </svg>
                            Handover / Checkout Baru
                        </a>
                    @else
                        <a href="{{ route('loans.create') }}" wire:navigate class="inline-flex items-center px-5 py-3 bg-white text-blue-700 hover:bg-blue-50 font-bold rounded-2xl shadow-lg transition-all duration-300 transform hover:-translate-y-0.5">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Ajukan Peminjaman
                        </a>
                    @endif
                </div>
            </div>

            <!-- Dashboard Stats Grid -->
            <div class="grid grid-cols-2 md:grid-cols-5 gap-6">
                <!-- Total Assets -->
                <div class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-md p-6 rounded-3xl border border-gray-100 dark:border-gray-700/50 shadow-xl flex items-center gap-4">
                    <div class="p-3 bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 rounded-2xl">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-500 dark:text-gray-400">Total Laptop</p>
                        <p class="text-2xl font-black text-gray-900 dark:text-gray-100">{{ $totalLaptops }}</p>
                    </div>
                </div>

                <!-- Standby -->
                <div class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-md p-6 rounded-3xl border border-gray-100 dark:border-gray-700/50 shadow-xl flex items-center gap-4">
                    <div class="p-3 bg-green-100 dark:bg-green-900/30 text-green-600 dark:text-green-400 rounded-2xl">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-500 dark:text-gray-400">Standby</p>
                        <p class="text-2xl font-black text-gray-900 dark:text-gray-100">{{ $standbyLaptops }}</p>
                    </div>
                </div>

                <!-- Dipinjam -->
                <div class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-md p-6 rounded-3xl border border-gray-100 dark:border-gray-700/50 shadow-xl flex items-center gap-4">
                    <div class="p-3 bg-indigo-100 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 rounded-2xl">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-500 dark:text-gray-400">Dipinjam</p>
                        <p class="text-2xl font-black text-gray-900 dark:text-gray-100">{{ $borrowedLaptops }}</p>
                    </div>
                </div>

                <!-- Maintenance -->
                <div class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-md p-6 rounded-3xl border border-gray-100 dark:border-gray-700/50 shadow-xl flex items-center gap-4">
                    <div class="p-3 bg-yellow-100 dark:bg-yellow-900/30 text-yellow-600 dark:text-yellow-400 rounded-2xl">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-500 dark:text-gray-400">Maintenance</p>
                        <p class="text-2xl font-black text-gray-900 dark:text-gray-100">{{ $maintenanceLaptops }}</p>
                    </div>
                </div>

                <!-- Incomplete (Charger Missing) -->
                <div class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-md p-6 rounded-3xl border border-gray-100 dark:border-gray-700/50 shadow-xl flex items-center gap-4">
                    <div class="p-3 bg-red-100 dark:bg-red-900/30 text-red-600 dark:text-red-400 rounded-2xl">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-500 dark:text-gray-400">Loss / Missing</p>
                        <p class="text-2xl font-black text-gray-900 dark:text-gray-100">{{ $incompleteLaptops }}</p>
                    </div>
                </div>
            </div>

            <!-- Two Column Layout: Active Loans & Recent Activities -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Active Loans Table (Colspan 2) -->
                <div class="lg:col-span-2 bg-white/80 dark:bg-gray-800/80 backdrop-blur-md rounded-3xl p-6 border border-gray-100 dark:border-gray-700/50 shadow-xl space-y-6">
                    <div class="flex justify-between items-center">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100">
                            {{ auth()->user()->hasRole('Tendik') ? 'Peminjaman Aktif Saya' : 'Peminjaman Aktif / Menunggu Persetujuan' }}
                        </h3>
                        <a href="{{ route('loans.list') }}" wire:navigate class="text-sm text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 font-semibold transition-colors duration-200">
                            Lihat Semua Peminjaman &rarr;
                        </a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50/50 dark:bg-gray-900/50">
                                <tr>
                                    <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Peminjam</th>
                                    <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Kegiatan / Event</th>
                                    <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Unit Laptop</th>
                                    <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                                @forelse($activeLoans as $loan)
                                    <tr class="hover:bg-gray-50/40 dark:hover:bg-gray-900/20 transition-colors duration-200">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-bold text-gray-900 dark:text-gray-100">{{ $loan->borrower_name }}</div>
                                            <div class="text-xs text-gray-500 dark:text-gray-400">{{ $loan->department }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-semibold text-gray-900 dark:text-gray-100">{{ $loan->activity_type }}</div>
                                            <div class="text-xs text-gray-500 dark:text-gray-400 truncate max-w-[150px]">{{ $loan->event_name }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 dark:text-gray-300">
                                            <div class="flex flex-col gap-0.5">
                                                @foreach($loan->loanItems as $item)
                                                    <span class="inline-flex items-center text-xs font-semibold text-blue-600 dark:text-blue-400">
                                                        {{ $item->laptopUnit->label_name ?? $item->laptopUnit->asset_tag }} ({{ $item->laptopUnit->laptopType->brand ?? '' }})
                                                    </span>
                                                @endforeach
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if($loan->status == 'Pending Approval')
                                                <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300">
                                                    Pending
                                                </span>
                                            @elseif($loan->status == 'Active')
                                                <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300">
                                                    Aktif
                                                </span>
                                            @else
                                                <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-gray-100 text-gray-800 dark:bg-gray-900/30 dark:text-gray-300">
                                                    {{ $loan->status }}
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-10 text-center text-sm text-gray-500 dark:text-gray-400">
                                            Tidak ada peminjaman aktif.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Recent Activity logs -->
                <div class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-md rounded-3xl p-6 border border-gray-100 dark:border-gray-700/50 shadow-xl space-y-6">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100">Log Aktivitas Terbaru</h3>
                    
                    <div class="space-y-4">
                        @forelse($recentActivities as $act)
                            <div class="flex items-start gap-4 p-3 bg-gray-50/50 dark:bg-gray-900/30 rounded-2xl border border-gray-100/50 dark:border-gray-800/50">
                                <div class="p-2.5 bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 rounded-xl">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-semibold text-gray-900 dark:text-gray-100 truncate">
                                        {{ $act->borrower_name }}
                                    </p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">
                                        {{ $act->activity_type }} - {{ $act->event_name }}
                                    </p>
                                    <div class="flex items-center gap-1.5 mt-1">
                                        <span class="text-[10px] text-gray-400 font-semibold">{{ $act->created_at->diffForHumans() }}</span>
                                        <span class="w-1 h-1 rounded-full bg-gray-300"></span>
                                        <span class="text-[10px] font-bold uppercase {{ $act->status == 'Completed' ? 'text-green-500' : ($act->status == 'Active' ? 'text-blue-500' : 'text-yellow-500') }}">
                                            {{ $act->status }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p class="text-center text-sm text-gray-500 dark:text-gray-400 py-6">
                                Belum ada aktivitas tercatat.
                            </p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
