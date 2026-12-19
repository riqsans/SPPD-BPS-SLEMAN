<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasName;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

/**
 * Model User untuk Sistem SPPD BPS Sleman
 * Komentar untuk skripsi: Model ini mengatur autentikasi dan otorisasi pengguna.
 */
class User extends Authenticatable implements FilamentUser, HasName
{
    use HasFactory, Notifiable, HasRoles;

    /**
     * Atribut yang dapat diisi secara massal (mass assignable).
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'nip',
        'jabatan',
        'pangkat_golongan',
        'unit_kerja',
    ];

    /**
     * Atribut yang disembunyikan saat serialisasi.
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Tipe casting untuk atribut tertentu.
     * @var array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Relasi ke pengajuan SPPD yang dibuat oleh pengguna ini.
     * @return HasMany
     */
    public function sppdRequests(): HasMany
    {
        return $this->hasMany(SppdRequest::class);
    }

    /**
     * Relasi ke pengajuan SPPD yang disetujui oleh pengguna ini (untuk PPK).
     * @return HasMany
     */
    public function approvedSppds(): HasMany
    {
        return $this->hasMany(SppdRequest::class, 'approved_by');
    }

    /**
     * Mengecek apakah pengguna memiliki peran admin.
     * @return bool
     */
    public function isAdmin(): bool
    {
        return $this->hasRole('admin');
    }

    /**
     * Mengecek apakah pengguna memiliki peran PPK.
     * @return bool
     */
    public function isPpk(): bool
    {
        return $this->hasRole('ppk');
    }

    /**
     * Mengecek apakah pengguna memiliki peran pegawai.
     * @return bool
     */
    public function isPegawai(): bool
    {
        return $this->hasRole('pegawai');
    }

    /**
     * Menentukan apakah pengguna dapat mengakses panel Filament tertentu.
     * Skripsi: Semua role diarahkan ke satu panel ('admin'), menu dibatasi oleh policy.
     * @param Panel $panel
     * @return bool
     */
    public function canAccessPanel(Panel $panel): bool
    {
        return true;
    }

    /**
     * Mendapatkan nama pengguna untuk ditampilkan di antarmuka Filament.
     * @return string
     */
    public function getFilamentName(): string
    {
        return $this->name;
    }
}
