<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Komentar untuk skripsi: Menambahkan field pegawai pada tabel users.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('nip', 18)->unique()->nullable()->after('email_verified_at')->comment('Nomor Induk Pegawai');
            $table->string('jabatan')->nullable()->after('nip')->comment('Jabatan pegawai');
            $table->string('pangkat_golongan')->nullable()->after('jabatan')->comment('Pangkat dan Golongan');
            $table->string('unit_kerja')->default('BPS Kabupaten Sleman')->after('pangkat_golongan')->comment('Unit kerja');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['nip', 'jabatan', 'pangkat_golongan', 'unit_kerja']);
        });
    }
};
