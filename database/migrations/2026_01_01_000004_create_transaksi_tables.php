<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penjualans', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 30)->unique();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->date('tanggal');
            $table->decimal('total', 14, 2)->default(0);
            $table->string('status', 20)->default('diproses'); // diproses | selesai | batal
            $table->timestamps();
            $table->index(['tanggal', 'status']);
        });

        Schema::create('penjualan_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penjualan_id')->constrained()->cascadeOnDelete();
            $table->foreignId('menu_id')->constrained()->restrictOnDelete();
            $table->unsignedInteger('qty');
            $table->decimal('harga_satuan', 14, 2); // snapshot harga jual
            $table->decimal('hpp_satuan', 14, 2);   // snapshot HPP saat transaksi dibuat
        });

        // Belanja bahan baku: pemicu perubahan harga & penambah stok
        Schema::create('pembelian_bahans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bahan_baku_id')->constrained('bahan_bakus')->restrictOnDelete();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->date('tanggal');
            $table->decimal('qty', 14, 2);
            $table->decimal('harga_satuan', 14, 2); // harga per 1 satuan dasar
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembelian_bahans');
        Schema::dropIfExists('penjualan_items');
        Schema::dropIfExists('penjualans');
    }
};
