@extends('layout.app')

@section('title', 'Tambah Peminjaman')
@section('page-title', 'Tambah Data Peminjaman')

@section('content')
<form action="/pinjam/simpan" method="POST">
@csrf

<div class="mb-3">
    <label class="form-label">Siswa</label>
    <select name="id_siswa" class="form-control" required>
        <option value="">-- Pilih Siswa --</option>
        @foreach($siswa as $s)
            <option value="{{ $s->id_siswa }}">
                {{ $s->nama_siswa }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label class="form-label">Petugas</label>
    <select name="id_petugas" class="form-control" required>
        <option value="">-- Pilih Petugas --</option>
        @foreach($petugas as $p)
            <option value="{{ $p->id_petugas }}">
                {{ $p->nama_petugas }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label class="form-label">Buku</label>

    <select name="id_buku[]" class="form-control" multiple required>
        @foreach($buku as $b)
            <option value="{{ $b->id_buku }}">
                {{ $b->judul }}
            </option>
        @endforeach
    </select>

    <small class="text-muted">
        * Tahan CTRL untuk pilih lebih dari satu buku
    </small>
</div>


<div class="d-flex gap-2">
    <button type="submit" class="btn btn-primary">
        Simpan
    </button>
    <a href="/pinjam" class="btn btn-secondary">
        Batal
    </a>
</div>

</form>
@endsection
