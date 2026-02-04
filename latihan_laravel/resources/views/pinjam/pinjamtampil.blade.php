@extends('layout.app')

@section('title', 'Data Peminjaman')
@section('page-title', 'Data Peminjaman')

@section('content')

<a href="/pinjam/tambah" class="btn btn-primary mb-3">
    + Tambah Peminjaman
</a>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>No</th>
            <th>Siswa</th>
            <th>Petugas</th>
            <th>Buku</th>
            <th>Waktu Pinjam</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($pinjam as $p)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $p->relasi_siswa->nama_siswa }}</td>
            <td>{{ $p->relasi_petugas->nama_petugas }}</td>
            <td>
                @if($p->relasi_pinjamdetail && $p->relasi_pinjamdetail->count())
    @foreach($p->relasi_pinjamdetail as $d)
        - {{ $d->relasi_buku->judul }} <br>
    @endforeach
@else
    <em class="text-muted">Tidak ada buku</em>
@endif

            </td>
            <td>{{ $p->waktu_pinjam }}</td>
            <td>
                <a href="/pinjam/hapus/{{ $p->id_pinjam }}"
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('Yakin hapus data?')">
                   Hapus
                </a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
