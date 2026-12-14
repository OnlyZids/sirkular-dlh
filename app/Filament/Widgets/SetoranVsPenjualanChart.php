<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use App\Models\Transaction;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;

class SetoranVsPenjualanChart extends ChartWidget
{
    protected static ?string $heading = 'Nilai Setoran vs Penjualan Marketplace';
    protected static ?string $description = 'Uang sampah yang dibayarkan ke warga dibanding hasil penjualan produk daur ulang.';
    protected static ?int $sort = 4;
    protected static ?string $maxHeight = '320px';

    // Tampil selebar dashboard, di bawah dua chart lainnya
    protected int|string|array $columnSpan = 'full';

    // Filter bawaan: jumlah bulan yang ditampilkan
    public ?string $filter = '6';

    protected function getFilters(): ?array
    {
        return [
            '3'  => '3 bulan terakhir',
            '6'  => '6 bulan terakhir',
            '12' => '12 bulan terakhir',
        ];
    }

    protected function getData(): array
    {
        $months = (int) ($this->filter ?? 6);

        $labels = [];
        $setoran = [];
        $penjualan = [];

        for ($i = $months - 1; $i >= 0; $i--) {
            $start = Carbon::now()->startOfMonth()->subMonths($i);
            $end = $start->copy()->endOfMonth();

            $labels[] = $start->copy()->locale('id')->translatedFormat('M Y');

            // Nilai setoran sampah yang sudah selesai (saldo masuk ke warga)
            $setoran[] = (float) Transaction::where('status', 'completed')
                ->whereBetween('updated_at', [$start, $end])
                ->sum('total_value');

            // Nilai pesanan marketplace yang sudah selesai
            $penjualan[] = (float) Order::where('status', 'completed')
                ->whereBetween('updated_at', [$start, $end])
                ->sum('total_price');
        }

        return [
            'datasets' => [
                [
                    'label' => 'Nilai Setoran Warga',
                    'data' => $setoran,
                    'backgroundColor' => '#22c55e', // hijau
                    'borderRadius' => 6,
                    'maxBarThickness' => 28,
                ],
                [
                    'label' => 'Penjualan Marketplace',
                    'data' => $penjualan,
                    'backgroundColor' => '#3b82f6', // biru
                    'borderRadius' => 6,
                    'maxBarThickness' => 28,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            // Format angka mengikuti locale Indonesia (1.250.000) tanpa perlu JavaScript tambahan
            'locale' => 'id-ID',
            'plugins' => [
                'legend' => [
                    'display' => true,
                    'position' => 'bottom',
                    'labels' => ['usePointStyle' => true, 'boxWidth' => 8, 'padding' => 16],
                ],
            ],
            'scales' => [
                'x' => ['grid' => ['display' => false]],
                'y' => [
                    'beginAtZero' => true,
                    'title' => ['display' => true, 'text' => 'Rupiah'],
                    'grid' => ['borderDash' => [4, 4]],
                ],
            ],
        ];
    }
}
