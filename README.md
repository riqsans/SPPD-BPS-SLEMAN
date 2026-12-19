# SIPERDIN — BPS KABUPATEN SLEMAN
### Sistem Informasi Pengelolaan Perjalanan Dinas Terintegrasi SOP
Badan Pusat Statistik (BPS) Kabupaten Sleman

---

## 📌 Ringkasan Aplikasi

**SIPERDIN** adalah sistem informasi berbasis web yang dirancang khusus untuk memodernisasi tata kelola perjalanan dinas pegawai di lingkungan **BPS Kabupaten Sleman**. Aplikasi ini dibangun untuk menjamin akuntabilitas penganggaran, mempermudah pelaporan kegiatan, dan menegakkan kepatuhan terhadap **SOP Perjalanan Dinas Jabatan Dalam Kota**:

1. **Pengesahan Bukti Kunjungan:** Pengesahan dokumen bukti kehadiran di kantor camat/desa/RT tujuan perjalanan.
2. **Pelaporan Terstruktur:** Pembuatan Laporan Pengawasan (Blok A & Blok B) dan lampiran foto dokumentasi secara digital.
3. **Integritas Penanggalan (Anti-Manipulasi):** Tanggal bukti kunjungan dan tanggal laporan terkunci dan selaras. Form Bukti Kehadiran mencantumkan tanggal cetak *real-time* (hari ini) secara otomatis.
4. **Validasi Anti-Jadwal Ganda (Anti-Double Booking):** Pembatasan ketat bahwa satu pegawai hanya dapat melaksanakan 1 perjalanan dinas dalam satu hari kerja untuk mencegah duplikasi anggaran DIPA.

---

## 💻 Kebutuhan Sistem & Teknologi

* **Framework:** Laravel 12 (PHP 8.2+)
* **Admin Panel:** Filament v3
* **Database:** MySQL 8.0 / MariaDB (Direkomendasikan via Laragon)
* **PDF Engine:** `barryvdh/laravel-dompdf` (Cetak Surat Tugas, SPPD, Bukti Kehadiran, Laporan Pengawasan)
* **Export Engine:** `pxlrbt/filament-excel` (Rekapitulasi Excel `.xlsx`)
* **Role & Permissions:** Spatie Laravel Permission

---

## 🚀 Cara Menjalankan Aplikasi

### Metode 1: Cara Cepat (One-Click Run untuk Pengguna Windows)
1. Buka aplikasi **Laragon** di PC Anda $\to$ Klik tombol **Start All** (pastikan Apache dan MySQL aktif).
2. Masuk ke folder proyek `d:\BPS\SPPD BPS SLEMAN`.
3. Klik ganda file **`SIPERDIN.bat`**.
4. Browser akan otomatis terbuka dan mengarah ke:  
   👉 **`http://127.0.0.1:8000/siperdin`**

---

### Metode 2: Cara Manual via Terminal / Command Prompt
Jika ingin menjalankan secara manual via CMD / PowerShell:

```bash
# 1. Pastikan dependensi sudah terpasang
composer install

# 2. Migrasi dan Seed Database (Jika baru pertama kali / reset)
php artisan migrate:fresh --seed

# 3. Buat symbolic link untuk folder storage (foto dokumentasi & berkas)
php artisan storage:link

# 4. Jalankan Web Server
php artisan serve --host=0.0.0.0 --port=8000
```
Buka browser di alamat: `http://localhost:8000/siperdin`

---

### 🌐 Akses Jaringan Lokal (WiFi / LAN Kantor BPS)
Agar pegawai lain dapat mengakses SIPERDIN dari PC/laptop masing-masing di kantor:
1. Cek alamat IP lokal komputer server melalui CMD: `ipconfig` (misal: `192.168.1.15`).
2. Bagikan alamat URL berikut kepada pegawai lain:
   👉 **`http://192.168.1.15:8000/siperdin`**

---

## 👥 Daftar Akun Demo & Hak Akses

Semua akun pengujian menggunakan password yang sama: **`password`**

