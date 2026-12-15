<?php

namespace Database\Seeders;

use App\Models\Destinasi;
use App\Models\Hidangan;
use App\Models\Tradisi;
use App\Models\Wilayah;
use Illuminate\Database\Seeder;

/**
 * Data berasal dari berkas JSON di database/data (hasil riset tim, sudah dibersihkan).
 * Seeder memakai updateOrCreate berdasarkan slug, jadi aman dijalankan ulang.
 */
class KontenSeeder extends Seeder
{
    private function baca(string $nama): array
    {
        $isi = file_get_contents(database_path('data/'.$nama.'.json'));

        return json_decode($isi, true, 512, JSON_THROW_ON_ERROR);
    }

    public function run(): void
    {
        $peta = [];
        foreach ($this->baca('wilayah') as $w) {
            $peta[$w['slug']] = Wilayah::updateOrCreate(['slug' => $w['slug']], $w)->id;
        }

        foreach ($this->baca('hidangan') as $h) {
            Hidangan::updateOrCreate(['slug' => $h['slug']], [
                'wilayah_id' => $peta[$h['wilayah']],
                'nama' => $h['nama'],
                'tagline' => $h['tagline'],
                'rasa' => $h['rasa'],
                'jenis' => $h['jenis'],
                'ejaan_lain' => $h['ejaan_lain'] ?? [],
                'asal_usul' => $h['asal_usul'],
                'filosofi' => $h['filosofi_atau_makna'] ?? null,
                'bahan' => $h['bahan'] ?? [],
                'alat' => $h['alat_tradisional'] ?? [],
                'cara' => $h['cara'] ?? [],
                'variasi' => $h['variasi'] ?? [],
                'tempat' => $h['tempat_mencicipi'] ?? [],
                'cara_menikmati' => $h['cara_menikmati'] ?? null,
                'fakta' => $h['fakta'] ?? null,
                'visual' => $h['visual'] ?? [],
                'sumber' => $h['sumber'] ?? [],
            ]);
        }

        $wayang = $this->baca('wayang');

        foreach ($this->baca('tradisi') as $t) {
            $tambahan = [];
            if ($t['slug'] === 'wayang-kulit-yogyakarta') {
                $tambahan = [
                    'lakon' => $wayang['lakon'],
                    'pathet_kolom' => $wayang['pathet_kolom'],
                    'pathet' => $wayang['pathet'],
                    'beda_kolom' => $wayang['beda_kolom'],
                    'beda' => $wayang['beda'],
                ];
            }

            Tradisi::updateOrCreate(['slug' => $t['slug']], [
                'wilayah_id' => $peta[$t['wilayah']],
                'nama' => $t['nama'],
                'kategori' => $t['kategori'],
                'tagline' => $t['tagline'],
                'asal_sejarah' => $t['asal_sejarah'] ?? null,
                'cerita' => $t['cerita'],
                'makna' => $t['makna_filosofi'] ?? null,
                'unsur' => $t['unsur'] ?? [],
                'jalannya' => $t['jalannya'] ?? [],
                'jadwal' => $t['jadwal'] ?? [],
                'lokasi' => $t['lokasi_menonton'] ?? [],
                'etika' => $t['etika_penonton'] ?? [],
                'pengakuan' => $t['pengakuan'] ?? [],
                'fakta' => $t['fakta'] ?? null,
                'video' => $t['video'] ?? [],
                'tambahan' => $tambahan,
                'sumber' => $t['sumber'] ?? [],
            ]);
        }

        foreach ($this->baca('destinasi') as $d) {
            Destinasi::updateOrCreate(['slug' => $d['slug']], [
                'wilayah_id' => $peta[$d['wilayah']],
                'nama' => $d['nama'],
                'tagline' => $d['tagline'],
                'deskripsi' => $d['deskripsi'],
                'sejarah' => $d['sejarah'] ?? null,
                'lat' => $d['lat'],
                'lng' => $d['lng'],
                'koordinat_perkiraan' => $d['koordinat_perkiraan'] ?? true,
                'tips' => $d['tips'] ?? [],
                'kaitan' => $d['kaitan'] ?? [],
                'maps_url' => 'https://www.google.com/maps/search/?api=1&query='.$d['lat'].','.$d['lng'],
            ]);
        }
    }
}
