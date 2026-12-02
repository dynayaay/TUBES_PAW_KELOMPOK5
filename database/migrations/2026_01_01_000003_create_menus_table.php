<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->unique();
            $table->decimal('harga_jual', 14, 2);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        // Resep: 1 menu memakai banyak bahan baku
        Schema::create('menu_bahan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('menu_id')->constrained()->cascadeOnDelete();
            $table->foreignId('bahan_baku_id')->constrained('bahan_bakus')->restrictOnDelete();
            $table->decimal('jumlah', 14, 2); // dalam satuan dasar bahan
            $table->unique(['menu_id', 'bahan_baku_id']);
        });

        Schema::create('biaya_tetaps', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->decimal('nominal_bulanan', 14, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('biaya_tetaps');
        Schema::dropIfExists('menu_bahan');
        Schema::dropIfExists('menus');
    }
};
