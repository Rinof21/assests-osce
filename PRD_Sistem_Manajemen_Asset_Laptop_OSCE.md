# 📄 Product Requirement Document (PRD)
## Sistem Manajemen Asset Laptop & Peminjaman (OSCE & Tendik IT)

**Versi:** 1.0  
**Tanggal:** 23 Juli 2026  
**Stack Teknologi:** Laravel, Spatie Laravel-Permission, Livewire/Vue, MySQL  

---

## 1. Ringkasan & Tujuan Aplikasi
Aplikasi **Sistem Manajemen Asset Laptop IT** dibangun untuk mencatat inventaris laptop, melacak status peminjaman (kegiatan Ujian OSCE maupun operasional Tendik/Fakultas), serta memantau **kelengkapan fisik** (terutama charger/adapter, kabel, dan tas) secara *real-time*.

### Problem Statement
* Inventarisasi laptop memiliki variasi seri dan tahun yang beragam (Acer TravelMate 2019 [13 unit], Asus 2025 [5 unit], Acer Silver 2021 [3 unit], Acer Tebal 2013 [3 unit]).
* Sering terjadi kehilangan atau tertukarnya *charger* karena tipe port/spesifikasi charger yang berbeda-beda.
* Kurangnya pencatatan terstruktur saat laptop dipinjam untuk kegiatan Tendik fakultas.

### Main Objective
* Menghadirkan *single source of truth* untuk seluruh aset laptop & kelengkapannya.
* Menerapkan checklist ketat (*digital handover*) saat peminjaman dan pengembalian.
* Menyediakan *audit trail* lacak jejak riwayat penggunaan per unit laptop.

---

## 2. Hak Akses & Peran (Spatie Laravel-Permission)

Sistem menggunakan paket **Spatie Laravel-Permission** dengan pembagian 3 *Role* utama:

| Role | Deskripsi | Hak Akses (*Permissions*) |
| :--- | :--- | :--- |
| **Super Admin / IT Leader** | Kepala Unit IT / Administrator Utama | `manage-users`, `manage-roles`, `manage-master-data`, `approve-loans`, `view-audit-reports`, `delete-records` |
| **Staff IT / Admin Asset** | Staf Operasional IT | `view-laptops`, `create-laptops`, `edit-laptops`, `process-checkin`, `process-checkout`, `print-qr`, `report-damaged` |
| **Tendik / Peminjam** | Staf Fakultas / Dosen Peminjam | `view-available-laptops`, `create-loan-request`, `view-my-loan-history` |

---

## 3. Fitur Utama (*Core Modules*)

### A. Modul Master Data Asset & Charger
* **Kategori Seri Laptop:** Mengelompokkan spesifikasi umum (misal: *Acer TravelMate 2019*, *Asus 2025*, *Acer Silver 2021*, *Acer Tebal 2013*).
* **Detail Unit (Asset Tag / Serial Number):** ID unik untuk setiap unit (contoh: `LTP-2019-001`).
* **Spesifikasi Tipe Charger:** Pencatatan tipe port charger (contoh: *Jack DC Pin 4.5mm*, *USB Type-C 65W*, *Jack Tebal 5.5mm*).
* **Status Unit:**
  * `Standby` (Siap dipinjam di gudang IT)
  * `Dipinjam - OSCE` (Sedang dipakai ujian)
  * `Dipinjam - Tendik` (Sedang dipinjam unit fakultas)
  * `In Maintenance` (Dalam perbaikan/service)
  * `Incomplete` (Kehilangan charger / aksesoris)
  * `Afkir / Rusak`

### B. Modul Peminjaman & Pengembalian (*Checklist System*)
* **Checklist Serah Terima (Check-out & Check-in):**
  * Status Fisik Laptop (Mulus, Baret, Rusak)
  * Tipe Charger & Keberadaan Charger (`Ada` / `Tidak Ada`)
  * Tas Laptop (`Ada` / `Tidak Ada`)
  * Aksesoris tambahan (Mouse, Converter HDMI/VGA, dsb.)
