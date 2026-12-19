<?php

namespace App\Filament\Widgets;

use App\Models\SppdRequest;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SppdStatsOverview extends BaseWidget
{
    /**
     * Mengurutkan widget ini di dashboard agar tampil paling atas
     */
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        return [
            Stat::make('Total Pengajuan SPPD', SppdRequest::count())
                ->description('Seluruh SPPD yang tercatat')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('primary'),
                
            Stat::make('Menunggu Persetujuan PPK', SppdRequest::where('status', SppdRequest::STATUS_PENDING_PPK)->count())
                ->description('Perlu ditindaklanjuti')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),
                
            Stat::make('SPPD Selesai', SppdRequest::where('status', SppdRequest::STATUS_COMPLETED)->count())
                ->description('Laporan telah diunggah')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),
        ];
    }
}
