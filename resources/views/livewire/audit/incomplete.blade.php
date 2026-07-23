<div>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-100 leading-tight">
            {{ __('Lacak Charger Hilang / Aksesoris Tertukar') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session()->has('message'))
                <div class="p-4 mb-4 text-sm text-green-800 rounded-xl bg-green-50 dark:bg-gray-800 dark:text-green-400 border border-green-200 dark:border-green-800 shadow-sm" role="alert">
                    <span class="font-semibold">{{ session('message') }}</span>
                </div>
            @endif

            @if (session()->has('error'))
                <div class="p-4 mb-4 text-sm text-red-800 rounded-xl bg-red-50 dark:bg-gray-800 dark:text-red-400 border border-red-200 dark:border-red-800 shadow-sm" role="alert">
                    <span class="font-semibold">{{ session('error') }}</span>
                </div>
            @endif

            <div class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-md overflow-hidden shadow-xl sm:rounded-2xl p-6 border border-gray-100 dark:border-gray-700/50 space-y-4">
                <div class="border-b border-gray-100 dark:border-gray-700 pb-3">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100">Daftar Aset Hilang / Incomplete</h3>
                    <p class="text-xs text-gray-500">Menampilkan seluruh laptop yang belum dikembalikan kelengkapannya beserta penanggung jawab terakhir.</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50/50 dark:bg-gray-900/50">
                            <tr>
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
                                    <!-- Unit info -->
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-bold text-gray-900 dark:text-gray-100">{{ $unit->asset_tag }}</div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">{{ $unit->laptopModel->brand }} {{ $unit->laptopModel->model_name }}</div>
                                        <div class="text-[10px] text-gray-400">S/N: {{ $unit->serial_number }}</div>
                                    </td>
                                    
                                    <!-- Lost components flags -->
                                    <td class="px-6 py-4 whitespace-nowrap space-y-1">
                                        @if($item)
                                            @if($item->has_charger_checkout && !$item->has_charger_checkin)
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300">
                                                    Charger Hilang ({{ $unit->chargerType->connector_name }})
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
                                        <button wire:click="resolve({{ $unit->id }})" wire:confirm="Apakah charger / tas laptop ini sudah diganti atau ditemukan kembali?" class="inline-flex items-center px-3 py-1.5 bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white text-xs font-semibold rounded-lg shadow-sm transition-all duration-200">
                                            Lengkapi Kembali Aset
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-10 text-center text-sm text-gray-500 dark:text-gray-400">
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
