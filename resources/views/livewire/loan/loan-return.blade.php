<div>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <h2 class="font-extrabold text-2xl text-slate-900 leading-tight flex items-center gap-2.5">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span>Proses Pengembalian Laptop & Verifikasi</span>
            </h2>
            <a href="{{ route('loans.list') }}" wire:navigate class="inline-flex items-center px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition-all w-fit">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                <span>Kembali ke Daftar Peminjaman</span>
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <form wire:submit.prevent="submit" class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <!-- Left: Loan Info Card -->
                <div class="lg:col-span-1 space-y-6">
                    <div class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-md p-6 rounded-3xl border border-gray-100 dark:border-gray-700/50 shadow-xl space-y-4">
                        <div class="border-b border-gray-100 dark:border-gray-700 pb-3">
                            <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100 font-semibold">Ringkasan Peminjaman</h3>
                            <p class="text-xs text-gray-500">Detail transaksi peminjaman aktif</p>
                        </div>

                        <div class="space-y-3 text-sm">
                            <div>
                                <span class="block text-xs font-semibold text-gray-400 uppercase">Nama Peminjam</span>
                                <span class="font-bold text-gray-900 dark:text-gray-100">{{ $loan->borrower_name }}</span>
                            </div>

                            <div>
                                <span class="block text-xs font-semibold text-gray-400 uppercase">Fakultas / Unit</span>
                                <span class="text-gray-700 dark:text-gray-300">{{ $loan->department }}</span>
                            </div>

                            <div>
                                <span class="block text-xs font-semibold text-gray-400 uppercase">Kategori & Nama Event</span>
                                <span class="text-gray-700 dark:text-gray-300 font-semibold">{{ $loan->activity_type }}</span>
                                <span class="block text-xs text-gray-500">{{ $loan->event_name }}</span>
                            </div>

                            <div class="grid grid-cols-2 gap-2 pt-2 border-t border-gray-100 dark:border-gray-700">
                                <div>
                                    <span class="block text-xs font-semibold text-gray-400 uppercase">Tgl Pinjam</span>
                                    <span class="text-xs font-bold text-gray-900 dark:text-gray-100">{{ $loan->start_date->format('d M Y, H:i') }}</span>
                                </div>
                                <div>
                                    <span class="block text-xs font-semibold text-gray-400 uppercase">Estimasi Kembali</span>
                                    <span class="text-xs font-bold text-gray-900 dark:text-gray-100">{{ $loan->expected_return_date->format('d M Y, H:i') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Check-in Checklist Card -->
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-md p-6 rounded-3xl border border-gray-100 dark:border-gray-700/50 shadow-xl space-y-6">
                        <div class="border-b border-gray-100 dark:border-gray-700 pb-3 flex justify-between items-center">
                            <div>
                                <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100">Verifikasi Kelengkapan Aset</h3>
                                <p class="text-xs text-gray-500">Ceklis kondisi barang saat kembali</p>
                            </div>
                            <div class="max-w-[200px]">
                                <label for="actual_return_date" class="block text-[10px] font-bold text-gray-400 uppercase">Tanggal Kembali</label>
                                <input wire:model="actual_return_date" type="datetime-local" id="actual_return_date" class="mt-1 block w-full rounded-xl bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 text-gray-900 dark:text-gray-100 py-1.5 px-3 text-xs" />
                            </div>
                        </div>

                        <div class="space-y-6 divide-y divide-gray-100 dark:divide-gray-700">
                            @foreach($loan->loanItems as $item)
                                <div class="pt-6 first:pt-0 space-y-3">
                                    <div class="flex justify-between items-center">
                                        <h4 class="font-bold text-blue-600 dark:text-blue-400 text-sm">
                                            {{ $item->laptopUnit->label_name ? $item->laptopUnit->label_name . ' - ' : '' }}{{ $item->laptopUnit->laptopType->brand }} {{ $item->laptopUnit->laptopType->model_name }} ({{ $item->laptopUnit->asset_tag }})
                                        </h4>
                                        <div class="text-xs text-gray-400">
                                            S/N: {{ $item->laptopUnit->serial_number }}
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <!-- Checklist boxes -->
                                        <div class="space-y-3">
                                            <!-- Charger Check -->
                                            <div class="flex items-start">
                                                <div class="flex items-center h-5">
                                                    <input type="checkbox" wire:model="checkinItems.{{ $item->id }}.charger" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500 h-4 w-4" />
                                                </div>
                                                <div class="ms-3 text-sm">
                                                    <label class="font-semibold text-gray-700 dark:text-gray-300">Charger Kembali Ada</label>
                                                    <p class="text-xs text-gray-500">
                                                        Konektor: {{ $item->laptopUnit->laptopType->charger_connector }} ({{ $item->laptopUnit->laptopType->charger_wattage }}W)
                                                    </p>
                                                    @if($item->has_charger_checkout && !$checkinItems[$item->id]['charger'])
                                                        <span class="inline-block mt-1 px-2 py-0.5 text-[10px] font-bold bg-red-100 text-red-800 rounded dark:bg-red-900/30 dark:text-red-300">
                                                            CHARGER HILANG / TERTUKAR!
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>

                                            <!-- Bag Check -->
                                            <div class="flex items-start">
                                                <div class="flex items-center h-5">
                                                    <input type="checkbox" wire:model="checkinItems.{{ $item->id }}.bag" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500 h-4 w-4" />
                                                </div>
                                                <div class="ms-3 text-sm">
                                                    <label class="font-semibold text-gray-700 dark:text-gray-300">Tas Laptop Kembali Ada</label>
                                                    <p class="text-xs text-gray-500">Bawaan unit laptop</p>
                                                    @if($item->has_bag_checkout && !$checkinItems[$item->id]['bag'])
                                                        <span class="inline-block mt-1 px-2 py-0.5 text-[10px] font-bold bg-red-100 text-red-800 rounded dark:bg-red-900/30 dark:text-red-300">
                                                            TAS LAPTOP HILANG!
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Return Notes -->
                                        <div>
                                            <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400">Catatan Kondisi Pengembalian</label>
                                            <textarea wire:model="checkinItems.{{ $item->id }}.notes" rows="2" placeholder="Ketik kondisi laptop (misal: mulus, baterai habis, dsb)" class="mt-1 block w-full rounded-xl bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 py-2 px-3 text-xs"></textarea>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Form Actions -->
                        <div class="border-t border-gray-100 dark:border-gray-700 pt-6 flex justify-end space-x-3">
                            <a href="{{ route('loans.list') }}" wire:navigate class="px-5 py-2.5 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-gray-700 dark:text-gray-300 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700 font-semibold text-sm transition-all duration-200">
                                Batal
                            </a>
                            <button type="submit" class="px-5 py-2.5 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white rounded-xl shadow-md font-bold text-sm transition-all duration-200">
                                Simpan & Selesaikan Peminjaman
                            </button>
                        </div>
                    </div>
                </div>
                
            </form>
        </div>
    </div>
</div>
