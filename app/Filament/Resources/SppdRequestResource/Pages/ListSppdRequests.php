<?php

namespace App\Filament\Resources\SppdRequestResource\Pages;

use App\Filament\Resources\SppdRequestResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use pxlrbt\FilamentExcel\Actions\Pages\ExportAction;
use pxlrbt\FilamentExcel\Columns\Column;
use pxlrbt\FilamentExcel\Exports\ExcelExport;

class ListSppdRequests extends ListRecords
{
    protected static string $resource = SppdRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ExportAction::make()
                ->label('Export Excel')
                ->color('success')
                ->icon('heroicon-o-document-arrow-down')
                ->exports([
                    ExcelExport::make('sppd')
                        ->fromTable()
                        ->withFilename(fn () => 'Rekap_SPPD_BPS_Sleman_' . date('Y-m-d'))
                        ->withColumns([
                            Column::make('nomor_surat')->heading('Nomor Surat')->formatStateUsing(fn ($record) => $record->nomor_surat ?? '- Belum Terbit -'),
                            Column::make('user.name')->heading('Nama Pegawai'),
                            Column::make('user.nip')->heading('NIP'),
                            Column::make('maksud_dinas')->heading('Maksud Perjalanan Dinas'),
                            Column::make('tempat_tujuan')->heading('Tempat Tujuan'),
                            Column::make('tanggal_berangkat')->heading('Tanggal Berangkat')->formatStateUsing(fn ($record) => $record->tanggal_berangkat?->format('d/m/Y')),
                            Column::make('tanggal_kembali')->heading('Tanggal Kembali')->formatStateUsing(fn ($record) => $record->tanggal_kembali?->format('d/m/Y')),
                            Column::make('lama_hari')->heading('Lama (Hari)'),
                            Column::make('kendaraan')->heading('Kendaraan'),
                            Column::make('status')->heading('Status SPPD')->formatStateUsing(fn ($record) => $record->getStatusLabel()),
                            Column::make('sumber_dana')->heading('Sumber Dana'),
                            Column::make('mata_anggaran')->heading('Mata Anggaran'),
                        ]),
                ]),
            Actions\CreateAction::make()
                ->visible(fn () => auth()->user()->isPegawai() && !auth()->user()->isAdmin()),
        ];
    }
}
