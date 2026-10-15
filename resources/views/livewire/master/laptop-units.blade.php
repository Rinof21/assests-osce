<div>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <h2 class="font-extrabold text-2xl text-slate-900 leading-tight flex items-center gap-2.5">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                </svg>
                <span>Daftar Aset Laptop</span>
            </h2>
            <span class="text-xs font-semibold text-slate-500 bg-slate-100 px-3 py-1.5 rounded-full border border-slate-200 w-fit">
                Kelola Unit & Jenis Model Laptop
            </span>
        </div>
    </x-slot>

    <div class="py-6 sm:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Session Alerts via SweetAlert --}}
            @if (session()->has('message'))
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        Swal.fire({ title: 'Sukses!', text: "{{ session('message') }}", icon: 'success', confirmButtonColor: '#3b82f6' });
                    });
                </script>
            @endif
            @if (session()->has('error'))
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        Swal.fire({ title: 'Error!', text: "{{ session('error') }}", icon: 'error', confirmButtonColor: '#ef4444' });
                    });
                </script>
            @endif

            <!-- Dashboard Stats Grid (5 Cards) -->
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 sm:gap-4 md:gap-5">
                <!-- Total Assets Card -->
                <button type="button" wire:click="$set('statusFilter', '')" class="bg-white p-3.5 sm:p-5 rounded-2xl border border-slate-200/90 shadow-sm flex items-center gap-3 sm:gap-4 hover:shadow-lg hover:-translate-y-1 hover:border-blue-300 transition-all duration-200 group text-left w-full">
                    <div class="p-2.5 sm:p-3 bg-blue-50 text-blue-600 rounded-xl border border-blue-100 shrink-0 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"></path>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <p class="text-[11px] sm:text-xs font-semibold text-slate-500 group-hover:text-blue-600 transition-colors truncate">Total Laptop</p>
                        <p class="text-xl sm:text-2xl font-extrabold text-slate-900">{{ $stats['totalLaptops'] }}</p>
                    </div>
                </button>

                <!-- Standby Card -->
                <button type="button" wire:click="$set('statusFilter', 'Standby')" class="bg-white p-3.5 sm:p-5 rounded-2xl border border-slate-200/90 shadow-sm flex items-center gap-3 sm:gap-4 hover:shadow-lg hover:-translate-y-1 hover:border-emerald-300 transition-all duration-200 group text-left w-full">
                    <div class="p-2.5 sm:p-3 bg-emerald-50 text-emerald-600 rounded-xl border border-emerald-100 shrink-0 group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <p class="text-[11px] sm:text-xs font-semibold text-slate-500 group-hover:text-emerald-600 transition-colors truncate">Standby</p>
                        <p class="text-xl sm:text-2xl font-extrabold text-emerald-700">{{ $stats['standbyLaptops'] }}</p>
                    </div>
                </button>

                <!-- Dipinjam Card -->
                <a href="{{ route('loans.list') }}" wire:navigate class="bg-white p-3.5 sm:p-5 rounded-2xl border border-slate-200/90 shadow-sm flex items-center gap-3 sm:gap-4 hover:shadow-lg hover:-translate-y-1 hover:border-indigo-300 transition-all duration-200 group text-left w-full">
                    <div class="p-2.5 sm:p-3 bg-indigo-50 text-indigo-600 rounded-xl border border-indigo-100 shrink-0 group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <p class="text-[11px] sm:text-xs font-semibold text-slate-500 group-hover:text-indigo-600 transition-colors truncate">Dipinjam</p>
                        <p class="text-xl sm:text-2xl font-extrabold text-indigo-700">{{ $stats['borrowedLaptops'] }}</p>
                    </div>
                </a>

                <!-- Maintenance Card -->
                <button type="button" wire:click="$set('statusFilter', 'In Maintenance')" class="bg-white p-3.5 sm:p-5 rounded-2xl border border-slate-200/90 shadow-sm flex items-center gap-3 sm:gap-4 hover:shadow-lg hover:-translate-y-1 hover:border-amber-300 transition-all duration-200 group text-left w-full">
                    <div class="p-2.5 sm:p-3 bg-amber-50 text-amber-600 rounded-xl border border-amber-100 shrink-0 group-hover:bg-amber-600 group-hover:text-white transition-colors">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <p class="text-[11px] sm:text-xs font-semibold text-slate-500 group-hover:text-amber-600 transition-colors truncate">Maintenance</p>
                        <p class="text-xl sm:text-2xl font-extrabold text-amber-700">{{ $stats['maintenanceLaptops'] }}</p>
                    </div>
                </button>

                <!-- Kehilangan Card -->
                @if(auth()->user()->hasRole(['Super Admin', 'Staff IT']))
                    <a href="{{ route('audit.incomplete') }}" wire:navigate class="bg-white p-3.5 sm:p-5 rounded-2xl border border-slate-200/90 shadow-sm flex items-center gap-3 sm:gap-4 hover:shadow-lg hover:-translate-y-1 hover:border-rose-300 transition-all duration-200 group text-left w-full col-span-2 sm:col-span-1">
                        <div class="p-2.5 sm:p-3 bg-rose-50 text-rose-600 rounded-xl border border-rose-100 shrink-0 group-hover:bg-rose-600 group-hover:text-white transition-colors">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[11px] sm:text-xs font-semibold text-slate-500 group-hover:text-rose-600 transition-colors truncate">Kehilangan</p>
                            <p class="text-xl sm:text-2xl font-extrabold text-rose-700">{{ $stats['incompleteLaptops'] }}</p>
                        </div>
                    </a>
                @else
                    <button type="button" wire:click="$set('statusFilter', 'Incomplete')" class="bg-white p-3.5 sm:p-5 rounded-2xl border border-slate-200/90 shadow-sm flex items-center gap-3 sm:gap-4 hover:shadow-lg hover:-translate-y-1 hover:border-rose-300 transition-all duration-200 group text-left w-full col-span-2 sm:col-span-1">
                        <div class="p-2.5 sm:p-3 bg-rose-50 text-rose-600 rounded-xl border border-rose-100 shrink-0 group-hover:bg-rose-600 group-hover:text-white transition-colors">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[11px] sm:text-xs font-semibold text-slate-500 group-hover:text-rose-600 transition-colors truncate">Kehilangan</p>
                            <p class="text-xl sm:text-2xl font-extrabold text-rose-700">{{ $stats['incompleteLaptops'] }}</p>
                        </div>
                    </button>
                @endif
            </div>

            {{-- ─── BREADCRUMB / PAGE HEADER (UNITS MODE ONLY) ─── --}}
            @if($viewMode === 'units')
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-white/60 dark:bg-gray-800/60 backdrop-blur p-4 rounded-2xl border border-gray-100 dark:border-gray-700/50 shadow-sm">
                    <div class="flex items-center gap-3">
                        <button wire:click="backToTypes" class="inline-flex items-center justify-center px-3.5 py-2 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-gray-700 dark:text-gray-300 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700 font-semibold text-xs sm:text-sm transition-all duration-200 shadow-sm w-full sm:w-auto">
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                            </svg>
                            Kembali ke Daftar Jenis
                        </button>
                    </div>
                    <h3 class="text-base sm:text-lg font-bold text-gray-800 dark:text-gray-200 truncate">
                        Unit Laptop: <span class="text-blue-600 dark:text-blue-400 font-extrabold">{{ $selectedTypeName }}</span>
                    </h3>
                </div>
            @endif

            {{-- ─── TOOLBAR: SEARCH + FILTER + ACTION BUTTON ─── --}}
            <div class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-md overflow-hidden shadow-xl rounded-2xl p-4 sm:p-6 border border-gray-100 dark:border-gray-700/50 flex flex-col md:flex-row gap-3 sm:gap-4 justify-between items-stretch md:items-center">
                <div class="relative flex-1 max-w-md w-full">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </span>
                    <input wire:model.live.debounce.300ms="search" type="text"
                        placeholder="{{ $viewMode === 'types' ? 'Cari merk, model, spesifikasi...' : 'Cari tag, serial, label, catatan...' }}"
                        class="pl-10 pr-4 py-2.5 w-full bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-xl text-gray-900 dark:text-gray-100 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300" />
                </div>

                <div class="flex flex-col sm:flex-row gap-3 w-full md:w-auto">
                    @if($viewMode === 'units')
                        <select wire:model.live="statusFilter" class="bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-xl text-gray-900 dark:text-gray-100 py-2.5 pl-4 pr-10 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm w-full sm:w-auto">
                            <option value="">Semua Status</option>
                            <option value="Standby">Standby (Tersedia)</option>
                            <option value="Dipinjam - OSCE">Dipinjam - OSCE</option>
                            <option value="Dipinjam - Tendik">Dipinjam - Tendik</option>
                            <option value="In Maintenance">Dalam Perbaikan</option>
                            <option value="Incomplete">Incomplete</option>
                            <option value="Afkir / Rusak">Afkir / Rusak</option>
                        </select>
                    @endif

                    @if(auth()->user()->hasRole(['Super Admin', 'Staff IT']))
                        @if($viewMode === 'types')
                            <button wire:click="createType" id="btn-tambah-jenis" class="inline-flex items-center justify-center px-4 py-2.5 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white text-sm font-semibold rounded-xl shadow-md hover:shadow-lg transition-all duration-300 w-full sm:w-auto whitespace-nowrap">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                                <span>Tambah Jenis</span>
                            </button>
                        @else
                            <button wire:click="createUnit" id="btn-tambah-unit" class="inline-flex items-center justify-center px-4 py-2.5 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white text-sm font-semibold rounded-xl shadow-md hover:shadow-lg transition-all duration-300 w-full sm:w-auto whitespace-nowrap">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                                <span>Tambah Unit</span>
                            </button>
                        @endif
                    @endif
                </div>
            </div>

            {{-- ═══════════════════════════════════════════════ --}}
            {{-- VIEW MODE: TYPES                                --}}
            {{-- ═══════════════════════════════════════════════ --}}
            @if($viewMode === 'types')
                <div class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-md overflow-hidden shadow-xl rounded-2xl border border-gray-100 dark:border-gray-700/50 min-h-[480px] flex flex-col justify-between">
                    
                    <!-- Mobile Card View (block md:hidden) -->
                    <div class="block md:hidden p-4 space-y-3.5">
                        @forelse($types as $type)
                            <div class="p-4 bg-white dark:bg-gray-800 rounded-2xl border border-gray-200/90 dark:border-gray-700/80 shadow-xs space-y-3">
                                <!-- Top row: Number, Brand, Year -->
                                <div class="flex items-start justify-between gap-2.5">
                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-center gap-2 flex-wrap mb-1">
                                            <span class="inline-flex items-center justify-center px-1.5 py-0.5 rounded-md bg-slate-100 dark:bg-slate-700 text-[11px] font-extrabold text-slate-600 dark:text-slate-300">
                                                #{{ $types->firstItem() + $loop->index }}
                                            </span>
                                            <span class="px-2.5 py-0.5 text-xs font-bold rounded-full bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300">
                                                {{ $type->brand }}
                                            </span>
                                            <span class="text-xs font-semibold text-gray-500 dark:text-gray-400">
                                                Tahun {{ $type->year }}
                                            </span>
                                        </div>
                                        <button wire:click="selectType({{ $type->id }})" class="text-base font-extrabold text-blue-600 dark:text-blue-400 hover:text-blue-800 hover:underline text-left block truncate">
                                            {{ $type->model_name }}
                                        </button>
                                    </div>
                                </div>

                                <!-- Specs -->
                                @if($type->default_specs)
                                    <div class="text-xs text-gray-600 dark:text-gray-300 bg-slate-50 dark:bg-slate-900/50 p-2.5 rounded-xl border border-slate-100 dark:border-slate-800 flex items-start gap-2">
                                        <svg class="w-3.5 h-3.5 text-slate-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/></svg>
                                        <span class="leading-relaxed">{{ $type->default_specs }}</span>
                                    </div>
                                @endif

                                <!-- Units & Charger Grid -->
                                <div class="grid grid-cols-2 gap-2 text-xs">
                                    <div class="p-2.5 bg-blue-50/70 dark:bg-blue-900/20 rounded-xl border border-blue-100 dark:border-blue-900/40 flex items-center justify-between">
                                        <span class="text-blue-700 dark:text-blue-300 font-semibold text-[11px]">Jumlah Unit</span>
                                        <span class="font-extrabold text-sm text-blue-900 dark:text-blue-200">{{ $type->laptop_units_count }} Unit</span>
                                    </div>
                                    @php $missing = $type->laptop_units_count - $type->charger_count; @endphp
                                    <div class="p-2.5 {{ $missing > 0 ? 'bg-rose-50 dark:bg-rose-900/20 border-rose-200 dark:border-rose-900/40' : 'bg-emerald-50/70 dark:bg-emerald-900/20 border-emerald-100 dark:border-emerald-900/40' }} rounded-xl border flex items-center justify-between">
                                        <span class="{{ $missing > 0 ? 'text-rose-700 dark:text-rose-300' : 'text-emerald-700 dark:text-emerald-300' }} font-semibold text-[11px]">Charger</span>
                                        <span class="font-extrabold text-sm {{ $missing > 0 ? 'text-rose-900 dark:text-rose-200' : 'text-emerald-900 dark:text-emerald-200' }}">
                                            {{ $type->charger_count }}
                                            @if($missing > 0)
                                                <span class="text-[10px] font-normal text-rose-500">(-{{ $missing }})</span>
                                            @endif
                                        </span>
                                    </div>
                                </div>

                                <!-- Action Row -->
                                <div class="pt-2 border-t border-gray-100 dark:border-gray-700/60 flex items-center justify-between gap-2">
                                    <button wire:click="selectType({{ $type->id }})" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold shadow-xs transition-colors">
                                        <span>Kelola {{ $type->laptop_units_count }} Unit</span>
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                                    </button>

                                    <div class="flex items-center gap-1.5">
                                        @if(auth()->user()->hasRole(['Super Admin', 'Staff IT']))
                                            <button wire:click="editType({{ $type->id }})" class="inline-flex items-center gap-1 px-2.5 py-1.5 text-amber-700 dark:text-amber-300 bg-amber-50 hover:bg-amber-100 dark:bg-amber-900/30 rounded-xl border border-amber-200/80 text-xs font-bold transition-colors">
                                                <svg class="w-3.5 h-3.5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                                <span>Edit</span>
                                            </button>
                                        @endif

                                        @if(auth()->user()->hasRole('Super Admin'))
                                            <button @click="Swal.fire({
                                                title: 'Hapus Jenis Laptop?',
                                                text: 'Jenis {{ $type->model_name }} beserta seluruh unit di dalamnya akan dihapus permanen!',
                                                icon: 'warning',
                                                showCancelButton: true,
                                                confirmButtonColor: '#ef4444',
                                                cancelButtonColor: '#6b7280',
                                                confirmButtonText: 'Ya, hapus!',
                                                cancelButtonText: 'Batal'
                                            }).then((result) => { if (result.isConfirmed) { $wire.deleteType({{ $type->id }}) } })"
                                                class="inline-flex items-center gap-1 px-2.5 py-1.5 text-rose-600 dark:text-rose-300 bg-rose-50 hover:bg-rose-100 dark:bg-rose-900/30 rounded-xl border border-rose-200/80 text-xs font-bold transition-colors">
                                                <svg class="w-3.5 h-3.5 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                <span>Hapus</span>
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="p-8 text-center text-sm text-gray-500 dark:text-gray-400 bg-slate-50 dark:bg-slate-900/40 rounded-2xl border border-slate-100 dark:border-slate-800">
                                Belum ada jenis laptop. Klik <strong>Tambah Jenis</strong> untuk mulai.
                            </div>
                        @endforelse
                    </div>

                    <!-- Desktop Table View (hidden md:block) -->
                    <div class="hidden md:block overflow-x-auto flex-1">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50/50 dark:bg-gray-900/50">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">No.</th>
                                    <th wire:click="sortBy('brand')" class="px-6 py-4 text-left text-xs font-semibold text-gray-500 hover:text-blue-600 dark:text-gray-400 dark:hover:text-blue-400 uppercase tracking-wider cursor-pointer select-none">
                                        <div class="flex items-center gap-1">
                                            <span>Merk</span>
                                            <span class="text-xs">{{ $typeSortColumn === 'brand' ? ($typeSortDirection === 'asc' ? '↑' : '↓') : '↕' }}</span>
                                        </div>
                                    </th>
                                    <th wire:click="sortBy('model_name')" class="px-6 py-4 text-left text-xs font-semibold text-gray-500 hover:text-blue-600 dark:text-gray-400 dark:hover:text-blue-400 uppercase tracking-wider cursor-pointer select-none">
                                        <div class="flex items-center gap-1">
                                            <span>Nama Seri / Model</span>
                                            <span class="text-xs">{{ $typeSortColumn === 'model_name' ? ($typeSortDirection === 'asc' ? '↑' : '↓') : '↕' }}</span>
                                        </div>
                                    </th>
                                    <th wire:click="sortBy('year')" class="px-6 py-4 text-left text-xs font-semibold text-gray-500 hover:text-blue-600 dark:text-gray-400 dark:hover:text-blue-400 uppercase tracking-wider cursor-pointer select-none">
                                        <div class="flex items-center gap-1">
                                            <span>Tahun</span>
                                            <span class="text-xs">{{ $typeSortColumn === 'year' ? ($typeSortDirection === 'asc' ? '↑' : '↓') : '↕' }}</span>
                                        </div>
                                    </th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Spesifikasi</th>
                                    <th wire:click="sortBy('laptop_units_count')" class="px-6 py-4 text-center text-xs font-semibold text-gray-500 hover:text-blue-600 dark:text-gray-400 dark:hover:text-blue-400 uppercase tracking-wider cursor-pointer select-none">
                                        <div class="flex items-center justify-center gap-1">
                                            <span>Jumlah Unit</span>
                                            <span class="text-xs">{{ $typeSortColumn === 'laptop_units_count' ? ($typeSortDirection === 'asc' ? '↑' : '↓') : '↕' }}</span>
                                        </div>
                                    </th>
                                    <th wire:click="sortBy('charger_count')" class="px-6 py-4 text-center text-xs font-semibold text-gray-500 hover:text-blue-600 dark:text-gray-400 dark:hover:text-blue-400 uppercase tracking-wider cursor-pointer select-none">
                                        <div class="flex items-center justify-center gap-1">
                                            <span>Jumlah Charger</span>
                                            <span class="text-xs">{{ $typeSortColumn === 'charger_count' ? ($typeSortDirection === 'asc' ? '↑' : '↓') : '↕' }}</span>
                                        </div>
                                    </th>
                                    <th class="px-6 py-4 text-right text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                                @forelse($types as $type)
                                    <tr class="hover:bg-gray-50/40 dark:hover:bg-gray-900/20 transition-colors duration-200">
                                        <td class="px-6 py-4 text-sm text-gray-500 dark:text-gray-400 font-semibold">{{ $types->firstItem() + $loop->index }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-blue-100/80 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300">{{ $type->brand }}</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <button wire:click="selectType({{ $type->id }})" class="text-sm font-bold text-blue-600 hover:text-blue-800 hover:underline transition-colors text-left">
                                                {{ $type->model_name }}
                                            </button>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">{{ $type->year }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-300 max-w-xs truncate">{{ $type->default_specs ?? '-' }}</td>
                                        <td class="px-6 py-4 text-center text-sm font-bold text-gray-800 dark:text-gray-200">
                                            {{ $type->laptop_units_count }}
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            @php $missing = $type->laptop_units_count - $type->charger_count; @endphp
                                            <span class="text-sm font-bold {{ $missing > 0 ? 'text-red-600 dark:text-red-400' : 'text-gray-800 dark:text-gray-200' }}">
                                                {{ $type->charger_count }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <div x-data="{ open: false }" class="relative inline-block text-left">
                                                <button @click="open = !open" @click.away="open = false" type="button" class="p-1.5 rounded-xl text-slate-500 hover:text-slate-900 hover:bg-slate-100 border border-transparent hover:border-slate-200 focus:outline-none transition-all">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path>
                                                    </svg>
                                                </button>

                                                <div x-show="open"
                                                     x-transition:enter="transition ease-out duration-100"
                                                     x-transition:enter-start="transform opacity-0 scale-95"
                                                     x-transition:enter-end="transform opacity-100 scale-100"
                                                     x-transition:leave="transition ease-in duration-75"
                                                     x-transition:leave-start="transform opacity-100 scale-100"
                                                     x-transition:leave-end="transform opacity-0 scale-95"
                                                     class="origin-top-right absolute right-0 mt-1 w-36 rounded-2xl shadow-xl bg-white border border-slate-200 z-30 py-1.5 divide-y divide-slate-100 text-left"
                                                     style="display: none;">
                                                    <div class="py-1">
                                                        <button wire:click="selectType({{ $type->id }})" @click="open = false" class="w-full text-left px-4 py-2 text-xs font-bold text-slate-700 hover:bg-slate-50 hover:text-blue-600 flex items-center gap-2 transition-colors">
                                                            <svg class="w-3.5 h-3.5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                                            <span>Lihat Unit</span>
                                                        </button>
                                                        @if(auth()->user()->hasRole(['Super Admin', 'Staff IT']))
                                                            <button wire:click="editType({{ $type->id }})" @click="open = false" class="w-full text-left px-4 py-2 text-xs font-bold text-slate-700 hover:bg-slate-50 hover:text-amber-600 flex items-center gap-2 transition-colors">
                                                                <svg class="w-3.5 h-3.5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                                                <span>Edit</span>
                                                            </button>
                                                        @endif
                                                    </div>
                                                    @if(auth()->user()->hasRole('Super Admin'))
                                                        <div class="py-1">
                                                            <button @click="open = false; Swal.fire({
                                                                title: 'Hapus Jenis Laptop?',
                                                                text: 'Semua unit yang terdaftar pada jenis ini akan ikut terhapus!',
                                                                icon: 'warning',
                                                                showCancelButton: true,
                                                                confirmButtonColor: '#ef4444',
                                                                cancelButtonColor: '#6b7280',
                                                                confirmButtonText: 'Ya, hapus!',
                                                                cancelButtonText: 'Batal'
                                                            }).then((result) => { if (result.isConfirmed) { $wire.deleteType({{ $type->id }}) } })"
                                                                class="w-full text-left px-4 py-2 text-xs font-bold text-rose-600 hover:bg-rose-50 flex items-center gap-2 transition-colors">
                                                                <svg class="w-3.5 h-3.5 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                                <span>Hapus</span>
                                                            </button>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="px-6 py-12 text-center text-sm text-gray-500 dark:text-gray-400">
                                            Belum ada jenis laptop. Klik <strong>Tambah Jenis</strong> untuk mulai.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="px-6 py-4 border-t border-gray-100 dark:border-gray-700">
                        {{ $types->links() }}
                    </div>
                </div>
            @endif

            {{-- ═══════════════════════════════════════════════ --}}
            {{-- VIEW MODE: UNITS (DRILL-DOWN)                  --}}
            {{-- ═══════════════════════════════════════════════ --}}
            @if($viewMode === 'units')
                {{-- Spesifikasi Card --}}
                @isset($selectedType)
                    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-blue-950/30 dark:to-indigo-950/30 border border-blue-100 dark:border-blue-900/50 rounded-2xl p-4 sm:px-6 sm:py-4 grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-6 shadow-sm">
                        <div>
                            <p class="text-xs font-semibold text-blue-500 uppercase tracking-wider">Spesifikasi</p>
                            <p class="text-sm font-medium text-gray-800 dark:text-gray-200 mt-0.5">{{ $selectedType->default_specs ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-blue-500 uppercase tracking-wider">Charger</p>
                            <p class="text-sm font-medium text-gray-800 dark:text-gray-200 mt-0.5">{{ $selectedType->charger_connector }} ({{ $selectedType->charger_wattage }}W)</p>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-blue-500 uppercase tracking-wider">Tahun</p>
                            <p class="text-sm font-medium text-gray-800 dark:text-gray-200 mt-0.5">{{ $selectedType->year }}</p>
                        </div>
                    </div>
                @endisset

                <div class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-md overflow-hidden shadow-xl rounded-2xl border border-gray-100 dark:border-gray-700/50 min-h-[480px] flex flex-col justify-between">
                    
                    <!-- Mobile Card View (block md:hidden) -->
                    <div class="block md:hidden p-4 space-y-3.5">
                        @forelse($units as $unit)
                            <div class="p-4 bg-white dark:bg-gray-800 rounded-2xl border border-gray-200/90 dark:border-gray-700/80 shadow-xs space-y-3">
                                <!-- Top: Asset Tag, Label, Status -->
                                <div class="flex items-start justify-between gap-2.5">
                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-center gap-2 flex-wrap mb-1">
                                            <span class="inline-flex items-center justify-center px-1.5 py-0.5 rounded-md bg-slate-100 dark:bg-slate-700 text-[11px] font-extrabold text-slate-600 dark:text-slate-300">
                                                #{{ $units->firstItem() + $loop->index }}
                                            </span>
                                            <span class="text-sm font-extrabold text-blue-600 dark:text-blue-400">
                                                {{ $unit->asset_tag }}
                                            </span>
                                            @if($unit->label_name)
                                                <span class="px-2 py-0.5 text-xs font-bold rounded-lg bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300">
                                                    {{ $unit->label_name }}
                                                </span>
                                            @endif
                                        </div>
                                        <div class="text-xs font-mono text-gray-500 dark:text-gray-400">
                                            S/N: {{ $unit->serial_number }}
                                        </div>
                                    </div>

                                    <div class="shrink-0">
                                        @switch($unit->status)
                                            @case('Standby')
                                                <span class="px-2.5 py-1 text-[11px] font-bold rounded-full bg-emerald-100 text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-300">Standby</span>
                                                @break
                                            @case('Dipinjam - OSCE')
                                                <span class="px-2.5 py-1 text-[11px] font-bold rounded-full bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300">Dipinjam OSCE</span>
                                                @break
                                            @case('Dipinjam - Tendik')
                                                <span class="px-2.5 py-1 text-[11px] font-bold rounded-full bg-indigo-100 text-indigo-800 dark:bg-indigo-900/30 dark:text-indigo-300">Dipinjam Tendik</span>
                                                @break
                                            @case('In Maintenance')
                                                <span class="px-2.5 py-1 text-[11px] font-bold rounded-full bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-300">Maintenance</span>
                                                @break
                                            @case('Incomplete')
                                                <span class="px-2.5 py-1 text-[11px] font-bold rounded-full bg-rose-100 text-rose-800 dark:bg-rose-900/30 dark:text-rose-300">Incomplete</span>
                                                @break
                                            @case('Afkir / Rusak')
                                                <span class="px-2.5 py-1 text-[11px] font-bold rounded-full bg-gray-200 text-gray-700 dark:bg-gray-700 dark:text-gray-300">Afkir/Rusak</span>
                                                @break
                                            @default
                                                <span class="px-2.5 py-1 text-[11px] font-bold rounded-full bg-gray-100 text-gray-700">{{ $unit->status }}</span>
                                        @endswitch
                                    </div>
                                </div>

                                <!-- Charger and Condition Notes -->
                                <div class="bg-slate-50 dark:bg-slate-900/50 p-3 rounded-xl border border-slate-100 dark:border-slate-800 space-y-1.5 text-xs">
                                    <div class="flex items-center justify-between">
                                        <span class="text-gray-500 dark:text-gray-400 font-medium">Charger Bawaan:</span>
                                        @if($unit->has_charger)
                                            <span class="inline-flex items-center gap-1 font-bold text-emerald-600 dark:text-emerald-400">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                                Ada / Tersedia
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 font-bold text-rose-600 dark:text-rose-400">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                                                Hilang / Tidak Ada
                                            </span>
                                        @endif
                                    </div>
                                    @if($unit->condition_notes)
                                        <div class="pt-1.5 border-t border-slate-200/60 dark:border-slate-800 text-gray-600 dark:text-gray-300">
                                            <span class="text-gray-400 block font-medium text-[11px]">Catatan Kondisi:</span>
                                            <span class="text-[11px]">{{ $unit->condition_notes }}</span>
                                        </div>
                                    @endif
                                </div>

                                <!-- Actions -->
                                <div class="pt-2 border-t border-gray-100 dark:border-gray-700/60 flex items-center justify-end gap-2 flex-wrap">
                                    <button wire:click="showQrModal({{ $unit->id }})" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-blue-50 hover:bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 rounded-xl text-xs font-bold transition-colors">
                                        <svg class="w-3.5 h-3.5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                                        <span>QR Code</span>
                                    </button>

                                    @if(auth()->user()->hasRole(['Super Admin', 'Staff IT']))
                                        <button wire:click="editUnit({{ $unit->id }})" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-amber-50 hover:bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-300 rounded-xl text-xs font-bold transition-colors">
                                            <svg class="w-3.5 h-3.5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                            <span>Edit</span>
                                        </button>
                                    @endif

                                    @if(auth()->user()->hasRole('Super Admin'))
                                        <button @click="Swal.fire({
                                            title: 'Hapus Unit?',
                                            text: 'Unit laptop {{ $unit->asset_tag }} akan dihapus permanen!',
                                            icon: 'warning',
                                            showCancelButton: true,
                                            confirmButtonColor: '#ef4444',
                                            cancelButtonColor: '#6b7280',
                                            confirmButtonText: 'Ya, hapus!',
                                            cancelButtonText: 'Batal'
                                        }).then((result) => { if (result.isConfirmed) { $wire.deleteUnit({{ $unit->id }}) } })"
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-rose-50 hover:bg-rose-100 dark:bg-rose-900/30 text-rose-600 dark:text-rose-300 rounded-xl text-xs font-bold transition-colors">
                                            <svg class="w-3.5 h-3.5 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            <span>Hapus</span>
                                        </button>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="p-8 text-center text-sm text-gray-500 dark:text-gray-400 bg-slate-50 dark:bg-slate-900/40 rounded-2xl border border-slate-100 dark:border-slate-800">
                                Belum ada unit untuk jenis ini. Klik <strong>Tambah Unit</strong> untuk menambahkan.
                            </div>
                        @endforelse
                    </div>

                    <!-- Desktop Table View (hidden md:block) -->
                    <div class="hidden md:block overflow-x-auto flex-1">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50/50 dark:bg-gray-900/50">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">No.</th>
                                    <th wire:click="sortBy('asset_tag')" class="px-6 py-4 text-left text-xs font-semibold text-gray-500 hover:text-blue-600 dark:text-gray-400 dark:hover:text-blue-400 uppercase tracking-wider cursor-pointer select-none">
                                        <div class="flex items-center gap-1">
                                            <span>Aset Tag</span>
                                            <span class="text-xs">{{ $sortColumn === 'asset_tag' ? ($sortDirection === 'asc' ? '↑' : '↓') : '↕' }}</span>
                                        </div>
                                    </th>
                                    <th wire:click="sortBy('label_name')" class="px-6 py-4 text-left text-xs font-semibold text-gray-500 hover:text-blue-600 dark:text-gray-400 dark:hover:text-blue-400 uppercase tracking-wider cursor-pointer select-none">
                                        <div class="flex items-center gap-1">
                                            <span>Nama Label</span>
                                            <span class="text-xs">{{ $sortColumn === 'label_name' ? ($sortDirection === 'asc' ? '↑' : '↓') : '↕' }}</span>
                                        </div>
                                    </th>
                                    <th wire:click="sortBy('serial_number')" class="px-6 py-4 text-left text-xs font-semibold text-gray-500 hover:text-blue-600 dark:text-gray-400 dark:hover:text-blue-400 uppercase tracking-wider cursor-pointer select-none">
                                        <div class="flex items-center gap-1">
                                            <span>Nomor Seri (S/N)</span>
                                            <span class="text-xs">{{ $sortColumn === 'serial_number' ? ($sortDirection === 'asc' ? '↑' : '↓') : '↕' }}</span>
                                        </div>
                                    </th>
                                    <th wire:click="sortBy('has_charger')" class="px-6 py-4 text-left text-xs font-semibold text-gray-500 hover:text-blue-600 dark:text-gray-400 dark:hover:text-blue-400 uppercase tracking-wider cursor-pointer select-none">
                                        <div class="flex items-center gap-1">
                                            <span>Charger</span>
                                            <span class="text-xs">{{ $sortColumn === 'has_charger' ? ($sortDirection === 'asc' ? '↑' : '↓') : '↕' }}</span>
                                        </div>
                                    </th>
                                    <th wire:click="sortBy('status')" class="px-6 py-4 text-left text-xs font-semibold text-gray-500 hover:text-blue-600 dark:text-gray-400 dark:hover:text-blue-400 uppercase tracking-wider cursor-pointer select-none">
                                        <div class="flex items-center gap-1">
                                            <span>Status</span>
                                            <span class="text-xs">{{ $sortColumn === 'status' ? ($sortDirection === 'asc' ? '↑' : '↓') : '↕' }}</span>
                                        </div>
                                    </th>
                                    <th wire:click="sortBy('condition_notes')" class="px-6 py-4 text-left text-xs font-semibold text-gray-500 hover:text-blue-600 dark:text-gray-400 dark:hover:text-blue-400 uppercase tracking-wider cursor-pointer select-none">
                                        <div class="flex items-center gap-1">
                                            <span>Kondisi & Catatan</span>
                                            <span class="text-xs">{{ $sortColumn === 'condition_notes' ? ($sortDirection === 'asc' ? '↑' : '↓') : '↕' }}</span>
                                        </div>
                                    </th>
                                    <th class="px-6 py-4 text-right text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                                @forelse($units as $unit)
                                    <tr class="hover:bg-gray-50/40 dark:hover:bg-gray-900/20 transition-colors duration-200">
                                        <td class="px-6 py-4 text-sm text-gray-500 dark:text-gray-400 font-semibold">{{ $units->firstItem() + $loop->index }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-blue-600 dark:text-blue-400">{{ $unit->asset_tag }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if($unit->label_name)
                                                <span class="px-2.5 py-1 text-xs font-bold rounded-lg bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300">{{ $unit->label_name }}</span>
                                            @else
                                                <span class="text-xs text-gray-400">-</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-mono text-gray-700 dark:text-gray-300">{{ $unit->serial_number }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if($unit->has_charger)
                                                <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300">Tersedia</span>
                                            @else
                                                <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300">Tidak Ada</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @switch($unit->status)
                                                @case('Standby')
                                                    <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300">Standby</span>
                                                    @break
                                                @case('Dipinjam - OSCE')
                                                    <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300">Dipinjam - OSCE</span>
                                                    @break
                                                @case('Dipinjam - Tendik')
                                                    <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-indigo-100 text-indigo-800 dark:bg-indigo-900/30 dark:text-indigo-300">Dipinjam - Tendik</span>
                                                    @break
                                                @case('In Maintenance')
                                                    <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300">Maintenance</span>
                                                    @break
                                                @case('Incomplete')
                                                    <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300">Incomplete</span>
                                                    @break
                                                @case('Afkir / Rusak')
                                                    <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-gray-200 text-gray-700 dark:bg-gray-700 dark:text-gray-300">Afkir/Rusak</span>
                                                    @break
                                                @default
                                                    <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-gray-100 text-gray-700">{{ $unit->status }}</span>
                                            @endswitch
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-300 max-w-xs truncate">{{ $unit->condition_notes ?? '-' }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <div x-data="{ open: false }" class="relative inline-block text-left">
                                                <button @click="open = !open" @click.away="open = false" type="button" class="p-1.5 rounded-xl text-slate-500 hover:text-slate-900 hover:bg-slate-100 border border-transparent hover:border-slate-200 focus:outline-none transition-all">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path>
                                                    </svg>
                                                </button>

                                                <div x-show="open"
                                                     x-transition:enter="transition ease-out duration-100"
                                                     x-transition:enter-start="transform opacity-0 scale-95"
                                                     x-transition:enter-end="transform opacity-100 scale-100"
                                                     x-transition:leave="transition ease-in duration-75"
                                                     x-transition:leave-start="transform opacity-100 scale-100"
                                                     x-transition:leave-end="transform opacity-0 scale-95"
                                                     class="origin-top-right absolute right-0 mt-1 w-36 rounded-2xl shadow-xl bg-white border border-slate-200 z-30 py-1.5 divide-y divide-slate-100 text-left"
                                                     style="display: none;">
                                                    <div class="py-1">
                                                        <button wire:click="showQrModal({{ $unit->id }})" @click="open = false" class="w-full text-left px-4 py-2 text-xs font-bold text-slate-700 hover:bg-slate-50 hover:text-blue-600 flex items-center gap-2 transition-colors">
                                                            <svg class="w-3.5 h-3.5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                                                            <span>QR Code</span>
                                                        </button>
                                                        @if(auth()->user()->hasRole(['Super Admin', 'Staff IT']))
                                                            <button wire:click="editUnit({{ $unit->id }})" @click="open = false" class="w-full text-left px-4 py-2 text-xs font-bold text-slate-700 hover:bg-slate-50 hover:text-amber-600 flex items-center gap-2 transition-colors">
                                                                <svg class="w-3.5 h-3.5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                                                <span>Edit Unit</span>
                                                            </button>
                                                        @endif
                                                    </div>
                                                    @if(auth()->user()->hasRole('Super Admin'))
                                                        <div class="py-1">
                                                            <button @click="open = false; Swal.fire({
                                                                title: 'Hapus Unit?',
                                                                text: 'Unit laptop {{ $unit->asset_tag }} akan dihapus permanen!',
                                                                icon: 'warning',
                                                                showCancelButton: true,
                                                                confirmButtonColor: '#ef4444',
                                                                cancelButtonColor: '#6b7280',
                                                                confirmButtonText: 'Ya, hapus!',
                                                                cancelButtonText: 'Batal'
                                                            }).then((result) => { if (result.isConfirmed) { $wire.deleteUnit({{ $unit->id }}) } })"
                                                                class="w-full text-left px-4 py-2 text-xs font-bold text-rose-600 hover:bg-rose-50 flex items-center gap-2 transition-colors">
                                                                <svg class="w-3.5 h-3.5 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                                <span>Hapus</span>
                                                            </button>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="px-6 py-12 text-center text-sm text-gray-500 dark:text-gray-400">
                                            Belum ada unit untuk jenis ini. Klik <strong>Tambah Unit</strong> untuk menambahkan.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="px-6 py-4 border-t border-gray-100 dark:border-gray-700">
                        {{ $units->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════ --}}
    {{-- ══════════════════════════════════════════════════════ --}}
    {{-- MODAL: TAMBAH / EDIT JENIS LAPTOP                    --}}
    {{-- ══════════════════════════════════════════════════════ --}}
    @if($isTypeModalOpen)
        <div class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto p-4" role="dialog" aria-modal="true">
            <div class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm" wire:click="closeTypeModal"></div>
            <div class="bg-white dark:bg-gray-800 rounded-2xl overflow-hidden shadow-2xl my-auto w-full max-w-xl border border-gray-100 dark:border-gray-700 z-10 relative">
                <div class="px-5 sm:px-6 py-4 bg-gray-50 dark:bg-gray-900/50 border-b border-gray-100 dark:border-gray-700 flex justify-between items-center">
                    <h3 class="text-base sm:text-lg font-bold text-gray-900 dark:text-gray-100">
                        {{ $typeId ? 'Edit Jenis Laptop' : 'Tambah Jenis Laptop Baru' }}
                    </h3>
                    <button wire:click="closeTypeModal" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 p-1">
                        <svg class="h-5 w-5 sm:h-6 sm:w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form wire:submit.prevent="storeType">
                    <div class="p-5 sm:p-6 space-y-4 max-h-[75vh] overflow-y-auto">

                        {{-- Brand & Model --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300">Merk / Brand</label>
                                <input wire:model="type_brand" type="text" placeholder="Acer, Asus, Lenovo..." class="mt-1 block w-full rounded-xl bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 py-2.5 px-4 text-sm" />
                                @error('type_brand') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300">Tahun Rilis</label>
                                <input wire:model="type_year" type="number" placeholder="2024" class="mt-1 block w-full rounded-xl bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 py-2.5 px-4 text-sm" />
                                @error('type_year') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300">Nama Seri / Model</label>
                            <input wire:model="type_model_name" type="text" placeholder="TravelMate P214, VivoBook 14..." class="mt-1 block w-full rounded-xl bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 py-2.5 px-4 text-sm" />
                            @error('type_model_name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300">Spesifikasi Default</label>
                            <textarea wire:model="type_default_specs" rows="2" placeholder="Core i5, 8GB RAM, 512GB SSD..." class="mt-1 block w-full rounded-xl bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 py-2.5 px-4 text-sm"></textarea>
                            @error('type_default_specs') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        {{-- Charger --}}
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4 border-t border-gray-100 dark:border-gray-700 pt-4">
                            <div class="sm:col-span-2">
                                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300">Tipe Konektor Charger</label>
                                <input wire:model="type_charger_connector" type="text" placeholder="USB Type-C, Jack DC 4.5mm..." class="mt-1 block w-full rounded-xl bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 py-2.5 px-4 text-sm" />
                                @error('type_charger_connector') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300">Daya (Watt)</label>
                                <input wire:model="type_charger_wattage" type="number" placeholder="65" class="mt-1 block w-full rounded-xl bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 py-2.5 px-4 text-sm" />
                                @error('type_charger_wattage') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="px-5 sm:px-6 py-4 bg-gray-50 dark:bg-gray-900/50 border-t border-gray-100 dark:border-gray-700 flex justify-end gap-2.5">
                        <button type="button" wire:click="closeTypeModal" class="px-4 py-2 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-gray-700 dark:text-gray-300 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700 font-semibold text-sm transition-all duration-200">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white rounded-xl shadow-md font-semibold text-sm transition-all duration-200">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- ══════════════════════════════════════════════════════ --}}
    {{-- MODAL: TAMBAH / EDIT UNIT LAPTOP                     --}}
    {{-- ══════════════════════════════════════════════════════ --}}
    @if($isUnitModalOpen)
        <div class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto p-4" role="dialog" aria-modal="true">
            <div class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm" wire:click="closeUnitModal"></div>
            <div class="bg-white dark:bg-gray-800 rounded-2xl overflow-hidden shadow-2xl my-auto w-full max-w-lg border border-gray-100 dark:border-gray-700 z-10 relative">
                <div class="px-5 sm:px-6 py-4 bg-emerald-50 dark:bg-emerald-950/30 border-b border-emerald-100 dark:border-emerald-900/50 flex justify-between items-center">
                    <h3 class="text-base sm:text-lg font-bold text-gray-900 dark:text-gray-100">
                        {{ $unitId ? 'Edit Unit Laptop' : 'Tambah Unit Laptop' }}
                    </h3>
                    <button wire:click="closeUnitModal" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 p-1">
                        <svg class="h-5 w-5 sm:h-6 sm:w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form wire:submit.prevent="storeUnit">
                    <div class="p-5 sm:p-6 space-y-4 max-h-[75vh] overflow-y-auto">

                        {{-- Label & Asset Tag --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300">Nama Label <span class="text-gray-400 font-normal text-xs">(opsional)</span></label>
                                <input wire:model="unit_label_name" type="text" placeholder="WS 01" class="mt-1 block w-full rounded-xl bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-emerald-500 py-2.5 px-4 text-sm" />
                                @error('unit_label_name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300">Tag Aset</label>
                                <input wire:model="unit_asset_tag" type="text" placeholder="LTP-2024-001" class="mt-1 block w-full rounded-xl bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-emerald-500 py-2.5 px-4 text-sm" />
                                @error('unit_asset_tag') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300">Nomor Seri (S/N)</label>
                            <input wire:model="unit_serial_number" type="text" placeholder="SN-TRV-XYZ" class="mt-1 block w-full rounded-xl bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-emerald-500 py-2.5 px-4 text-sm" />
                            @error('unit_serial_number') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        {{-- Charger + Status + Notes --}}
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4 border-t border-gray-100 dark:border-gray-700 pt-4">
                            <div class="flex flex-col justify-start">
                                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300">Charger</label>
                                <label class="mt-2.5 inline-flex items-center cursor-pointer">
                                    <input type="checkbox" wire:model="unit_has_charger" class="rounded border-gray-300 text-emerald-600 focus:ring-emerald-500 h-4 w-4" />
                                    <span class="ms-2 text-sm text-gray-700 dark:text-gray-300 font-medium">Ada / Tersedia</span>
                                </label>
                                @error('unit_has_charger') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300">Status Unit</label>
                                <select wire:model="unit_status" class="mt-1 block w-full rounded-xl bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-emerald-500 py-2.5 px-4 text-sm">
                                    <option value="Standby">Standby</option>
                                    <option value="Dipinjam - OSCE">Dipinjam - OSCE</option>
                                    <option value="Dipinjam - Tendik">Dipinjam - Tendik</option>
                                    <option value="In Maintenance">Dalam Perbaikan</option>
                                    <option value="Incomplete">Incomplete</option>
                                    <option value="Afkir / Rusak">Afkir / Rusak</option>
                                </select>
                                @error('unit_status') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300">Kondisi & Catatan Fisik</label>
                            <textarea wire:model="unit_condition_notes" rows="2" placeholder="Contoh: Lecet ringan, baterai agak kurang" class="mt-1 block w-full rounded-xl bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-emerald-500 py-2.5 px-4 text-sm"></textarea>
                            @error('unit_condition_notes') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="px-5 sm:px-6 py-4 bg-gray-50 dark:bg-gray-900/50 border-t border-gray-100 dark:border-gray-700 flex justify-end gap-2.5">
                        <button type="button" wire:click="closeUnitModal" class="px-4 py-2 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-gray-700 dark:text-gray-300 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700 font-semibold text-sm transition-all duration-200">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white rounded-xl shadow-md font-semibold text-sm transition-all duration-200">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- ══════════════════════════════════════════════════════ --}}
    {{-- MODAL: QR CODE                                       --}}
    {{-- ══════════════════════════════════════════════════════ --}}
    @if($isQrModalOpen)
        <div class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto p-4" role="dialog" aria-modal="true">
            <div class="fixed inset-0 bg-gray-900/70 backdrop-blur-sm" wire:click="closeQrModal"></div>
            <div class="bg-white dark:bg-gray-800 rounded-2xl overflow-hidden shadow-2xl my-auto w-full max-w-xl border border-gray-100 dark:border-gray-700 z-10 relative">
                <div class="px-5 sm:px-6 py-4 bg-gray-50 dark:bg-gray-900/50 border-b border-gray-100 dark:border-gray-700 flex justify-between items-center">
                    <h3 class="text-base sm:text-lg font-bold text-gray-900 dark:text-gray-100 truncate pr-2">Print QR Code Asset — {{ $qrAssetTag }}</h3>
                    <button wire:click="closeQrModal" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 p-1 shrink-0">
                        <svg class="h-5 w-5 sm:h-6 sm:w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <div class="p-5 sm:p-6 space-y-5 sm:space-y-6">
                    <div id="qr-print-area" class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6 p-4 bg-white rounded-xl border border-gray-200">
                        <div class="flex flex-col items-center p-4 border border-dashed border-gray-300 rounded-xl bg-gray-50 text-center">
                            <span class="text-xs font-bold text-gray-700 uppercase tracking-widest mb-2">QR LAPTOP</span>
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=140x140&data={{ $qrAssetTag }}-L" alt="QR Laptop" class="w-32 h-32 bg-white p-1 shadow-sm border rounded-lg" />
                            <div class="mt-2">
                                <p class="text-sm font-bold text-gray-900">{{ $qrAssetTag }}-L</p>
                                <p class="text-[10px] text-gray-500 font-medium truncate max-w-[160px]">{{ $qrModelName }}</p>
                            </div>
                        </div>
                        <div class="flex flex-col items-center p-4 border border-dashed border-gray-300 rounded-xl bg-gray-50 text-center">
                            <span class="text-xs font-bold text-gray-700 uppercase tracking-widest mb-2">QR CHARGER</span>
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=140x140&data={{ $qrAssetTag }}-C" alt="QR Charger" class="w-32 h-32 bg-white p-1 shadow-sm border rounded-lg" />
                            <div class="mt-2">
                                <p class="text-sm font-bold text-gray-900">{{ $qrAssetTag }}-C</p>
                                <p class="text-[10px] text-gray-500 font-medium truncate max-w-[160px]">{{ $qrConnectorName }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="rounded-xl bg-blue-50 dark:bg-gray-900 border border-blue-100 dark:border-gray-700 p-4 text-sm text-blue-800 dark:text-blue-300 flex items-start">
                        <svg class="w-5 h-5 mr-3 mt-0.5 text-blue-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <div>
                            <p class="font-semibold mb-1">Panduan Pelabelan:</p>
                            <ul class="list-disc pl-4 space-y-1 text-xs">
                                <li>Tempelkan label <strong>-L</strong> pada permukaan bawah/belakang laptop.</li>
                                <li>Tempelkan label <strong>-C</strong> pada adapter/charger bawaan laptop tersebut.</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="px-5 sm:px-6 py-4 bg-gray-50 dark:bg-gray-900/50 border-t border-gray-100 dark:border-gray-700 flex justify-end gap-2.5">
                    <button type="button" wire:click="closeQrModal" class="px-4 py-2 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-gray-700 dark:text-gray-300 rounded-xl hover:bg-gray-50 font-semibold text-sm transition-all duration-200">Tutup</button>
                    <button onclick="printQrArea()" type="button" class="px-4 py-2 bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white rounded-xl shadow-md font-semibold text-sm transition-all duration-200 flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                        Print Label QR
                    </button>
                </div>
            </div>
        </div>

        <script>
            function printQrArea() {
                var printContents = document.getElementById('qr-print-area').innerHTML;
                var w = window.open('', '_blank');
                w.document.write(`<html><head><title>Print QR</title>
                    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
                    <style>@media print { body { background: white; padding: 20px; } }</style>
                    </head><body>
                    <div class="flex justify-center items-center min-h-screen">
                        <div class="grid grid-cols-2 gap-10 p-10 bg-white border border-gray-400 rounded-xl" style="width:600px;">${printContents}</div>
                    </div>
                    <script>window.onload=function(){window.print();window.close();}<\/script>
                    </body></html>`);
                w.document.close();
            }
        </script>
    @endif
</div>
