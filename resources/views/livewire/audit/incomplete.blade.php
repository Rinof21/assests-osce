<div>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-4">
            <h2 class="font-extrabold text-xl sm:text-2xl text-slate-900 dark:text-slate-100 leading-tight flex items-center gap-2.5">
                <svg class="w-6 h-6 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
                <span>Pelacakan Kehilangan & Unit Incomplete</span>
            </h2>
            <span class="text-xs font-bold text-rose-700 bg-rose-50 dark:bg-rose-900/30 dark:text-rose-300 dark:border-rose-900/50 px-3 py-1.5 rounded-full border border-rose-200 w-fit">
                Audit Charger & Tas Laptop
            </span>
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

            <div class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-md overflow-hidden shadow-xl rounded-2xl p-4 sm:p-6 border border-gray-100 dark:border-gray-700/50 min-h-[480px] flex flex-col justify-between space-y-4">
                <div class="border-b border-gray-100 dark:border-gray-700 pb-3">
                    <h3 class="text-base sm:text-lg font-bold text-gray-900 dark:text-gray-100">Daftar Aset Hilang / Incomplete</h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Menampilkan seluruh laptop yang belum dikembalikan kelengkapannya beserta penanggung jawab terakhir.</p>
                </div>

                <!-- Mobile Card View (block md:hidden) -->
                <div class="block md:hidden space-y-3.5">
                    @forelse($details as $id => $data)
                        @php
                            $unit = $data['unit'];
                            $item = $data['loan_item'];
                        @endphp
                        <div class="p-4 bg-white dark:bg-gray-800 rounded-2xl border border-rose-100/80 dark:border-rose-900/40 shadow-xs space-y-3">
                            <!-- Card Header: Number + Unit Title & Tag -->
                            <div class="flex items-start justify-between gap-2.5">
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center gap-2 flex-wrap mb-1">
                                        <span class="inline-flex items-center justify-center px-1.5 py-0.5 rounded-md bg-rose-50 dark:bg-rose-900/40 text-[11px] font-extrabold text-rose-700 dark:text-rose-300 border border-rose-100 dark:border-rose-900/50">
                                            #{{ $loop->iteration }}
                                        </span>
                                        <span class="text-xs font-bold text-blue-600 dark:text-blue-400">
                                            {{ $unit->asset_tag }}
                                        </span>
                                        <span class="text-xs text-gray-400">•</span>
                                        <span class="text-xs font-semibold text-gray-500 dark:text-gray-400">
                                            {{ $unit->laptopType->brand }} {{ $unit->laptopType->model_name }}
                                        </span>
                                    </div>
                                    <h4 class="text-base font-extrabold text-gray-900 dark:text-gray-100 truncate">
                                        {{ $unit->label_name ?? $unit->asset_tag }}
                                    </h4>
                                    <p class="text-[11px] text-gray-400 font-mono mt-0.5">
                                        S/N: {{ $unit->serial_number }}
                                    </p>
                                </div>
                            </div>

                            <!-- Lost Components Warning Box -->
                            <div class="p-3 bg-rose-50/70 dark:bg-rose-950/20 rounded-xl border border-rose-100 dark:border-rose-900/40 space-y-1.5">
                                <span class="text-[11px] font-extrabold uppercase tracking-wider text-rose-600 dark:text-rose-400 block">
                                    Komponen Belum Kembali:
                                </span>
                                <div class="flex flex-wrap gap-1.5">
                                    @if($item)
                                        @if($item->has_charger_checkout && !$item->has_charger_checkin)
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-bold bg-rose-100 text-rose-800 dark:bg-rose-900/40 dark:text-rose-300">
                                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                                Charger Hilang ({{ $unit->laptopType->charger_connector }})
                                            </span>
                                        @endif
                                        @if($item->has_bag_checkout && !$item->has_bag_checkin)
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-bold bg-rose-100 text-rose-800 dark:bg-rose-900/40 dark:text-rose-300">
                                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                                Tas Laptop Hilang
                                            </span>
                                        @endif
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-bold bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300">
                                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                            Incomplete Aset (Tanpa detail log)
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <!-- Borrower & Return Date Info Box -->
                            <div class="bg-slate-50 dark:bg-slate-900/50 p-3 rounded-xl border border-slate-100 dark:border-slate-800 space-y-2 text-xs">
                                <div>
                                    <span class="text-gray-400 block font-medium text-[11px]">Penanggung Jawab Terakhir:</span>
                                    @if($item && $item->loan)
                                        <p class="font-extrabold text-sm text-gray-900 dark:text-gray-100">
                                            {{ $item->loan->borrower_name }}
                                        </p>
                                        <p class="text-gray-500 dark:text-gray-400 font-medium">
                                            {{ $item->loan->department }}
                                        </p>
                                        <p class="text-[11px] text-gray-400 truncate mt-0.5">
                                            {{ $item->loan->activity_type }} - {{ $item->loan->event_name }}
                                        </p>
                                    @else
                                        <span class="text-gray-400 italic">Data peminjam tidak tercatat</span>
                                    @endif
                                </div>

                                <div class="pt-2 border-t border-slate-200/60 dark:border-slate-800 flex items-center justify-between text-[11px]">
                                    <span class="text-gray-500 dark:text-gray-400 font-medium">Tgl Dikembalikan:</span>
                                    <span class="font-bold text-gray-700 dark:text-gray-300">
                                        @if($item && $item->loan && $item->loan->actual_return_date)
                                            {{ $item->loan->actual_return_date->format('d M Y, H:i') }}
                                        @else
                                            -
                                        @endif
                                    </span>
                                </div>
                            </div>

                            <!-- Resolve Action Button -->
                            <div class="pt-2 border-t border-gray-100 dark:border-gray-700/60">
                                <button @click="
                                    Swal.fire({
                                        title: 'Apakah kelengkapan sudah kembali?',
                                        text: 'Status unit laptop ini akan dikembalikan menjadi Standby (Tersedia).',
                                        icon: 'question',
                                        showCancelButton: true,
                                        confirmButtonColor: '#10b981',
                                        cancelButtonColor: '#3b82f6',
                                        confirmButtonText: 'Ya, lengkapi!',
                                        cancelButtonText: 'Batal'
                                    }).then((result) => {
                                        if (result.isConfirmed) {
                                            $wire.resolve({{ $unit->id }})
                                        }
                                    })
                                " class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white text-xs font-bold rounded-xl shadow-sm transition-all duration-200 active:scale-[0.98]">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                    <span>Lengkapi Kembali Aset</span>
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="p-8 text-center text-sm text-gray-500 dark:text-gray-400 bg-slate-50 dark:bg-slate-900/40 rounded-2xl border border-slate-100 dark:border-slate-800 space-y-2">
                            <svg class="w-10 h-10 mx-auto text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <p class="font-bold text-gray-800 dark:text-gray-200">Seluruh Aset Lengkap!</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Seluruh aset laptop & kelengkapannya saat ini lengkap. Tidak ada charger atau tas yang hilang.</p>
                        </div>
                    @endforelse
                </div>

                <!-- Desktop Table View (hidden md:block) -->
                <div class="hidden md:block overflow-x-auto flex-1">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50/50 dark:bg-gray-900/50">
                            <tr>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">No.</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Unit Laptop</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Komponen Hilang</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Peminjam Terakhir (Bertanggung Jawab)</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Tgl Dikembalikan</th>
                                <th scope="col" class="px-6 py-4 text-right text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                            @forelse($details as $id => $data)
                                @php
                                    $unit = $data['unit'];
                                    $item = $data['loan_item'];
                                @endphp
                                <tr class="hover:bg-gray-50/40 dark:hover:bg-gray-900/20 transition-colors duration-200">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400 font-semibold">
                                        {{ $loop->iteration }}
                                    </td>
                                    <!-- Unit info -->
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-bold text-gray-900 dark:text-gray-100">{{ $unit->label_name ?? $unit->asset_tag }}</div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">{{ $unit->laptopType->brand }} {{ $unit->laptopType->model_name }}</div>
                                        <div class="text-[10px] text-gray-400">S/N: {{ $unit->serial_number }} ({{ $unit->asset_tag }})</div>
                                    </td>
                                    
                                    <!-- Lost components flags -->
                                    <td class="px-6 py-4 whitespace-nowrap space-y-1">
                                        @if($item)
                                            @if($item->has_charger_checkout && !$item->has_charger_checkin)
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300">
                                                    Charger Hilang ({{ $unit->laptopType->charger_connector }})
                                                </span>
                                            @endif
                                            @if($item->has_bag_checkout && !$item->has_bag_checkin)
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300">
                                                    Tas Laptop Hilang
                                                </span>
                                            @endif
                                        @else
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300">
                                                Incomplete Aset (Tanpa detail log)
                                            </span>
                                        @endif
                                    </td>

                                    <!-- Last Loan Info -->
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($item && $item->loan)
                                            <div class="text-sm font-bold text-gray-900 dark:text-gray-100">{{ $item->loan->borrower_name }}</div>
                                            <div class="text-xs text-gray-500 dark:text-gray-400">{{ $item->loan->department }}</div>
                                            <div class="text-[10px] text-gray-400 truncate max-w-[180px]">{{ $item->loan->activity_type }} - {{ $item->loan->event_name }}</div>
                                        @else
                                            <span class="text-xs text-gray-400">-</span>
                                        @endif
                                    </td>

                                    <!-- Date Returned -->
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 dark:text-gray-300">
                                        @if($item && $item->loan && $item->loan->actual_return_date)
                                            {{ $item->loan->actual_return_date->format('d M Y, H:i') }}
                                        @else
                                            <span class="text-xs text-gray-400">-</span>
                                        @endif
                                    </td>

                                    <!-- Resolve Action -->
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <button @click="
                                            Swal.fire({
                                                title: 'Apakah kelengkapan sudah kembali?',
                                                text: 'Status unit laptop ini akan dikembalikan menjadi Standby (Tersedia).',
                                                icon: 'question',
                                                showCancelButton: true,
                                                confirmButtonColor: '#10b981',
                                                cancelButtonColor: '#3b82f6',
                                                confirmButtonText: 'Ya, lengkapi!',
                                                cancelButtonText: 'Batal'
                                            }).then((result) => {
                                                if (result.isConfirmed) {
                                                    $wire.resolve({{ $unit->id }})
                                                }
                                            })
                                        " class="inline-flex items-center px-3 py-1.5 bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white text-xs font-semibold rounded-lg shadow-sm transition-all duration-200">
                                            Lengkapi Kembali Aset
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-10 text-center text-sm text-gray-500 dark:text-gray-400">
                                        Hebat! Seluruh aset laptop & kelengkapannya saat ini lengkap. Tidak ada charger/tas yang hilang.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
