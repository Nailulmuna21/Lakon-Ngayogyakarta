@extends('layouts.app')
@section('title', 'Daftar — '.config('lakon.nama'))
@section('content')
<section class="auth-kotak">
    <h1>Daftar</h1>
    <p class="auth-lead">Buat akun gratis untuk menyimpan hidangan dan tradisi favoritmu sebagai Tiket.</p>
    <form method="POST" action="{{ route('daftar') }}">
        @csrf
        @if($kembali)<input type="hidden" name="kembali" value="{{ $kembali }}">@endif
        <div class="auth-baris">
            <label for="name">Nama</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus maxlength="100" autocomplete="name">
            @error('name')<div class="auth-galat">{{ $message }}</div>@enderror
        </div>
        <div class="auth-baris">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email">
            @error('email')<div class="auth-galat">{{ $message }}</div>@enderror
        </div>
        <div class="auth-baris">
            <label for="password">Kata sandi (min. 8 karakter)</label>
            <input id="password" type="password" name="password" required minlength="8" autocomplete="new-password">
            @error('password')<div class="auth-galat">{{ $message }}</div>@enderror
        </div>
        <div class="auth-baris">
            <label for="password_confirmation">Ulangi kata sandi</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required minlength="8" autocomplete="new-password">
        </div>
        <button class="btn btn-emas auth-kirim" type="submit">Daftar</button>
    </form>
    <p class="auth-alt">Sudah punya akun? <a href="{{ route('masuk', $kembali ? ['kembali' => $kembali] : []) }}">Masuk</a></p>
</section>
@endsection
