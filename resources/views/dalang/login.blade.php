@extends('layouts.dalang')
@section('title', 'Masuk')
@section('content')
<div class="adm-masuk">
    <h1>Mode Dalang</h1>
    <p style="text-align:center;color:var(--redup)">Masuk untuk mengatur konten panggung.</p>
    <form method="POST" action="{{ route('dalang.masuk') }}">
        @csrf
        <div class="baris">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
            @error('email')<div class="galat-kolom">{{ $message }}</div>@enderror
        </div>
        <div class="baris">
            <label for="password">Kata sandi</label>
            <input id="password" type="password" name="password" required>
        </div>
        <button class="btn btn-emas" type="submit" style="width:100%;justify-content:center;padding:.8rem">Masuk</button>
    </form>
    <p style="text-align:center;margin-top:18px"><a href="{{ route('beranda') }}" style="color:var(--emas)">← Kembali ke panggung</a></p>
</div>
@endsection
