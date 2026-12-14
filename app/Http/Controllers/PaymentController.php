<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\MidtransService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function __construct(private MidtransService $midtrans)
    {
    }

    /** Lanjutkan pembayaran pesanan yang masih menunggu. */
    public function resume(Order $order)
    {
        abort_unless((int) $order->user_id === (int) auth()->id(), 403);

        if ($order->status !== 'pending' || $order->payment_method !== 'midtrans') {
            return redirect('/profil')->with('error', 'Pesanan ini tidak menunggu pembayaran.');
        }

        $product = $order->product;
        if (! $product) {
            return redirect('/profil')->with('error', 'Produk pesanan ini sudah tidak tersedia.');
        }

        try {
            $snapToken = $order->snap_token ?: $this->midtrans->createSnapToken($order, $product);
        } catch (\Throwable $e) {
            report($e);
            return redirect('/profil')->with('error', 'Gagal membuka pembayaran. Silakan coba lagi.');
        }

        return view('payment', compact('snapToken', 'order', 'product'));
    }

    /**
     * Pengguna kembali dari pop-up Midtrans.
     * Status TIDAK dipercaya dari browser: kita tanya langsung ke server Midtrans.
     */
    public function finish(Order $order)
    {
        abort_unless((int) $order->user_id === (int) auth()->id(), 403);

        if ($order->payment_method !== 'midtrans') {
            return redirect('/profil');
        }

        $status = $this->midtrans->sync($order);

        if (in_array($status, ['paid', 'shipped', 'completed'], true)) {
            return redirect('/profil')->with('success', 'Pembayaran diterima! Pesananmu sedang diproses penjual.');
        }

        if ($status === 'cancelled') {
            return redirect('/profil')->with('error', 'Pembayaran gagal atau kedaluwarsa. Pesanan dibatalkan.');
        }

        return redirect('/profil')->with('success', 'Pembayaran belum kami terima. Status akan diperbarui otomatis setelah pembayaran selesai.');
    }

    /** Webhook dari Midtrans (tanpa login, diverifikasi dengan signature). */
    public function notification(Request $request)
    {
        $payload = $request->all();

        if (! $this->midtrans->validSignature($payload)) {
            abort(403, 'Signature tidak valid.');
        }

        $order = Order::where('payment_ref', $payload['order_id'] ?? '')->first();

        if ($order) {
            // Status resmi diambil ulang dari API Midtrans, bukan dari isi webhook
            $this->midtrans->sync($order);
        }

        return response()->json(['ok' => true]);
    }
}
