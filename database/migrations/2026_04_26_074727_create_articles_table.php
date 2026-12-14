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
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // Nyatet admin siapa yang nulis
            $table->string('title'); // Judul berita
            $table->string('slug')->unique(); // URL cantik, misal: /berita/cara-daur-ulang
            $table->string('image')->nullable(); // Foto cover berita
            $table->longText('content'); // Isi beritanya
            $table->enum('status', ['draft', 'published'])->default('published'); // Status tayang
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
