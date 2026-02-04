@extends('layout.app')

@section('title', 'Tambah Penulis')
@section('page-title', 'Tambah Penulis')

@section('content')
<form action="/penulis/simpan" method="POST">
    @csrf

    <div class="mb-3">
        <label class="form-label">Nama Penulis</label>
        <input type="text" name="nama_penulis" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">HP Penulis</label>
        <input type="text" name="hp_penulis" class="form-control" required>
    </div>

    <button class="btn btn-primary">Simpan</button>
    <a href="/penulis" class="btn btn-secondary">Batal</a>
</form>
@endsection
