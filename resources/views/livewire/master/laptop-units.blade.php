<div>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-100 leading-tight">
            {{ __('Daftar Aset Laptop') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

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

            {{-- ─── BREADCRUMB / PAGE HEADER ─── --}}
            <div class="flex items-center space-x-3 bg-white/60 dark:bg-gray-800/60 backdrop-blur p-4 sm:rounded-2xl border border-gray-100 dark:border-gray-700/50 shadow-sm">
                @if($viewMode === 'units')
                    <button wire:click="backToTypes" class="inline-flex items-center px-3.5 py-2 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-gray-700 dark:text-gray-300 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700 font-semibold text-sm transition-all duration-200 shadow-sm">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Kembali
                    </button>
                    <div class="h-6 w-px bg-gray-300 dark:bg-gray-700"></div>
                @endif
                <h3 class="text-xl font-bold text-gray-800 dark:text-gray-200">
                    @if($viewMode === 'types')
                        Daftar Jenis Aset Laptop
                    @else
                        Unit Laptop:
                        <span class="text-blue-600 dark:text-blue-400 font-extrabold">{{ $selectedTypeName }}</span>
                    @endif
                </h3>
            </div>

            {{-- ─── TOOLBAR: SEARCH + FILTER + ACTION BUTTON ─── --}}
            <div class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-md overflow-hidden shadow-xl sm:rounded-2xl p-6 border border-gray-100 dark:border-gray-700/50 flex flex-col md:flex-row gap-4 justify-between items-stretch md:items-center">
                <div class="relative flex-1 max-w-md w-full">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                        <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </span>
                    <input wire:model.live.debounce.300ms="search" type="text"
                        placeholder="{{ $viewMode === 'types' ? 'Cari merk, model, spesifikasi...' : 'Cari tag, serial, label, catatan...' }}"
                        class="pl-10 pr-4 py-2.5 w-full bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-xl text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300" />
                </div>

                <div class="flex flex-col sm:flex-row gap-3 w-full md:w-auto">
                    @if($viewMode === 'units')
                        <select wire:model.live="statusFilter" class="bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-xl text-gray-900 dark:text-gray-100 py-2.5 pl-4 pr-10 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm w-full">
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
                            <button wire:click="createType" id="btn-tambah-jenis" class="inline-flex items-center px-4 py-2.5 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white text-sm font-semibold rounded-xl shadow-md hover:shadow-lg transition-all duration-300 transform hover:-translate-y-0.5 justify-center whitespace-nowrap">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                                Tambah Jenis
                            </button>
                        @else
                            <button wire:click="createUnit" id="btn-tambah-unit" class="inline-flex items-center px-4 py-2.5 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white text-sm font-semibold rounded-xl shadow-md hover:shadow-lg transition-all duration-300 transform hover:-translate-y-0.5 justify-center whitespace-nowrap">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                                Tambah Unit
                            </button>
                        @endif
                    @endif
                </div>
            </div>

            {{-- ═══════════════════════════════════════════════ --}}
            {{-- VIEW MODE: TYPES                                --}}
            {{-- ═══════════════════════════════════════════════ --}}
            @if($viewMode === 'types')
                <div class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-md overflow-hidden shadow-xl sm:rounded-2xl border border-gray-100 dark:border-gray-700/50">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50/50 dark:bg-gray-900/50">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">No.</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Merk</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Nama Seri / Model</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Tahun</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Spesifikasi Default</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Charger</th>
                                    <th class="px-6 py-4 text-center text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Jumlah Unit</th>
                                    <th class="px-6 py-4 text-center text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Jumlah Charger</th>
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
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900 dark:text-gray-100">{{ $type->model_name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">{{ $type->year }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-300 max-w-xs truncate">{{ $type->default_specs ?? '-' }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 dark:text-gray-300">{{ $type->charger_connector }} ({{ $type->charger_wattage }}W)</td>
                                        <td class="px-6 py-4 text-center text-sm font-bold text-gray-800 dark:text-gray-200">
                                            {{ $type->laptop_units_count }}
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            @php $missing = $type->laptop_units_count - $type->charger_count; @endphp
                                            <span class="text-sm font-bold {{ $missing > 0 ? 'text-red-600 dark:text-red-400' : 'text-gray-800 dark:text-gray-200' }}">
                                                {{ $type->charger_count }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-3">
                                            <button wire:click="selectType({{ $type->id }})" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 font-semibold transition-colors duration-200">
                                                Lihat Unit
                                            </button>
                                            @if(auth()->user()->hasRole(['Super Admin', 'Staff IT']))
                                                <button wire:click="editType({{ $type->id }})" class="text-amber-600 hover:text-amber-900 dark:text-amber-400 font-semibold transition-colors duration-200">
                                                    Edit
                                                </button>
                                            @endif
                                            @if(auth()->user()->hasRole('Super Admin'))
                                                <button @click="Swal.fire({
                                                    title: 'Hapus Jenis Laptop?',
                                                    text: 'Semua unit yang terdaftar pada jenis ini akan ikut terhapus!',
                                                    icon: 'warning',
                                                    showCancelButton: true,
                                                    confirmButtonColor: '#ef4444',
                                                    cancelButtonColor: '#6b7280',
                                                    confirmButtonText: 'Ya, hapus!',
                                                    cancelButtonText: 'Batal'
                                                }).then((result) => { if (result.isConfirmed) { $wire.deleteType({{ $type->id }}) } })"
                                                    class="text-red-600 hover:text-red-900 dark:text-red-400 font-semibold transition-colors duration-200">
                                                    Hapus
                                                </button>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="px-6 py-12 text-center text-sm text-gray-500 dark:text-gray-400">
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
                    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-blue-950/30 dark:to-indigo-950/30 border border-blue-100 dark:border-blue-900/50 rounded-2xl px-6 py-4 flex flex-wrap gap-6 items-center shadow-sm">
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

                <div class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-md overflow-hidden shadow-xl sm:rounded-2xl border border-gray-100 dark:border-gray-700/50">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50/50 dark:bg-gray-900/50">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">No.</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Aset Tag</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Nama Label</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Nomor Seri (S/N)</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Charger</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Kondisi & Catatan</th>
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
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                            <button wire:click="showQrModal({{ $unit->id }})" class="text-blue-600 hover:text-blue-950 dark:text-blue-400 font-semibold transition-colors duration-200">QR Code</button>
                                            @if(auth()->user()->hasRole(['Super Admin', 'Staff IT']))
                                                <button wire:click="editUnit({{ $unit->id }})" class="text-indigo-600 hover:text-indigo-950 dark:text-indigo-400 font-semibold transition-colors duration-200">Edit</button>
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
                                                    class="text-red-600 hover:text-red-950 dark:text-red-400 font-semibold transition-colors duration-200">Hapus</button>
                                            @endif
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
    {{-- MODAL: TAMBAH / EDIT JENIS LAPTOP                    --}}
    {{-- ══════════════════════════════════════════════════════ --}}
    @if($isTypeModalOpen)
        <div class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto" role="dialog" aria-modal="true">
            <div class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm"></div>
            <div class="bg-white dark:bg-gray-800 rounded-2xl overflow-hidden shadow-2xl sm:my-8 sm:max-w-xl sm:w-full border border-gray-100 dark:border-gray-700 z-10 relative">
                <div class="px-6 py-4 bg-gray-50 dark:bg-gray-900/50 border-b border-gray-100 dark:border-gray-700 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100">
                        {{ $typeId ? 'Edit Jenis Laptop' : 'Tambah Jenis Laptop Baru' }}
                    </h3>
                    <button wire:click="closeTypeModal" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form wire:submit.prevent="storeType">
                    <div class="px-6 py-6 space-y-4 max-h-[70vh] overflow-y-auto">

                        {{-- Brand & Model --}}
                        <div class="grid grid-cols-2 gap-4">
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
                        <div class="grid grid-cols-3 gap-4 border-t border-gray-100 dark:border-gray-700 pt-4">
                            <div class="col-span-2">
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

                    <div class="px-6 py-4 bg-gray-50 dark:bg-gray-900/50 border-t border-gray-100 dark:border-gray-700 flex justify-end space-x-3">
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
        <div class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto" role="dialog" aria-modal="true">
            <div class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm"></div>
            <div class="bg-white dark:bg-gray-800 rounded-2xl overflow-hidden shadow-2xl sm:my-8 sm:max-w-lg sm:w-full border border-gray-100 dark:border-gray-700 z-10 relative">
                <div class="px-6 py-4 bg-emerald-50 dark:bg-emerald-950/30 border-b border-emerald-100 dark:border-emerald-900/50 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100">
                        {{ $unitId ? 'Edit Unit Laptop' : 'Tambah Unit Laptop' }}
                    </h3>
                    <button wire:click="closeUnitModal" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form wire:submit.prevent="storeUnit">
                    <div class="px-6 py-6 space-y-4 max-h-[70vh] overflow-y-auto">

                        {{-- Label & Asset Tag --}}
                        <div class="grid grid-cols-2 gap-4">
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
                        <div class="grid grid-cols-3 gap-4 border-t border-gray-100 dark:border-gray-700 pt-4">
                            <div class="flex flex-col justify-start">
                                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300">Charger</label>
                                <label class="mt-3 inline-flex items-center cursor-pointer">
                                    <input type="checkbox" wire:model="unit_has_charger" class="rounded border-gray-300 text-emerald-600 focus:ring-emerald-500 h-4 w-4" />
                                    <span class="ms-2 text-sm text-gray-700 dark:text-gray-300 font-medium">Ada / Tersedia</span>
                                </label>
                                @error('unit_has_charger') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                            <div>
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

                    <div class="px-6 py-4 bg-gray-50 dark:bg-gray-900/50 border-t border-gray-100 dark:border-gray-700 flex justify-end space-x-3">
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
        <div class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto" role="dialog" aria-modal="true">
            <div class="fixed inset-0 bg-gray-900/70 backdrop-blur-sm"></div>
            <div class="bg-white dark:bg-gray-800 rounded-2xl overflow-hidden shadow-2xl sm:my-8 sm:max-w-xl sm:w-full border border-gray-100 dark:border-gray-700 z-10 relative">
                <div class="px-6 py-4 bg-gray-50 dark:bg-gray-900/50 border-b border-gray-100 dark:border-gray-700 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100">Print QR Code Asset — {{ $qrAssetTag }}</h3>
                    <button wire:click="closeQrModal" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <div class="p-6 space-y-6">
                    <div id="qr-print-area" class="grid grid-cols-2 gap-6 p-4 bg-white rounded-xl border border-gray-200">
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

                <div class="px-6 py-4 bg-gray-50 dark:bg-gray-900/50 border-t border-gray-100 dark:border-gray-700 flex justify-end space-x-3">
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
