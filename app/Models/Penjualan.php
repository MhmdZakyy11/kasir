<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\{DetailPenjualan, Pelanggan};

class Penjualan extends Model
{
    protected $primaryKey = 'PenjualanId';
    protected $guarded = [];

    public function DetailPenjualans(){
        return $this->hasMany(DetailPenjualan::class);
    }

    public function Pelanggan(){
        return $this->belongsTo(Pelanggan::class);
    }
}
