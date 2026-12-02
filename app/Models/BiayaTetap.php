<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BiayaTetap extends Model
{
    protected $table = 'biaya_tetaps';
    protected $fillable = ['nama', 'nominal_bulanan'];
}
