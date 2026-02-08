<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\DetailPenjualan;


class Produk extends Model
{
    protected $guarded = [];
        protected $primaryKey = 'ProdukId';


    public function DetailPenjualans()
    {

        return $this->hasMany(DetailPenjualan::class);
    }
}
