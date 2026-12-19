<?php

namespace App\Filament\Widgets;

use App\Models\SppdRequest;
use Filament\Widgets\ChartWidget;

class SppdChart extends ChartWidget
{
    protected static ?string $heading = 'Grafik Pengajuan SPPD (Tahun Ini)';

    protected static ?int $sort = 2;

    protected function getData(): array
    {
        $year = now()->year;
        
        // Ambil data tahun ini dan kelompokkan di PHP agar kompatibel dengan engine database apapun
        $sppds = SppdRequest::whereYear('created_at', $year)->get();
        
        $data = array_fill(1, 12, 0);
        foreach ($sppds as $sppd) {
            $month = (int) $sppd->created_at->format('n');
            $data[$month]++;
        }

        $labels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        return [
            'datasets' => [
                [
                    'label' => 'Total Pengajuan SPPD',
                    'data' => array_values($data),
                    'backgroundColor' => '#3b82f6',
                    'borderColor' => '#93c5fd',
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
