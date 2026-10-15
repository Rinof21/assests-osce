<div>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-extrabold text-2xl text-slate-900 leading-tight flex items-center gap-2.5">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                </svg>
                <span>Dashboard Utama</span>
            </h2>
            <span class="text-xs font-semibold text-slate-500 bg-slate-100 px-3 py-1.5 rounded-full border border-slate-200">
                Sistem Peminjaman & Asset IT
            </span>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <!-- Greeting & Quick Actions Banner -->
            <div class="bg-gradient-to-r from-blue-600 via-indigo-600 to-blue-700 rounded-3xl p-6 md:p-8 text-white shadow-xl shadow-blue-500/15 flex flex-col md:flex-row justify-between items-start md:items-center gap-6 relative overflow-hidden">
                <div class="absolute -right-10 -bottom-10 opacity-10 pointer-events-none">
                    <svg class="w-80 h-80" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M3 5a2 2 0 012-2h10a2 2 0 012 2v8a2 2 0 01-2 2h-2.22l-.123.489.804.804A1 1 0 0113 18H7a1 1 0 01-.707-1.707l.804-.804L6.98 15H5a2 2 0 01-2-2V5zm2 0h10v8H5V5z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                
                <div class="z-10 space-y-3 max-w-2xl">
                    <div class="flex flex-wrap items-center gap-2">
                        <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 text-xs font-bold backdrop-blur-md">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                            <span>Sistem Aktif & Terhubung</span>
                        </div>
                        <span class="inline-flex items-center px-3 py-1 rounded-full bg-white/20 text-white font-extrabold text-xs tracking-wide uppercase backdrop-blur-md whitespace-nowrap">
                            Peran: {{ auth()->user()->roles->pluck('name')->first() ?? 'User' }}
                        </span>
                    </div>

                    <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight leading-tight">
                        Selamat Datang, {{ auth()->user()->name }}!
                    </h1>
                    
                    <p class="text-blue-100 text-xs md:text-sm leading-relaxed">
                        Platform Sistem Manajemen Aset Laptop & Peminjaman (OSCE & Tendik). Kelola peminjaman unit, verifikasi kelengkapan, dan pantau audit aset secara real-time.
                    </p>
                </div>

                <div class="z-10 shrink-0 w-full md:w-auto flex justify-start md:justify-end">
                    @if(auth()->user()->hasRole(['Super Admin', 'Staff IT']))
                        <a href="{{ route('loans.create') }}" wire:navigate class="inline-flex items-center px-5 py-3 bg-white text-blue-700 hover:bg-blue-50 font-bold text-xs md:text-sm rounded-xl shadow-lg transition-all transform hover:-translate-y-0.5">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                            </svg>
                            Handover / Checkout Baru
                        </a>
                    @else
                        <a href="{{ route('loans.create') }}" wire:navigate class="inline-flex items-center px-5 py-3 bg-white text-blue-700 hover:bg-blue-50 font-bold text-xs md:text-sm rounded-xl shadow-lg transition-all transform hover:-translate-y-0.5">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Ajukan Peminjaman
                        </a>
                    @endif
                </div>
            </div>

            <!-- Dashboard Stats Grid (5 Cards - Clickable) -->
            <div class="grid grid-cols-2 md:grid-cols-5 gap-4 md:gap-5">
                <!-- Total Assets Card -->
                <a href="{{ route('master.laptop-units') }}" wire:navigate class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-sm flex items-center gap-4 hover:shadow-lg hover:-translate-y-1 hover:border-blue-300 transition-all duration-200 group cursor-pointer">
                    <div class="p-3 bg-blue-50 text-blue-600 rounded-xl border border-blue-100 shrink-0 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-slate-500 group-hover:text-blue-600 transition-colors">Total Laptop</p>
                        <p class="text-2xl font-extrabold text-slate-900">{{ $totalLaptops }}</p>
                    </div>
                </a>

                <!-- Standby Card -->
                <a href="{{ route('master.laptop-units') }}" wire:navigate class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-sm flex items-center gap-4 hover:shadow-lg hover:-translate-y-1 hover:border-emerald-300 transition-all duration-200 group cursor-pointer">
                    <div class="p-3 bg-emerald-50 text-emerald-600 rounded-xl border border-emerald-100 shrink-0 group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-slate-500 group-hover:text-emerald-600 transition-colors">Standby</p>
                        <p class="text-2xl font-extrabold text-emerald-700">{{ $standbyLaptops }}</p>
                    </div>
                </a>

                <!-- Dipinjam Card -->
                <a href="{{ route('loans.list') }}" wire:navigate class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-sm flex items-center gap-4 hover:shadow-lg hover:-translate-y-1 hover:border-indigo-300 transition-all duration-200 group cursor-pointer">
                    <div class="p-3 bg-indigo-50 text-indigo-600 rounded-xl border border-indigo-100 shrink-0 group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-slate-500 group-hover:text-indigo-600 transition-colors">Dipinjam</p>
                        <p class="text-2xl font-extrabold text-indigo-700">{{ $borrowedLaptops }}</p>
                    </div>
                </a>

                <!-- Maintenance Card -->
                <a href="{{ route('master.laptop-units') }}" wire:navigate class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-sm flex items-center gap-4 hover:shadow-lg hover:-translate-y-1 hover:border-amber-300 transition-all duration-200 group cursor-pointer">
                    <div class="p-3 bg-amber-50 text-amber-600 rounded-xl border border-amber-100 shrink-0 group-hover:bg-amber-600 group-hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-slate-500 group-hover:text-amber-600 transition-colors">Maintenance</p>
                        <p class="text-2xl font-extrabold text-amber-700">{{ $maintenanceLaptops }}</p>
                    </div>
                </a>

                <!-- Loss / Missing Card -->
                @if(auth()->user()->hasRole(['Super Admin', 'Staff IT']))
                    <a href="{{ route('audit.incomplete') }}" wire:navigate class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-sm flex items-center gap-4 hover:shadow-lg hover:-translate-y-1 hover:border-rose-300 transition-all duration-200 group cursor-pointer">
                        <div class="p-3 bg-rose-50 text-rose-600 rounded-xl border border-rose-100 shrink-0 group-hover:bg-rose-600 group-hover:text-white transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-slate-500 group-hover:text-rose-600 transition-colors">Kehilangan</p>
                            <p class="text-2xl font-extrabold text-rose-700">{{ $incompleteLaptops }}</p>
                        </div>
                    </a>
                @else
                    <a href="{{ route('loans.list') }}" wire:navigate class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-sm flex items-center gap-4 hover:shadow-lg hover:-translate-y-1 hover:border-rose-300 transition-all duration-200 group cursor-pointer">
                        <div class="p-3 bg-rose-50 text-rose-600 rounded-xl border border-rose-100 shrink-0 group-hover:bg-rose-600 group-hover:text-white transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-slate-500 group-hover:text-rose-600 transition-colors">Kehilangan</p>
                            <p class="text-2xl font-extrabold text-rose-700">{{ $incompleteLaptops }}</p>
                        </div>
                    </a>
                @endif
            </div>

            <!-- Two Column Layout: Active Loans & Recent Activities -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Active Loans Table (Colspan 2) -->
                <div class="lg:col-span-2 bg-white rounded-3xl p-4 sm:p-6 border border-slate-200 shadow-sm space-y-4 sm:space-y-5">
                    <div class="flex items-center justify-between gap-3 pb-1 border-b border-slate-100 sm:border-0 sm:pb-0">
                        <h3 class="text-base sm:text-lg font-bold text-slate-900 leading-snug">
                            <span>{{ auth()->user()->hasRole('Tendik') ? 'Peminjaman Aktif Saya' : 'Peminjaman Aktif / Menunggu Persetujuan' }}</span>
                        </h3>
                        <a href="{{ route('loans.list') }}" wire:navigate class="shrink-0 text-xs text-blue-600 hover:text-blue-700 font-bold transition-colors inline-flex items-center gap-1 hover:underline">
                            <span>Lihat Semua</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </div>

                    <!-- Mobile Card View (block md:hidden) -->
                    <div class="block md:hidden space-y-3">
                        @forelse($activeLoans as $loan)
                            <div class="p-4 bg-slate-50/80 hover:bg-slate-50 rounded-2xl border border-slate-200/90 space-y-3 transition-colors">
                                <div class="flex items-start justify-between gap-2.5">
                                    <div class="min-w-0 flex-1">
                                        <div class="text-sm font-bold text-slate-900 truncate">{{ $loan->borrower_name }}</div>
                                        <div class="text-xs text-slate-500 font-medium truncate">{{ $loan->department }}</div>
                                    </div>
                                    <div class="shrink-0">
                                        @if($loan->status == 'Pending Approval')
                                            <span class="inline-flex items-center px-2.5 py-1 text-[11px] font-extrabold rounded-full bg-amber-50 text-amber-700 border border-amber-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500 mr-1.5 animate-pulse"></span>
                                                Pending
                                            </span>
                                        @elseif($loan->status == 'Active')
                                            <span class="inline-flex items-center px-2.5 py-1 text-[11px] font-extrabold rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5"></span>
                                                Aktif
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-1 text-[11px] font-extrabold rounded-full bg-slate-100 text-slate-700 border border-slate-200">
                                                {{ $loan->status }}
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="text-xs bg-white p-3 rounded-xl border border-slate-200/70 space-y-1">
                                    <div class="font-bold text-slate-800 flex items-center gap-1.5">
                                        <svg class="w-3.5 h-3.5 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                                        <span class="truncate">{{ $loan->activity_type }}</span>
                                    </div>
                                    <p class="text-slate-500 pl-5 text-[11px] leading-relaxed">
                                        {{ $loan->event_name }}
                                    </p>
                                </div>

                                <div>
                                    <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1.5 flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                        <span>Unit Laptop ({{ $loan->loanItems->count() }}):</span>
                                    </div>
                                    <div class="flex flex-wrap gap-1.5">
                                        @foreach($loan->loanItems as $item)
                                            <span class="inline-flex items-center gap-1 text-[11px] font-bold text-blue-700 bg-blue-50/90 px-2.5 py-1 rounded-lg border border-blue-200/70">
                                                <span>{{ $item->laptopUnit->label_name ?? $item->laptopUnit->asset_tag }}</span>
                                                <span class="text-blue-500 font-normal text-[10px]">({{ $item->laptopUnit->laptopType->brand ?? '' }})</span>
                                            </span>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="p-6 text-center text-sm text-slate-500 bg-slate-50 rounded-2xl border border-slate-100">
                                Tidak ada peminjaman aktif saat ini.
                            </div>
                        @endforelse
                    </div>

                    <!-- Desktop Table View (hidden md:block) -->
                    <div class="hidden md:block overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th scope="col" class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Peminjam</th>
                                    <th scope="col" class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Kegiatan / Event</th>
                                    <th scope="col" class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Unit Laptop</th>
                                    <th scope="col" class="px-5 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 bg-white">
                                @forelse($activeLoans as $loan)
                                    <tr class="hover:bg-slate-50/80 transition-colors">
                                        <td class="px-5 py-4 whitespace-nowrap">
                                            <div class="text-sm font-bold text-slate-900">{{ $loan->borrower_name }}</div>
                                            <div class="text-xs text-slate-500">{{ $loan->department }}</div>
                                        </td>
                                        <td class="px-5 py-4 whitespace-nowrap">
                                            <div class="text-sm font-semibold text-slate-800">{{ $loan->activity_type }}</div>
                                            <div class="text-xs text-slate-500 truncate max-w-[160px]">{{ $loan->event_name }}</div>
                                        </td>
                                        <td class="px-5 py-4 whitespace-nowrap text-sm text-slate-600">
                                            <div class="flex flex-col gap-1">
                                                @foreach($loan->loanItems as $item)
                                                    <span class="inline-flex items-center text-xs font-bold text-blue-700 bg-blue-50 px-2 py-0.5 rounded border border-blue-100">
                                                        {{ $item->laptopUnit->label_name ?? $item->laptopUnit->asset_tag }} ({{ $item->laptopUnit->laptopType->brand ?? '' }})
                                                    </span>
                                                @endforeach
                                            </div>
                                        </td>
                                        <td class="px-5 py-4 whitespace-nowrap">
                                            @if($loan->status == 'Pending Approval')
                                                <span class="px-2.5 py-1 text-xs font-extrabold rounded-md bg-amber-50 text-amber-700 border border-amber-200">
                                                    Pending
                                                </span>
                                            @elseif($loan->status == 'Active')
                                                <span class="px-2.5 py-1 text-xs font-extrabold rounded-md bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                    Aktif
                                                </span>
                                            @else
                                                <span class="px-2.5 py-1 text-xs font-extrabold rounded-md bg-slate-100 text-slate-700 border border-slate-200">
                                                    {{ $loan->status }}
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-10 text-center text-sm text-slate-500">
                                            Tidak ada peminjaman aktif saat ini.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Recent Activity Logs (Colspan 1) -->
                <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm space-y-5">
                    <h3 class="text-lg font-bold text-slate-900">Log Aktivitas Terbaru</h3>
                    
                    <div class="space-y-3">
                        @forelse($recentActivities as $act)
                            <div class="flex items-start gap-3.5 p-3.5 bg-slate-50 rounded-2xl border border-slate-200/80">
                                <div class="p-2 bg-blue-100 text-blue-600 rounded-xl shrink-0 mt-0.5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-bold text-slate-900 truncate">
                                        {{ $act->borrower_name }}
                                    </p>
                                    <p class="text-xs text-slate-600">
                                        {{ $act->activity_type }} - {{ $act->event_name }}
                                    </p>
                                    <div class="flex items-center gap-2 mt-1.5">
                                        <span class="text-[10px] text-slate-400 font-medium">{{ $act->created_at->diffForHumans() }}</span>
                                        <span class="w-1 h-1 rounded-full bg-slate-300"></span>
                                        <span class="text-[10px] font-extrabold uppercase {{ $act->status == 'Completed' ? 'text-emerald-600' : ($act->status == 'Active' ? 'text-blue-600' : 'text-amber-600') }}">
                                            {{ $act->status }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p class="text-center text-sm text-slate-500 py-6">
                                Belum ada aktivitas tercatat.
                            </p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
