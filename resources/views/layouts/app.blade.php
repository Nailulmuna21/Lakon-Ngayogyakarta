<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('lakon.judul_lengkap'))</title>
    <meta name="description" content="@yield('desc', config('lakon.deskripsi'))">
    <meta name="theme-color" content="#2e0610">
    <meta property="og:title" content="@yield('title', config('lakon.judul_lengkap'))">
    <meta property="og:type" content="website">
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='7' fill='%232e0610'/%3E%3Cpath d='M16 6c5 0 9 2 9 2v8c0 5.5-4 9-9 10.5C11 25 7 21.500 7 16V8s4-2 9-2z' fill='none' stroke='%23d9b25f' stroke-width='2'/%3E%3C/svg%3E">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400;1,600&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/panggung.css') }}">
    <script>
        /* Tirai tertutup sejak awal agar tidak berkedip; dibuka oleh panggung.js (cadangan: 3,5 detik). */
        (function () {
            var d = document.documentElement;
            if (!(window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches)) {
                d.classList.add('tirai-tutup', 'tirai-awal');
                setTimeout(function () { d.classList.remove('tirai-tutup', 'tirai-awal'); }, 3500);
            }
        })();
    </script>
    @stack('head')
</head>
<body>
<div class="tirai" aria-hidden="true">
    <div class="tirai-pelmet"></div>
    <div class="tirai-l"></div>
    <div class="tirai-r"></div>
    <div class="tirai-lencana">{{ strtoupper(config('lakon.nama')) }}</div>
</div>

<header class="nav">
    <div class="nav-in">
        <a href="{{ route('beranda') }}" class="brand" aria-label="{{ config('lakon.nama') }}, ke beranda">
            <svg class="brand-mark" viewBox="0 0 32 32" fill="none" stroke="#d9b25f" stroke-width="1.7" stroke-linecap="round" aria-hidden="true">
                <path d="M16 2.5c6 0 12 2.5 12 2.5v10c0 7-5 12.5-12 14.5C9 27.5 4 22 4 15V5s6-2.5 12-2.5z"/>
                <path d="M8.5 12.5q3-2.2 6 0M17.5 12.5q3-2.2 6 0"/>
                <path d="M10 19q6 5.5 12 0"/>
            </svg>
            <span>{{ strtoupper(config('lakon.nama')) }}</span>
        </a>
        <button class="nav-toggle" type="button" aria-label="Buka menu" aria-expanded="false"><x-ikon n="menu" /></button>
        <nav class="nav-links" aria-label="Menu utama">
            <a href="{{ route('beranda') }}" class="{{ request()->routeIs('beranda') ? 'aktif' : '' }}">Panggung</a>
            <a href="{{ route('peta') }}" class="{{ request()->routeIs('peta') ? 'aktif' : '' }}">Peta</a>
            <a href="{{ route('tiket') }}" class="tiket-link {{ request()->routeIs('tiket') ? 'aktif' : '' }}"><x-ikon n="tiket" /> Tiket
                <span class="badge" data-jumlah-tiket style="{{ \App\Support\Tiket::jumlah() ? '' : 'display:none' }}">{{ \App\Support\Tiket::jumlah() }}</span>
            </a>
            @auth
                <span class="nav-sapa" title="{{ auth()->user()->name }}">{{ \Illuminate\Support\Str::limit(auth()->user()->name, 14) }}</span>
                <form method="POST" action="{{ route('keluar') }}" class="nav-form">@csrf<button type="submit" class="nav-btn">Keluar</button></form>
            @else
                <a href="{{ route('masuk') }}" class="{{ request()->routeIs('masuk') ? 'aktif' : '' }}">Masuk</a>
                <a href="{{ route('daftar') }}" class="nav-daftar {{ request()->routeIs('daftar') ? 'aktif' : '' }}">Daftar</a>
            @endauth
        </nav>
    </div>
</header>

<main>
    @yield('content')
</main>

@hasSection('tanpa_footer')
@else
<footer class="footer">
    <div class="wrap">
        <div class="footer-grid">
            <div>
                <div class="brand" style="margin-bottom:.8rem">{{ strtoupper(config('lakon.nama')) }}</div>
                <p>Panggung digital yang menuturkan kuliner, tradisi, dan destinasi Daerah Istimewa Yogyakarta sebagai lakon berbabak.</p>
            </div>
            <div>
                <h4>Jelajah</h4>
                <a href="{{ route('beranda') }}">Panggung</a>
                <a href="{{ route('peta') }}">Peta Lakon</a>
                <a href="{{ route('tiket') }}">Tiket Pertunjukan</a>
            </div>
            <div>
                <h4>Projek Saudara</h4>
                <a href="https://aceh-discovery.site.je" target="_blank" rel="noopener">Aceh Discovery</a>
                <a href="https://north-sumatra-discovery.site.je/" target="_blank" rel="noopener">North Sumatra Discovery</a>
                <a href="{{ route('dalang.login') }}" style="margin-top:.6rem">Mode Dalang (admin)</a>
            </div>
        </div>
        <div class="footer-bawah">
            <span>© {{ date('Y') }} {{ config('lakon.nama') }} — {{ config('lakon.subjudul') }}</span>
            <span>Tirai terbuka, cerita berlanjut.</span>
        </div>
    </div>
</footer>
@endif

<script src="{{ asset('js/panggung.js') }}"></script>
@stack('scripts')
</body>
</html>