* **Bukti Kondisi Fisik:** Upload foto kondisi sebelum & sesudah dipinjam.
* **Serah Terima Digital (BAST Digital):** Tanda tangan digital atau verifikasi QR Code oleh peminjam.

### C. Modul Monitoring & Laporan Audit
* **Lacak Charger Hilang / Tertukar:** Menu khusus yang menampilkan laptop yang belum kembali kelengkapannya.
* **Riwayat Peminjaman (Usage History):** Melacak jejak peminjaman per unit laptop.
* **Pencatatan QR Code / Barcode:** Generasi QR Code untuk ditempel di laptop (`LTP-01-L`) dan charger (`LTP-01-C`).

---

## 4. Gambaran Arsitektur Database (Laravel Schema)

```
[laptop_models] ───1:N───> [laptop_units] ───1:N───> [loan_items] <───N:1─── [loans]
                                 │
[charger_types] ───1:N───────────┘
```

### Tabel Utama:
1. `laptop_models`: `id`, `brand`, `model_name`, `year`, `default_specs`
2. `charger_types`: `id`, `connector_name` (e.g. Type-C / DC Pin), `wattage`, `notes`
3. `laptop_units`: `id`, `laptop_model_id`, `charger_type_id`, `asset_tag`, `serial_number`, `status`, `condition_notes`
4. `loans`: `id`, `borrower_id`, `borrower_name`, `department`, `activity_type`, `event_name`, `start_date`, `expected_return_date`, `actual_return_date`, `status`
5. `loan_items`: `id`, `loan_id`, `laptop_unit_id`, `has_charger_checkout`, `has_charger_checkin`, `has_bag_checkout`, `has_bag_checkin`, `checkout_notes`, `checkin_notes`

---

## 5. Taksonomi Kegiatan Penggunaan Laptop

Untuk memudahkan pencatatan, berikut klasifikasi **Jenis Kegiatan** yang digunakan dalam aplikasi:

### 1. Kegiatan Ujian & Akademik Utama (OSCE)
* **OSCE Regular Semester:** Penggunaan masal (contoh: 13 unit Acer TravelMate + 5 unit Asus) untuk stasioner ujian medis/keperawatan.
* **OSCE Tryout / Retaker:** Penggunaan skala kecil hingga menengah.
* **Briefing Pengawas & Karantina Soal:** Peminjaman khusus dosen/pengawas untuk penyusunan dan pengamanan soal.

### 2. Kegiatan Tendik & Operational Fakultas
* **Rapat / Workshop / Lokakarya:** Peminjaman harian (1–2 hari) untuk keperluan presentasi atau sekretariat.
* **Akreditasi / Visitasi:** Peminjaman jangka pendek untuk tim penyusun borang akreditasi.
* **Penerimaan Mahasiswa Baru (PMB):** Penggunaan untuk petugas input data registrasi.
* **Pelatihan / Bimtek Staff:** Peminjaman unit pelatihan internal karyawan/tendik.

### 3. Pemeliharaan & Manajemen IT
* **Maintenance & Security Patching:** Laptop ditarik ke lab/ruang IT untuk instalasi aplikasi ujian, update OS, atau pembersihan.
* **Unit Cadangan (Backup Emergency):** Laptop di dalam lemari terkunci yang disiapkan jika ada unit lain mengalami kegagalan sistem saat ujian berlangsung.

---

## 6. Alur Kerja Operasional (Workflow)

1. **Pengajuan / Pencatatan Peminjaman:**
   * Staff IT memilih kegiatan (misal: *OSCE Regular* / *Workshop Tendik*).
   * Scan QR Code / Pilih unit laptop yang akan keluar.
   * Ceklis keberadaan charger dan tas (`Check-out`).
2. **Masa Peminjaman:**
   * Status unit berubah menjadi `Dipinjam`.
3. **Pengembalian Unit (Check-in):**
   * Staff IT melakukan scan QR Code laptop & charger.
   * Verifikasi kelengkapan: Jika charger tidak ada, status kelengkapan ditandai **`Incomplete / Charger Missing`**.
   * Sistem secara otomatis mencatat riwayat peminjam terakhir yang bertanggung jawab atas kehilangan tersebut.
