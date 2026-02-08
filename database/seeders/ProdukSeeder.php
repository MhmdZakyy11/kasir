<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Produk;

class ProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Produk::create([
            'NamaProduk' => 'Laptop',
            'Harga' => '15000000',
            'Stok' => '10',
        ]);
    }
}
