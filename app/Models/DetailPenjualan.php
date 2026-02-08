<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\{Penjualan, Produk};


class DetailPenjualan extends Model
{
    protected $primaryKey = 'DetailId';
    protected $guarded = [];

    public function Penjualan(){
        return $this->belongsTo(Penjualan::class);
    }

    public function Produk(){
        return $this->belongsTo(Produk::class);
    }
}
