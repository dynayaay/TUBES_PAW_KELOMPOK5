<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BahanBaku extends Model
{
    protected $table = 'bahan_bakus';
    protected $fillable = ['nama', 'satuan', 'harga_beli', 'stok', 'stok_minimum'];

    public function menus()
    {
        return $this->belongsToMany(Menu::class, 'menu_bahan', 'bahan_baku_id', 'menu_id')->withPivot('jumlah');
    }

    public function hargaLogs()
    {
        return $this->hasMany(HargaBahanLog::class);
    }

    public function scopeMenipis($query)
    {
        return $query->whereColumn('stok', '<=', 'stok_minimum');
    }
}