| Peran (Role) | Nama Pegawai | Email Login | Password | Wewenang & Hak Akses |
| :--- | :--- | :--- | :--- | :--- |
| **Administrator** | Administrator | `admin@bps-sleman.go.id` | `password` | Monitoring dashboard statistik, kelola data user/pegawai & role, ekspor rekapitulasi data SPPD ke Excel. *Admin bersifat read-only untuk data SPPD pegawai demi integritas data.* |
| **PPK** | Pejabat Pembuat Komitmen | `ppk@bps-sleman.go.id` | `password` | Memeriksa pengajuan SPPD pegawai, menyetujui dengan menerbitkan Nomor Surat & Akun Anggaran DIPA, atau menolak usulan. |
| **Pegawai 1** | Budi Santoso | `budi@bps-sleman.go.id` | `password` | Mengajukan SPPD baru, mencetak dokumen dinas resmi, mengisi laporan dinas & unggah foto. Hanya melihat data miliknya. |
| **Pegawai 2** | Siti Rahayu | `siti@bps-sleman.go.id` | `password` | Akun pembanding untuk menguji isolasi data antar pegawai. |

---

## 📖 Tata Cara Penggunaan Aplikasi Berdasarkan Peran

### A. Panduan untuk Pegawai (Pelaksana Dinas)

```
[1. Buat Pengajuan] ➔ [2. Ajukan ke PPK] ➔ [3. Cetak Dokumen] ➔ [4. Dinas di Lapangan] ➔ [5. Isi Laporan & Selesai]
```

#### 1. Membuat Draf Pengajuan SPPD
1. Login menggunakan akun pegawai (misal: `budi@bps-sleman.go.id`).
2. Masuk ke menu **Pengajuan SPPD** di bilah navigasi kiri.
3. Klik tombol **Buat Pengajuan**:
   * **Maksud Perjalanan Dinas:** Tuliskan maksud kegiatan dinas (misal: *Koordinasi Sensus Pertanian di Dinas Terkait*).
   * **Tempat Tujuan:** Tuliskan lokasi tujuan dinas (misal: *Kecamatan Depok, Sleman*).
   * **Tanggal Berangkat & Tanggal Kembali:** Pilih jadwal kegiatan.
   * **Kendaraan:** Pilih sarana transportasi yang digunakan.
4. Klik **Buat**. Status awal pengajuan adalah **Draft**.
   > **Catatan Validasi:** Jika tanggal yang Anda pilih bertabrakan dengan SPPD Anda lainnya yang sedang aktif, sistem akan langsung menolak pengajuan (*Jadwal Bentrok*).

#### 2. Mengajukan ke PPK
1. Pada tabel pengajuan SPPD, temukan draf yang baru dibuat.
2. Klik tombol aksi berwarna kuning: **"Ajukan ke PPK"** dan konfirmasi.
3. Status berubah menjadi **Menunggu Persetujuan PPK**. Pada tahap ini, jadwal dinas terkunci dan tidak dapat diubah kembali secara sepihak.

#### 3. Mencetak Dokumen Sebelum Berangkat
Setelah usulan disetujui oleh PPK (status menjadi **Disetujui**), tombol cetak dokumen akan aktif:
* 📄 **Surat Tugas:** Dokumen resmi penugasan dinas lengkap dengan kop BPS Kabupaten Sleman dan tanda tangan digital Kepala BPS.
* 📄 **Cetak SPPD:** Dokumen lembar perjalanan dinas tingkat instansi.
* 📄 **Bukti Kehadiran:** 
  > **PENTING (SOP BPS):** Cetak dokumen ini tepat pada hari keberangkatan. Hari dan tanggal pada dokumen otomatis terisi mengikuti tanggal saat Anda menekan cetak (`real-time`), sehingga tanggal tidak dapat dimanipulasi secara manual. Bawa dokumen ini ke kantor tujuan (kantor camat/desa/RT) untuk dimintakan cap stempel dan tanda tangan pejabat setempat.

#### 4. Mengisi Laporan Pengawasan & Mengunggah Dokumentasi
Setelah selesai melaksanakan perjalanan dinas:
1. Login kembali ke SIPERDIN dan buka menu **Pengajuan SPPD**.
2. Klik tombol biru **"Isi Laporan & Selesaikan"** pada baris dinas Anda:
   * **Blok A (Data Umum):** Masukkan Program yang Membiayai dan Kode Komponen yang Diperiksa (contoh: `GG 2905 BMA 004 005 A 524113`).
   * **Blok B (Uraian Kegiatan):** Tuliskan ringkasan hasil kegiatan / pengawasan lapangan.
   * **Berkas Pendukung:** Unggah file foto dokumentasi kegiatan (bisa lebih dari satu foto) dan scan kuitansi/bukti bayar.
