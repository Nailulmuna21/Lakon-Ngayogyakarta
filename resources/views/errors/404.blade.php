@extends('layouts.app')
@section('title', 'Panggung tidak ditemukan — Lakon Ngayogyakarta')
@section('content')
<section class="galat">
    <div>
        <p class="besar">404</p>
        <h2>Babak ini belum dipentaskan</h2>
        <p class="lead">Halaman yang kamu cari tidak ada di naskah kami.</p>
        <a href="{{ route('beranda') }}" class="btn btn-emas">Kembali ke Panggung</a>
    </div>
</section>
@endsection
