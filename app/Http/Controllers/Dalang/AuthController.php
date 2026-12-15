<?php

namespace App\Http\Controllers\Dalang;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function form()
    {
        return Auth::check() && Auth::user()->is_dalang
            ? redirect()->route('dalang.dasbor')
            : view('dalang.login');
    }

    public function masuk(Request $request)
    {
        $data = $request->validate(['email' => 'required|email', 'password' => 'required|string']);

        if (Auth::attempt($data, $request->boolean('ingat')) && Auth::user()->is_dalang) {
            $request->session()->regenerate();

            return redirect()->intended(route('dalang.dasbor'));
        }

        Auth::logout();

        return back()->withErrors(['email' => 'Email atau kata sandi salah, atau akun ini bukan Dalang.'])->onlyInput('email');
    }

    public function keluar(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('beranda');
    }
}
