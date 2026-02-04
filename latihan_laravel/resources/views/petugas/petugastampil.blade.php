@extends('layout.app')

@section('title', 'Data Petugas')
@section('header', 'Data Petugas')

@section('content')
<div class="card">
    <div class="card-body">

        <a href="/petugas/tambah" class="btn btn-primary mb-3">
            + Tambah Petugas
        </a>

        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>No</th>
                    <th>NIP</th>
                    <th>Nama Petugas</th>
                    <th>No. HP</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($petugas as $i => $p)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $p->nip }}</td>
                    <td>{{ $p->nama_petugas }}</td>
                    <td>{{ $p->hp_petugas }}</td>
                    <td>
                        <a href="/petugas/edit/{{ $p->id_petugas }}" 
                        class="btn btn-warning btn-sm">
                         Edit
                        </a>

                        <a href="/petugas/hapus/{{ $p->id_petugas }}"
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
