<?php

namespace App\Filament\Widgets;

use App\Models\Transaction;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;

class TransactionChart extends ChartWidget
{
    protected static ?string $heading = 'Tren Setoran Sampah';
    protected static ?string $description = '7 hari terakhir, hanya setoran yang sudah selesai.';
    protected static ?int $sort = 2;
    protected static ?string $maxHeight = '280px';

    protected function getData(): array
    {
        $dataBerat = [];
        $labelTanggal = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $labelTanggal[] = $date->copy()->locale('id')->translatedFormat('d M');

            $dataBerat[] = (float) Transaction::whereDate('updated_at', $date)
                ->where('status', 'completed')
                ->sum('total_weight');
        }

        return [
            'datasets' => [
                [
                    'label' => 'Sampah Terkumpul (Kg)',
                    'data' => $dataBerat,
                    'fill' => 'start',
                    'backgroundColor' => 'rgba(34, 197, 94, 0.15)',
                    'borderColor' => '#16a34a',
                    'borderWidth' => 2.5,
                    'tension' => 0.4,
                    'pointRadius' => 0,
                    'pointHoverRadius' => 5,
                    'pointBackgroundColor' => '#16a34a',
                ],
            ],
            'labels' => $labelTanggal,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => ['legend' => ['display' => false]],
            'interaction' => ['intersect' => false, 'mode' => 'index'],
            'scales' => [
                'x' => ['grid' => ['display' => false]],
                'y' => [
                    'beginAtZero' => true,
                    'grid' => ['borderDash' => [4, 4]],
                ],
            ],
        ];
    }
}
