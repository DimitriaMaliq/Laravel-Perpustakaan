@extends('layout.app')

@section('title', 'Edit Petugas')
@section('page-title', 'Edit Petugas')

@section('content')
<form action="/petugas/update" method="POST">
    @csrf
    <input type="hidden" name="id_petugas" value="{{ $petugas->id_petugas }}">

    <div class="mb-3">
        <label class="form-label">NIP</label>
        <input type="text" name="nip"
               value="{{ $petugas->nip }}"
               class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Nama Petugas</label>
        <input type="text" name="nama_petugas"
               value="{{ $petugas->nama_petugas }}"
               class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">No HP</label>
        <input type="text" name="hp_petugas"
               value="{{ $petugas->hp_petugas }}"
               class="form-control" required>
    </div>

    <button class="btn btn-primary">Update</button>
    <a href="/petugas" class="btn btn-secondary">Batal</a>
</form>
@endsection
 