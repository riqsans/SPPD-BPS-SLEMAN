<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Komentar untuk skripsi: Membuat tabel sppd_requests untuk menyimpan pengajuan SPPD.
     */
    public function up(): void
    {
        Schema::create('sppd_requests', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete()->comment('Pegawai yang mengajukan');
            $table->string('nomor_surat')->nullable()->comment('Diisi saat disetujui');
            $table->text('maksud_dinas')->comment('Tujuan/maksud perjalanan dinas');
            $table->string('tempat_tujuan')->comment('Lokasi tujuan');
            $table->date('tanggal_berangkat')->comment('Tanggal mulai dinas');
            $table->date('tanggal_kembali')->comment('Tanggal selesai dinas');
            $table->integer('lama_hari')->nullable()->comment('Dihitung dari selisih tanggal');
            $table->string('sumber_dana')->nullable()->comment('Sumber dana SPPD');
            $table->string('mata_anggaran')->nullable()->comment('Mata anggaran SPPD');
            $table->string('kendaraan')->nullable()->comment('Jenis kendaraan yang digunakan');
            $table->string('status')->default('DRAFT')->comment('Status pengajuan: DRAFT, PENDING_PPK, dll');
            $table->text('alasan_penolakan')->nullable()->comment('Alasan jika ditolak oleh PPK');
            $table->timestamp('approved_at')->nullable()->comment('Waktu persetujuan');
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete()->comment('PPK yang menyetujui');
            $table->string('file_laporan')->nullable()->comment('Path ke file laporan format PDF');
            $table->string('file_kuitansi')->nullable()->comment('Path ke file kuitansi');
            $table->json('foto_kegiatan')->nullable()->comment('Array path foto kegiatan');
            $table->text('catatan_laporan')->nullable()->comment('Catatan tambahan laporan');
            $table->timestamp('completed_at')->nullable()->comment('Waktu penyelesaian SPPD');
            $table->timestamps();

            // Indeks untuk pencarian yang lebih cepat (skripsi: Optimasi query)
            $table->index('status');
            $table->index('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sppd_requests');
    }
};
