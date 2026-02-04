@extends('layout.app')

@section('title', 'Data Buku')
@section('header', 'Data Buku')

@section('content')
<div class="card">
    <div class="card-body">

        <a href="/buku/tambah" class="btn btn-primary mb-3">
            + Tambah Buku
        </a>

        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Penerbit</th>
                    <th>Stok</th>
                    <th>Aksi</th>

                </tr>
            </thead>
            <tbody>
              @foreach($buku as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->kode_buku }}</td>
                    <td>{{ $item->judul }}</td>
                    <td>{{ $item->nama_penulis }}</td>
                    <td>{{ $item->nama_penerbit }}</td>
                    <td>{{ $item->stok }}</td>
                    <td>
                        <a href="/buku/edit/{{ $item->id_buku }}" class="btn btn-warning btn-sm">Edit</a>
                        <a href="/buku/hapus/{{ $item->id_buku }}" class="btn btn-danger btn-sm"
                        onclick="return confirm('Yakin hapus?')">Hapus</a>
                    </td>
                </tr>
                @endforeach

            </tbody>
        </table>

    </div>
</div>
@endsection
