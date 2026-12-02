<?php

namespace App\Support;

/** Pesan validasi berbahasa Indonesia, dipakai di semua controller. */
class Pesan
{
    public static function umum(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'numeric' => ':attribute harus berupa angka.',
            'integer' => ':attribute harus berupa bilangan bulat.',
            'min.numeric' => ':attribute minimal :min.',
            'max.numeric' => ':attribute maksimal :max.',
            'min.string' => ':attribute minimal :min karakter.',
            'max.string' => ':attribute maksimal :max karakter.',
            'unique' => ':attribute sudah dipakai.',
            'email' => 'Format :attribute tidak valid.',
            'exists' => ':attribute tidak ditemukan.',
            'in' => ':attribute tidak valid.',
            'date' => ':attribute bukan tanggal yang valid.',
            'before_or_equal' => ':attribute tidak boleh melewati hari ini.',
            'array' => ':attribute tidak valid.',
            'boolean' => ':attribute tidak valid.',
        ];
    }

    public static function atribut(): array
    {
        return [
            'nama' => 'Nama',
            'satuan' => 'Satuan',
            'harga_beli' => 'Harga beli',
            'harga_jual' => 'Harga jual',
            'harga_satuan' => 'Harga satuan',
            'stok' => 'Stok',
            'stok_minimum' => 'Stok minimum',
            'nominal_bulanan' => 'Nominal bulanan',
            'email' => 'Email',
            'password' => 'Password',
            'role' => 'Peran',
            'tanggal' => 'Tanggal',
            'qty' => 'Jumlah',
            'qty.*' => 'Jumlah',
            'resep' => 'Resep',
            'resep.*' => 'Jumlah resep',
            'bahan_baku_id' => 'Bahan baku',
            'status' => 'Status',
            'dari' => 'Tanggal awal',
            'sampai' => 'Tanggal akhir',
        ];
    }
}
