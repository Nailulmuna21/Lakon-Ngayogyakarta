<?php

namespace App\Http\Controllers;

use App\Models\Destinasi;
use App\Models\Hidangan;
use App\Models\Tradisi;
use App\Models\Wilayah;
use App\Support\Ikon;
use App\Support\Tiket;

class PanggungController extends Controller
{
    /** Satu layar panggung: semua lakon dikirim sebagai JSON, lalu dipentaskan oleh public/js/stage.js. */
    public function beranda()
    {
        $items = [];

        foreach (Hidangan::with('wilayah')->orderBy('nama')->get() as $h) {
            $items[] = $this->item('hidangan', $h, [
                'chip' => $h->rasa,
                'chip2' => $h->jenis,
                'ilustrasi' => $this->ilustrasi($h->slug),
                'babak' => $this->babakHidangan($h),
            ]);
        }

        foreach (Tradisi::with('wilayah')->orderBy('nama')->get() as $t) {
            $items[] = $this->item('tradisi', $t, [
                'chip' => $t->kategori,
                'chip2' => null,
                'babak' => $this->babakTradisi($t),
            ]);
        }

        foreach (Destinasi::with('wilayah')->orderBy('nama')->get() as $d) {
            $items[] = $this->item('destinasi', $d, [
                'chip' => 'destinasi',
                'chip2' => $d->koordinat_perkiraan ? 'titik peta perkiraan' : null,
                'maps' => $d->maps_url ?: 'https://www.google.com/maps/search/?api=1&query='.$d->lat.','.$d->lng,
                'babak' => $this->babakDestinasi($d),
            ]);
        }

        return view('pages.panggung', [
            'data' => [
                'items' => $items,
                'tiket' => Tiket::semua(),
                'tiketUrl' => url('/tiket'),
                'login' => auth()->check(),
                'masukUrl' => route('masuk'),
                'ikon' => Ikon::semua(),
                'judul' => config('lakon.judul_lengkap'),
            ],
            'wilayahs' => Wilayah::orderBy('urutan')->get(['nama', 'slug']),
            'jumlah' => [
                'hidangan' => Hidangan::count(),
                'tradisi' => Tradisi::count(),
                'destinasi' => Destinasi::count(),
            ],
        ]);
    }

    public function peta()
    {
        $titik = Destinasi::with('wilayah')->get()->map(fn ($d) => [
            'nama' => $d->nama,
            'tagline' => $d->tagline,
            'wilayah' => $d->wilayah->nama,
            'url' => '/#destinasi/'.$d->slug,
            'lat' => (float) $d->lat,
            'lng' => (float) $d->lng,
            'maps' => $d->maps_url,
            'perkiraan' => (bool) $d->koordinat_perkiraan,
        ])->values();

        return view('pages.peta', ['titik' => $titik, 'pin' => Ikon::svg('lokasi')->toHtml()]);
    }

    /* ---------- Penyusun babak ---------- */

    private function item(string $tipe, $m, array $extra): array
    {
        return array_merge([
            'tipe' => $tipe,
            'id' => $m->id,
            'slug' => $m->slug,
            'nama' => $m->nama,
            'tagline' => $m->tagline,
            'ik' => Ikon::untuk($tipe, $tipe === 'hidangan' ? ($m->jenis.' '.$m->nama) : $m->kategori ?? ''),
            'wilayah' => $m->wilayah->nama,
            'wilayah_slug' => $m->wilayah->slug,
            'warna' => $m->wilayah->warna,
            'gambar' => $m->gambar_url,
            'ilustrasi' => null,
            'maps' => null,
        ], $extra);
    }

    private function ilustrasi(string $slug): ?string
    {
        return is_file(public_path('img/kuliner/'.$slug.'.svg')) ? asset('img/kuliner/'.$slug.'.svg') : null;
    }

    private function ada($v): bool
    {
        return is_array($v) ? count(array_filter($v)) > 0 : trim((string) $v) !== '';
    }

    private function sumber(?array $sumber): ?array
    {
        $daftar = collect($sumber ?? [])->filter(fn ($s) => ! empty($s['url']))->map(fn ($s) => [
            'judul' => $s['judul'] ?? $s['url'],
            'penerbit' => $s['penerbit'] ?? '',
            'url' => $s['url'],
        ])->values()->all();

        return $daftar ? ['t' => 'Penutup', 'j' => 'Sumber Naskah', 'k' => 'sumber', 'isi' => $daftar] : null;
    }

