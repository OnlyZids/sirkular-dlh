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
        Schema::create('waste_banks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admin_id')->constrained('users')->cascadeOnDelete(); // Relasi ke admin yg jaga
            $table->string('name');
            $table->text('address');
            $table->string('latitude')->nullable(); // Titik maps API
            $table->string('longitude')->nullable(); // Titik maps API
            $table->string('operating_hours')->nullable(); // Cth: Senin-Jumat 08.00-15.00
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('waste_banks');
    }
};
