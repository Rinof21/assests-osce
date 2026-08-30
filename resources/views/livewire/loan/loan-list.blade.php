<div>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-100 leading-tight">
                {{ __('Daftar Transaksi Peminjaman') }}
            </h2>
            <a href="{{ route('loans.create') }}" wire:navigate class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white text-sm font-semibold rounded-xl shadow-md hover:shadow-lg transition-all duration-300 transform hover:-translate-y-0.5">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                {{ auth()->user()->hasRole('Tendik') ? 'Ajukan Peminjaman' : 'Handover / Checkout Baru' }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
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
            <div class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-md overflow-hidden shadow-xl sm:rounded-2xl p-6 border border-gray-100 dark:border-gray-700/50 flex flex-col md:flex-row gap-4 justify-between items-stretch md:items-center">
                <div class="relative flex-1 max-w-md">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                        <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </span>
                    <input wire:model.live.debounce.300ms="search" type="text" placeholder="Cari nama peminjam, kegiatan, instansi..." class="pl-10 pr-4 py-2.5 w-full bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-xl text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300" />
                </div>

                <div class="flex gap-3">
                    <select wire:model.live="statusFilter" class="bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-xl text-gray-900 dark:text-gray-100 py-2.5 pl-4 pr-10 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                        <option value="">Semua Status</option>
                        <option value="Pending Approval">Pending Approval (Menunggu)</option>
                        <option value="Active">Active (Sedang Dipinjam)</option>
                        <option value="Completed">Completed (Kembali Lengkap)</option>
                        <option value="Incomplete">Incomplete (Charger/Tas Hilang)</option>
                    </select>
                </div>
            </div>

            <!-- Table Card -->
            <div class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-md overflow-hidden shadow-xl sm:rounded-2xl border border-gray-100 dark:border-gray-700/50">
                <div class="overflow-x-auto">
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
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                        <!-- Approval Action (Super Admin only) -->
                                        @if($loan->status === 'Pending Approval' && auth()->user()->hasRole('Super Admin'))
                                            <button wire:click="approve({{ $loan->id }})" class="text-green-600 hover:text-green-950 dark:text-green-400 dark:hover:text-green-200 font-bold transition-colors duration-200">
                                                Setujui
                                            </button>
                                        @endif

                                        <!-- Handover / Return Action (Super Admin & Staff IT) -->
                                        @if($loan->status === 'Active' && auth()->user()->hasRole(['Super Admin', 'Staff IT']))
                                            <a href="{{ route('loans.return', $loan->id) }}" wire:navigate class="text-blue-600 hover:text-blue-950 dark:text-blue-400 dark:hover:text-blue-200 font-bold transition-colors duration-200">
                                                Kembalikan (Check-in)
                                            </a>
                                        @endif

                                        <!-- Delete Action (Super Admin only) -->
                                         @if(auth()->user()->hasRole('Super Admin'))
                                             <button @click="
                                                 Swal.fire({
                                                     title: 'Apakah Anda yakin?',
                                                     text: 'Data peminjaman ini beserta seluruh riwayat transaksinya akan dihapus secara permanen!',
                                                     icon: 'warning',
                                                     showCancelButton: true,
                                                     confirmButtonColor: '#ef4444',
                                                     cancelButtonColor: '#3b82f6',
                                                     confirmButtonText: 'Ya, hapus!',
                                                     cancelButtonText: 'Batal'
                                                 }).then((result) => {
                                                     if (result.isConfirmed) {
                                                         $wire.delete({{ $loan->id }})
                                                     }
                                                 })
                                             " class="text-red-600 hover:text-red-950 dark:text-red-400 dark:hover:text-red-200 font-bold transition-colors duration-200">
                                                 Hapus
                                             </button>
                                         @endif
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
</div>
