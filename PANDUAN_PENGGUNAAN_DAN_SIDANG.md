# BUKU PANDUAN PENGGUNAAN & SKENARIO DEMO SIDANG
## Sistem Monitoring & Pengelolaan Perjalanan Dinas (SPPD)
### Badan Pusat Statistik (BPS) Kabupaten Sleman

---

## I. Ringkasan Sistem & Arsitektur
* **Framework:** Laravel 12 (PHP 8.2+)
* **Admin Panel & GUI:** Filament v3
* **Database Engine:** MySQL 8.0 (Laragon on-premise, Port 3308)
* **Dokumen Generator:** `barryvdh/laravel-dompdf` (Surat Tugas, SPPD, Form Bukti Kehadiran, Laporan Pengawasan)
* **Reporting:** `pxlrbt/filament-excel` (Ekspor Rekapitulasi Data SPPD)
* **Security & Hak Akses:** Spatie Laravel Permission (Admin, PPK, Pegawai)
* **Lingkungan Deploy:** On-Premise / LAN Kantor BPS Sleman ($0 Cost, tanpa ketergantungan server berbayar)

---

## II. Daftar Akun Pengguna untuk Demo Sidang
Semua akun simulasi menggunakan password seragam: **`password`**

| Peran (Role) | Nama Pegawai | Email Login | NIP | Kewenangan dalam Sistem |
| :--- | :--- | :--- | :--- | :--- |
| **Admin** | Administrator | `admin@bps-sleman.go.id` | 199001012020011001 | Memantau seluruh data SPPD (Read-Only), Dashboard statistik, Manajemen User (tambah/edit pegawai & role), dan Ekspor Excel. Admin TIDAK berhak membuat, mengedit, menghapus, atau mengajukan SPPD pegawai. |
| **PPK** | Pejabat Pembuat Komitmen | `ppk@bps-sleman.go.id` | 198501012019011001 | Memeriksa usulan SPPD, menyetujui dengan menerbitkan Nomor Surat & Anggaran, atau menolak dengan catatan alasan. |
| **Pegawai 1** | Budi Santoso | `budi@bps-sleman.go.id` | 199505052021011001 | Mengajukan SPPD baru, mencetak dokumen dinas, mengisi Laporan Pengawasan & dokumentasi. Hanya melihat data miliknya. |
| **Pegawai 2** | Siti Rahayu | `siti@bps-sleman.go.id` | 199703032022012001 | Akun pembanding untuk membuktikan fitur isolasi data antar pegawai. |

---

## III. Skenario Live Demo Sidang (Langkah Demi Langkah)

Gunakan alur cerita ini saat presentasi di hadapan Dosen Penguji agar alur sistem terlihat runtut, logis, dan profesional:

### BABAK 1: Login Pegawai & Validasi SOP BPS
1. Buka browser: `http://localhost:8000/siperdin`
2. Login sebagai Pegawai:
   * Email: `budi@bps-sleman.go.id`
   * Password: `password`
3. Masuk ke menu **Pengajuan SPPD**.
   * *Tunjukkan ke Dosen:* Budi hanya melihat pengajuan miliknya sendiri. Data milik Siti Rahayu terisolasi dengan aman.
4. Klik tombol **Buat Pengajuan**:
   * Isi maksud dinas, tujuan, dan pilih tanggal berangkat/kembali.
5. **UJI KETAHANAN SISTEM (Poin Nilai Tambah Sidang):**
   * *Demonstrasikan aturan SOP BPS butir 4:* "Satu hari kerja hanya dapat melakukan satu perjalanan dinas".
   * Coba buat pengajuan baru dengan rentang tanggal yang bertabrakan dengan SPPD aktif milik Budi.
   * *Hasil:* Sistem langsung menolak dan memunculkan notifikasi merah: **"Jadwal Bentrok! Anda sudah memiliki perjalanan dinas aktif pada tanggal tersebut."**
6. Kembali ke tabel, klik tombol aksi kuning **"Ajukan ke PPK"** pada draf SPPD. Status akan berubah menjadi **Menunggu Persetujuan PPK**.

---

### BABAK 2: Review & Approval oleh PPK
1. Buka Incognito / Logout lalu login sebagai PPK:
   * Email: `ppk@bps-sleman.go.id`
   * Password: `password`
2. Buka menu **Pengajuan SPPD**.
3. Cari usulan yang berstatus **Menunggu Persetujuan PPK**:
   * *Pilihan 1:* Jika ditolak, klik tombol merah **Tolak** $\to$ Isi alasan penolakan pada modal pop-up.
   * *Pilihan 2:* Jika disetujui, klik tombol hijau **Setujui** $\to$ Muncul modal untuk mengisi:
     - Nomor Surat (Contoh: `001/3404/ST/VS.340/2026`)
     - Sumber Dana (Default: `DIPA BPS Kabupaten Sleman`)
     - Mata Anggaran (Contoh: `054.01.WA.4444`)
4. Klik simpan $\to$ Status berubah menjadi **Disetujui** (APPROVED).

---

