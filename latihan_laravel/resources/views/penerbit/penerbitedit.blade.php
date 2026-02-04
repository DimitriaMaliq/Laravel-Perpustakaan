@extends('layout.app')

@section('title', 'Edit Penerbit')
@section('page-title', 'Edit Data Penerbit')

@section('content')
<form action="/penerbit/update" method="POST">
    @csrf

    <input type="hidden" name="id_penerbit" value="{{ $penerbit->id_penerbit }}">

    <div class="mb-3">
        <label class="form-label">Nama Penerbit</label>
        <input type="text" name="nama_penerbit"
               value="{{ $penerbit->nama_penerbit }}"
               class="form-control">
    </div>


    <div class="mb-3">
        <label class="form-label">ISBN</label>
        <input type="text" name="isbn"
               value="{{ $penerbit->ISBN }}"
               class="form-control">
    </div>

    <div class="d-flex gap-2">
        <button class="btn btn-primary">Update</button>
        <a href="/penerbit" class="btn btn-secondary">Batal</a>
    </div>
</form>
@endsection