<?php

namespace App\Models;

use App\Services\WalletService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_code', 'user_id', 'waste_bank_id', 'reward_id',
        'total_weight', 'total_value', 'status', 'credited_at', 'hidden_at',
    ];

    protected $casts = [
        'credited_at' => 'datetime',
        'hidden_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function wasteBank()
    {
        return $this->belongsTo(WasteBank::class);
    }

    public function reward()
    {
        return $this->belongsTo(Reward::class);
    }

    public function transactionDetails()
    {
        return $this->hasMany(TransactionDetail::class, 'transaction_id', 'id');
    }

    /**
     * Tambah saldo warga tepat SATU kali ketika setoran completed.
     * Aman terhadap bolak-balik status dan pembuatan langsung dengan status completed.
     */
    public function creditWalletIfCompleted(): void
    {
        if ($this->status !== 'completed' || $this->credited_at !== null || (float) $this->total_value <= 0) {
            return;
        }

        $credited = null;

        DB::transaction(function () use (&$credited) {
            $fresh = static::whereKey($this->id)->lockForUpdate()->first();

            if (! $fresh || $fresh->credited_at !== null) {
                return;
            }

            app(WalletService::class)->credit(
                $fresh->user_id,
                (float) $fresh->total_value,
                'Setoran sampah ' . $fresh->transaction_code,
                $fresh
            );

            $fresh->forceFill(['credited_at' => now()])->saveQuietly();

            $this->setAttribute('credited_at', $fresh->credited_at);
            $this->syncOriginalAttribute('credited_at');
            $credited = $fresh;
        });

        // Notifikasi di luar transaksi: kalau gagal kirim, saldo tetap aman
        if ($credited && $credited->user) {
            try {
                $credited->user->notify(new \App\Notifications\TransaksiSelesai($credited));
            } catch (\Throwable $e) {
                report($e);
            }
        }
    }

    protected static function booted()
    {
        static::saved(function (Transaction $transaction) {
            $transaction->creditWalletIfCompleted();
        });
    }
}