    private function babakHidangan(Hidangan $h): array
    {
        $babak = [];
        $babak[] = ['t' => 'Babak I', 'j' => 'Asal-usul', 'k' => 'teks', 'isi' => $h->asal_usul];

        if ($this->ada($h->filosofi)) {
            $babak[] = ['t' => 'Babak II', 'j' => 'Di Balik Hidangan', 'k' => 'teks', 'isi' => $h->filosofi];
        }

        $bahan = collect($h->bahan ?? [])->filter(fn ($b) => ! empty($b['nama']))->map(fn ($b) => [
            'n' => $b['nama'], 't' => $b['takaran_umum'] ?? '', 'd' => $b['tampilan'] ?? '',
        ])->values()->all();
        if ($bahan) {
            $babak[] = ['t' => 'Babak III', 'j' => 'Para Pemeran Bahan', 'k' => 'bahan', 'isi' => $bahan];
        }

        $cara = collect($h->cara ?? [])->map(fn ($c) => [
            't' => $c['langkah'] ?? (is_string($c) ? $c : ''), 's' => $c['isyarat_visual'] ?? '',
        ])->filter(fn ($c) => $c['t'] !== '')->values()->all();
        if ($cara) {
            $ket = $this->ada($h->alat) ? 'Perlengkapan: '.implode(', ', array_filter($h->alat)).'.' : '';
            $babak[] = ['t' => 'Babak IV', 'j' => 'Adegan di Dapur', 'k' => 'langkah', 'isi' => $cara, 'ket' => $ket];
        }

        $blok = [];
        if ($this->ada($h->variasi)) {
            $blok[] = ['h' => 'Variasi', 'daftar' => array_values(array_filter($h->variasi))];
        }
        if ($this->ada($h->cara_menikmati)) {
            $blok[] = ['h' => 'Cara menikmati', 'teks' => $h->cara_menikmati];
        }
        if ($blok) {
            $babak[] = ['t' => 'Babak V', 'j' => 'Rasa & Cara Menikmati', 'k' => 'blok', 'isi' => $blok];
        }

        $tempat = collect($h->tempat ?? [])->filter(fn ($t) => ! empty($t['nama']))->map(fn ($t) => [
            'n' => $t['nama'].(! empty($t['area']) ? ' · '.$t['area'] : ''), 't' => $t['catatan'] ?? '',
        ])->values()->all();
        if ($tempat) {
            $babak[] = ['t' => 'Babak VI', 'j' => 'Tempat Mencicipi', 'k' => 'kv', 'isi' => $tempat, 'ket' => 'Status buka dan lokasi perlu dicek ulang sebelum berkunjung.'];
        }

        if ($this->ada($h->fakta)) {
            $babak[] = ['t' => 'Penutup', 'j' => 'Tahukah kamu?', 'k' => 'fakta', 'isi' => $h->fakta];
        }
        if ($s = $this->sumber($h->sumber)) {
            $babak[] = $s;
        }

        return $babak;
    }

