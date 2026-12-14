<?php

namespace App\Models;

use App\Services\WalletService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class Order extends Model
{
    use HasFactory;

    /** Nominal donasi penghijauan (satu sumber kebenaran untuk server). */
    public const DONATION = 2000;

    protected $fillable = [
        'user_id', 'product_id', 'quantity', 'total_price', 'status',
        'recipient_name', 'phone', 'address', 'payment_method',
        'donation', 'payment_ref', 'snap_token', 'paid_at', 'seller_paid_at', 'hidden_at',
    ];

    protected $casts = [
        'paid_at' => 'datetime',
        'seller_paid_at' => 'datetime',
        'hidden_at' => 'datetime',
    ];

    // Relasi ke Pembeli
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /** Nilai barang saja (tanpa donasi). Inilah hak penjual. */
    public function subtotal(): float
    {
        return (float) $this->total_price - (float) $this->donation;
    }

    /** Batalkan pesanan; stok dikembalikan otomatis oleh hook di bawah. */
    public function cancelAndRestock(): bool
    {
        return DB::transaction(function () {
            $order = static::whereKey($this->id)->lockForUpdate()->first();

            if (! $order || ! in_array($order->status, ['pending', 'cod'], true)) {
                return false;
            }

            $order->update(['status' => 'cancelled']);
            $this->setRawAttributes($order->getAttributes(), true);

            return true;
        });
    }

    /** Bayar penjual satu kali saja saat pesanan selesai. */
    public function payoutSellerIfCompleted(): void
    {
        if ($this->status !== 'completed' || $this->seller_paid_at !== null) {
            return;
        }

        DB::transaction(function () {
            $fresh = static::whereKey($this->id)->lockForUpdate()->first();

            if (! $fresh || $fresh->seller_paid_at !== null) {
                return;
            }

            $sellerId = $fresh->product?->user_id;
            $amount = $fresh->subtotal();

            if (! $sellerId) {
                Log::warning("Order #{$fresh->id} selesai tetapi penjual tidak ditemukan; saldo tidak dikreditkan.");
                return;
            }

            if ($amount > 0) {
                app(WalletService::class)->credit($sellerId, $amount, 'Penjualan pesanan #' . $fresh->id, $fresh);
            }

            $fresh->forceFill(['seller_paid_at' => now()])->saveQuietly();

            $this->setAttribute('seller_paid_at', $fresh->seller_paid_at);
            $this->syncOriginalAttribute('seller_paid_at');
        });
    }

    protected static function booted()
    {
        // Stok kembali saat pesanan dibatalkan (dari mana pun: situs maupun panel admin)
        static::updated(function (Order $order) {
            if (
                $order->wasChanged('status')
                && $order->status === 'cancelled'
                && in_array($order->getOriginal('status'), ['pending', 'cod', 'paid', 'shipped'], true)
            ) {
                $order->product?->increment('stock', $order->quantity);
            }
        });

        // Saldo penjual bertambah tepat sekali ketika pesanan completed
        static::saved(function (Order $order) {
            $order->payoutSellerIfCompleted();
        });
    }
}
