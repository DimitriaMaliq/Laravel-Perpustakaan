@extends('layout.app')

@section('content')
<h3>Tambah Buku</h3>

<form action="/buku/simpan" method="POST">
    @csrf

    <div class="mb-3">
        <label>Kode Buku</label>
        <input type="text" name="kode_buku" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Judul Buku</label>
        <input type="text" name="judul" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Penulis</label>
        <select name="id_penulis" class="form-control" required>
            <option value="">-- Pilih Penulis --</option>
            @foreach($penulis as $p)
                <option value="{{ $p->id_penulis }}">
                    {{ $p->nama_penulis }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Penerbit</label>
        <select name="id_penerbit" class="form-control" required>
            <option value="">-- Pilih Penerbit --</option>
            @foreach($penerbit as $pb)
                <option value="{{ $pb->id_penerbit }}">
                    {{ $pb->nama_penerbit }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Stok</label>
        <input type="number" name="stok" class="form-control" required>
    </div>

    <button class="btn btn-primary">Simpan</button>
    <a href="/buku" class="btn btn-secondary">Kembali</a>
</form>
@endsection
