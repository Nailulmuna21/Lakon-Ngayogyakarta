<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex">
    <title>@yield('title', 'Mode Dalang') — Lakon Ngayogyakarta</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/panggung.css') }}">
</head>
<body class="adm">
@auth
<div class="adm-bar">
    <a href="{{ route('dalang.dasbor') }}" class="brand"><x-ikon n="topeng" /> MODE DALANG</a>
    <nav>
        <a href="{{ route('dalang.dasbor') }}" class="{{ request()->routeIs('dalang.dasbor') ? 'aktif' : '' }}">Dasbor</a>
        @foreach(config('dalang.resources') as $key => $cfg)
            <a href="{{ route('dalang.index', $key) }}" class="{{ request()->route('res') === $key ? 'aktif' : '' }}">{{ ucfirst($key) }}</a>
        @endforeach
        <a href="{{ route('beranda') }}" target="_blank" rel="noopener">Lihat situs</a>
    </nav>
    <form method="POST" action="{{ route('dalang.keluar') }}">@csrf<button class="btn btn-garis" type="submit">Keluar</button></form>
</div>
@endauth
@yield('content')
</body>
</html>
