<div>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <h2 class="font-extrabold text-2xl text-slate-900 leading-tight flex items-center gap-2.5">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
                <span>Form Serah Terima & Peminjaman Baru</span>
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
                
                <!-- Left: Form Fields (2 columns on lg) -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Borrower Card -->
                    <div class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-md p-6 rounded-3xl border border-gray-100 dark:border-gray-700/50 shadow-xl space-y-4">
                        <div class="border-b border-gray-100 dark:border-gray-700 pb-3">
                            <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100">Informasi Peminjam</h3>
                            <p class="text-xs text-gray-500">Siapa yang akan bertanggung jawab menggunakan unit laptop</p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @if(auth()->user()->hasRole('Tendik'))
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300">Nama Peminjam</label>
                                    <input type="text" value="{{ $borrower_name }}" disabled class="mt-1 block w-full rounded-xl bg-gray-100 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 text-gray-500 py-2.5 px-4 text-sm" />
                                </div>
                            @else
                                <div>
                                    <label for="borrower_id" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">Pilih Akun User (Opsional)</label>
                                    <select wire:model.live="borrower_id" id="borrower_id" class="mt-1 block w-full rounded-xl bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 py-2.5 px-4 text-sm">
                                        <option value="">-- Non-akun / Ketik Manual --</option>
                                        @foreach($users as $user)
                                            <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                                        @endforeach
                                    </select>
                                </div>
                            @endif

                            <div>
                                <label for="borrower_name" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 font-semibold">Nama Lengkap Peminjam</label>
                                <input wire:model="borrower_name" type="text" id="borrower_name" placeholder="Ketik nama lengkap peminjam" {{ auth()->user()->hasRole('Tendik') ? 'disabled' : '' }} class="mt-1 block w-full rounded-xl bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 py-2.5 px-4 text-sm" />
                                @error('borrower_name') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div>
                            <label for="department" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">Fakultas / Program Studi / Unit Kerja</label>
                            <input wire:model="department" type="text" id="department" placeholder="Contoh: Prodi Keperawatan, Bagian Keuangan, FKK" class="mt-1 block w-full rounded-xl bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 py-2.5 px-4 text-sm" />
                            @error('department') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Event Detail Card -->
                    <div class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-md p-6 rounded-3xl border border-gray-100 dark:border-gray-700/50 shadow-xl space-y-4">
                        <div class="border-b border-gray-100 dark:border-gray-700 pb-3">
                            <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100">Detail Kegiatan & Waktu</h3>
                            <p class="text-xs text-gray-500">Tujuan penggunaan laptop dan rentang waktu peminjaman</p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="activity_type" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 font-semibold">Kategori Kegiatan</label>
                                <select wire:model="activity_type" id="activity_type" class="mt-1 block w-full rounded-xl bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 py-2.5 px-4 text-sm">
                                    <optgroup label="1. Kegiatan Ujian & Akademik (OSCE)">
                                        <option value="OSCE Regular Semester">OSCE Regular Semester</option>
                                        <option value="OSCE Tryout / Retaker">OSCE Tryout / Retaker</option>
                                        <option value="Briefing Pengawas & Karantina Soal">Briefing Pengawas & Karantina Soal</option>
                                    </optgroup>
                                    <optgroup label="2. Kegiatan Tendik & Operasional">
                                        <option value="Rapat / Workshop / Lokakarya">Rapat / Workshop / Lokakarya</option>
                                        <option value="Akreditasi / Visitasi">Akreditasi / Visitasi</option>
                                        <option value="Penerimaan Mahasiswa Baru (PMB)">Penerimaan Mahasiswa Baru (PMB)</option>
                                        <option value="Pelatihan / Bimtek Staff">Pelatihan / Bimtek Staff</option>
                                    </optgroup>
                                    <optgroup label="3. Pemeliharaan IT">
                                        <option value="Maintenance & Security Patching">Maintenance & Security Patching</option>
                                        <option value="Unit Cadangan (Backup Emergency)">Unit Cadangan (Backup Emergency)</option>
                                    </optgroup>
                                </select>
                                @error('activity_type') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label for="event_name" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 font-semibold">Nama Kegiatan / Detail Event</label>
                                <input wire:model="event_name" type="text" id="event_name" placeholder="Contoh: OSCE Keperawatan Hubungan Anak 2026" class="mt-1 block w-full rounded-xl bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 py-2.5 px-4 text-sm" />
                                @error('event_name') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="start_date" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">Tanggal Mulai Pinjam</label>
                                <input wire:model="start_date" type="datetime-local" id="start_date" class="mt-1 block w-full rounded-xl bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 py-2.5 px-4 text-sm" />
                                @error('start_date') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label for="expected_return_date" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">Estimasi Tanggal Pengembalian</label>
                                <input wire:model="expected_return_date" type="datetime-local" id="expected_return_date" class="mt-1 block w-full rounded-xl bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 py-2.5 px-4 text-sm" />
                                @error('expected_return_date') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Checklist Serah Terima Laptop Card (Only displays when laptops are selected) -->
                    @if(count($selectedLaptops) > 0)
                        <div class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-md p-6 rounded-3xl border border-gray-100 dark:border-gray-700/50 shadow-xl space-y-4">
                            <div class="border-b border-gray-100 dark:border-gray-700 pb-3">
                                <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100">Checklist Serah Terima Digital</h3>
                                <p class="text-xs text-gray-500">Tentukan kelengkapan fisik laptop saat keluar gudang IT</p>
                            </div>

                            <div class="space-y-4 divide-y divide-gray-100 dark:divide-gray-700">
                                @foreach($selectedLaptops as $id => $checklist)
                                    @php
                                        $unit = $availableLaptops->firstWhere('id', $id);
                                    @endphp
                                    @if($unit)
                                        <div class="pt-4 first:pt-0 space-y-3">
                                            <div class="flex justify-between items-center">
                                                <h4 class="font-bold text-blue-600 dark:text-blue-400 text-sm">
                                                    {{ $unit->label_name ? $unit->label_name . ' - ' : '' }}{{ $unit->laptopType->brand }} {{ $unit->laptopType->model_name }} ({{ $unit->asset_tag }})
                                                </h4>
                                                <button type="button" wire:click="toggleLaptop({{ $id }})" class="text-xs text-red-500 hover:text-red-700 font-semibold">
                                                    Hapus Pilihan
                                                </button>
                                            </div>

                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                                <div class="flex flex-col gap-2">
                                                    <label class="inline-flex items-center text-sm font-semibold text-gray-700 dark:text-gray-300">
                                                        <input type="checkbox" wire:model="selectedLaptops.{{ $id }}.charger" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500 h-4 w-4" />
                                                        <span class="ms-2">Charger ({{ $unit->laptopType->charger_connector }}, {{ $unit->laptopType->charger_wattage }}W) bawaan ADA</span>
                                                    </label>

                                                    <label class="inline-flex items-center text-sm font-semibold text-gray-700 dark:text-gray-300">
                                                        <input type="checkbox" wire:model="selectedLaptops.{{ $id }}.bag" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500 h-4 w-4" />
                                                        <span class="ms-2">Tas Laptop bawaan ADA</span>
                                                    </label>
                                                </div>

                                                <div>
                                                    <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400">Catatan Kondisi Fisik Laptop</label>
                                                    <input type="text" wire:model="selectedLaptops.{{ $id }}.notes" placeholder="Contoh: Kondisi mulus, layar normal" class="mt-1 block w-full rounded-xl bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 py-1.5 px-3 text-xs" />
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Right: Available Laptop Selector (1 column on lg) -->
                <div class="space-y-6">
                    <div class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-md p-6 rounded-3xl border border-gray-100 dark:border-gray-700/50 shadow-xl space-y-4">
                        <div class="border-b border-gray-100 dark:border-gray-700 pb-3">
                            <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100">Pilih Unit Laptop</h3>
                            <p class="text-xs text-gray-500">Klik laptop untuk menambah atau membatalkan pilihan</p>
                        </div>

                        @error('selectedLaptops')
                            <div class="p-3 text-xs text-red-700 bg-red-100 rounded-xl border border-red-200 font-semibold">
                                {{ $message }}
                            </div>
                        @enderror

                        <!-- Standby Units List -->
                        <div class="max-h-[400px] overflow-y-auto space-y-2 pr-2">
                            @forelse($availableLaptops as $unit)
                                @php
                                    $isSelected = isset($selectedLaptops[$unit->id]);
                                @endphp
                                <div wire:click="toggleLaptop({{ $unit->id }})" class="p-3.5 rounded-2xl border transition-all duration-200 cursor-pointer flex justify-between items-center {{ $isSelected ? 'bg-blue-50/50 border-blue-500 dark:bg-blue-900/20' : 'bg-gray-50 dark:bg-gray-900 border-gray-100 dark:border-gray-700 hover:border-gray-300 dark:hover:border-gray-600' }}">
                                    <div>
                                        <p class="text-sm font-bold {{ $isSelected ? 'text-blue-700 dark:text-blue-400' : 'text-gray-900 dark:text-gray-100' }}">{{ $unit->label_name ? $unit->label_name . ' (' . $unit->asset_tag . ')' : $unit->asset_tag }}</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400 font-semibold">{{ $unit->laptopType->brand }} {{ $unit->laptopType->model_name }}</p>
                                        <p class="text-[10px] text-gray-400">Charger: {{ $unit->laptopType->charger_connector }}</p>
                                    </div>
                                    <div>
                                        @if($isSelected)
                                            <span class="p-1.5 bg-blue-500 text-white rounded-full block">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                                                </svg>
                                            </span>
                                        @else
                                            <span class="p-1 bg-gray-200 dark:bg-gray-800 rounded-full block text-gray-400">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                                </svg>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <p class="text-center text-xs text-gray-500 py-6">Tidak ada laptop tersedia (Standby) saat ini.</p>
                            @endforelse
                        </div>

                        <!-- Form Actions -->
                        <div class="border-t border-gray-100 dark:border-gray-700 pt-4 flex flex-col gap-2">
                            <button type="submit" class="w-full py-3 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold rounded-2xl shadow-md hover:shadow-lg transition-all duration-300">
                                {{ auth()->user()->hasRole('Tendik') ? 'Kirim Pengajuan Peminjaman' : 'Simpan & Checkout Laptop' }}
                            </button>
                            <a href="{{ route('loans.list') }}" wire:navigate class="w-full py-3 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-gray-700 dark:text-gray-300 font-bold rounded-2xl text-center text-sm hover:bg-gray-50 dark:hover:bg-gray-700 transition-all duration-300">
                                Batal
                            </a>
                        </div>
                    </div>
                </div>
                
            </form>
        </div>
    </div>
</div>
