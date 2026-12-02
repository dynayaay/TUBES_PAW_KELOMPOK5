<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HargaBahanLog extends Model
{
    protected $table = 'harga_bahan_logs';
    protected $fillable = ['bahan_baku_id', 'harga_lama', 'harga_baru', 'user_id'];

    public function bahanBaku()
    {
        return $this->belongsTo(BahanBaku::class);
    }
}
