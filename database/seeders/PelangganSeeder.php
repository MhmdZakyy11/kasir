<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\hash;
use App\Models\Pelanggan;






class PelangganSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Pelanggan::create([
            'NamaPelanggan' => 'dodi',
            'Alamat' => 'Gci',
            'NomorTelepon' => '0988292303',
        ]);
    }
}
