<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $table = 'menus';
    protected $fillable = ['nama', 'harga_jual', 'aktif'];

    protected function casts(): array
    {
        return ['aktif' => 'boolean'];
    }

    public function bahans()
    {
        return $this->belongsToMany(BahanBaku::class, 'menu_bahan', 'menu_id', 'bahan_baku_id')->withPivot('jumlah');
    }
}
