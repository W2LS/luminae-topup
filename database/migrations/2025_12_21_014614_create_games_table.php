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
        Schema::create('games', function (Blueprint $table) {
            $table->id();

            // 1. TAMBAHKAN RELASI KE TABEL CATEGORIES
            // Baris ini akan membuat kolom 'category_id' dan menghubungkannya secara otomatis
            $table->foreignId('category_id')->constrained()->onDelete('cascade');

            $table->uuid('uuid')->unique();
            $table->string('name');
            $table->string('slug')->unique();
            $table->integer('stock');
            $table->integer('price');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('games');
    }
};
