@extends('layouts.app')
@section('content')
    @include('includes.navbar')

    <div class="container">
        <div class="row">
            <div class="d-flex justify-content-center">
                <div class="col-8">
                    @if (session() -> has('success'))
                        <div class="alert alert-success mt-5">

                            {{session('success')}}
                        </div>
                    @endif
                    <div class="card mt-5">
                        <div class="card-header"> <strong><center>Data Pelanggan</center></strong></div>
                        <div class="card-body">
                            <div class="d-flex justify-content-end">
                                <a href="/pelanggan/create" class="btn btn-secondary">Tambah Pelanggan</a>
                            </div>
                            <table class="table table-bordered mt-3">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Pelanggan</th>
                                        <th>Alamat</th>
                                        <th>No Telepon</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($pelanggans as $item)
                                        
                                    <tr>
                                        <td>{{$loop->iteration}}</td>
                                        <td>{{$item->NamaPelanggan}}</td>
                                        <td>{{$item->Alamat}}</td>
                                        <td>{{$item->NomorTelepon}}</td>
                                        <td><a href="/pelanggan/edit/{{ $item ->PelangganId }}" class="btn btn-warning">Edit</a>
                                            <form action="/pelanggan/delete/{{ $item->PelangganId }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                        @empty
                                        <tr>
                                            <td colspan="5" class="text-center">Tidak Ada Data</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                            {{ $pelanggans->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection