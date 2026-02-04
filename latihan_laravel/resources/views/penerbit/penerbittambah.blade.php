@extends('layout.app')

@section('title', 'Tambah Penerbit')
@section('page-title', 'Tambah Data Penerbit')

@section('content')
<form action="/penerbit/simpan" method="POST">
    @csrf

    <div class="mb-3">
        <label class="form-label">Nama Penerbit</label>
        <input type="text" name="nama_penerbit"
               class="form-control"
               required>
    </div>

    <div class="mb-3">
        <label class="form-label">ISBN</label>
        <input type="text" name="isbn"
               class="form-control"
               required>
    </div>

    <div class="d-flex gap-2">
        <button class="btn btn-primary">Simpan</button>
        <a href="/penerbit" class="btn btn-secondary">Batal</a>
    </div>
</form>
@endsection
