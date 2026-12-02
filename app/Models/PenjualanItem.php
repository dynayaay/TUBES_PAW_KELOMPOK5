<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenjualanItem extends Model
{
    public $timestamps = false;
    protected $table = 'penjualan_items';
    protected $fillable = ['penjualan_id', 'menu_id', 'qty', 'harga_satuan', 'hpp_satuan'];

    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }

    public function penjualan()
    {
        return $this->belongsTo(Penjualan::class);
    }
}
