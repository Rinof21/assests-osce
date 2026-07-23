<div>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-100 leading-tight">
            {{ __('Daftar Unit Aset Laptop') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session()->has('message'))
                <div class="p-4 mb-4 text-sm text-green-800 rounded-xl bg-green-50 dark:bg-gray-800 dark:text-green-400 border border-green-200 dark:border-green-800 shadow-sm transition-all duration-300" role="alert">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="font-semibold">{{ session('message') }}</span>
                    </div>
                </div>
            @endif

            @if (session()->has('error'))
                <div class="p-4 mb-4 text-sm text-red-800 rounded-xl bg-red-50 dark:bg-gray-800 dark:text-red-400 border border-red-200 dark:border-red-800 shadow-sm transition-all duration-300" role="alert">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="font-semibold">{{ session('error') }}</span>
                    </div>
                </div>
            @endif

            <!-- Search and Filter Controls -->
            <div class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-md overflow-hidden shadow-xl sm:rounded-2xl p-6 border border-gray-100 dark:border-gray-700/50 flex flex-col md:flex-row gap-4 justify-between items-stretch md:items-center">
                <div class="relative flex-1 max-w-md w-full">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                        <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </span>
                    <input wire:model.live.debounce.300ms="search" type="text" placeholder="Cari tag aset, nomor seri, merk, tipe charger..." class="pl-10 pr-4 py-2.5 w-full bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-xl text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300" />
                </div>

                <div class="flex flex-col sm:flex-row gap-3 w-full md:w-auto">
                    <select wire:model.live="statusFilter" class="bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-xl text-gray-900 dark:text-gray-100 py-2.5 pl-4 pr-10 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm w-full">
                        <option value="">Semua Status</option>
                        <option value="Standby">Standby (Tersedia)</option>
                        <option value="Dipinjam - OSCE">Dipinjam - OSCE</option>
                        <option value="Dipinjam - Tendik">Dipinjam - Tendik</option>
                        <option value="In Maintenance">Dalam Perbaikan</option>
                        <option value="Incomplete">Incomplete (Charger Hilang)</option>
                        <option value="Afkir / Rusak">Afkir / Rusak</option>
                    </select>

                    @if(auth()->user()->hasRole(['Super Admin', 'Staff IT']))
                        <button wire:click="create" class="inline-flex items-center px-4 py-2.5 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white text-sm font-semibold rounded-xl shadow-md hover:shadow-lg transition-all duration-300 transform hover:-translate-y-0.5 justify-center whitespace-nowrap">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            Tambah Unit
                        </button>
                    @endif
                </div>
            </div>

            <!-- Laptop Units Grid/Table -->
            <div class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-md overflow-hidden shadow-xl sm:rounded-2xl border border-gray-100 dark:border-gray-700/50">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50/50 dark:bg-gray-900/50">
                            <tr>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Aset Tag</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Model / Seri Laptop</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Tipe Charger</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Kondisi & Catatan</th>
                                <th scope="col" class="px-6 py-4 text-right text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                            @forelse($units as $unit)
                                <tr class="hover:bg-gray-50/40 dark:hover:bg-gray-900/20 transition-colors duration-200">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-blue-600 dark:text-blue-400">
                                        {{ $unit->asset_tag }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-semibold text-gray-900 dark:text-gray-100">
                                            {{ $unit->laptopModel->brand }} {{ $unit->laptopModel->model_name }}
                                        </div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">
                                            S/N: {{ $unit->serial_number }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 dark:text-gray-300">
                                        {{ $unit->chargerType->connector_name }} ({{ $unit->chargerType->wattage }}W)
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @switch($unit->status)
                                            @case('Standby')
                                                <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300">
                                                    Standby
                                                </span>
                                                @break
                                            @case('Dipinjam - OSCE')
                                                <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300">
                                                    Dipinjam - OSCE
                                                </span>
                                                @break
                                            @case('Dipinjam - Tendik')
                                                <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-indigo-100 text-indigo-800 dark:bg-indigo-900/30 dark:text-indigo-300">
                                                    Dipinjam - Tendik
                                                </span>
                                                @break
                                            @case('In Maintenance')
                                                <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300">
                                                    Maintenance
                                                </span>
                                                @break
                                            @case('Incomplete')
                                                <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300">
                                                    Incomplete
                                                </span>
                                                @break
                                            @default
                                                <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-gray-100 text-gray-800 dark:bg-gray-900/30 dark:text-gray-300">
                                                    {{ $unit->status }}
                                                </span>
                                        @endswitch
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-300 max-w-xs truncate">
                                        {{ $unit->condition_notes ?? '-' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                        <button wire:click="showQrModal({{ $unit->id }})" class="text-blue-600 hover:text-blue-950 dark:text-blue-400 dark:hover:text-blue-200 font-semibold transition-colors duration-200">
                                            QR Code
                                        </button>
                                        @if(auth()->user()->hasRole(['Super Admin', 'Staff IT']))
                                            <button wire:click="edit({{ $unit->id }})" class="text-indigo-600 hover:text-indigo-950 dark:text-indigo-400 dark:hover:text-indigo-200 font-semibold transition-colors duration-200">
                                                Edit
                                            </button>
                                        @endif
                                        @if(auth()->user()->hasRole('Super Admin'))
                                            <button wire:click="delete({{ $unit->id }})" wire:confirm="Apakah Anda yakin ingin menghapus unit laptop ini dari aset?" class="text-red-600 hover:text-red-950 dark:text-red-400 dark:hover:text-red-200 font-semibold transition-colors duration-200">
                                                Hapus
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-10 text-center text-sm text-gray-500 dark:text-gray-400">
                                        Tidak ada data unit laptop ditemukan.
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
        </div>
    </div>

    <!-- Edit/Add Modal Form -->
    @if($isModalOpen)
        <div class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="fixed inset-0 bg-gray-900/60 dark:bg-gray-950/80 backdrop-blur-sm transition-opacity"></div>

            <div class="bg-white dark:bg-gray-800 rounded-2xl overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:max-w-lg sm:w-full border border-gray-100 dark:border-gray-700 z-10">
                <div class="px-6 py-4 bg-gray-50 dark:bg-gray-900/50 border-b border-gray-100 dark:border-gray-700 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100" id="modal-title">
                        {{ $unitId ? 'Edit Unit Laptop' : 'Tambah Unit Laptop Baru' }}
                    </h3>
                    <button wire:click="closeModal" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <form wire:submit.prevent="store">
                    <div class="px-6 py-6 space-y-4">
                        <div>
                            <label for="laptop_model_id" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">Pilih Seri Laptop</label>
                            <select wire:model="laptop_model_id" id="laptop_model_id" class="mt-1 block w-full rounded-xl bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 py-2.5 px-4 text-sm">
                                <option value="">-- Pilih Model / Seri --</option>
                                @foreach($models as $model)
                                    <option value="{{ $model->id }}">{{ $model->brand }} {{ $model->model_name }} ({{ $model->year }})</option>
                                @endforeach
                            </select>
                            @error('laptop_model_id') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label for="charger_type_id" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">Pilih Tipe Charger</label>
                            <select wire:model="charger_type_id" id="charger_type_id" class="mt-1 block w-full rounded-xl bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 py-2.5 px-4 text-sm">
                                <option value="">-- Pilih Konektor Charger --</option>
                                @foreach($chargers as $charger)
                                    <option value="{{ $charger->id }}">{{ $charger->connector_name }} ({{ $charger->wattage }}W)</option>
                                @endforeach
                            </select>
                            @error('charger_type_id') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="asset_tag" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">Tag Aset (Asset Tag)</label>
                                <input wire:model="asset_tag" type="text" id="asset_tag" placeholder="LTP-2019-001" class="mt-1 block w-full rounded-xl bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 py-2.5 px-4 text-sm" />
                                @error('asset_tag') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label for="serial_number" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">Nomor Seri (S/N)</label>
                                <input wire:model="serial_number" type="text" id="serial_number" placeholder="SN-TRV-XYZ" class="mt-1 block w-full rounded-xl bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 py-2.5 px-4 text-sm" />
                                @error('serial_number') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div>
                            <label for="status" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">Status Unit</label>
                            <select wire:model="status" id="status" class="mt-1 block w-full rounded-xl bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 py-2.5 px-4 text-sm">
                                <option value="Standby">Standby (Tersedia di Gudang IT)</option>
                                <option value="Dipinjam - OSCE">Dipinjam - OSCE (Ujian)</option>
                                <option value="Dipinjam - Tendik">Dipinjam - Tendik (Fakultas)</option>
                                <option value="In Maintenance">In Maintenance (Service)</option>
                                <option value="Incomplete">Incomplete (Charger Hilang)</option>
                                <option value="Afkir / Rusak">Afkir / Rusak</option>
                            </select>
                            @error('status') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label for="condition_notes" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">Kondisi & Catatan Fisik</label>
                            <textarea wire:model="condition_notes" id="condition_notes" rows="3" placeholder="Contoh: Lecet pemakaian di casing bawah" class="mt-1 block w-full rounded-xl bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 py-2.5 px-4 text-sm"></textarea>
                            @error('condition_notes') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="px-6 py-4 bg-gray-50 dark:bg-gray-900/50 border-t border-gray-100 dark:border-gray-700 flex justify-end space-x-3">
                        <button type="button" wire:click="closeModal" class="px-4 py-2 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-gray-700 dark:text-gray-300 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700 font-semibold text-sm transition-all duration-200">
                            Batal
                        </button>
                        <button type="submit" class="px-4 py-2 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white rounded-xl shadow-md font-semibold text-sm transition-all duration-200">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- QR Code Preview Modal -->
    @if($isQrModalOpen)
        <div class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto" aria-labelledby="qr-modal-title" role="dialog" aria-modal="true">
            <div class="fixed inset-0 bg-gray-900/70 dark:bg-gray-950/90 backdrop-blur-sm transition-opacity"></div>

            <div class="bg-white dark:bg-gray-800 rounded-2xl overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:max-w-xl sm:w-full border border-gray-100 dark:border-gray-700 z-10">
                <div class="px-6 py-4 bg-gray-50 dark:bg-gray-900/50 border-b border-gray-100 dark:border-gray-700 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100" id="qr-modal-title">
                        Print QR Code Asset - {{ $qrAssetTag }}
                    </h3>
                    <button wire:click="closeQrModal" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <div class="p-6 space-y-6">
                    <div id="qr-print-area" class="grid grid-cols-2 gap-6 p-4 bg-white rounded-xl border border-gray-200">
                        <!-- Laptop QR -->
                        <div class="flex flex-col items-center p-4 border border-dashed border-gray-300 rounded-xl bg-gray-50 text-center">
                            <span class="text-xs font-bold text-gray-700 uppercase tracking-widest mb-2">QR LAPTOP</span>
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=140x140&data={{ $qrAssetTag }}-L" alt="QR Laptop" class="w-32 h-32 bg-white p-1 shadow-sm border rounded-lg" />
                            <div class="mt-2">
                                <p class="text-sm font-bold text-gray-900">{{ $qrAssetTag }}-L</p>
                                <p class="text-[10px] text-gray-500 font-medium truncate max-w-[160px]">{{ $qrModelName }}</p>
                            </div>
                        </div>

                        <!-- Charger QR -->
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
                        <svg class="w-5 h-5 mr-3 mt-0.5 text-blue-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div>
                            <p class="font-semibold mb-1">Panduan Pelabelan:</p>
                            <ul class="list-disc pl-4 space-y-1 text-xs">
                                <li>Tempelkan label <strong>-L</strong> pada permukaan bawah/belakang laptop.</li>
                                <li>Tempelkan label <strong>-C</strong> pada adapter/charger bawaan laptop tersebut.</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="px-6 py-4 bg-gray-50 dark:bg-gray-900/50 border-t border-gray-100 dark:border-gray-700 flex justify-end space-x-3">
                    <button type="button" wire:click="closeQrModal" class="px-4 py-2 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-gray-700 dark:text-gray-300 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700 font-semibold text-sm transition-all duration-200">
                        Tutup
                    </button>
                    <button onclick="printQrArea()" type="button" class="px-4 py-2 bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white rounded-xl shadow-md font-semibold text-sm transition-all duration-200 flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                        </svg>
                        Print Label QR
                    </button>
                </div>
            </div>
        </div>

        <script>
            function printQrArea() {
                var printContents = document.getElementById('qr-print-area').innerHTML;
                var originalContents = document.body.innerHTML;

                // Create a clean print page layout
                document.body.innerHTML = `
                    <html>
                    <head>
                        <title>Print Label QR</title>
                        <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
                        <style>
                            @media print {
                                body { background: white; padding: 20px; }
                                .no-print { display: none; }
                            }
                        </style>
                    </head>
                    <body>
                        <div class="flex justify-center items-center h-screen">
                            <div class="grid grid-cols-2 gap-10 p-10 bg-white border border-gray-400 rounded-xl" style="width: 600px;">
                                ${printContents}
                            </div>
                        </div>
                        <script>
                            window.onload = function() { window.print(); window.close(); }
                        <\/script>
                    </body>
                    </html>
                `;

                window.print();
                
                // Restore original contents
                document.body.innerHTML = originalContents;
                
                // Re-initialize Livewire/Alpine bindings if needed by reloading, or just standard reload
                window.location.reload();
            }
        </script>
    @endif
</div>
