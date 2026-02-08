@extends('layouts.app')
@section('content')
@include('includes.navbar')
<div class="container">
    <div class="row">
        <div class="d-flex justify-content-center">
            <div class="col-8">
                <div class="card mt-5">
                    <div class="card-header">Tambah Pelanggan</div>
                    <div class="card-body">
                        <form action="/pelanggan/store" method="post">
                        @csrf
                        <div class="form-group">
                            <label for="NamaPelanggan">Nama Pelanggan</label>
                            <input type="text" class="form-control @error('NamaPelanggan') is-invalid @enderror" name="NamaPelanggan">
                            @error('NamaPelanggan')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="Alamat">Alamat</label>
                            <textarea name="Alamat" class="form-control @error('Alamat') is-invalid @enderror" rows="3"></textarea>
                            @error('Alamat')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="NomorTelepon">Nomor Telepon</label>
                            <input type="text" name="NomorTelepon" class="form-control @error('NomorTelepon') is-invalid @enderror">
                            @error('NomorTelepon')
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