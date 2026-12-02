<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PembelianBahan extends Model
{
    protected $table = 'pembelian_bahans';
    protected $fillable = ['bahan_baku_id', 'user_id', 'tanggal', 'qty', 'harga_satuan'];

    protected function casts(): array
    {
        return ['tanggal' => 'date'];
    }

    public function bahanBaku()
    {
        return $this->belongsTo(BahanBaku::class);
    }
}
