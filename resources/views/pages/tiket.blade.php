@extends('layouts.app')
@section('title', 'Tiket Pertunjukanku — '.config('lakon.nama'))

@section('content')
<section class="halaman-kepala">
    <div class="wrap">
        <span class="babak-no" style="justify-content:center">Koleksi</span>
        <h1>Tiket Pertunjukanku</h1>
        <p class="lead">Hidangan dan tradisi yang kamu simpan. Tiket tersimpan di akunmu, jadi tetap ada di perangkat mana pun kamu masuk.</p>
    </div>
</section>
<section class="babak" style="padding-top:20px">
    <div class="wrap">
        @if($hidangan->isEmpty() && $tradisi->isEmpty())
            <p class="kosong">Belum ada tiket. Buka sebuah hidangan atau tradisi, lalu tekan “Simpan Tiket”.</p>
            <div class="hero-aksi"><a href="{{ route('hidangan') }}" class="btn btn-emas">Cari Hidangan</a><a href="{{ route('tradisi') }}" class="btn btn-garis">Cari Tradisi</a></div>
        @else
            <div class="tiket-grid">
                @foreach($hidangan as $h)
                <div class="tiket reveal">
                    <div class="tiket-badan">
                        <small>Hidangan · {{ $h->wilayah->nama }}</small>
                        <h3>{{ $h->nama }}</h3>
                        <p>{{ $h->tagline }}</p>
                    </div>
                    <div class="tiket-sobek">
                        <div><div class="em"><x-ikon :n="\App\Support\Ikon::untuk('hidangan', $h->jenis.' '.$h->nama)" /></div><a href="{{ route('hidangan.detail', $h->slug) }}">Buka</a>
                        @include('partials.tiket-tombol', ['tipe' => 'hidangan', 'id' => $h->id])</div>
                    </div>
                </div>
                @endforeach
                @foreach($tradisi as $t)
                <div class="tiket reveal">
                    <div class="tiket-badan">
                        <small>{{ $t->kategori }} · {{ $t->wilayah->nama }}</small>
                        <h3>{{ $t->nama }}</h3>
                        <p>{{ $t->tagline }}</p>
                    </div>
                    <div class="tiket-sobek">
                        <div><div class="em"><x-ikon :n="\App\Support\Ikon::untuk('tradisi', $t->kategori)" /></div><a href="{{ route('tradisi.detail', $t->slug) }}">Buka</a>
                        @include('partials.tiket-tombol', ['tipe' => 'tradisi', 'id' => $t->id])</div>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection
