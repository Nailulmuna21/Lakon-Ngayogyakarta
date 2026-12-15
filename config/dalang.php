<?php

use App\Models\Destinasi;
use App\Models\Hidangan;
use App\Models\Tradisi;
use App\Models\Wilayah;

/*
| Konfigurasi "Mode Dalang" (panel admin). Tiap resource punya model, judul, kolom tabel, dan kolom formulir.
| Tipe kolom: text, textarea, number, url, wilayah (pilih wilayah), select, checkbox,
|             lines (satu butir per baris), json (struktur lanjutan, isi dengan JSON valid).
*/
$video = 'Daftar video, urut prioritas. Contoh: [{"id":"ID_YOUTUBE","judul":"Judul","saluran":"Nama kanal","mulai":0,"selesai":0}]. Hanya video yang boleh disematkan yang akan tampil.';

return [
    'resources' => [
        'wilayah' => [
            'model' => Wilayah::class,
            'judul' => 'Wilayah DIY',
            'kolom' => ['nama' => 'Nama', 'tagline' => 'Tagline'],
            'field' => [
                'nama' => ['label' => 'Nama', 'type' => 'text', 'rules' => 'required|string|max:80'],
                'tagline' => ['label' => 'Tagline', 'type' => 'text', 'rules' => 'nullable|string|max:160'],
                'deskripsi' => ['label' => 'Deskripsi', 'type' => 'textarea', 'rules' => 'required|string'],
                'ciri_khas' => ['label' => 'Ciri khas (satu per baris)', 'type' => 'lines', 'rules' => 'nullable|string'],
                'warna' => ['label' => 'Warna aksen (hex, mis. #d9b25f)', 'type' => 'text', 'rules' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/']],
                'lat' => ['label' => 'Latitude', 'type' => 'number', 'rules' => 'nullable|numeric|between:-90,90'],
                'lng' => ['label' => 'Longitude', 'type' => 'number', 'rules' => 'nullable|numeric|between:-180,180'],
                'urutan' => ['label' => 'Urutan tampil', 'type' => 'number', 'rules' => 'nullable|integer|min:0'],
            ],
        ],
        'hidangan' => [
            'model' => Hidangan::class,
            'judul' => 'Hidangan Panggung (Kuliner)',
            'kolom' => ['nama' => 'Nama', 'rasa' => 'Rasa', 'jenis' => 'Jenis'],
            'field' => [
                'wilayah_id' => ['label' => 'Wilayah', 'type' => 'wilayah', 'rules' => 'required|exists:wilayahs,id'],
                'nama' => ['label' => 'Nama', 'type' => 'text', 'rules' => 'required|string|max:100'],
                'tagline' => ['label' => 'Tagline', 'type' => 'text', 'rules' => 'required|string|max:200'],
                'rasa' => ['label' => 'Rasa', 'type' => 'select', 'opsi' => ['pedas', 'gurih', 'manis', 'segar', 'rempah'], 'rules' => 'required|in:pedas,gurih,manis,segar,rempah'],
                'jenis' => ['label' => 'Jenis (Makanan berat / Camilan / Minuman / Kue / Oleh-oleh)', 'type' => 'text', 'rules' => 'required|string|max:30'],
                'asal_usul' => ['label' => 'Asal-usul', 'type' => 'textarea', 'rules' => 'required|string'],
                'filosofi' => ['label' => 'Filosofi / makna', 'type' => 'textarea', 'rules' => 'nullable|string'],
                'bahan' => ['label' => 'Bahan', 'type' => 'json', 'hint' => 'Contoh: [{"nama":"Nangka muda","takaran_umum":"1 kg","tampilan":"Kuning pucat"}]', 'rules' => 'nullable|json'],
                'alat' => ['label' => 'Alat tradisional (satu per baris)', 'type' => 'lines', 'rules' => 'nullable|string'],
                'cara' => ['label' => 'Cara membuat', 'type' => 'json', 'hint' => 'Contoh: [{"langkah":"Rebus nangka","isyarat_visual":"Uap putih naik"}]', 'rules' => 'nullable|json'],
                'variasi' => ['label' => 'Variasi (satu per baris)', 'type' => 'lines', 'rules' => 'nullable|string'],
                'tempat' => ['label' => 'Tempat mencicipi', 'type' => 'json', 'hint' => 'Contoh: [{"nama":"Nama warung","area":"Jalan ...","catatan":"Mengapa terkenal"}]', 'rules' => 'nullable|json'],
                'cara_menikmati' => ['label' => 'Cara menikmati', 'type' => 'textarea', 'rules' => 'nullable|string'],
                'fakta' => ['label' => 'Fakta penutup', 'type' => 'text', 'rules' => 'nullable|string|max:300'],
                'gambar_url' => ['label' => 'URL foto (opsional, menggantikan ilustrasi bawaan)', 'type' => 'url', 'rules' => 'nullable|url|max:500'],
                'sumber' => ['label' => 'Sumber', 'type' => 'json', 'hint' => 'Contoh: [{"judul":"Judul","penerbit":"Penerbit","url":"https://..."}]', 'rules' => 'nullable|json'],
            ],
        ],
        'tradisi' => [
            'model' => Tradisi::class,
            'judul' => 'Tradisi & Pertunjukan (Budaya)',
            'kolom' => ['nama' => 'Nama', 'kategori' => 'Kategori'],
            'field' => [
                'wilayah_id' => ['label' => 'Wilayah', 'type' => 'wilayah', 'rules' => 'required|exists:wilayahs,id'],
                'nama' => ['label' => 'Nama', 'type' => 'text', 'rules' => 'required|string|max:120'],
                'kategori' => ['label' => 'Kategori (Seni pertunjukan / Tari / Musik / Upacara / Kerajinan / Festival)', 'type' => 'text', 'rules' => 'required|string|max:30'],
                'tagline' => ['label' => 'Tagline', 'type' => 'text', 'rules' => 'required|string|max:200'],
                'asal_sejarah' => ['label' => 'Asal-usul / sejarah', 'type' => 'textarea', 'rules' => 'nullable|string'],
                'cerita' => ['label' => 'Cerita', 'type' => 'textarea', 'rules' => 'required|string'],
                'makna' => ['label' => 'Makna / filosofi', 'type' => 'textarea', 'rules' => 'nullable|string'],
                'unsur' => ['label' => 'Unsur (pemeran, perlengkapan)', 'type' => 'json', 'hint' => 'Contoh: [{"nama":"Dalang","keterangan":"Penggerak tokoh"}]', 'rules' => 'nullable|json'],
                'jalannya' => ['label' => 'Jalannya pertunjukan (satu tahap per baris)', 'type' => 'lines', 'rules' => 'nullable|string'],
                'jadwal' => ['label' => 'Jadwal', 'type' => 'json', 'hint' => 'Contoh: {"rutin":"Setiap ...","url_cek_jadwal":"https://..."}', 'rules' => 'nullable|json'],
                'lokasi' => ['label' => 'Lokasi menonton', 'type' => 'json', 'hint' => 'Contoh: [{"nama":"Nama tempat","area":"Kawasan"}]', 'rules' => 'nullable|json'],
                'etika' => ['label' => 'Etika penonton (satu per baris)', 'type' => 'lines', 'rules' => 'nullable|string'],
                'pengakuan' => ['label' => 'Pengakuan', 'type' => 'json', 'hint' => 'Contoh: [{"lembaga":"UNESCO","tahun":"2008","status":"..."}]', 'rules' => 'nullable|json'],
                'fakta' => ['label' => 'Fakta penutup', 'type' => 'text', 'rules' => 'nullable|string|max:300'],
                'video' => ['label' => 'Video', 'type' => 'json', 'hint' => $video, 'rules' => 'nullable|json'],
                'gambar_url' => ['label' => 'URL foto latar (opsional)', 'type' => 'url', 'rules' => 'nullable|url|max:500'],
                'sumber' => ['label' => 'Sumber', 'type' => 'json', 'hint' => 'Contoh: [{"judul":"Judul","penerbit":"Penerbit","url":"https://..."}]', 'rules' => 'nullable|json'],
            ],
        ],
        'destinasi' => [
            'model' => Destinasi::class,
            'judul' => 'Destinasi (Peta Lakon)',
            'kolom' => ['nama' => 'Nama', 'tagline' => 'Tagline'],
            'field' => [
                'wilayah_id' => ['label' => 'Wilayah', 'type' => 'wilayah', 'rules' => 'required|exists:wilayahs,id'],
                'nama' => ['label' => 'Nama', 'type' => 'text', 'rules' => 'required|string|max:120'],
                'tagline' => ['label' => 'Tagline', 'type' => 'text', 'rules' => 'required|string|max:200'],
                'deskripsi' => ['label' => 'Deskripsi', 'type' => 'textarea', 'rules' => 'required|string'],
                'sejarah' => ['label' => 'Sejarah singkat', 'type' => 'textarea', 'rules' => 'nullable|string'],
                'lat' => ['label' => 'Latitude', 'type' => 'number', 'rules' => 'required|numeric|between:-90,90'],
                'lng' => ['label' => 'Longitude', 'type' => 'number', 'rules' => 'required|numeric|between:-180,180'],
                'koordinat_perkiraan' => ['label' => 'Koordinat masih perkiraan (belum diverifikasi)', 'type' => 'checkbox', 'rules' => 'nullable|boolean'],
                'tips' => ['label' => 'Tips berkunjung (satu per baris)', 'type' => 'lines', 'rules' => 'nullable|string'],
                'kaitan' => ['label' => 'Kaitan dengan kuliner & tradisi', 'type' => 'json', 'hint' => 'Contoh: {"kuliner":["Gudeg Yogyakarta"],"tradisi":["Batik Yogyakarta"]}', 'rules' => 'nullable|json'],
                'maps_url' => ['label' => 'Link Google Maps (opsional)', 'type' => 'url', 'rules' => 'nullable|url|max:500'],
                'gambar_url' => ['label' => 'URL foto (opsional)', 'type' => 'url', 'rules' => 'nullable|url|max:500'],
            ],
        ],
    ],
];
