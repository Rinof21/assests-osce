<div>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <h2 class="font-extrabold text-2xl text-slate-900 leading-tight flex items-center gap-2.5">
                <svg class="w-6 h-6 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                </svg>
                <span>Daftar Transaksi Peminjaman</span>
            </h2>
            <a href="{{ route('loans.create') }}" wire:navigate class="inline-flex items-center justify-center px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl shadow-md shadow-blue-500/20 hover:shadow-lg transition-all w-full sm:w-fit">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 4v16m8-8H4"></path>
                </svg>
                <span>{{ auth()->user()->hasRole('Tendik') ? 'Ajukan Peminjaman' : 'Handover / Checkout Baru' }}</span>
            </a>
        </div>
    </x-slot>

    <div class="py-6 sm:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if (session()->has('message'))
                <script>
                    Swal.fire({
                        title: 'Sukses!',
                        text: "{{ session('message') }}",
                        icon: 'success',
                        confirmButtonColor: '#3b82f6'
                    });
                </script>
            @endif

            @if (session()->has('error'))
                <script>
                    Swal.fire({
                        title: 'Error!',
                        text: "{{ session('error') }}",
                        icon: 'error',
                        confirmButtonColor: '#ef4444'
                    });
                </script>
            @endif

            <!-- Search and Filter controls -->
            <div class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-md overflow-hidden shadow-xl rounded-2xl p-4 sm:p-6 border border-gray-100 dark:border-gray-700/50 flex flex-col md:flex-row gap-3 sm:gap-4 justify-between items-stretch md:items-center">
                <div class="relative flex-1 w-full md:max-w-md">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </span>
                    <input wire:model.live.debounce.300ms="search" type="text" placeholder="Cari peminjam, kegiatan, instansi..." class="pl-10 pr-4 py-2.5 w-full bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-xl text-gray-900 dark:text-gray-100 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300" />
                </div>

                <div class="w-full md:w-auto">
                    <select wire:model.live="statusFilter" class="w-full md:w-auto bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-xl text-gray-900 dark:text-gray-100 py-2.5 pl-4 pr-10 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                        <option value="">Semua Status</option>
                        <option value="Pending Approval">Pending Approval (Menunggu)</option>
                        <option value="Active">Active (Sedang Dipinjam)</option>
                        <option value="Completed">Completed (Kembali Lengkap)</option>
                        <option value="Incomplete">Incomplete (Charger/Tas Hilang)</option>
                    </select>
                </div>
            </div>

            <!-- Table Card / Mobile Cards Wrapper -->
            <div class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-md overflow-hidden shadow-xl rounded-2xl border border-gray-100 dark:border-gray-700/50 min-h-[480px] flex flex-col justify-between">
                
                <!-- Mobile Card View (block md:hidden) -->
                <div class="block md:hidden p-4 space-y-3.5">
                    @forelse($loans as $loan)
                        <div class="p-4 bg-white dark:bg-gray-800 rounded-2xl border border-gray-200/90 dark:border-gray-700/80 shadow-xs space-y-3">
                            <!-- Top: Index, Borrower, Status -->
                            <div class="flex items-start justify-between gap-2.5">
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center gap-2">
                                        <span class="inline-flex items-center justify-center px-1.5 py-0.5 rounded-md bg-slate-100 dark:bg-slate-700 text-[11px] font-extrabold text-slate-600 dark:text-slate-300">
                                            #{{ ($loans->firstItem() + $loop->index) }}
                                        </span>
                                        <span class="text-sm font-bold text-gray-900 dark:text-gray-100 truncate">
                                            {{ $loan->borrower_name }}
                                        </span>
                                    </div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400 font-medium pl-8 truncate">
                                        {{ $loan->department }}
                                    </div>
                                </div>

                                <div class="shrink-0">
                                    @switch($loan->status)
                                        @case('Pending Approval')
                                            <span class="px-2.5 py-1 text-[11px] font-bold rounded-full bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300 inline-flex items-center gap-1.5 animate-pulse">
                                                <span class="w-1.5 h-1.5 rounded-full bg-yellow-500"></span>
                                                Pending
                                            </span>
                                            @break
                                        @case('Active')
                                            <span class="px-2.5 py-1 text-[11px] font-bold rounded-full bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300 inline-flex items-center gap-1.5">
                                                <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                                                Aktif
                                            </span>
                                            @break
                                        @case('Completed')
                                            <span class="px-2.5 py-1 text-[11px] font-bold rounded-full bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300 inline-flex items-center gap-1.5">
                                                <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                                                Selesai
                                            </span>
                                            @break
                                        @case('Incomplete')
                                            <span class="px-2.5 py-1 text-[11px] font-bold rounded-full bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300 inline-flex items-center gap-1.5">
                                                <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>
                                                Incomplete
                                            </span>
                                            @break
                                        @default
                                            <span class="px-2.5 py-1 text-[11px] font-bold rounded-full bg-gray-100 text-gray-800 dark:bg-gray-900/30 dark:text-gray-300">
                                                {{ $loan->status }}
                                            </span>
                                    @endswitch
                                </div>
                            </div>

                            <!-- Activity Details & Dates -->
                            <div class="bg-slate-50 dark:bg-slate-900/50 p-3 rounded-xl border border-slate-100 dark:border-slate-700/60 space-y-2 text-xs">
                                <div>
                                    <div class="font-bold text-gray-900 dark:text-gray-100 flex items-center gap-1.5">
                                        <svg class="w-3.5 h-3.5 text-blue-600 dark:text-blue-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                                        <span class="truncate">{{ $loan->activity_type }}</span>
                                    </div>
                                    <div class="text-gray-500 dark:text-gray-400 pl-5 text-[11px] mt-0.5">
                                        {{ $loan->event_name }}
                                    </div>
                                </div>

                                <div class="pt-2 border-t border-slate-200/70 dark:border-slate-800 grid grid-cols-2 gap-2 text-[11px]">
                                    <div>
                                        <span class="text-gray-400 block font-medium">Pinjam:</span>
                                        <span class="font-bold text-gray-700 dark:text-gray-200">{{ $loan->start_date->format('d M Y, H:i') }}</span>
                                    </div>
                                    <div>
                                        <span class="text-gray-400 block font-medium">Estimasi:</span>
                                        <span class="font-bold text-gray-700 dark:text-gray-200">{{ $loan->expected_return_date->format('d M Y, H:i') }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Laptop Badges -->
                            <div>
                                <div class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-1.5 flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                    <span>Laptop Terkait ({{ $loan->loanItems->count() }}):</span>
                                </div>
                                <div class="flex flex-wrap gap-1.5">
                                    @foreach($loan->loanItems as $item)
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[11px] font-bold bg-blue-50 dark:bg-blue-900/25 text-blue-700 dark:text-blue-300 border border-blue-200/60 dark:border-blue-800/60">
                                            <span>{{ $item->laptopUnit->label_name ?? $item->laptopUnit->asset_tag }}</span>
                                            <span class="text-blue-500 font-normal text-[10px]">({{ $item->laptopUnit->laptopType->brand ?? '' }})</span>
                                        </span>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Quick Action Buttons on Mobile -->
                            @if(auth()->user()->hasRole(['Super Admin', 'Staff IT']))
                                <div class="pt-3 border-t border-gray-100 dark:border-gray-700/60 flex items-center justify-end gap-2 flex-wrap">
                                    @if($loan->status === 'Pending Approval' && auth()->user()->hasRole('Super Admin'))
                                        <button wire:click="approve({{ $loan->id }})" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold shadow-sm transition-colors">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                            <span>Setujui</span>
                                        </button>
                                    @endif

                                    @if($loan->status === 'Active')
                                        <a href="{{ route('loans.return', $loan->id) }}" wire:navigate class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold shadow-sm transition-colors">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            <span>Kembalikan</span>
                                        </a>
                                    @endif

                                    <button wire:click="edit({{ $loan->id }})" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-amber-50 dark:bg-amber-900/30 text-amber-700 dark:text-amber-300 hover:bg-amber-100 border border-amber-200/80 rounded-xl text-xs font-bold transition-colors">
                                        <svg class="w-3.5 h-3.5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                        <span>Edit</span>
                                    </button>

                                    @if(auth()->user()->hasRole('Super Admin'))
                                        <button @click="Swal.fire({
                                            title: 'Apakah Anda yakin?',
                                            text: 'Data peminjaman ini beserta seluruh riwayat transaksinya akan dihapus secara permanen!',
                                            icon: 'warning',
                                            showCancelButton: true,
                                            confirmButtonColor: '#ef4444',
                                            cancelButtonColor: '#3b82f6',
                                            confirmButtonText: 'Ya, hapus!',
                                            cancelButtonText: 'Batal'
                                        }).then((result) => { if (result.isConfirmed) { $wire.delete({{ $loan->id }}) } })"
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-rose-50 dark:bg-rose-900/30 text-rose-600 dark:text-rose-300 hover:bg-rose-100 border border-rose-200/80 rounded-xl text-xs font-bold transition-colors">
                                            <svg class="w-3.5 h-3.5 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            <span>Hapus</span>
                                        </button>
                                    @endif
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="p-8 text-center text-sm text-gray-500 dark:text-gray-400 bg-slate-50 dark:bg-slate-900/40 rounded-2xl border border-slate-100 dark:border-slate-800">
                            Tidak ada data transaksi peminjaman ditemukan.
                        </div>
                    @endforelse
                </div>

                <!-- Desktop Table View (hidden md:block) -->
                <div class="hidden md:block overflow-x-auto flex-1">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50/50 dark:bg-gray-900/50">
                            <tr>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">No.</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Peminjam</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Tipe Kegiatan & Event</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Tanggal Pinjam</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Estimasi Kembali</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Laptop Terkait</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                                <th scope="col" class="px-6 py-4 text-right text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                            @forelse($loans as $loan)
                                <tr class="hover:bg-gray-50/40 dark:hover:bg-gray-900/20 transition-colors duration-200">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400 font-semibold">
                                        {{ ($loans->firstItem() + $loop->index) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-bold text-gray-900 dark:text-gray-100">{{ $loan->borrower_name }}</div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">{{ $loan->department }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-semibold text-gray-900 dark:text-gray-100">{{ $loan->activity_type }}</div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400 truncate max-w-[180px]" title="{{ $loan->event_name }}">{{ $loan->event_name }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 dark:text-gray-300">
                                        {{ $loan->start_date->format('d M Y, H:i') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 dark:text-gray-300">
                                        {{ $loan->expected_return_date->format('d M Y, H:i') }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-300">
                                        <div class="flex flex-col gap-1">
                                            @foreach($loan->loanItems as $item)
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-blue-50/60 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400">
                                                    {{ $item->laptopUnit->label_name ?? $item->laptopUnit->asset_tag }} ({{ $item->laptopUnit->laptopType->brand ?? '' }})
                                                </span>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @switch($loan->status)
                                            @case('Pending Approval')
                                                <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300 animate-pulse">
                                                    Menunggu Persetujuan
                                                </span>
                                                @break
                                            @case('Active')
                                                <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300">
                                                    Sedang Dipinjam
                                                </span>
                                                @break
                                            @case('Completed')
                                                <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300">
                                                    Selesai / Lengkap
                                                </span>
                                                @break
                                            @case('Incomplete')
                                                <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300">
                                                    Incomplete (Kehilangan)
                                                </span>
                                                @break
                                            @default
                                                <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-gray-100 text-gray-800 dark:bg-gray-900/30 dark:text-gray-300">
                                                    {{ $loan->status }}
                                                </span>
                                        @endswitch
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
                                                 class="origin-top-right absolute right-0 mt-1 w-44 rounded-2xl shadow-xl bg-white border border-slate-200 z-30 py-1.5 divide-y divide-slate-100 text-left"
                                                 style="display: none;">
                                                <div class="py-1">
                                                    @if($loan->status === 'Pending Approval' && auth()->user()->hasRole('Super Admin'))
                                                        <button wire:click="approve({{ $loan->id }})" @click="open = false" class="w-full text-left px-4 py-2 text-xs font-bold text-slate-700 hover:bg-slate-50 hover:text-emerald-600 flex items-center gap-2 transition-colors">
                                                            <svg class="w-3.5 h-3.5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                                            <span>Setujui</span>
                                                        </button>
                                                    @endif

                                                    @if($loan->status === 'Active' && auth()->user()->hasRole(['Super Admin', 'Staff IT']))
                                                        <a href="{{ route('loans.return', $loan->id) }}" wire:navigate @click="open = false" class="w-full text-left px-4 py-2 text-xs font-bold text-slate-700 hover:bg-slate-50 hover:text-blue-600 flex items-center gap-2 transition-colors">
                                                            <svg class="w-3.5 h-3.5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                            <span>Kembalikan</span>
                                                        </a>
                                                    @endif

                                                    @if(auth()->user()->hasRole(['Super Admin', 'Staff IT']))
                                                        <button wire:click="edit({{ $loan->id }})" @click="open = false" class="w-full text-left px-4 py-2 text-xs font-bold text-slate-700 hover:bg-slate-50 hover:text-amber-600 flex items-center gap-2 transition-colors">
                                                            <svg class="w-3.5 h-3.5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                                            <span>Edit Peminjaman</span>
                                                        </button>
                                                    @endif
                                                </div>

                                                @if(auth()->user()->hasRole('Super Admin'))
                                                    <div class="py-1">
                                                        <button @click="open = false; Swal.fire({
                                                            title: 'Apakah Anda yakin?',
                                                            text: 'Data peminjaman ini beserta seluruh riwayat transaksinya akan dihapus secara permanen!',
                                                            icon: 'warning',
                                                            showCancelButton: true,
                                                            confirmButtonColor: '#ef4444',
                                                            cancelButtonColor: '#3b82f6',
                                                            confirmButtonText: 'Ya, hapus!',
                                                            cancelButtonText: 'Batal'
                                                        }).then((result) => { if (result.isConfirmed) { $wire.delete({{ $loan->id }}) } })"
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
                                    <td colspan="8" class="px-6 py-10 text-center text-sm text-gray-500 dark:text-gray-400">
                                        Tidak ada data transaksi peminjaman ditemukan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="px-6 py-4 border-t border-gray-100 dark:border-gray-700">
                    {{ $loans->links() }}
                </div>
            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════ --}}
    {{-- EDIT LOAN MODAL                                 --}}
    {{-- ═══════════════════════════════════════════════ --}}
    @if($isEditModalOpen)
        <div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div wire:click="closeEditModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" aria-hidden="true"></div>

                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                <div class="inline-block align-bottom bg-white dark:bg-slate-800 rounded-3xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border border-slate-100 dark:border-slate-700">
                    <form wire:submit.prevent="updateLoan">
                        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-5 flex items-center justify-between text-white">
                            <div class="flex items-center gap-3">
                                <div class="p-2 bg-white/10 rounded-xl">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                </div>
                                <h3 class="text-lg font-bold">Edit Transaksi Peminjaman</h3>
                            </div>
                            <button type="button" wire:click="closeEditModal" class="text-white/80 hover:text-white p-1 rounded-lg hover:bg-white/10 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            </button>
                        </div>

                        <div class="p-6 space-y-4">
                            <!-- Borrower Name -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">Nama Peminjam</label>
                                <input type="text" wire:model="edit_borrower_name" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-2.5 text-sm font-semibold text-slate-800 dark:text-slate-100 focus:ring-2 focus:ring-blue-500 focus:outline-none" required />
                                @error('edit_borrower_name') <span class="text-xs text-rose-500 font-semibold">{{ $message }}</span> @enderror
                            </div>

                            <!-- Department -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">Unit / Instansi / Program Studi</label>
                                <input type="text" wire:model="edit_department" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-2.5 text-sm font-semibold text-slate-800 dark:text-slate-100 focus:ring-2 focus:ring-blue-500 focus:outline-none" required />
                                @error('edit_department') <span class="text-xs text-rose-500 font-semibold">{{ $message }}</span> @enderror
                            </div>

                            <!-- Activity Type -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">Tipe Kegiatan</label>
                                <input type="text" wire:model="edit_activity_type" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-2.5 text-sm font-semibold text-slate-800 dark:text-slate-100 focus:ring-2 focus:ring-blue-500 focus:outline-none" placeholder="Ujian OSCE / Rapat / Workshop / Dsb." required />
                                @error('edit_activity_type') <span class="text-xs text-rose-500 font-semibold">{{ $message }}</span> @enderror
                            </div>

                            <!-- Event Name -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">Nama Event / Deskripsi Kegiatan</label>
                                <input type="text" wire:model="edit_event_name" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-2.5 text-sm font-semibold text-slate-800 dark:text-slate-100 focus:ring-2 focus:ring-blue-500 focus:outline-none" required />
                                @error('edit_event_name') <span class="text-xs text-rose-500 font-semibold">{{ $message }}</span> @enderror
                            </div>

                            <!-- Dates Grid -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">Tanggal Pinjam</label>
                                    <input type="datetime-local" wire:model="edit_start_date" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-3 py-2.5 text-xs font-semibold text-slate-800 dark:text-slate-100 focus:ring-2 focus:ring-blue-500 focus:outline-none" required />
                                    @error('edit_start_date') <span class="text-xs text-rose-500 font-semibold">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">Estimasi Kembali</label>
                                    <input type="datetime-local" wire:model="edit_expected_return_date" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-3 py-2.5 text-xs font-semibold text-slate-800 dark:text-slate-100 focus:ring-2 focus:ring-blue-500 focus:outline-none" required />
                                    @error('edit_expected_return_date') <span class="text-xs text-rose-500 font-semibold">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        <div class="bg-slate-50 dark:bg-slate-900/50 px-6 py-4 flex items-center justify-end gap-3 border-t border-slate-100 dark:border-slate-700">
                            <button type="button" wire:click="closeEditModal" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 dark:bg-slate-800 dark:hover:bg-slate-700 dark:text-slate-300 text-xs font-bold rounded-xl transition-colors">
                                Batal
                            </button>
                            <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl shadow-md shadow-blue-500/20 transition-colors">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>
