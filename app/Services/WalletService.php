<?php

namespace App\Services;

use App\Exceptions\InsufficientBalance;
use App\Models\User;
use App\Models\WalletLedger;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

/**
 * Satu-satunya pintu untuk mengubah saldo.
 * - Atomik (transaksi database + lock baris user)
 * - Tidak bisa minus
 * - Setiap perubahan tercatat di wallet_ledgers
 */
class WalletService
{
    public function credit(User|int $user, float $amount, string $description, ?Model $reference = null): WalletLedger
    {
        return $this->apply($user, abs($amount), $description, $reference);
    }

    /** @throws InsufficientBalance */
    public function debit(User|int $user, float $amount, string $description, ?Model $reference = null): WalletLedger
    {
        return $this->apply($user, -abs($amount), $description, $reference);
    }

    private function apply(User|int $user, float $delta, string $description, ?Model $reference): WalletLedger
    {
        return DB::transaction(function () use ($user, $delta, $description, $reference) {
            $id = $user instanceof User ? $user->id : $user;

            $locked = User::whereKey($id)->lockForUpdate()->firstOrFail();
            $newBalance = round((float) $locked->wallet_balance + $delta, 2);

            if ($newBalance < 0) {
                throw new InsufficientBalance();
            }

            $locked->forceFill(['wallet_balance' => $newBalance])->saveQuietly();

            if ($user instanceof User) {
                $user->setAttribute('wallet_balance', $newBalance);
                $user->syncOriginalAttribute('wallet_balance');
            }

            return WalletLedger::create([
                'user_id' => $locked->id,
                'type' => $delta >= 0 ? 'credit' : 'debit',
                'amount' => abs($delta),
                'balance_after' => $newBalance,
                'description' => $description,
                'reference_type' => $reference?->getMorphClass(),
                'reference_id' => $reference?->getKey(),
            ]);
        });
    }
}