3. Klik **Simpan**. Status dinas akan otomatis berubah menjadi **Selesai (COMPLETED)**.
4. Klik tombol hijau **"Laporan Pengawasan"** untuk mengunduh PDF Laporan Resmi yang sudah terformat rapi (Kop surat, Blok A, Blok B, tanda tangan, dan lampiran galeri foto dokumentasi).

---

### B. Panduan untuk PPK (Pejabat Pembuat Komitmen)

1. Login menggunakan akun PPK: `ppk@bps-sleman.go.id`.
2. Buka menu **Pengajuan SPPD**.
3. Cari berkas yang berstatus **Menunggu Persetujuan PPK**:
   * **Jika Menolak:** Klik tombol merah **Tolak** $\to$ Masukkan alasan penolakan $\to$ Status berubah menjadi **Ditolak**.
   * **Jika Menyetujui:** Klik tombol hijau **Setujui** $\to$ Isi modal data penetapan:
     - **Nomor Surat Tugas:** Contoh: `001/3404/ST/VS.340/2026`
     - **Sumber Dana:** Default: `DIPA BPS Kabupaten Sleman`
     - **Mata Anggaran:** Contoh: `054.01.WA.4444`
   * Klik **Simpan** $\to$ Status berubah menjadi **Disetujui (APPROVED)**.

---

### C. Panduan untuk Administrator

1. Login menggunakan akun Admin: `admin@bps-sleman.go.id`.
2. **Dashboard Pemantauan:**
   - Melihat ringkasan metrik statistik (Total Pengajuan, Usulan Pending PPK, dan SPPD Selesai).
   - Melihat grafik analitik pengajuan SPPD bulanan.
3. **Ekspor Data ke Excel:**
   - Buka menu **Pengajuan SPPD**.
   - Tandai baris atau klik tombol **Export Excel** di bagian atas/bulk action untuk mengunduh rekapitulasi data SPPD ke format `.xlsx` untuk laporan keuangan DIPA.
4. **Manajemen Pengguna (User Management):**
   - Buka menu **Pengguna**.
   - Admin dapat menambah pegawai baru, mengubah NIP, Pangkat/Golongan, Unit Kerja, dan menetapkan peran (*Role* Admin, PPK, atau Pegawai).

---

## 🛡️ Fitur Integritas Sistem & Proteksi Bisnis

1. **Aturan Satu Hari Satu Perjalanan Dinas:**
   Sistem di level database memblokir pembuatan SPPD pada rentang tanggal yang sama untuk satu pegawai demi mencegah anggaran ganda (*double funding*).
2. **Prinsip Immutability (Data Terkunci):**
   Pegawai tidak dapat mengubah tanggal atau memanipulasi draf setelah dokumen berstatus *PENDING_PPK* atau *APPROVED*.
3. **Isolasi Data Pegawai:**
   Pegawai biasa hanya dapat melihat dan mengakses data miliknya sendiri. Data pegawai lain tidak akan terlihat pada tabel.
4. **Otomatisasi Kedaluwarsa (Expired SPPD):**
   Sistem dilengkapi perintah terjadwal:
   ```bash
   php artisan sppd:expire
   ```
   Perintah ini memindai SPPD berstatus *APPROVED* yang tanggal dinasnya telah berlalu namun pegawai tidak kunjung mengisi laporan, lalu otomatis menandainya sebagai **Kedaluwarsa (EXPIRED)**.

---

## 📁 Struktur Dokumen Output (PDF)

| Dokumen | Kapan Tersedia | Keterangan Format |
| :--- | :--- | :--- |
| **Surat Tugas** | Setelah Disetujui PPK | A4 Portrait — Kop resmi BPS, Dasar Surat, Pegawai Ditugaskan, TTD Digital Kepala BPS. |
| **SPPD** | Setelah Disetujui PPK | A4 Portrait — Lembar rincian SPPD baku instansi pemerintah. |
| **Bukti Kehadiran** | Setelah Disetujui PPK | A4 Landscape — Tanggal dinamis saat print, tabel pejabat pengesah kecamatan/desa/RT. |
| **Laporan Pengawasan** | Setelah Status Selesai | A4 Portrait — Blok A (Data Umum), Blok B (Uraian Hasil), & Lampiran multi-foto kegiatan. |

---

## 📞 Bantuan & Pemeliharaan
Aplikasi ini dikembangkan untuk BPS Kabupaten Sleman dengan rancangan *zero-maintenance* dan *zero-cost* pada lingkungan server intranet / on-premise lokal kantor.
