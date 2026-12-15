<?php

namespace App\Http\Controllers\Dalang;

use App\Http\Controllers\Controller;
use App\Models\Wilayah;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class KontenController extends Controller
{
    private function resource(string $res): array
    {
        $cfg = config('dalang.resources.'.$res);
        abort_unless($cfg, 404);

        return $cfg;
    }

    public function dasbor()
    {
        $kartu = [];
        foreach (config('dalang.resources') as $key => $cfg) {
            $kartu[$key] = ['judul' => $cfg['judul'], 'jumlah' => $cfg['model']::count()];
        }

        return view('dalang.dasbor', ['kartu' => $kartu]);
    }

    public function index(string $res)
    {
        $cfg = $this->resource($res);

        return view('dalang.index', [
            'res' => $res,
            'cfg' => $cfg,
            'items' => $cfg['model']::latest('id')->get(),
        ]);
    }

    public function create(string $res)
    {
        $cfg = $this->resource($res);

        return view('dalang.form', ['res' => $res, 'cfg' => $cfg, 'item' => null, 'wilayahs' => Wilayah::orderBy('urutan')->get()]);
    }

    public function store(Request $request, string $res)
    {
        $cfg = $this->resource($res);
        $data = $this->bersihkan($request, $cfg);
        $data['slug'] = $this->slugUnik($cfg['model'], $data['nama']);

        $cfg['model']::create($data);

        return redirect()->route('dalang.index', $res)->with('ok', 'Data berhasil ditambahkan.');
    }

    public function edit(string $res, int $id)
    {
        $cfg = $this->resource($res);

        return view('dalang.form', ['res' => $res, 'cfg' => $cfg, 'item' => $cfg['model']::findOrFail($id), 'wilayahs' => Wilayah::orderBy('urutan')->get()]);
    }

    public function update(Request $request, string $res, int $id)
    {
        $cfg = $this->resource($res);
        $item = $cfg['model']::findOrFail($id);
        $item->update($this->bersihkan($request, $cfg));

        return redirect()->route('dalang.index', $res)->with('ok', 'Data berhasil diperbarui.');
    }

    public function destroy(string $res, int $id)
    {
        $cfg = $this->resource($res);
        $cfg['model']::findOrFail($id)->delete();

        return redirect()->route('dalang.index', $res)->with('ok', 'Data dihapus.');
    }

    private function bersihkan(Request $request, array $cfg): array
    {
        $rules = collect($cfg['field'])->map(fn ($f) => $f['rules'])->all();
        $data = $request->validate($rules);

        foreach ($cfg['field'] as $nama => $f) {
            switch ($f['type']) {
                case 'checkbox':
                    $data[$nama] = $request->boolean($nama);
                    break;
                case 'number':
                    if (! isset($data[$nama])) {
                        $data[$nama] = $nama === 'urutan' ? 0 : null;
                    }
                    break;
                case 'json':
                    $mentah = trim((string) ($data[$nama] ?? ''));
                    $data[$nama] = $mentah === '' ? [] : json_decode($mentah, true);
                    break;
                case 'lines':
                    $data[$nama] = array_values(array_filter(array_map('trim', preg_split('/\R/u', (string) ($data[$nama] ?? '')) ?: [])));
                    break;
            }
        }

        return $data;
    }

    private function slugUnik(string $model, string $nama): string
    {
        $dasar = Str::slug($nama) ?: 'item';
        $slug = $dasar;
        $i = 2;
        while ($model::where('slug', $slug)->exists()) {
            $slug = $dasar.'-'.$i++;
        }

        return $slug;
    }
}
