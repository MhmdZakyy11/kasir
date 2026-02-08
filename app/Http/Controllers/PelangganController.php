<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function index(){
     $pelanggans = Pelanggan::simplePaginate(2);
     return view('pelanggan.index', compact('pelanggans'));   
    }

    public function create(){
        return view('pelanggan.create');
    }
    public function store(Request $request){
        $request->validate([
            'NamaPelanggan' => 'required',
            'Alamat' => 'required|string|max:255',
            'NomorTelepon' => 'required|string|max:20',
        ]);
        Pelanggan::create([
           'NamaPelanggan' => $request->NamaPelanggan,
           'Alamat' => $request->Alamat,
           'NomorTelepon' => $request->NomorTelepon,
        ]);
        return redirect()->route('pelanggan.index')->with('success', 'Pelanggan Berhasil Ditambahkan');
    }

    public function edit($id){
        $pelanggan = Pelanggan::findOrFail($id);
        return view('pelanggan.edit',compact('pelanggan'));
    }

    public function update(Request $request, $id){
        $request->validate([
            'NamaPelanggan' => 'required|string|max:255',
            'Alamat' => 'required',
            'NomorTelepon' => 'required|string|max:20',
        ]);
        $pelanggan = Pelanggan::findOrFail($id);
        $pelanggan->update([
            'NamaPelanggan' => $request->NamaPelanggan,
            'Alamat' => $request->Alamat,
            'NomorTelepon' => $request->NomorTelepon,
        ]);
        return redirect()->route('pelanggan.index')->with('success', 'Pelanggan Berhasil di update');
    }

    public function destroy($id){
        $pelanggan = Pelanggan::findOrFail($id);
        $pelanggan->delete();
        return redirect()->route('pelanggan.index')->with('success', 'Pelanggan Berhasil dihapus');
    }
}
