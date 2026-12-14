<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction as MidtransTransaction;

class MidtransService
{
    public function __construct()
    {
        Config::$serverKey = (string) config('services.midtrans.server_key');
        Config::$isProduction = (bool) config('services.midtrans.is_production');
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    /** Buat token Snap untuk pesanan dan simpan referensinya. */
    public function createSnapToken(Order $order, Product $product): string
    {
        $ref = 'SRKLR-' . $order->id . '-' . time();

        // Kuantitas selalu 1 dengan harga total baris: bahan baku bisa berat desimal (2,5 Kg)
        // sedangkan Midtrans hanya menerima kuantitas bilangan bulat.
        $unit = $product->type === 'bahan_baku' ? 'Kg' : 'Pcs';
        $items = [[
            'id' => (string) $product->id,
            'price' => (int) round($order->subtotal()),
            'quantity' => 1,
            'name' => Str::limit($product->title . ' (' . (float) $order->quantity . ' ' . $unit . ')', 50, ''),
        ]];

        if ($order->donation > 0) {
            $items[] = [
                'id' => 'DONASI-01',
                'price' => (int) $order->donation,
                'quantity' => 1,
                'name' => 'Donasi Penghijauan DLH',
            ];
        }

        $token = Snap::getSnapToken([
            'transaction_details' => [
                'order_id' => $ref,
                'gross_amount' => (int) round($order->total_price),
            ],
            'customer_details' => [
                'first_name' => $order->recipient_name,
                'email' => $order->user?->email,
                'phone' => $order->phone,
            ],
            'item_details' => $items,
        ]);

        $order->forceFill(['payment_ref' => $ref, 'snap_token' => $token])->saveQuietly();

        return $token;
    }

    /** Status resmi dari server Midtrans (bukan dari browser). */
    public function fetchStatus(string $ref): array
    {
        return json_decode(json_encode(MidtransTransaction::status($ref)), true) ?? [];
    }

    /** Sinkronkan pesanan dengan status resmi Midtrans. Mengembalikan status pesanan terbaru. */
    public function sync(Order $order): string
    {
        if (! $order->payment_ref) {
            return $order->status;
        }

        try {
            $status = $this->fetchStatus($order->payment_ref);
        } catch (\Throwable $e) {
            // Belum ada transaksi di sisi Midtrans (pengguna belum memilih metode bayar)
            Log::info("Midtrans status {$order->payment_ref}: " . $e->getMessage());
            return $order->fresh()->status;
        }

        $this->apply($order, $status);

        return $order->fresh()->status;
    }

    public function apply(Order $order, array $status): void
    {
        $transactionStatus = $status['transaction_status'] ?? null;
        $fraudStatus = $status['fraud_status'] ?? null;
        $gross = (float) ($status['gross_amount'] ?? 0);

        // Nominal harus sama persis dengan tagihan kita
        if (abs($gross - (float) $order->total_price) > 0.5) {
            Log::warning("Midtrans {$order->payment_ref}: nominal {$gross} tidak cocok dengan tagihan {$order->total_price}.");
            return;
        }

        DB::transaction(function () use ($order, $transactionStatus, $fraudStatus) {
            $locked = Order::whereKey($order->id)->lockForUpdate()->first();

            // Idempotent: hanya pesanan yang masih menunggu pembayaran yang diproses
            if (! $locked || $locked->status !== 'pending') {
                return;
            }

            $isPaid = $transactionStatus === 'settlement'
                || ($transactionStatus === 'capture' && $fraudStatus === 'accept');

            if ($isPaid) {
                $locked->update(['status' => 'paid', 'paid_at' => now()]);
            } elseif (in_array($transactionStatus, ['deny', 'cancel', 'expire', 'failure'], true)) {
                $locked->update(['status' => 'cancelled']);   // stok dikembalikan oleh hook model
            }
        });
    }

    public function validSignature(array $payload): bool
    {
        $expected = hash(
            'sha512',
            ($payload['order_id'] ?? '') . ($payload['status_code'] ?? '') . ($payload['gross_amount'] ?? '') . config('services.midtrans.server_key')
        );

        return hash_equals($expected, (string) ($payload['signature_key'] ?? ''));
    }
}
