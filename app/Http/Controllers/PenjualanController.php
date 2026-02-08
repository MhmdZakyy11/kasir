<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{DetailPenjualan, Pelanggan, Penjualan, Produk};
use Illuminate\Support\Facades\DB;


class PenjualanController extends Controller
{
    public function create(){
        $pelanggans = Pelanggan::all();
        $produks = Produk::all();
        return view('penjualan.create', compact('pelanggans', 'produks'));
    }

    public function store(Request $request){
        $request->validate([
            'PelangganId' => 'required',
            'ProdukId' => 'required',
            'JumlahProduk' => 'required|integer|min:1',
        ]);
        
        $produk = Produk::findOrFail($request->ProdukId);
        $subtotal = $produk->Harga * $request->JumlahProduk;

        $penjualan = Penjualan::create([
            'PelangganId' => $request->PelangganId,
            'TanggalPenjualan' => now(),
            'TotalHarga' => $subtotal,
        ]);

        DB::table('detailpenjualans')->insert([
            'PenjualanId' => $penjualan->PenjualanId,
            'ProdukId' => $request->ProdukId,
            'JumlahProduk' => $request->JumlahProduk,
            'Subtotal' => $subtotal,
        ]);
        
        // DetailPenjualan::create([
        //     'PenjualanId' => $penjualan->PenjualanId,
        //     'ProdukId' => $request->ProdukId,
        //     'JumlahProduk' => $request->JumlahProduk,
        //     'Subtotal' => $subtotal,
        // ]);

        $produk->decrement('Stok', $request->JumlahProduk);
        return redirect()->route('produk.index')->with('success', 'Penjualan berhasil ditambahkan.');
    }
}
