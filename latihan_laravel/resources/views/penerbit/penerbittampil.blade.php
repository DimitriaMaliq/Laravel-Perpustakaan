@extends('layout.app')

@section('title', 'Data Penerbit')
@section('header', 'Data Penerbit')

@section('content')
<div class="card">
    <div class="card-body">

        <a href="/penerbit/tambah" class="btn btn-primary mb-3">
            + Tambah Penerbit
        </a>

        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Penerbit</th>
                    <th>Kota</th>
                    <th>ISBN</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($penerbit as $i => $p)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $p->nama_penerbit }}</td>
                    <td>{{ $p->kota }}</td>
                    <td>{{ $p->ISBN }}</td>
                    <td>
                        <td class="text-center">
                    <a href="/penerbit/edit/{{ $p->id_penerbit }}" class="btn btn-warning btn-sm">
                        Edit
                    </a>

                    <a href="/penerbit/hapus/{{ $p->id_penerbit }}"
                    onclick="return confirm('Yakin mau hapus data ini?')"
                    class="btn btn-danger btn-sm">
                        Hapus
                    </a>
                </td>
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

    </div>
</div>
@endsection
