<?php

namespace App\Http\Controllers;

use App\Models\Order;

class OrderController extends Controller
{
    public function cancel(Order $order)
    {
        abort_unless((int) $order->user_id === (int) auth()->id(), 403);

        if ($order->status === 'paid') {
            return redirect('/profil')->with('error', 'Pesanan sudah dibayar. Hubungi admin untuk pembatalan dan pengembalian dana.');
        }

        if ($order->cancelAndRestock()) {
            return redirect('/profil')->with('success', 'Pesanan berhasil dibatalkan. Stok barang telah dikembalikan.');
        }

        return redirect('/profil')->with('error', 'Pesanan sudah diproses dan tidak bisa dibatalkan.');
    }
}