    private function babakTradisi(Tradisi $t): array
    {
        $babak = [];

        $video = collect($t->video ?? [])->filter(fn ($v) => ! empty($v['id']))->values()->all();
        if ($video) {
            $babak[] = ['t' => 'Pembukaan', 'j' => 'Layar Pertunjukan', 'k' => 'video', 'isi' => $video];
        }
        if ($this->ada($t->asal_sejarah)) {
            $babak[] = ['t' => 'Babak I', 'j' => 'Asal-usul', 'k' => 'teks', 'isi' => $t->asal_sejarah];
        }
        $babak[] = ['t' => 'Babak II', 'j' => 'Ceritanya', 'k' => 'teks', 'isi' => $t->cerita];
        if ($this->ada($t->makna)) {
            $babak[] = ['t' => 'Babak III', 'j' => 'Maknanya', 'k' => 'teks', 'isi' => $t->makna];
        }

        $unsur = collect($t->unsur ?? [])->filter(fn ($u) => ! empty($u['nama']))->map(fn ($u) => [
            'n' => $u['nama'], 't' => $u['keterangan'] ?? '',
        ])->values()->all();
        if ($unsur) {
            $babak[] = ['t' => 'Babak IV', 'j' => 'Para Pemeran & Perlengkapan', 'k' => 'kv', 'isi' => $unsur];
        }

        $jalan = collect($t->jalannya ?? [])->filter()->map(fn ($j) => ['t' => $j, 's' => ''])->values()->all();
        if ($jalan) {
            $babak[] = ['t' => 'Babak V', 'j' => 'Jalannya Pertunjukan', 'k' => 'langkah', 'isi' => $jalan];
        }

        $x = $t->tambahan ?? [];
        if (! empty($x['lakon'])) {
            $babak[] = ['t' => 'Babak VI', 'j' => 'Lakon Populer', 'k' => 'kv', 'isi' => collect($x['lakon'])->map(fn ($l) => ['n' => $l['judul'], 't' => $l['ringkasan']])->all()];
        }
        if (! empty($x['pathet'])) {
            $babak[] = ['t' => 'Babak VII', 'j' => 'Tiga Pathet Semalam Suntuk', 'k' => 'tabel', 'isi' => ['kolom' => $x['pathet_kolom'], 'baris' => $x['pathet']]];
        }
        if (! empty($x['beda'])) {
            $babak[] = ['t' => 'Babak VIII', 'j' => 'Gaya Yogyakarta & Surakarta', 'k' => 'tabel', 'isi' => ['kolom' => $x['beda_kolom'], 'baris' => $x['beda']]];
        }

        $blok = [];
        $jadwal = $t->jadwal ?? [];
        if (! empty($jadwal['rutin'])) {
            $b = ['h' => 'Kapan', 'teks' => $jadwal['rutin']];
            if (! empty($jadwal['url_cek_jadwal']) && str_starts_with($jadwal['url_cek_jadwal'], 'http')) {
                $b['link'] = ['u' => $jadwal['url_cek_jadwal'], 't' => 'Cek jadwal resmi'];
            }
            $blok[] = $b;
        }
        $lokasi = collect($t->lokasi ?? [])->filter(fn ($l) => ! empty($l['nama']))->map(fn ($l) => $l['nama'].(! empty($l['area']) ? ' ('.$l['area'].')' : ''))->values()->all();
        if ($lokasi) {
            $blok[] = ['h' => 'Di mana', 'daftar' => $lokasi];
        }
        if ($this->ada($t->etika)) {
            $blok[] = ['h' => 'Etika penonton', 'daftar' => array_values(array_filter($t->etika))];
        }
        if ($blok) {
            $babak[] = ['t' => 'Babak IX', 'j' => 'Cara Menyaksikan', 'k' => 'blok', 'isi' => $blok];
        }

        $pengakuan = collect($t->pengakuan ?? [])->filter(fn ($p) => ! empty($p['lembaga']))->map(fn ($p) => [
            'n' => trim($p['lembaga'].' '.($p['tahun'] ?? '')), 't' => $p['status'] ?? '',
        ])->values()->all();
        if ($pengakuan) {
            $babak[] = ['t' => 'Babak X', 'j' => 'Pengakuan', 'k' => 'kv', 'isi' => $pengakuan];
        }

        if ($this->ada($t->fakta)) {
            $babak[] = ['t' => 'Penutup', 'j' => 'Tahukah kamu?', 'k' => 'fakta', 'isi' => $t->fakta];
        }
        if ($s = $this->sumber($t->sumber)) {
            $babak[] = $s;
        }

        return $babak;
    }

    private function babakDestinasi(Destinasi $d): array
    {
        $babak = [['t' => 'Babak I', 'j' => 'Tentang Tempat Ini', 'k' => 'teks', 'isi' => $d->deskripsi]];

        if ($this->ada($d->sejarah)) {
            $babak[] = ['t' => 'Babak II', 'j' => 'Sejarah Singkat', 'k' => 'teks', 'isi' => $d->sejarah];
        }

        $kaitan = $d->kaitan ?? [];
        $blok = [];
        if (! empty($kaitan['kuliner'])) {
            $blok[] = ['h' => 'Kuliner terkait', 'daftar' => array_values($kaitan['kuliner'])];
        }
        if (! empty($kaitan['tradisi'])) {
            $blok[] = ['h' => 'Tradisi terkait', 'daftar' => array_values($kaitan['tradisi'])];
        }
        if ($blok) {
            $babak[] = ['t' => 'Babak III', 'j' => 'Lakon yang Bersinggungan', 'k' => 'blok', 'isi' => $blok];
        }

        if ($this->ada($d->tips)) {
            $babak[] = ['t' => 'Babak IV', 'j' => 'Tips Berkunjung', 'k' => 'daftar', 'isi' => array_values(array_filter($d->tips))];
        }

        $babak[] = ['t' => 'Penutup', 'j' => 'Singgah ke Sana', 'k' => 'fakta', 'isi' => $d->tagline.($d->koordinat_perkiraan ? ' (Titik peta bersifat perkiraan; cek lokasi pasti di Google Maps.)' : '')];

        return $babak;
    }
}
