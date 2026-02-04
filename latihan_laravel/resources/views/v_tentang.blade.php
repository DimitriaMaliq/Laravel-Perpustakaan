<!-- Menghubungkan dengan view template utama -->
@extends('utama')

<!-- isi bagian judul halaman -->
<!-- cara penulisan isi section yang pendek -->
@section('judul_halaman', 'Halaman Tentang')

<!-- isi bagian konten -->
<!-- cara penulisan isi section yang panjang -->
@section('konten')
    <p>Ini Adalah Halaman Tentang</p>
    <p>
        Tentang pa agus bla bla bla bla
    </p>
@endsection