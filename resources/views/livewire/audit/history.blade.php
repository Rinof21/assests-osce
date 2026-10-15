<div>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-4">
            <h2 class="font-extrabold text-xl sm:text-2xl text-slate-900 dark:text-slate-100 leading-tight flex items-center gap-2.5">
                <svg class="w-6 h-6 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <span>Audit Trail & Riwayat Penggunaan</span>
            </h2>
            <span class="text-xs font-semibold text-slate-500 dark:text-slate-300 bg-slate-100 dark:bg-slate-700/60 px-3 py-1.5 rounded-full border border-slate-200 dark:border-slate-600 w-fit">
                Log Historis Transaksi Unit
            </span>
        </div>
    </x-slot>

    <div class="py-6 sm:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            
            <!-- Selector Unit Laptop -->
            <div class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-md overflow-hidden shadow-xl rounded-2xl p-4 sm:p-6 border border-gray-100 dark:border-gray-700/50">
                <div class="max-w-md">
                    <label for="selectedUnitId" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">Pilih Unit Laptop untuk Diaudit</label>
                    <select wire:model.live="selectedUnitId" id="selectedUnitId" class="mt-1 block w-full rounded-xl bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 py-2.5 px-4 text-sm">
                        <option value="">-- Pilih Tag Aset / Laptop --</option>
                        @foreach($units as $unit)
                            <option value="{{ $unit->id }}">{{ $unit->asset_tag }} - {{ $unit->label_name ? $unit->label_name . ' (' . $unit->laptopType->brand . ' ' . $unit->laptopType->model_name . ')' : $unit->laptopType->brand . ' ' . $unit->laptopType->model_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            @if($selectedUnit)
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 lg:gap-8">
                    
                    <!-- Left: Unit Detail Details -->
                    <div class="lg:col-span-1 space-y-6">
                        <div class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-md p-4 sm:p-6 rounded-2xl border border-gray-100 dark:border-gray-700/50 shadow-xl space-y-4">
                            <div class="border-b border-gray-100 dark:border-gray-700 pb-3">
                                <h3 class="text-base sm:text-lg font-bold text-gray-900 dark:text-gray-100">Informasi Unit</h3>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Spesifikasi dan status saat ini</p>
                            </div>

                            <div class="space-y-3 text-sm">
                                <div>
                                    <span class="block text-xs font-semibold text-gray-400 uppercase">Tag Aset</span>
                                    <span class="font-black text-blue-600 dark:text-blue-400 text-lg">{{ $selectedUnit->asset_tag }}</span>
                                </div>

                                @if($selectedUnit->label_name)
                                <div>
                                    <span class="block text-xs font-semibold text-gray-400 uppercase">Nama Label</span>
                                    <span class="font-bold text-gray-900 dark:text-gray-100">{{ $selectedUnit->label_name }}</span>
                                </div>
                                @endif

                                <div>
                                    <span class="block text-xs font-semibold text-gray-400 uppercase">Model / Seri</span>
                                    <span class="font-bold text-gray-900 dark:text-gray-100">{{ $selectedUnit->brand }} {{ $selectedUnit->model_name }} ({{ $selectedUnit->year }})</span>
                                </div>

                                <div>
                                    <span class="block text-xs font-semibold text-gray-400 uppercase">Nomor Seri (S/N)</span>
                                    <span class="text-gray-700 dark:text-gray-300 font-mono">{{ $selectedUnit->serial_number }}</span>
                                </div>

                                <div>
                                    <span class="block text-xs font-semibold text-gray-400 uppercase">Spesifikasi</span>
                                    <span class="text-gray-600 dark:text-gray-400 text-xs">{{ $selectedUnit->default_specs ?? '-' }}</span>
                                </div>

                                <div>
                                    <span class="block text-xs font-semibold text-gray-400 uppercase">Port Charger</span>
                                    <span class="text-gray-700 dark:text-gray-300">{{ $selectedUnit->charger_connector }} ({{ $selectedUnit->charger_wattage }}W)</span>
                                </div>

                                <div class="pt-2 border-t border-gray-100 dark:border-gray-700">
                                    <span class="block text-xs font-semibold text-gray-400 uppercase mb-1">Status Sekarang</span>
                                    @switch($selectedUnit->status)
                                        @case('Standby')
                                            <span class="inline-block px-2.5 py-1 text-xs font-bold rounded-full bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300">
                                                Standby (Tersedia)
                                            </span>
                                            @break
                                        @case('Dipinjam - OSCE')
                                            <span class="inline-block px-2.5 py-1 text-xs font-bold rounded-full bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300">
                                                Dipinjam - Ujian OSCE
                                            </span>
                                            @break
                                        @case('Dipinjam - Tendik')
                                            <span class="inline-block px-2.5 py-1 text-xs font-bold rounded-full bg-indigo-100 text-indigo-800 dark:bg-indigo-900/30 dark:text-indigo-300">
                                                Dipinjam - Tendik
                                            </span>
                                            @break
                                        @case('In Maintenance')
                                            <span class="inline-block px-2.5 py-1 text-xs font-bold rounded-full bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300">
                                                In Maintenance
                                            </span>
                                            @break
                                        @case('Incomplete')
                                            <span class="inline-block px-2.5 py-1 text-xs font-bold rounded-full bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300">
                                                Incomplete (Kelhilangan)
                                            </span>
                                            @break
                                        @default
                                            <span class="inline-block px-2.5 py-1 text-xs font-bold rounded-full bg-gray-100 text-gray-800 dark:bg-gray-900/30 dark:text-gray-300">
                                                {{ $selectedUnit->status }}
                                            </span>
                                    @endswitch
                                </div>

                                <div class="pt-2">
                                    <span class="block text-xs font-semibold text-gray-400 uppercase">Catatan Kondisi Terakhir</span>
                                    <p class="text-xs text-gray-700 dark:text-gray-300 mt-1 italic">{{ $selectedUnit->condition_notes ?? '-' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right: History Timeline Audit Trail -->
                    <div class="lg:col-span-2 space-y-6">
                        <div class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-md p-4 sm:p-6 rounded-2xl border border-gray-100 dark:border-gray-700/50 shadow-xl space-y-6 min-h-[480px]">
                            <div class="border-b border-gray-100 dark:border-gray-700 pb-3">
                                <h3 class="text-base sm:text-lg font-bold text-gray-900 dark:text-gray-100">Timeline Riwayat Penggunaan</h3>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Menelusuri riwayat serah terima per unit secara kronologis</p>
                            </div>

                            <div class="relative border-l border-gray-200 dark:border-gray-700 ms-3 sm:ms-4 space-y-6 sm:space-y-8">
                                @forelse($historyItems as $item)
                                    @php
                                        $loan = $item->loan;
                                    @endphp
                                    @if($loan)
                                        <!-- Timeline Item: Return -->
                                        @if($loan->actual_return_date)
                                            <div class="mb-6 sm:mb-8 last:mb-0 relative ps-5 sm:ps-6">
                                                <span class="absolute -left-[10px] sm:-left-[11px] top-1 flex items-center justify-center w-5 h-5 bg-green-500 text-white rounded-full ring-4 ring-white dark:ring-gray-800 text-[10px]">
                                                    ✓
                                                </span>
                                                <div class="space-y-1">
                                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-0.5 sm:gap-2">
                                                        <h4 class="font-bold text-sm text-gray-900 dark:text-gray-100">
                                                            Laptop Dikembalikan (Check-in)
                                                        </h4>
                                                        <span class="text-xs text-gray-400 font-semibold">
                                                            {{ $loan->actual_return_date->format('d M Y, H:i') }}
                                                        </span>
                                                    </div>
                                                    <p class="text-xs text-gray-600 dark:text-gray-300">
                                                        Dikembalikan oleh <strong>{{ $loan->borrower_name }}</strong> ({{ $loan->department }}) 
                                                    </p>
                                                    <div class="flex flex-wrap gap-2.5 sm:gap-4 text-xs font-semibold pt-1 text-gray-500">
                                                        <span class="flex items-center">
                                                            Charger: {!! $item->has_charger_checkin ? '<span class="text-green-500">ADA</span>' : '<span class="text-red-500">TIDAK ADA / HILANG</span>' !!}
                                                        </span>
                                                        <span class="flex items-center">
                                                            Tas: {!! $item->has_bag_checkin ? '<span class="text-green-500">ADA</span>' : '<span class="text-red-500">TIDAK ADA</span>' !!}
                                                        </span>
                                                    </div>
                                                    @if($item->checkin_notes)
                                                        <p class="text-xs text-gray-500 italic bg-gray-50 dark:bg-gray-900/50 p-2 rounded-xl border border-gray-100 dark:border-gray-800">
                                                            Catatan: {{ $item->checkin_notes }}
                                                        </p>
                                                    @endif
                                                </div>
                                            </div>
                                        @endif

                                        <!-- Timeline Item: Checkout -->
                                        <div class="mb-6 sm:mb-8 last:mb-0 relative ps-5 sm:ps-6">
                                            <span class="absolute -left-[10px] sm:-left-[11px] top-1 flex items-center justify-center w-5 h-5 bg-blue-500 text-white rounded-full ring-4 ring-white dark:ring-gray-800 text-[10px]">
                                                ↑
                                            </span>
                                            <div class="space-y-1">
                                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-0.5 sm:gap-2">
                                                    <h4 class="font-bold text-sm text-gray-900 dark:text-gray-100">
                                                        Laptop Keluar (Check-out)
                                                    </h4>
                                                    <span class="text-xs text-gray-400 font-semibold">
                                                        {{ $loan->start_date->format('d M Y, H:i') }}
                                                    </span>
                                                </div>
                                                <p class="text-xs text-gray-600 dark:text-gray-300">
                                                    Dipinjam oleh <strong>{{ $loan->borrower_name }}</strong> ({{ $loan->department }})
                                                </p>
                                                <p class="text-xs text-gray-500">
                                                    Kegiatan: <strong>{{ $loan->activity_type }}</strong> - {{ $loan->event_name }}
                                                </p>
                                                <div class="flex flex-wrap gap-2.5 sm:gap-4 text-xs font-semibold pt-1 text-gray-500">
                                                    <span class="flex items-center">
                                                        Charger Keluar: {!! $item->has_charger_checkout ? '<span class="text-green-500">ADA</span>' : '<span class="text-red-500 font-bold">TIDAK ADA</span>' !!}
                                                    </span>
                                                    <span class="flex items-center">
                                                        Tas Keluar: {!! $item->has_bag_checkout ? '<span class="text-green-500">ADA</span>' : '<span class="text-red-500 font-bold">TIDAK ADA</span>' !!}
                                                    </span>
                                                </div>
                                                @if($item->checkout_notes)
                                                    <p class="text-xs text-gray-500 italic bg-gray-50 dark:bg-gray-900/50 p-2 rounded-xl border border-gray-100 dark:border-gray-800">
                                                        Catatan: {{ $item->checkout_notes }}
                                                    </p>
                                                @endif
                                            </div>
                                        </div>
                                    @endif
                                @empty
                                    <p class="text-center text-xs text-gray-500 dark:text-gray-400 py-10">Unit laptop belum pernah dipinjam.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>

                </div>
            @else
                <div class="p-10 text-center text-sm text-gray-500 dark:text-gray-400 bg-white dark:bg-gray-800/80 rounded-2xl border">
                    Silakan pilih unit laptop terlebih dahulu untuk melihat timeline audit trail.
                </div>
            @endif
        </div>
    </div>
</div>
