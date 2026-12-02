<?php

namespace Database\Seeders;

use App\Models\BahanBaku;
use App\Models\BiayaTetap;
use App\Models\Menu;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun demo (password: password)
        User::updateOrCreate(['email' => 'pemilik@wanmoein.test'], [
            'name' => 'Pemilik WanMoein', 'password' => 'password', 'role' => User::OWNER,
        ]);
        User::updateOrCreate(['email' => 'staf@wanmoein.test'], [
            'name' => 'Staf Kasir', 'password' => 'password', 'role' => User::STAFF,
        ]);

        // DATA CONTOH. GANTI dengan angka asli dari Abu sebelum demo.
        $kopi = BahanBaku::updateOrCreate(['nama' => 'Biji kopi'], ['satuan' => 'gram', 'harga_beli' => 200, 'stok' => 5000, 'stok_minimum' => 1000]);
        $susu = BahanBaku::updateOrCreate(['nama' => 'Susu cair'], ['satuan' => 'ml', 'harga_beli' => 20, 'stok' => 20000, 'stok_minimum' => 4000]);
        $gula = BahanBaku::updateOrCreate(['nama' => 'Gula aren'], ['satuan' => 'ml', 'harga_beli' => 30, 'stok' => 3000, 'stok_minimum' => 500]);
        $cup  = BahanBaku::updateOrCreate(['nama' => 'Cup plastik'], ['satuan' => 'pcs', 'harga_beli' => 700, 'stok' => 300, 'stok_minimum' => 50]);

        $latte = Menu::updateOrCreate(['nama' => 'Kopi Susu Latte'], ['harga_jual' => 22000, 'aktif' => true]);
        $latte->bahans()->sync([
            $kopi->id => ['jumlah' => 18],
            $susu->id => ['jumlah' => 150],
            $cup->id  => ['jumlah' => 1],
        ]);

        $aren = Menu::updateOrCreate(['nama' => 'Kopi Gula Aren'], ['harga_jual' => 20000, 'aktif' => true]);
        $aren->bahans()->sync([
            $kopi->id => ['jumlah' => 18],
            $susu->id => ['jumlah' => 100],
            $gula->id => ['jumlah' => 20],
            $cup->id  => ['jumlah' => 1],
        ]);

        BiayaTetap::updateOrCreate(['nama' => 'Sewa tempat'], ['nominal_bulanan' => 3000000]);
        BiayaTetap::updateOrCreate(['nama' => 'Listrik & air'], ['nominal_bulanan' => 1000000]);
        BiayaTetap::updateOrCreate(['nama' => 'Internet'], ['nominal_bulanan' => 500000]);
    }
}
