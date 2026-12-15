<?php

use App\Http\Controllers\Auth\PengunjungController;
use App\Http\Controllers\Dalang\AuthController;
use App\Http\Controllers\Dalang\KontenController;
use App\Http\Controllers\PanggungController;
use App\Http\Controllers\TiketController;
use App\Models\Wilayah;
use App\Models\Hidangan;
use App\Models\Tradisi;
use Illuminate\Support\Facades\Route;

Route::get('/', [PanggungController::class, 'beranda'])->name('beranda');
Route::get('/peta', [PanggungController::class, 'peta'])->name('peta');

// Alamat lama / tautan dalam diarahkan ke panggung (hash dibaca oleh public/js/stage.js).
Route::get('/wilayah/{wilayah}', fn (Wilayah $wilayah) => redirect('/#wilayah/'.$wilayah->slug))->name('wilayah.detail');
Route::get('/hidangan', fn () => redirect('/#hidangan'))->name('hidangan');
Route::get('/hidangan/{hidangan}', fn (Hidangan $hidangan) => redirect('/#hidangan/'.$hidangan->slug))->name('hidangan.detail');
Route::get('/tradisi', fn () => redirect('/#tradisi'))->name('tradisi');
Route::get('/tradisi/{tradisi}', fn (Tradisi $tradisi) => redirect('/#tradisi/'.$tradisi->slug))->name('tradisi.detail');

// Akun pengunjung
Route::middleware('guest')->group(function () {
    Route::get('/masuk', [PengunjungController::class, 'formMasuk'])->name('masuk');
    Route::post('/masuk', [PengunjungController::class, 'masuk'])->middleware('throttle:10,1');
    Route::get('/daftar', [PengunjungController::class, 'formDaftar'])->name('daftar');
    Route::post('/daftar', [PengunjungController::class, 'daftar'])->middleware('throttle:10,1');
});
Route::post('/keluar', [PengunjungController::class, 'keluar'])->name('keluar');

// Tiket Pertunjukan: wajib masuk
Route::middleware('auth')->group(function () {
    Route::get('/tiket', [TiketController::class, 'index'])->name('tiket');
    Route::post('/tiket/{tipe}/{id}', [TiketController::class, 'toggle'])->whereNumber('id')->name('tiket.toggle');
});

// Mode Dalang (admin)
Route::prefix('dalang')->name('dalang.')->group(function () {
    Route::get('/login', [AuthController::class, 'form'])->name('login');
    Route::post('/login', [AuthController::class, 'masuk'])->middleware('throttle:10,1')->name('masuk');

    Route::middleware('dalang')->group(function () {
        Route::post('/keluar', [AuthController::class, 'keluar'])->name('keluar');
        Route::get('/', [KontenController::class, 'dasbor'])->name('dasbor');
        Route::get('/{res}', [KontenController::class, 'index'])->name('index');
        Route::get('/{res}/baru', [KontenController::class, 'create'])->name('create');
        Route::post('/{res}', [KontenController::class, 'store'])->name('store');
        Route::get('/{res}/{id}/ubah', [KontenController::class, 'edit'])->whereNumber('id')->name('edit');
        Route::put('/{res}/{id}', [KontenController::class, 'update'])->whereNumber('id')->name('update');
        Route::delete('/{res}/{id}', [KontenController::class, 'destroy'])->whereNumber('id')->name('destroy');
    });
});
