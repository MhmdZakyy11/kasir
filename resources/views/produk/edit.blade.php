@extends('layouts.app')
@section('content')
@include('includes.navbar')
<div class="container">
    <div class="row">
        <div class="d-flex justify-content-center">
            <div class="col-8">
                <div class="card mt-5">
                    <div class="card-header"><strong>Edit Produk</strong></div>
                    <div class="card-body">
                        <form action="/produk/update/{{ $produk->ProdukId }}" method="post">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label for="NamaProduk">Nama Produk</label>
                            <input type="text" class="form-control @error('NamaProduk') is-invalid @enderror" name="NamaProduk" value="{{ old('NamaProduk', $produk->NamaProduk) }}">
                            @error('NamaProduk')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="Harga">Harga</label>
                            <input type="text" name="Harga" class="form-control @error('Harga') is-invalid @enderror" rows="3" value = "{{ old('Harga', $produk->Harga) }}">
                            @error('Harga')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="Stok">Stok</label>
                            <input type="text" name="Stok" class="form-control @error('Stok') is-invalid @enderror" value="{{ old('Stok', $produk->Stok) }}">
                            @error('Stok')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-primary mt-3">Update</button>
                        <a href="{{ route('produk.index') }}" class="btn btn-secondary mt-3">Batal</a>
                        </form> 
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
