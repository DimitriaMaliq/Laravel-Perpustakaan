@extends('layout.app')

@section('title', 'Edit Siswa')
@section('page-title', 'Edit Siswa')

@section('content')
<form action="/siswa/update" method="POST">
    @csrf
    <input type="hidden" name="id_siswa" value="{{ $siswa->id_siswa }}">

    <div class="mb-3">
        <label class="form-label">NIS</label>
        <input type="text" name="nis"
               value="{{ $siswa->nis }}"
               class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Nama Siswa</label>
        <input type="text" name="nama_siswa"
               value="{{ $siswa->nama_siswa }}"
               class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Kelas</label>
        <input type="text" name="kelas"
               value="{{ $siswa->kelas }}"
               class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Alamat</label>
        <textarea name="alamat" class="form-control" required>
            {{ $siswa->alamat }}
        </textarea>
    </div>


    <div class="mb-3">
        <label class="form-label">No HP</label>
        <input type="text" name="hp"
               value="{{ $siswa->hp }}"
               class="form-control" required>
    </div>

    <button class="btn btn-primary">Update</button>
    <a href="/siswa" class="btn btn-secondary">Batal</a>
</form>
@endsection
