<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SppdRequestResource\Pages;
use App\Models\SppdRequest;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Actions\Action;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Resource untuk Pengajuan SPPD
 * Komentar untuk skripsi: Resource ini mengatur antarmuka CRUD (Create, Read, Update, Delete) 
 * untuk pengajuan SPPD menggunakan Filament v3.
 */
class SppdRequestResource extends Resource
{
    protected static ?string $model = SppdRequest::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    // Label navigasi menggunakan bahasa Indonesia untuk skripsi
    protected static ?string $navigationLabel = 'Pengajuan SPPD';
    protected static ?string $pluralModelLabel = 'Pengajuan SPPD';
    protected static ?string $modelLabel = 'Pengajuan SPPD';
    protected static ?string $navigationGroup = 'Manajemen SPPD';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // Bagian Informasi Dinas
                Forms\Components\Section::make('Informasi Dinas')
                    ->description('Detail maksud dan tujuan perjalanan dinas')
                    ->schema([
                        Forms\Components\Textarea::make('maksud_dinas')
                            ->label('Maksud Perjalanan Dinas')
                            ->required()
                            ->maxLength(65535)
                            ->columnSpanFull(),
                        Forms\Components\TextInput::make('tempat_tujuan')
                            ->label('Tempat Tujuan')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                    ]),

                // Bagian Jadwal & Akomodasi
                Forms\Components\Section::make('Jadwal & Akomodasi')
                    ->schema([
                        Forms\Components\DatePicker::make('tanggal_berangkat')
                            ->label('Tanggal Berangkat')
                            ->required(),
                        Forms\Components\DatePicker::make('tanggal_kembali')
                            ->label('Tanggal Kembali')
                            ->required()
                            ->afterOrEqual('tanggal_berangkat'),
                        Forms\Components\Select::make('kendaraan')
                            ->label('Kendaraan')
                            ->options([
                                'Mobil Dinas' => 'Mobil Dinas',
                                'Kendaraan Umum' => 'Kendaraan Umum',
                                'Pesawat' => 'Pesawat',
                                'Kereta' => 'Kereta',
                            ])
                            ->required(),
                    ])->columns(3),

