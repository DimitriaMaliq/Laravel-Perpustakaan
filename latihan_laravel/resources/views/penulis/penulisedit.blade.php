@extends('layout.app')

@section('title', 'Edit Penulis')
@section('page-title', 'Edit Penulis')

@section('content')
<form action="/penulis/update" method="POST">
    @csrf
    <input type="hidden" name="id_penulis" value="{{ $penulis->id_penulis }}">

    <div class="mb-3">
        <label class="form-label">Nama Penulis</label>
        <input type="text" name="nama_penulis"
               value="{{ $penulis->nama_penulis }}"
               class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">HP Penulis</label>
        <input type="text" name="hp_penulis"
               value="{{ $penulis->hp_penulis }}"
               class="form-control" required>
    </div>

    <button class="btn btn-primary">Update</button>
    <a href="/penulis" class="btn btn-secondary">Batal</a>
</form>
@endsection
