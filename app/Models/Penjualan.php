<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    public const DIPROSES = 'diproses';
    public const SELESAI = 'selesai';
    public const BATAL = 'batal';

    protected $table = 'penjualans';
    protected $fillable = ['kode', 'user_id', 'tanggal', 'total', 'status'];

    protected function casts(): array
    {
        return ['tanggal' => 'date'];
    }

    public function items()
    {
        return $this->hasMany(PenjualanItem::class);
    }

    public function kasir()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
