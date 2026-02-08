@extends('layouts.app')

@section('content')
@include('includes.navbar')
<div class="container">
    <div class="card mt-4">
        <div class="card-header">
            <h3>Tambah Penjualan</h3>
        </div>
        <div class="card-body">
            <form action="/penjualan" method="post">
                @csrf
                <div class="form-group mb-3">
                    <label for="PelangganId">Pelanggan</label>
                    <select class="form-select" name="PelangganId" id="PelangganId" required>
                        <option value="">-- Pilih Pelanggan --</option>
                        @foreach ($pelanggans as $pelanggan)
                            <option value="{{ $pelanggan->PelangganId }}">{{ $pelanggan->NamaPelanggan }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group mb-3">
                    <label for="ProdukId">Produk</label>
                    <select class="form-select" name="ProdukId" id="ProdukId" required>
                        <option value="">-- Pilih Produk --</option>
                        @foreach ($produks as $produk)
                            <option value="{{ $produk->ProdukId }}">{{ $produk->NamaProduk }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group mb-3">
                    <label for="JumlahProduk">Jumlah Produk</label>
                    <input type="number" class="form-control" name="JumlahProduk" id="JumlahProduk" required>
                </div>

                <button type="submit" class="btn btn-primary mt-3">Simpan</button>
            </form>
        </div>
    </div>
</div>
@endsection