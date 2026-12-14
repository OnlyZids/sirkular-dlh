<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Buku besar saldo: setiap perubahan saldo tercatat
        Schema::create('wallet_ledgers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('type', 10);                       // credit | debit
            $table->decimal('amount', 14, 2);
            $table->decimal('balance_after', 14, 2);
            $table->string('description');
            $table->nullableMorphs('reference');
            $table->timestamps();
            $table->index(['user_id', 'created_at']);
        });

        // 2. Catatan penukaran reward (sebelumnya saldo dipotong tanpa catatan apa pun)
        Schema::create('reward_redemptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('reward_id')->nullable()->constrained()->nullOnDelete();
            $table->string('reward_name');
            $table->decimal('amount', 14, 2);
            $table->string('code', 20)->unique();
            $table->string('status', 20)->default('pending'); // pending | claimed
            $table->timestamp('claimed_at')->nullable();
            $table->timestamps();
        });

        // 3. Kolom tambahan pesanan
        Schema::table('orders', function (Blueprint $table) {
            if (! Schema::hasColumn('orders', 'donation'))       $table->unsignedInteger('donation')->default(0);
            if (! Schema::hasColumn('orders', 'payment_ref'))    $table->string('payment_ref')->nullable()->index();
            if (! Schema::hasColumn('orders', 'snap_token'))     $table->string('snap_token')->nullable();
            if (! Schema::hasColumn('orders', 'paid_at'))        $table->timestamp('paid_at')->nullable();
            if (! Schema::hasColumn('orders', 'seller_paid_at')) $table->timestamp('seller_paid_at')->nullable();
            if (! Schema::hasColumn('orders', 'hidden_at'))      $table->timestamp('hidden_at')->nullable();
        });

        // 4. Kolom tambahan setoran
        Schema::table('transactions', function (Blueprint $table) {
            if (! Schema::hasColumn('transactions', 'credited_at')) $table->timestamp('credited_at')->nullable();
            if (! Schema::hasColumn('transactions', 'hidden_at'))   $table->timestamp('hidden_at')->nullable();
        });

        // 5. PENTING: data lama yang sudah "completed" dianggap sudah dibayarkan,
        //    supaya tidak dikreditkan dua kali saat data itu disimpan ulang.
        DB::table('orders')->where('status', 'completed')->whereNull('seller_paid_at')
            ->update(['seller_paid_at' => DB::raw('updated_at')]);
        DB::table('transactions')->where('status', 'completed')->whereNull('credited_at')
            ->update(['credited_at' => DB::raw('updated_at')]);
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn(['credited_at', 'hidden_at']);
        });
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['donation', 'payment_ref', 'snap_token', 'paid_at', 'seller_paid_at', 'hidden_at']);
        });
        Schema::dropIfExists('reward_redemptions');
        Schema::dropIfExists('wallet_ledgers');
    }
};
