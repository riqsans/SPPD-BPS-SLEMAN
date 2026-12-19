<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Komentar untuk skripsi: Migration ini menambahkan field-field baru
     * untuk mendukung fitur Laporan Pengawasan sesuai SOP BPS Sleman.
     */
    public function up(): void
    {
        Schema::table('sppd_requests', function (Blueprint $table) {
            // Field Blok A — Laporan Pengawasan
            $table->string('program_pembiayai')->nullable()
                ->default('Penyediaan dan Pelayanan Informasi Statistik')
                ->comment('Program yang membiayai perjalanan dinas')
                ->after('catatan_laporan');

            $table->string('komponen_diperiksa')->nullable()
                ->comment('Komponen yang diperiksa, contoh: GG 2905 BMA 004 005 A 524113')
                ->after('program_pembiayai');

            // Field Blok B — Uraian Kegiatan
            $table->text('uraian_kegiatan')->nullable()
                ->comment('Ringkasan hasil kegiatan (Blok B Laporan Pengawasan)')
                ->after('komponen_diperiksa');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sppd_requests', function (Blueprint $table) {
            $table->dropColumn([
                'program_pembiayai',
                'komponen_diperiksa',
                'uraian_kegiatan',
            ]);
        });
    }
};
