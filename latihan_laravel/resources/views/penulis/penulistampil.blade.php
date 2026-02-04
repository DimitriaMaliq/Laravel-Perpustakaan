@extends('layout.app')

@section('title', 'Data Penulis')
@section('header', 'Data Penulis')

@section('content')
<div class="card">
    <div class="card-body">

        <a href="/penulis/tambah" class="btn btn-primary mb-3">
            + Tambah Penulis
        </a>

        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Penulis</th>
                    <th>No. HP</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($penulis as $i => $s)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $s->nama_penulis }}</td>
                    <td>{{ $s->hp_penulis }}</td>
                    <td>
                        <a href="/penulis/ubah/{{ $s->id_penulis }}"
                           class="btn btn-sm btn-warning">
                           Edit
                        </a>
                        <a href="/penulis/hapus/{{ $s->id_penulis }}"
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
