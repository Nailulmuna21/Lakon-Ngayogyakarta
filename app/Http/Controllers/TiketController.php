<?php

namespace App\Http\Controllers;

use App\Models\Hidangan;
use App\Models\Tradisi;
use App\Support\Tiket;
use Illuminate\Http\Request;

class TiketController extends Controller
{
    public function index()
    {
        $hidangan = collect();
        $tradisi = collect();

        foreach (Tiket::semua() as $key) {
            [$tipe, $id] = array_pad(explode(':', $key, 2), 2, null);
            if ($tipe === 'hidangan' && ($m = Hidangan::with('wilayah')->find($id))) {
                $hidangan->push($m);
            }
            if ($tipe === 'tradisi' && ($m = Tradisi::with('wilayah')->find($id))) {
                $tradisi->push($m);
            }
        }

        return view('pages.tiket', ['hidangan' => $hidangan, 'tradisi' => $tradisi]);
    }

    public function toggle(Request $request, string $tipe, int $id)
    {
        abort_unless(isset(Tiket::TIPE[$tipe]), 404);
        $kelas = Tiket::TIPE[$tipe];
        abort_unless($kelas::whereKey($id)->exists(), 404);

        $ada = Tiket::toggle($tipe, $id);

        if ($request->expectsJson()) {
            return response()->json(['ada' => $ada, 'jumlah' => Tiket::jumlah()]);
        }

        return back();
    }
}
