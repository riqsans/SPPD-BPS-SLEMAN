<?php

namespace App\Filament\Resources\SppdRequestResource\Pages;

use App\Filament\Resources\SppdRequestResource;
use App\Models\SppdRequest;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSppdRequest extends EditRecord
{
    protected static string $resource = SppdRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }

    /**
     * Memodifikasi tombol aksi pada form (hook Filament).
     * Komentar untuk skripsi: Aturan immutability - Form tidak dapat disimpan (tombol simpan disembunyikan)
     * jika status pengajuan bukan DRAFT atau PENDING_PPK. Hal ini menjaga integritas data setelah SPPD diproses.
     */
    protected function getFormActions(): array
    {
        $status = $this->record->status;

        // Jika status bukan DRAFT atau PENDING_PPK, jangan tampilkan tombol simpan/batal
        if (!in_array($status, [SppdRequest::STATUS_DRAFT, SppdRequest::STATUS_PENDING_PPK])) {
            return [];
        }

        return parent::getFormActions();
    }
}
