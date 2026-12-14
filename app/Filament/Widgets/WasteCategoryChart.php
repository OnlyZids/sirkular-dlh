<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\TransactionDetail;
use Illuminate\Support\Facades\DB;

class WasteCategoryChart extends ChartWidget
{
    protected static ?string $heading = 'Komposisi Jenis Sampah (Kg)';
    protected static ?int $sort = 3;

    // Batasi tinggi supaya donat tidak membesar mengikuti lebar kartu
    protected static ?string $maxHeight = '260px';

    protected function getData(): array
    {
        $data = TransactionDetail::join('transactions', 'transaction_details.transaction_id', '=', 'transactions.id')
            ->join('waste_categories', 'transaction_details.waste_category_id', '=', 'waste_categories.id')
            ->where('transactions.status', 'completed')
            ->select('waste_categories.name as category_name', DB::raw('SUM(transaction_details.weight_kg) as total'))
            ->groupBy('waste_categories.name')
            ->orderByDesc('total')
            ->pluck('total', 'category_name')
            ->toArray();

        // Tampilkan 5 jenis terbanyak, sisanya digabung jadi "Lainnya" agar legend tetap rapi
        if (count($data) > 5) {
            $top = array_slice($data, 0, 5, true);
            $top['Lainnya'] = array_sum(array_slice($data, 5));
            $data = $top;
        }

        // Data kosong: tampilkan donat abu-abu
        if (empty($data)) {
            return [
                'datasets' => [
                    [
                        'label' => 'Belum Ada Setoran',
                        'data' => [1],
                        'backgroundColor' => ['#e2e8f0'],
                        'borderWidth' => 0,
                    ],
                ],
                'labels' => ['Data Masih Kosong'],
            ];
        }

        return [
            'datasets' => [
                [
                    'label' => 'Total Berat (Kg)',
                    'data' => array_values($data),
                    'backgroundColor' => [
                        '#22c55e', // hijau
                        '#3b82f6', // biru
                        '#f59e0b', // kuning
                        '#8b5cf6', // ungu
                        '#14b8a6', // teal
                        '#ef4444', // merah
                        '#ec4899', // pink
                        '#64748b', // abu
                    ],
                    'borderWidth' => 0,
                    'hoverOffset' => 4,
                ],
            ],
            'labels' => array_keys($data),
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getOptions(): array
    {
        return [
            // Lubang tengah lebih besar = donat terlihat lebih ramping dan modern
            'cutout' => '68%',
            'scales' => [
                'x' => ['display' => false],
                'y' => ['display' => false],
            ],
            'plugins' => [
                'legend' => [
                    'display' => true,
                    'position' => 'right', // legend di samping, seperti di desain referensi
                    'labels' => [
                        'usePointStyle' => true,
                        'boxWidth' => 8,
                        'padding' => 14,
                    ],
                ],
            ],
        ];
    }
}
