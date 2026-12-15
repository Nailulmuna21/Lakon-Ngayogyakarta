@extends('layouts.dalang')
@section('title', 'Dasbor')
@section('content')
<div class="adm-main">
    <h1>Selamat datang, Dalang {{ auth()->user()->name }}</h1>
    <p style="color:var(--redup)">Atur isi panggung: tambah, ubah, atau hapus wilayah, hidangan, tradisi, dan destinasi.</p>
    @if(session('ok'))<div class="adm-ok">{{ session('ok') }}</div>@endif
    <div class="adm-kartu">
        @foreach($kartu as $key => $k)
            <a href="{{ route('dalang.index', $key) }}"><b>{{ $k['jumlah'] }}</b>{{ $k['judul'] }}</a>
        @endforeach
    </div>
</div>
@endsection
