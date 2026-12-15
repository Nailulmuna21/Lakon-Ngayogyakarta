@extends('layouts.app')

@section('tanpa_footer', '1')

@push('head')
<style>html,body{height:100%;overflow:hidden}</style>
@endpush

@section('content')
<div class="teater" id="teater">

    {{-- SAYAP PANGGUNG: daftar lakon --}}
    <aside class="sayap" id="sayap" aria-label="Sayap panggung: pilih lakon">
        <div class="sayap-kepala">
            <div class="sayap-judul">
                <span>Sayap Panggung</span>
                <button type="button" class="tutup-sayap" id="tutup-sayap" aria-label="Tutup daftar"><x-ikon n="tutup" /></button>
            </div>
            <div class="tab-bar" role="tablist" aria-label="Jenis lakon">
                <button type="button" role="tab" data-tab="hidangan" class="aktif"><x-ikon n="hidangan" /><span>Hidangan</span></button>
                <button type="button" role="tab" data-tab="tradisi"><x-ikon n="topeng" /><span>Tradisi</span></button>
                <button type="button" role="tab" data-tab="destinasi"><x-ikon n="lokasi" /><span>Tempat</span></button>
                <button type="button" role="tab" data-tab="tiket" aria-label="Tiket tersimpan"><x-ikon n="tiket" /><span id="jml-tiket">0</span></button>
            </div>
            <input type="search" id="cari" placeholder="Cari lakon…" aria-label="Cari lakon">
            <select id="filter-daerah" aria-label="Filter wilayah">
                <option value="">Semua wilayah DIY</option>
                @foreach($wilayahs as $w)<option value="{{ $w->slug }}">{{ $w->nama }}</option>@endforeach
            </select>
        </div>
        <div class="sayap-daftar" id="daftar" role="list"></div>
    </aside>

    {{-- PANGGUNG --}}
    <section class="panggung" aria-live="polite">
        <div class="pentas" id="pentas" style="--ac:#d9b25f">
            <div class="latar" id="latar"></div>
            <div class="sorot"></div>
            <div class="beam beam-a"></div>
            <div class="beam beam-b"></div>
            <canvas id="debu"></canvas>
            <div class="lantai"></div>
            <div class="tirai-hias kiri"></div>
            <div class="tirai-hias kanan"></div>
            <div class="pelmet-hias"></div>

            {{-- Adegan pembuka --}}
            <div class="adegan adegan-pembuka" id="adegan-pembuka">
                <div>
                    <p class="hero-eyebrow">— Tirai terbuka, pertunjukan dimulai —</p>
                    <h1 class="hero-judul pembuka-judul" data-huruf="LAKON NGAYOGYAKARTA">LAKON NGAYOGYAKARTA</h1>
                    <p class="hero-sub">{{ config('lakon.subjudul') }}. Pilih sebuah lakon di sayap panggung, dan ceritanya langsung dipentaskan di sini.</p>
                    <div class="hero-aksi">
                        <button type="button" class="btn btn-emas" id="btn-acak"><x-ikon n="acak" />Dalang, pilihkan lakon!</button>
                        <button type="button" class="btn btn-garis" id="btn-buka-sayap-2">Pilih sendiri</button>
                    </div>
                    <p class="pembuka-stat">5 wilayah · {{ $jumlah['hidangan'] }} hidangan · {{ $jumlah['tradisi'] }} tradisi · {{ $jumlah['destinasi'] }} destinasi</p>
                </div>
            </div>

            {{-- Adegan isi (diisi oleh JS) --}}
            <div class="adegan adegan-isi" id="adegan-isi" hidden>
                <div class="adegan-visual" id="visual"></div>
                <div class="adegan-teks">
                    <div class="adegan-kepala">
                        <p class="remah" id="remah"></p>
                        <h2 id="judul"></h2>
                        <p class="lead" id="tagline"></p>
                        <div class="chips" id="chips"></div>
                    </div>
                    <div class="babak-panel">
                        <div class="babak-label" id="babak-label"></div>
                        <div class="narasi" id="narasi"></div>
                    </div>
                    <div class="adegan-kontrol">
                        <div class="kontrol">
                            <button type="button" class="btn btn-garis btn-kecil" id="btn-prev"><x-ikon n="kiri" /><span>Sebelumnya</span></button>
                            <div class="titik-babak" id="titik-babak" role="tablist" aria-label="Babak"></div>
                            <button type="button" class="btn btn-emas btn-kecil" id="btn-next"><span id="teks-next">Lanjut</span><x-ikon n="kanan" /></button>
                        </div>
                        <div class="kontrol kontrol-2">
                            <button type="button" class="btn-tiket" id="btn-tiket" aria-pressed="false"><x-ikon n="tiket" /><span class="tx">Simpan Tiket</span></button>
                            <a class="btn-tiket" id="btn-maps" target="_blank" rel="noopener" data-tanpa-tirai hidden><x-ikon n="lokasi" /><span>Google Maps</span><x-ikon n="luar" /></a>
                            <button type="button" class="btn-tiket" id="btn-pembuka"><x-ikon n="ulang" /><span>Pembukaan</span></button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tirai antar-adegan --}}
            <div class="tirai-pentas" aria-hidden="true"><i class="tp-l"></i><i class="tp-r"></i></div>
        </div>
        <button type="button" class="btn btn-emas buka-sayap" id="buka-sayap"><x-ikon n="topeng" />Pilih Lakon</button>
    </section>
</div>
@endsection

@push('scripts')
<script>window.LAKON = @json($data);</script>
<script src="{{ asset('js/stage.js') }}"></script>
@endpush
