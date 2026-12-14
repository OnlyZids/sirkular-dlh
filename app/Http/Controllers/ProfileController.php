<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\RewardRedemption;
use App\Models\Transaction;

class ProfileController extends Controller
{
    public function show()
    {
        $user = auth()->user();

        $riwayatSetor = Transaction::where('user_id', $user->id)->whereNull('hidden_at')->latest()->get();
        $riwayatBelanja = Order::with('product')->where('user_id', $user->id)->whereNull('hidden_at')->latest()->get();
        $riwayatReward = RewardRedemption::where('user_id', $user->id)->latest()->get();

        return view('profil', compact('user', 'riwayatSetor', 'riwayatBelanja', 'riwayatReward'));
    }

    public function markNotificationsRead()
    {
        auth()->user()->unreadNotifications->markAsRead();
        return back();
    }

    /** "Hapus" riwayat = sembunyikan dari daftar warga. Data keuangan tetap ada untuk admin. */
    public function hideTransaction(Transaction $transaction)
    {
        abort_unless((int) $transaction->user_id === (int) auth()->id(), 403);

        if ($transaction->status !== 'completed') {
            return back()->with('error', 'Hanya riwayat setoran yang sudah selesai yang bisa dihapus dari daftar.');
        }

        $transaction->forceFill(['hidden_at' => now()])->saveQuietly();

        return back()->with('success', 'Riwayat setoran berhasil dihapus dari daftar.');
    }

    public function hideOrder(Order $order)
    {
        abort_unless((int) $order->user_id === (int) auth()->id(), 403);

        if (! in_array($order->status, ['completed', 'cancelled'], true)) {
            return back()->with('error', 'Pesanan yang masih berjalan tidak bisa dihapus dari daftar.');
        }

        $order->forceFill(['hidden_at' => now()])->saveQuietly();

        return back()->with('success', 'Riwayat belanja berhasil dihapus dari daftar.');
    }
}
