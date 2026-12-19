<?php

namespace Database\Seeders;

use App\Models\SppdRequest;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     * Komentar untuk skripsi: Seeder ini menginisialisasi role menggunakan Spatie Laravel Permission
     * serta membuat beberapa pengguna contoh dan data pengajuan SPPD simulasi.
     */
    public function run(): void
    {
        // 1. Membuat Roles
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $ppkRole = Role::firstOrCreate(['name' => 'ppk', 'guard_name' => 'web']);
        $pegawaiRole = Role::firstOrCreate(['name' => 'pegawai', 'guard_name' => 'web']);

        // 2. Membuat Users
        $adminUser = User::firstOrCreate(
            ['email' => 'admin@bps-sleman.go.id'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password'),
                'nip' => '199001012020011001',
                'jabatan' => 'Kepala Seksi',
                'pangkat_golongan' => 'Penata/III-c',
                'unit_kerja' => 'BPS Kabupaten Sleman',
            ]
        );
        $adminUser->assignRole($adminRole);

        $ppkUser = User::firstOrCreate(
            ['email' => 'ppk@bps-sleman.go.id'],
            [
                'name' => 'Pejabat Pembuat Komitmen',
                'password' => Hash::make('password'),
                'nip' => '198501012019011001',
                'jabatan' => 'PPK',
                'pangkat_golongan' => 'Penata Tk.I/III-d',
                'unit_kerja' => 'BPS Kabupaten Sleman',
            ]
        );
        $ppkUser->assignRole($ppkRole);

        $pegawai1 = User::firstOrCreate(
            ['email' => 'budi@bps-sleman.go.id'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('password'),
                'nip' => '199505052021011001',
                'jabatan' => 'Staf',
                'pangkat_golongan' => 'Penata Muda/III-a',
                'unit_kerja' => 'BPS Kabupaten Sleman',
            ]
        );
        $pegawai1->assignRole($pegawaiRole);

        $pegawai2 = User::firstOrCreate(
            ['email' => 'siti@bps-sleman.go.id'],
            [
                'name' => 'Siti Rahayu',
                'password' => Hash::make('password'),
                'nip' => '199703032022012001',
                'jabatan' => 'Staf',
                'pangkat_golongan' => 'Penata Muda/III-a',
                'unit_kerja' => 'BPS Kabupaten Sleman',
            ]
        );
        $pegawai2->assignRole($pegawaiRole);

        // 3. Membuat Data SPPD Requests
        $today = Carbon::today();

        // - 2 DRAFT requests for Budi
        SppdRequest::create([
            'user_id' => $pegawai1->id,
            'maksud_dinas' => 'Koordinasi Sensus Pertanian dengan Dinas Terkait',
            'tempat_tujuan' => 'Dinas Pertanian, Pangan, dan Perikanan Kabupaten Sleman',
            'tanggal_berangkat' => $today->copy()->addDays(2),
            'tanggal_kembali' => $today->copy()->addDays(2),
            'lama_hari' => 1,
            'sumber_dana' => 'DIPA BPS',
            'mata_anggaran' => '054.01.WA.4444',
            'kendaraan' => 'Kendaraan Dinas',
            'status' => SppdRequest::STATUS_DRAFT,
        ]);

        SppdRequest::create([
            'user_id' => $pegawai1->id,
            'maksud_dinas' => 'Pelatihan Petugas Survei Angkatan Kerja Nasional',
            'tempat_tujuan' => 'Hotel Victoria, Sleman',
            'tanggal_berangkat' => $today->copy()->addDays(5),
            'tanggal_kembali' => $today->copy()->addDays(7),
            'lama_hari' => 3,
            'sumber_dana' => 'DIPA BPS',
            'mata_anggaran' => '054.01.WA.5555',
            'kendaraan' => 'Kendaraan Pribadi',
            'status' => SppdRequest::STATUS_DRAFT,
        ]);

        // - 1 PENDING_PPK for Siti
        SppdRequest::create([
            'user_id' => $pegawai2->id,
            'maksud_dinas' => 'Evaluasi Kinerja Bulanan BPS se-DIY',
            'tempat_tujuan' => 'BPS Provinsi D.I. Yogyakarta',
            'tanggal_berangkat' => $today->copy()->addDays(3),
            'tanggal_kembali' => $today->copy()->addDays(4),
            'lama_hari' => 2,
            'sumber_dana' => 'DIPA BPS',
            'mata_anggaran' => '054.01.WA.6666',
            'kendaraan' => 'Kendaraan Umum',
            'status' => SppdRequest::STATUS_PENDING_PPK,
        ]);

        // - 1 APPROVED for Budi
        SppdRequest::create([
            'user_id' => $pegawai1->id,
            'nomor_surat' => 'B-001/SPPD/BPS-3404/' . $today->format('m/Y'),
            'maksud_dinas' => 'Monitoring dan Evaluasi Lapangan Survei Biaya Hidup',
            'tempat_tujuan' => 'Kecamatan Depok, Sleman',
            'tanggal_berangkat' => $today->copy()->addDays(1),
            'tanggal_kembali' => $today->copy()->addDays(1),
            'lama_hari' => 1,
            'sumber_dana' => 'DIPA BPS',
            'mata_anggaran' => '054.01.WA.7777',
            'kendaraan' => 'Kendaraan Dinas',
            'status' => SppdRequest::STATUS_APPROVED,
            'approved_at' => Carbon::now()->subHours(2),
            'approved_by' => $ppkUser->id,
        ]);

        // - 1 COMPLETED for Siti
        SppdRequest::create([
            'user_id' => $pegawai2->id,
            'nomor_surat' => 'B-002/SPPD/BPS-3404/' . $today->copy()->subMonth()->format('m/Y'),
            'maksud_dinas' => 'Pengawasan Pendataan Survei Angkatan Kerja Nasional (SAKERNAS)',
            'tempat_tujuan' => 'Kecamatan Mlati, Sleman',
            'tanggal_berangkat' => $today->copy()->subDays(10),
            'tanggal_kembali' => $today->copy()->subDays(9),
            'lama_hari' => 2,
            'sumber_dana' => 'DIPA BPS',
            'mata_anggaran' => '054.01.WA.8888',
            'kendaraan' => 'Kendaraan Dinas',
            'status' => SppdRequest::STATUS_COMPLETED,
            'approved_at' => Carbon::now()->subDays(12),
            'approved_by' => $ppkUser->id,
            'program_pembiayai' => 'Penyediaan dan Pelayanan Informasi Statistik',
            'komponen_diperiksa' => 'GG 2905 BMA 004 005 A 524113',
            'uraian_kegiatan' => "1. Melakukan koordinasi dengan pengawas lapangan dan pencacah mengenai target blok sensus di wilayah Kecamatan Mlati.\n2. Melakukan pemeriksaan kelengkapan kuesioner SAKERNAS hasil pendataan keluarga terpilih.\n3. Melakukan re-interview acak pada 3 rumah tangga untuk memverifikasi validitas data ketenagakerjaan.\n4. Seluruh target blok sensus telah diselesaikan dengan tingkat partisipasi 100% dan dokumen telah diserahkan.",
            'file_laporan' => 'laporan/laporan_sakernas.pdf',
            'file_kuitansi' => 'kuitansi/kuitansi_sakernas.jpg',
            'foto_kegiatan' => ['foto/kegiatan1.jpg', 'foto/kegiatan2.jpg'],
            'catatan_laporan' => 'Kegiatan pengawasan lapangan SAKERNAS berjalan lancar sesuai target waktu DIPA.',
            'completed_at' => Carbon::now()->subDays(8),
        ]);

        // - 1 EXPIRED for Budi
        SppdRequest::create([
            'user_id' => $pegawai1->id,
            'nomor_surat' => 'B-003/SPPD/BPS-3404/' . $today->copy()->subMonths(2)->format('m/Y'),
            'maksud_dinas' => 'Pembinaan Desa Cantik (Desa Cinta Statistik)',
            'tempat_tujuan' => 'Desa Pandowoharjo, Sleman',
            'tanggal_berangkat' => $today->copy()->subDays(20),
            'tanggal_kembali' => $today->copy()->subDays(20),
            'lama_hari' => 1,
            'sumber_dana' => 'DIPA BPS',
            'mata_anggaran' => '054.01.WA.9999',
            'kendaraan' => 'Kendaraan Pribadi',
            'status' => SppdRequest::STATUS_EXPIRED,
            'approved_at' => Carbon::now()->subDays(25),
            'approved_by' => $ppkUser->id,
        ]);
    }
}
