    @extends('layouts.app')
    @section('content')
    @include('includes.navbar')
    <div class="container">
        <div class="row">
            <div class="d-flex justify-content-center">
                <div class="col-8">
                    <div class="card mt-5">
                        <div class="card-header">Edit Pelanggan</div>
                        <div class="card-body">
                            <form action="/pelanggan/update/{{ $pelanggan->PelangganId }}" method="post">
                            @csrf
                            @method('PUT')
                            <div class="form-group">
                                <label for="NamaPelanggan">Nama Pelanggan</label>
                                <input type="text" class="form-control @error('NamaPelanggan') is-invalid @enderror" name="NamaPelanggan" value="{{ old('NamaPelanggan', $pelanggan->NamaPelanggan) }}">
                                @error('NamaPelanggan')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="Alamat">Alamat</label>
                                <textarea name="Alamat" class="form-control @error('Alamat') is-invalid @enderror" rows="3">{{ old('Alamat', $pelanggan->Alamat) }}</textarea>
                                @error('Alamat')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="NomorTelepon">Nomor Telepon</label>
                                <input type="text" name="NomorTelepon" class="form-control @error('NomorTelepon') is-invalid @enderror" value="{{ old('NomorTelepon', $pelanggan->NomorTelepon) }}">
                                @error('NomorTelepon')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <button type="submit" class="btn btn-primary mt-3">Update</button>
                            <a href="{{ route('pelanggan.index') }}" class="btn btn-secondary mt-3">Batal</a>
                            </form> 
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endsection
