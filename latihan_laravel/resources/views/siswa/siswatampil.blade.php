@extends('layout.app')

@section('title', 'Data Siswa')
@section('header', 'Data Siswa')

@section('content')
<div class="card">
    <div class="card-body">

        <a href="/siswa/tambah" class="btn btn-primary mb-3">
            + Tambah Siswa
        </a>

        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>No</th>
                    <th>NIS</th>
                    <th>Nama Siswa</th>
                    <th>Kelas</th>
                    <th>Alamat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($siswa as $i => $s)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $s->nis }}</td>
                    <td>{{ $s->nama_siswa }}</td>
                    <td>{{ $s->kelas }}</td>
                    <td>{{ $s->alamat }}</td>
                    <td>
                        <a href="/siswa/ubah/{{ $s->id_siswa }}"
                           class="btn btn-sm btn-warning">
                           Edit
                        </a>
                        <a href="/siswa/hapus/{{ $s->id_siswa }}"
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('Yakin hapus data ini?')">
                           Hapus
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

    </div>
</div>
@endsection
