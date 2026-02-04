@extends('layout.app')

@section('title', 'Tambah Siswa')
@section('page-title', 'Tambah Siswa')

@section('content')
<form action="/siswa/simpan" method="POST">
    @csrf

    <div class="mb-3">
        <label class="form-label">NIS</label>
        <input type="text" name="nis" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Nama Siswa</label>
        <input type="text" name="nama_siswa" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Kelas</label>
        <input type="text" name="kelas" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Alamat</label>
        <textarea name="alamat" class="form-control" required></textarea>
    </div>


    <div class="mb-3">
        <label class="form-label">No HP</label>
        <input type="text" name="hp" class="form-control" required>
    </div>

    <button class="btn btn-primary">Simpan</button>
    <a href="/siswa" class="btn btn-secondary">Batal</a>
</form>
@endsection
