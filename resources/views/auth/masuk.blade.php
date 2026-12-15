@extends('layouts.app')
@section('title', 'Masuk — '.config('lakon.nama'))
@section('content')
<section class="auth-kotak">
    <h1>Masuk</h1>
    <p class="auth-lead">Masuk untuk menyimpan dan melihat Tiket Pertunjukanmu.</p>
    <form method="POST" action="{{ route('masuk') }}">
        @csrf
        @if($kembali)<input type="hidden" name="kembali" value="{{ $kembali }}">@endif
        <div class="auth-baris">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email">
            @error('email')<div class="auth-galat">{{ $message }}</div>@enderror
        </div>
        <div class="auth-baris">
            <label for="password">Kata sandi</label>
            <input id="password" type="password" name="password" required autocomplete="current-password">
        </div>
        <label class="auth-ingat"><input type="checkbox" name="ingat" value="1"> Ingat saya</label>
        <button class="btn btn-emas auth-kirim" type="submit">Masuk</button>
    </form>
    <p class="auth-alt">Belum punya akun? <a href="{{ route('daftar', $kembali ? ['kembali' => $kembali] : []) }}">Daftar</a></p>
</section>
@endsection
