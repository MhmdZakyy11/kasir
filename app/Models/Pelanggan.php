<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Penjualan;


class Pelanggan extends Model
{
    protected $primaryKey = 'PelangganId';
    protected $guarded = [];

    public function Penjualans(){
        return $this->hasMany(Penjualan::class);
    }
}
