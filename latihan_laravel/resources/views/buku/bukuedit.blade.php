@extends('layout.app')

@section('content')
<h3>Edit Buku</h3>

<form action="/buku/update" method="POST">
    @csrf
    <input type="hidden" name="id_buku" value="{{ $buku->id_buku }}">

    <div class="mb-3">
        <label>Kode Buku</label>
        <input type="text" name="kode_buku"
               value="{{ $buku->kode_buku }}"
               class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Judul Buku</label>
        <input type="text" name="judul"
               value="{{ $buku->judul }}"
               class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Penulis</label>
        <select name="id_penulis" class="form-control" required>
            @foreach($penulis as $p)
                <option value="{{ $p->id_penulis }}"
                    {{ $buku->id_penulis == $p->id_penulis ? 'selected' : '' }}>
                    {{ $p->nama_penulis }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Penerbit</label>
        <select name="id_penerbit" class="form-control" required>
            @foreach($penerbit as $pb)
                <option value="{{ $pb->id_penerbit }}"
                    {{ $buku->id_penerbit == $pb->id_penerbit ? 'selected' : '' }}>
                    {{ $pb->nama_penerbit }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Stok</label>
        <input type="number" name="stok"
               value="{{ $buku->stok }}"
               class="form-control" required>
    </div>

    <button class="btn btn-success">Update</button>
    <a href="/buku" class="btn btn-secondary">Kembali</a>
</form>
@endsection
