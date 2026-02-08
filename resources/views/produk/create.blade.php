@extends('layouts.app')
@section('content')
@include('includes.navbar')
<div class="container">
    <div class="row">
        <div class="d-flex justify-content-center">
            <div class="col-8">
                <div class="card mt-5">
                    <div class="card-header"><strong>Tambah Produk</strong></div>
                    <div class="card-body mt-3">
                        <form action="/produk/store" method="post">
                        @csrf
                        <div class="form-group">
                            <label for="NamaProduk">Nama Produk</label>
                            <input type="text" class="form-control @error('NamaProduk') is-invalid @enderror" name="NamaProduk">
                            @error('NamaProduk')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="Harga">Harga</label>
                            <input type="text" name="Harga" class="form-control @error('Harga') is-invalid @enderror" rows="3">
                            @error('harga')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="Stok">Stok</label>
                            <input type="text" name="Stok" class="form-control @error('Stok') is-invalid @enderror">
                            @error('Stok')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <button type="submit" class = "btn btn-primary mt-3">Simpan</button>
                        </form> 
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection