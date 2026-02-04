@extends('layout.app')

@section('title', 'Tambah Petugas')
@section('page-title', 'Tambah Petugas')

@section('content')
<form action="/petugas/simpan" method="POST">
    @csrf

    <div class="mb-3">
        <label class="form-label">NIP</label>
        <input type="text" name="nip" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Nama Petugas</label>
        <input type="text" name="nama_petugas" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">No HP</label>
        <input type="text" name="hp_petugas" class="form-control" required>
    </div>

    <button class="btn btn-primary">Simpan</button>
    <a href="/petugas" class="btn btn-secondary">Batal</a>
</form>
@endsection
