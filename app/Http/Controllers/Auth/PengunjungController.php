<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

/** Daftar / masuk / keluar untuk pengunjung (akun biasa; Dalang tetap lewat /dalang/login). */
class PengunjungController extends Controller
{
    public function formMasuk(Request $request)
    {
        return view('auth.masuk', ['kembali' => $this->kembali($request)]);
    }

    public function masuk(Request $request)
    {
        $data = $request->validate(['email' => 'required|email', 'password' => 'required|string']);

        if (! Auth::attempt($data, $request->boolean('ingat'))) {
            return back()->withErrors(['email' => 'Email atau kata sandi salah.'])
                ->onlyInput('email', 'kembali');
        }

        $request->session()->regenerate();

        return redirect($this->kembali($request) ?? route('beranda'));
    }

    public function formDaftar(Request $request)
    {
        return view('auth.daftar', ['kembali' => $this->kembali($request)]);
    }

    public function daftar(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:191|unique:users,email',
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        // is_dalang sengaja tidak bisa diisi dari formulir: akun baru selalu pengunjung biasa.
        $user = User::create($data);
        Auth::login($user);
        $request->session()->regenerate();

        return redirect($this->kembali($request) ?? route('beranda'));
    }

    public function keluar(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('beranda');
    }

    /** Alamat tujuan sesudah masuk: hanya path internal ("/..."), bukan URL luar. */
    private function kembali(Request $request): ?string
    {
        $k = $request->input('kembali');

        return is_string($k) && preg_match('#^/(?![/\\\\])#', $k) ? $k : null;
    }
}
