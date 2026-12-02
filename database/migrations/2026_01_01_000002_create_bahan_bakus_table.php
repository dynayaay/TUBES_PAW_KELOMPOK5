<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bahan_bakus', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->unique();
            $table->string('satuan', 10);                       // gram, ml, pcs
            $table->decimal('harga_beli', 14, 2)->default(0);   // harga TERBARU per 1 satuan
            $table->decimal('stok', 14, 2)->default(0);
            $table->decimal('stok_minimum', 14, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('harga_bahan_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bahan_baku_id')->constrained('bahan_bakus')->cascadeOnDelete();
            $table->decimal('harga_lama', 14, 2);
            $table->decimal('harga_baru', 14, 2);
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('harga_bahan_logs');
        Schema::dropIfExists('bahan_bakus');
    }
};
