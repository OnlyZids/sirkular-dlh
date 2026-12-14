<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('transaction_code')->unique(); // Kode unik/QR
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // Warga yang setor
            $table->foreignId('waste_bank_id')->constrained()->cascadeOnDelete(); // Lokasi
            $table->foreignId('reward_id')->nullable()->constrained()->nullOnDelete(); // Kalau tukar sembako
            $table->decimal('total_weight', 8, 2); // Total berat (kg)
            $table->decimal('total_value', 15, 2); // Total uang (Rp)
            $table->enum('status', ['pending', 'verified', 'completed'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
