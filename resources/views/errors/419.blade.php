@extends('layouts.app')
@section('title', 'Sesi berakhir — Lakon Ngayogyakarta')
@section('content')
<section class="galat">
    <div>
        <p class="besar">419</p>
        <h2>Sesi sudah berakhir</h2>
        <p class="lead">Muat ulang halaman, lalu coba lagi.</p>
        <a href="{{ url()->previous() }}" class="btn btn-emas" data-tanpa-tirai>Kembali</a>
    </div>
</section>
@endsection
