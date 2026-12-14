<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use App\Models\Transaction;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    // Kartu statis: tidak perlu polling
    protected static ?string $pollingInterval = null;

    protected function getStats(): array
    {
        $awalBulan = now()->startOfMonth();
        $akhirBulan = now()->endOfMonth();

        $totalWarga = User::where('role', 'warga')->count();
        $wargaBaru = User::where('role', 'warga')->where('created_at', '>=', $awalBulan)->count();

        $totalSampah = (float) Transaction::where('status', 'completed')->sum('total_weight');
        $setoranSelesai = Transaction::where('status', 'completed')->count();

        $nilaiSetoran = (float) Transaction::where('status', 'completed')->sum('total_value');
        $nilaiBulanIni = (float) Transaction::where('status', 'completed')
            ->whereBetween('updated_at', [$awalBulan, $akhirBulan])
            ->sum('total_value');

        $totalPesanan = Order::count();
        $omzet = (float) Order::where('status', 'completed')->sum('total_price');

        $rp = fn (float $n): string => 'Rp ' . number_format($n, 0, ',', '.');

        return [
            Stat::make('Total Warga', number_format($totalWarga, 0, ',', '.'))
                ->description('+' . $wargaBaru . ' warga baru bulan ini')
                ->extraAttributes(['class' => 'stat-card stat-green']),

            Stat::make('Sampah Didaur Ulang', number_format($totalSampah, 1, ',', '.') . ' Kg')
                ->description($setoranSelesai . ' setoran selesai')
                ->extraAttributes(['class' => 'stat-card stat-blue']),

            Stat::make('Nilai Setoran Warga', $rp($nilaiSetoran))
                ->description('Bulan ini: ' . $rp($nilaiBulanIni))
                ->extraAttributes(['class' => 'stat-card stat-purple']),

            Stat::make('Pesanan Marketplace', number_format($totalPesanan, 0, ',', '.'))
                ->description('Omzet selesai: ' . $rp($omzet))
                ->extraAttributes(['class' => 'stat-card stat-orange']),
        ];
    }
}