### BABAK 3: Cetak Dokumen Resmi Sebelum Berangkat
1. Kembali login sebagai **Budi Santoso**.
2. Pada baris SPPD yang telah disetujui, tunjukkan 3 tombol cetak dokumen:
   * **Surat Tugas:** Dokumen resmi penugasan dengan kop BPS Kabupaten Sleman, nomor surat, dan tanda tangan digital Kepala BPS.
   * **Cetak SPPD:** Format standar lembar perjalanan dinas tingkat instansi.
   * **Bukti Kehadiran (SOP BPS Foto 2):** 
     > **Tegaskan ke Penguji:** Dokumen Form Bukti Kehadiran secara otomatis mencantumkan Hari & Tanggal cetak sesuai waktu *real-time* (hari ini). Hal ini mematuhi SOP BPS butir 3: dokumen harus dicetak tepat di hari keberangkatan dan tidak dapat dimanipulasi tanggalnya.

---

### BABAK 4: Pelaksanaan Dinas & Laporan Pengawasan (SOP Foto 3)
1. Setelah dinas selesai dilaksanakan, pegawai login kembali ke sistem.
2. Klik tombol biru **"Isi Laporan & Selesaikan"**:
   * **Blok A (Data Umum):** Program yang Membiayai & Komponen yang Diperiksa (contoh: `GG 2905 BMA 004 005 A 524113`).
   * **Blok B (Uraian Kegiatan):** Tuliskan ringkasan hasil temuan pengawasan pendataan.
   * **Berkas Pendukung:** Unggah file PDF kuitansi dan foto dokumentasi kegiatan.
3. Klik simpan $\to$ Status SPPD otomatis berubah menjadi **Selesai** (COMPLETED).
4. Tombol hijau **"Laporan Pengawasan"** kini aktif:
   * Klik untuk mengunduh PDF laporan resmi yang rapi dengan Blok A, Blok B, dan lampiran foto dokumentasi siap ditandatangani.

---

### BABAK 5: Monitoring Manajerial & Ekspor Excel (Admin)
1. Login sebagai **Administrator**:
   * Email: `admin@bps-sleman.go.id`
   * Password: `password`
2. Di halaman utama **Dashboard**:
   * Tunjukkan **Widget Statistik**: Total SPPD, Usulan Pending PPK, dan SPPD Selesai.
   * Tunjukkan **Widget Grafik**: Fluktuasi pengajuan SPPD per bulan sepanjang tahun berjalan.
3. Di tabel SPPD:
   * Demonstrasikan **Filter Status** untuk memantau berkas.
   * Klik tombol hijau **"Export Excel"** di header tabel $\to$ Data terunduh instan dalam format `.xlsx` untuk rekapitulasi DIPA akhir tahun.
4. Tunjukkan menu **Manajemen Pengguna**:
   * Administrator dapat mendaftarkan NIP, pangkat/golongan, dan mengatur peran hak akses.

---

## IV. Jawaban Strategis Menghadapi Pertanyaan Dosen Penguji

### 1. "Mengapa tidak menggunakan Google Sites / Google Forms saja?"
> **Jawaban:** 
> *"Google Sites/Forms bersifat formulir statis tanpa logika bisnis terstruktur. SOP BPS Sleman mewajibkan validasi ketat: satu pegawai dilarang keras memiliki jadwal ganda di hari yang sama untuk mencegah duplikasi anggaran (double funding). Selain itu, sistem ini menerapkan aturan immutability (data tanggal terkunci otomatis setelah disetujui), alur persetujuan PPK bertingkat, dan otomatisasi pembuatan 4 jenis dokumen PDF berstandar BPS (termasuk Laporan Pengawasan Blok A/B dan Form Bukti Kehadiran dengan penanggalan dinamis saat print) yang tidak mungkin diotomatisasi secara andal menggunakan Google Sites."*

### 2. "Kenapa aplikasi ini berjalan on-premise lokal, bukan hosting cloud berbayar?"
> **Jawaban:** 
> *"Pertama, kebijakan anggaran: proyek ini dirancang dengan biaya operasional $0 (zero cost) sehingga instansi tidak dibebani biaya langganan bulanan/tahunan. Kedua, privasi dan tata kelola data pemerintahan: data kepegawaian, NIP, nomor surat tugas dinas, dan anggaran DIPA BPS tersimpan aman di server internal kantor tanpa risiko kebocoran data di server pihak ketiga publik. Pegawai mengaksesnya cukup melalui jaringan LAN kantor BPS Sleman."*

### 3. "Bagaimana jika ada pegawai yang sudah disetujui dinasnya tetapi tidak kunjung membuat laporan?"
> **Jawaban:** 
> *"Sistem dilengkapi dengan fitur otomatisasi backend console command `php artisan sppd:expire` yang dijadwalkan berjalan setiap hari. Sistem akan memindai seluruh SPPD berstatus APPROVED yang tanggal kegiatannya telah terlewat namun belum mengunggah laporan, lalu secara otomatis mengubah statusnya menjadi KEDALUWARSA (EXPIRED). Pegawai tersebut tidak dapat mencairkan anggaran sebelum menyelesaikan kewajibannya."*

---

## V. Panduan Operasional di Kantor BPS Sleman (One-Click Run)

1. Buka aplikasi **Laragon** di PC kantor $\to$ Klik **Start All** (MySQL port 3308 aktif).
2. Klik 2x file **`SIPERDIN.bat`** yang berada di dalam folder proyek.
3. Jendela browser akan otomatis terbuka mengarah ke `http://127.0.0.1:8000/siperdin`.
4. Untuk komputer pegawai lain dalam satu jaringan WiFi/LAN BPS:
   - Cek IP PC server (misal: `192.168.1.15`).
   - Buatkan shortcut browser di PC pegawai dengan alamat: `http://192.168.1.15:8000/siperdin`.
