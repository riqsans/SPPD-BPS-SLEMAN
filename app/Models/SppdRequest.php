<?php

namespace App\Models;

use Exception;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * Model SppdRequest
 * Komentar untuk skripsi: Model ini menangani logika dan struktur data pengajuan SPPD.
 */
class SppdRequest extends Model
{
    use HasFactory;

    // Konstanta status pengajuan SPPD
    public const STATUS_DRAFT = 'DRAFT';
    public const STATUS_PENDING_PPK = 'PENDING_PPK';
    public const STATUS_APPROVED = 'APPROVED';
    public const STATUS_REJECTED = 'REJECTED';
    public const STATUS_COMPLETED = 'COMPLETED';
    public const STATUS_EXPIRED = 'EXPIRED';

    /**
     * Atribut yang dapat diisi secara massal (mass assignable).
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'nomor_surat',
        'maksud_dinas',
        'tempat_tujuan',
        'tanggal_berangkat',
        'tanggal_kembali',
        'lama_hari',
        'sumber_dana',
        'mata_anggaran',
        'kendaraan',
        'status',
        'alasan_penolakan',
        'approved_at',
        'approved_by',
        'file_laporan',
        'file_kuitansi',
        'foto_kegiatan',
        'catatan_laporan',
        'completed_at',
        // Field Laporan Pengawasan (SOP BPS)
        'program_pembiayai',
        'komponen_diperiksa',
        'uraian_kegiatan',
    ];

    /**
     * Tipe casting untuk atribut tertentu.
     * @var array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_berangkat' => 'date',
            'tanggal_kembali' => 'date',
            'approved_at' => 'datetime',
            'completed_at' => 'datetime',
            'foto_kegiatan' => 'array',
        ];
    }

    /**
     * Boot method dari model (Event Listener)
     * Komentar untuk skripsi: Aturan immutability - Mencegah perubahan tanggal jika status bukan DRAFT.
     */
    protected static function booted(): void
    {
        // Validasi SOP: 1 hari kerja hanya boleh 1 perjalanan dinas
        static::creating(function (SppdRequest $sppdRequest) {
            $exists = static::where('user_id', $sppdRequest->user_id)
                ->whereNotIn('status', [self::STATUS_REJECTED, self::STATUS_EXPIRED])
                ->where(function ($query) use ($sppdRequest) {
                    $query->whereBetween('tanggal_berangkat', [$sppdRequest->tanggal_berangkat, $sppdRequest->tanggal_kembali])
                          ->orWhereBetween('tanggal_kembali', [$sppdRequest->tanggal_berangkat, $sppdRequest->tanggal_kembali])
                          ->orWhere(function ($q) use ($sppdRequest) {
                              $q->where('tanggal_berangkat', '<=', $sppdRequest->tanggal_berangkat)
                                ->where('tanggal_kembali', '>=', $sppdRequest->tanggal_kembali);
                          });
                })
                ->exists();

            if ($exists) {
                throw new Exception('Pegawai sudah memiliki perjalanan dinas di tanggal yang sama. Sesuai SOP, satu hari kerja hanya dapat melakukan satu perjalanan dinas.');
            }
        });

        static::updating(function (SppdRequest $sppdRequest) {
            // Jika statusnya bukan DRAFT dan ada perubahan pada tanggal berangkat/kembali
            if ($sppdRequest->getOriginal('status') !== self::STATUS_DRAFT) {
                if ($sppdRequest->isDirty('tanggal_berangkat') || $sppdRequest->isDirty('tanggal_kembali')) {
                    throw new Exception('Tanggal berangkat dan kembali tidak dapat diubah setelah dokumen diajukan.');
                }
            }
        });
    }

    /**
     * Accessor untuk menghitung lama hari dinas
     * @return int
     */
    public function getLamaHariAttribute(): int
    {
        if ($this->tanggal_berangkat && $this->tanggal_kembali) {
            return $this->tanggal_berangkat->diffInDays($this->tanggal_kembali) + 1;
        }
        return 0;
    }

    /**
     * Relasi ke pegawai (user) pemohon SPPD.
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke PPK (user) yang menyetujui SPPD.
     * @return BelongsTo
     */
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Scope untuk memfilter berdasarkan status.
     * @param Builder $query
     * @param string $status
     * @return Builder
     */
    public function scopeByStatus(Builder $query, string $status): Builder
    {
        return $query->where('status', $status);
    }

    /**
     * Scope untuk mencari SPPD yang kedaluwarsa (sudah lewat tanggal_berangkat, belum ada laporan).
     * @param Builder $query
     * @return Builder
     */
    public function scopeExpirable(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_APPROVED)
                     ->where('tanggal_berangkat', '<', Carbon::today())
                     ->whereNull('file_laporan');
    }

    /**
     * Mendapatkan warna badge Filament berdasarkan status.
     * @return string
     */
    public function getStatusBadgeColor(): string
    {
        return match ($this->status) {
            self::STATUS_DRAFT => 'gray',
            self::STATUS_PENDING_PPK => 'warning',
            self::STATUS_APPROVED => 'info',
            self::STATUS_REJECTED => 'danger',
            self::STATUS_COMPLETED => 'success',
            self::STATUS_EXPIRED => 'gray',
            default => 'gray',
        };
    }

    /**
     * Mendapatkan label yang mudah dibaca berdasarkan status.
     * @return string
     */
    public function getStatusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_DRAFT => 'Draft',
            self::STATUS_PENDING_PPK => 'Menunggu Persetujuan PPK',
            self::STATUS_APPROVED => 'Disetujui',
            self::STATUS_REJECTED => 'Ditolak',
            self::STATUS_COMPLETED => 'Selesai',
            self::STATUS_EXPIRED => 'Kedaluwarsa',
            default => 'Tidak Diketahui',
        };
    }
}