                // Bagian Pendanaan (Hanya terlihat oleh Admin atau PPK)
                Forms\Components\Section::make('Pendanaan')
                    ->description('Informasi pendanaan (Hanya diisi oleh Admin/PPK)')
                    ->schema([
                        Forms\Components\TextInput::make('sumber_dana')
                            ->label('Sumber Dana')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('mata_anggaran')
                            ->label('Mata Anggaran')
                            ->maxLength(255),
                    ])
                    ->visible(fn () => auth()->user()->isAdmin() || auth()->user()->isPpk())
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nomor_surat')
                    ->label('Nomor Surat')
                    ->searchable()
                    ->sortable()
                    ->placeholder('- Belum Terbit -'),
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Pegawai')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('maksud_dinas')
                    ->label('Maksud Dinas')
                    ->limit(40)
                    ->searchable(),
                Tables\Columns\TextColumn::make('tempat_tujuan')
                    ->label('Tempat Tujuan')
                    ->searchable(),
                Tables\Columns\TextColumn::make('tanggal_berangkat')
                    ->label('Berangkat')
                    ->date('d M Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('tanggal_kembali')
                    ->label('Kembali')
                    ->date('d M Y')
                    ->sortable(),
                // Menampilkan status dengan badge sesuai aturan immutability/lifecycle SPPD
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (SppdRequest $record) => $record->getStatusBadgeColor())
                    ->formatStateUsing(fn (SppdRequest $record) => $record->getStatusLabel()),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status SPPD')
                    ->options([
                        SppdRequest::STATUS_DRAFT => 'Draft',
                        SppdRequest::STATUS_PENDING_PPK => 'Menunggu Persetujuan PPK',
                        SppdRequest::STATUS_APPROVED => 'Disetujui',
                        SppdRequest::STATUS_REJECTED => 'Ditolak',
                        SppdRequest::STATUS_COMPLETED => 'Selesai',
                        SppdRequest::STATUS_EXPIRED => 'Kedaluwarsa',
                    ]),
            ])
            ->actions([
                Action::make('ajukan')
                    ->label('Ajukan ke PPK')
                    ->icon('heroicon-o-paper-airplane')
                    ->color('warning')
                    ->requiresConfirmation()
                    ->visible(fn (SppdRequest $record) => $record->status === SppdRequest::STATUS_DRAFT && auth()->user()->isPegawai() && !auth()->user()->isAdmin() && auth()->id() === $record->user_id)
                    ->action(function (SppdRequest $record) {
                        $record->update(['status' => SppdRequest::STATUS_PENDING_PPK]);
                        \Filament\Notifications\Notification::make()
                            ->title('SPPD Berhasil Diajukan')
                            ->success()
                            ->send();
                    }),
                    
                Action::make('setujui')
                    ->label('Setujui')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (SppdRequest $record) => $record->status === SppdRequest::STATUS_PENDING_PPK && auth()->user()->isPpk())
                    ->form([
                        Forms\Components\TextInput::make('nomor_surat')
                            ->label('Nomor Surat')
                            ->required(),
                        Forms\Components\TextInput::make('sumber_dana')
                            ->label('Sumber Dana')
                            ->default('DIPA BPS Kabupaten Sleman'),
                        Forms\Components\TextInput::make('mata_anggaran')
                            ->label('Mata Anggaran'),
                    ])
                    ->action(function (array $data, SppdRequest $record) {
                        $record->update([
                            'status' => SppdRequest::STATUS_APPROVED,
                            'nomor_surat' => $data['nomor_surat'],
                            'sumber_dana' => $data['sumber_dana'],
                            'mata_anggaran' => $data['mata_anggaran'],
                            'approved_at' => now(),
                            'approved_by' => auth()->id(),
                        ]);
                        \Filament\Notifications\Notification::make()
                            ->title('SPPD Disetujui')
                            ->success()
                            ->send();
                    }),
                    
                Action::make('tolak')
                    ->label('Tolak')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn (SppdRequest $record) => $record->status === SppdRequest::STATUS_PENDING_PPK && auth()->user()->isPpk())
                    ->form([
                        Forms\Components\Textarea::make('alasan_penolakan')
                            ->label('Alasan Penolakan')
                            ->required(),
                    ])
                    ->action(function (array $data, SppdRequest $record) {
                        $record->update([
                            'status' => SppdRequest::STATUS_REJECTED,
                            'alasan_penolakan' => $data['alasan_penolakan'],
                        ]);
                        \Filament\Notifications\Notification::make()
                            ->title('SPPD Ditolak')
                            ->danger()
                            ->send();
                    }),
                    
                Action::make('upload_laporan')
                    ->label('Isi Laporan & Selesaikan')
                    ->icon('heroicon-o-cloud-arrow-up')
                    ->color('info')
                    ->visible(fn (SppdRequest $record) => $record->status === SppdRequest::STATUS_APPROVED && auth()->user()->isPegawai() && !auth()->user()->isAdmin() && auth()->id() === $record->user_id)
                    ->form([
                        // Blok A: Data Umum Laporan Pengawasan
                        Forms\Components\Section::make('Blok A — Data Umum Laporan Pengawasan')
                            ->schema([
                                Forms\Components\TextInput::make('program_pembiayai')
                                    ->label('Program yang Membiayai')
                                    ->default('Penyediaan dan Pelayanan Informasi Statistik')
                                    ->required(),
                                Forms\Components\TextInput::make('komponen_diperiksa')
                                    ->label('Komponen yang Diperiksa')
                                    ->placeholder('Contoh: GG 2905 BMA 004 005 A 524113'),
                            ])->columns(2),

                        // Blok B: Uraian Kegiatan
                        Forms\Components\Section::make('Blok B — Uraian Kegiatan (Ringkasan Hasil)')
                            ->schema([
                                Forms\Components\Textarea::make('uraian_kegiatan')
                                    ->label('Uraian Kegiatan')
                                    ->placeholder('Tuliskan ringkasan hasil kegiatan perjalanan dinas...')
                                    ->rows(6)
                                    ->required(),
                            ]),

                        // Upload Berkas Pendukung
                        Forms\Components\Section::make('Berkas Pendukung')
                            ->schema([
                                Forms\Components\FileUpload::make('file_laporan')
                                    ->label('File Laporan Kegiatan (PDF)')
                                    ->acceptedFileTypes(['application/pdf'])
                                    ->directory('laporan'),
                                Forms\Components\FileUpload::make('file_kuitansi')
                                    ->label('File Kuitansi/Bukti Bayar')
                                    ->directory('kuitansi'),
                                Forms\Components\FileUpload::make('foto_kegiatan')
                                    ->label('Foto Dokumentasi Kegiatan')
                                    ->image()
                                    ->multiple()
                                    ->directory('foto'),
                                Forms\Components\Textarea::make('catatan_laporan')
                                    ->label('Catatan Tambahan'),
                            ])->columns(2),
                    ])
                    ->action(function (array $data, SppdRequest $record) {
                        $record->update([
                            'status' => SppdRequest::STATUS_COMPLETED,
                            'program_pembiayai' => $data['program_pembiayai'] ?? null,
                            'komponen_diperiksa' => $data['komponen_diperiksa'] ?? null,
                            'uraian_kegiatan' => $data['uraian_kegiatan'] ?? null,
                            'file_laporan' => $data['file_laporan'] ?? null,
                            'file_kuitansi' => $data['file_kuitansi'] ?? null,
                            'foto_kegiatan' => $data['foto_kegiatan'] ?? null,
                            'catatan_laporan' => $data['catatan_laporan'] ?? null,
                            'completed_at' => now(),
                        ]);
                        \Filament\Notifications\Notification::make()
                            ->title('Laporan Berhasil Disimpan')
                            ->success()
                            ->send();
                    }),
                    
                // Cetak Bukti Kehadiran — tanggal otomatis = tanggal cetak (SOP butir 3)
                Action::make('cetak_bukti_kehadiran')
                    ->label('Bukti Kehadiran')
                    ->icon('heroicon-o-clipboard-document-check')
                    ->color('gray')
                    ->url(fn (SppdRequest $record) => route('sppd.bukti-kehadiran', $record))
                    ->openUrlInNewTab()
                    ->visible(fn (SppdRequest $record) => in_array($record->status, [SppdRequest::STATUS_APPROVED, SppdRequest::STATUS_COMPLETED, SppdRequest::STATUS_EXPIRED])),

                Action::make('cetak_surat_tugas')
                    ->label('Surat Tugas')
                    ->icon('heroicon-o-printer')
                    ->url(fn (SppdRequest $record) => route('sppd.surat-tugas', $record))
                    ->openUrlInNewTab()
                    ->visible(fn (SppdRequest $record) => in_array($record->status, [SppdRequest::STATUS_APPROVED, SppdRequest::STATUS_COMPLETED, SppdRequest::STATUS_EXPIRED])),
                    
                Action::make('cetak_sppd')
                    ->label('Cetak SPPD')
                    ->icon('heroicon-o-printer')
                    ->url(fn (SppdRequest $record) => route('sppd.sppd-document', $record))
                    ->openUrlInNewTab()
                    ->visible(fn (SppdRequest $record) => in_array($record->status, [SppdRequest::STATUS_APPROVED, SppdRequest::STATUS_COMPLETED, SppdRequest::STATUS_EXPIRED])),
                    
                // Cetak Laporan Pengawasan — hanya setelah laporan diisi (COMPLETED)
                Action::make('cetak_laporan_pengawasan')
                    ->label('Laporan Pengawasan')
                    ->icon('heroicon-o-document-chart-bar')
                    ->color('success')
                    ->url(fn (SppdRequest $record) => route('sppd.laporan-pengawasan', $record))
                    ->openUrlInNewTab()
                    ->visible(fn (SppdRequest $record) => $record->status === SppdRequest::STATUS_COMPLETED),

                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    \pxlrbt\FilamentExcel\Actions\Tables\ExportBulkAction::make()
                        ->label('Export Excel (Pilihan)')
                        ->exports([
                            \pxlrbt\FilamentExcel\Exports\ExcelExport::make('sppd_bulk')
                                ->fromTable()
                                ->withFilename(fn () => 'Rekap_SPPD_Pilihan_' . date('Y-m-d'))
                                ->withColumns([
                                    \pxlrbt\FilamentExcel\Columns\Column::make('nomor_surat')->heading('Nomor Surat')->formatStateUsing(fn ($record) => $record->nomor_surat ?? '- Belum Terbit -'),
                                    \pxlrbt\FilamentExcel\Columns\Column::make('user.name')->heading('Nama Pegawai'),
                                    \pxlrbt\FilamentExcel\Columns\Column::make('user.nip')->heading('NIP'),
                                    \pxlrbt\FilamentExcel\Columns\Column::make('maksud_dinas')->heading('Maksud Perjalanan Dinas'),
                                    \pxlrbt\FilamentExcel\Columns\Column::make('tempat_tujuan')->heading('Tempat Tujuan'),
                                    \pxlrbt\FilamentExcel\Columns\Column::make('tanggal_berangkat')->heading('Tanggal Berangkat')->formatStateUsing(fn ($record) => $record->tanggal_berangkat?->format('d/m/Y')),
                                    \pxlrbt\FilamentExcel\Columns\Column::make('tanggal_kembali')->heading('Tanggal Kembali')->formatStateUsing(fn ($record) => $record->tanggal_kembali?->format('d/m/Y')),
                                    \pxlrbt\FilamentExcel\Columns\Column::make('lama_hari')->heading('Lama (Hari)'),
                                    \pxlrbt\FilamentExcel\Columns\Column::make('kendaraan')->heading('Kendaraan'),
                                    \pxlrbt\FilamentExcel\Columns\Column::make('status')->heading('Status SPPD')->formatStateUsing(fn ($record) => $record->getStatusLabel()),
                                    \pxlrbt\FilamentExcel\Columns\Column::make('sumber_dana')->heading('Sumber Dana'),
                                    \pxlrbt\FilamentExcel\Columns\Column::make('mata_anggaran')->heading('Mata Anggaran'),
                                ]),
                        ]),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    /**
     * Hak Akses: HANYA Pegawai yang boleh membuat SPPD.
     * Administrator dan PPK dilarang membuat SPPD (Admin hanya memantau).
     */
    public static function canCreate(): bool
    {
        $user = auth()->user();
        return $user && $user->isPegawai() && !$user->isAdmin();
    }

    /**
     * Hak Akses: HANYA Pegawai pemilik dengan status DRAFT yang boleh mengedit.
     * Administrator dan PPK dilarang keras mengubah isi SPPD pegawai.
     */
    public static function canEdit(Model $record): bool
    {
        $user = auth()->user();
        return $user && $user->isPegawai() && !$user->isAdmin() && $user->id === $record->user_id && $record->status === SppdRequest::STATUS_DRAFT;
    }

    /**
     * Hak Akses: HANYA Pegawai pemilik dengan status DRAFT yang boleh menghapus.
     * Administrator dilarang menghapus pengajuan dinas pegawai.
     */
    public static function canDelete(Model $record): bool
    {
        $user = auth()->user();
        return $user && $user->isPegawai() && !$user->isAdmin() && $user->id === $record->user_id && $record->status === SppdRequest::STATUS_DRAFT;
    }

    public static function canDeleteAny(): bool
    {
        return false;
    }

    /**
     * Membatasi query untuk Pegawai agar hanya melihat pengajuannya sendiri.
     */
    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();

        $user = auth()->user();
        
        // Aturan visibilitas data:
        // Pegawai HANYA dapat melihat data pengajuannya sendiri, KECUALI dia juga memiliki role admin.
        if ($user->isPegawai() && !$user->isAdmin()) {
            $query->where('user_id', $user->id);
        }

        return $query;
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSppdRequests::route('/'),
            'create' => Pages\CreateSppdRequest::route('/create'),
            'view' => Pages\ViewSppdRequest::route('/{record}'),
            'edit' => Pages\EditSppdRequest::route('/{record}/edit'),
        ];
    }
}
