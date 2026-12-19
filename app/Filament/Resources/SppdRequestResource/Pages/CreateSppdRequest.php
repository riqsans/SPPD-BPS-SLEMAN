<?php

namespace App\Filament\Resources\SppdRequestResource\Pages;

use App\Filament\Resources\SppdRequestResource;
use App\Models\SppdRequest;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateSppdRequest extends CreateRecord
{
    protected static string $resource = SppdRequestResource::class;

    /**
     * Memodifikasi data form sebelum disimpan (hook Filament).
     * Komentar untuk skripsi: Memastikan pengajuan SPPD yang baru dibuat
     * selalu terhubung dengan user yang sedang login dan statusnya diatur ke DRAFT.
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['user_id'] = auth()->id();
        $data['status'] = SppdRequest::STATUS_DRAFT; // Status awal selalu DRAFT

        return $data;
    }

    /**
     * Validasi sebelum create: Mengecek apakah pegawai sudah ada jadwal di tanggal yang sama.
     * Komentar untuk skripsi: Menjamin aturan bisnis SOP BPS butir 4 ditampilkan dengan
     * notifikasi yang ramah pengguna di antarmuka Filament.
     */
    protected function beforeCreate(): void
    {
        $userId = auth()->id();
        $berangkat = $this->data['tanggal_berangkat'] ?? null;
        $kembali = $this->data['tanggal_kembali'] ?? null;

        if ($berangkat && $kembali) {
            $exists = SppdRequest::where('user_id', $userId)
                ->whereNotIn('status', [SppdRequest::STATUS_REJECTED, SppdRequest::STATUS_EXPIRED])
                ->where(function ($query) use ($berangkat, $kembali) {
                    $query->whereBetween('tanggal_berangkat', [$berangkat, $kembali])
                          ->orWhereBetween('tanggal_kembali', [$berangkat, $kembali])
                          ->orWhere(function ($q) use ($berangkat, $kembali) {
                              $q->where('tanggal_berangkat', '<=', $berangkat)
                                ->where('tanggal_kembali', '>=', $kembali);
                          });
                })
                ->exists();

            if ($exists) {
                \Filament\Notifications\Notification::make()
                    ->title('Jadwal Bentrok!')
                    ->body('Anda sudah memiliki perjalanan dinas aktif pada tanggal tersebut. Sesuai SOP BPS Sleman, satu hari kerja hanya dapat melakukan satu perjalanan dinas.')
                    ->danger()
                    ->persistent()
                    ->send();

                $this->halt();
            }
        }
    }
}
