# Lakon Ngayogyakarta
**Panggung Digital Kuliner, Warisan Budaya & Destinasi Yogyakarta**

Projek 4 · Tema kelompok: Platform Eksplorasi Kuliner & Budaya Lokal.
Laravel 13 (PHP 8.3+), tanpa Node/Vite: CSS dan JS ada di `public/css` dan `public/js`.

**Konsep:** web sebagai panggung teater. Satu layar, tanpa scroll panjang. Pilih lakon di *sayap panggung* dan ceritanya langsung dipentaskan per **babak**.

## Isi
- **13 hidangan**: Gudeg Yogyakarta, Mangut Lele, Brongkos, Kue Kembang Waru, Yangko, Sate Klathak, Bakpia Pathok, Wedang Uwuh, Oseng Mercon, Kipo, Geplak, Bakmi Jawa, Jadah Tempe. Masing-masing punya **ilustrasi SVG** buatan sendiri (`public/img/kuliner/`), babak asal-usul, bahan, adegan memasak, variasi, tempat mencicipi, dan sumber.
- **10 tradisi**: Wayang Kulit, Batik, Gamelan, Bedhaya & Serimpi, Labuhan, Sekaten & Grebeg, Sendratari Ramayana, Kethoprak, Jathilan, Tapa Bisu Mubeng Beteng. Babak pembuka berupa **layar video** di panggung. Wayang Kulit punya babak tambahan: lakon populer, tiga pathet, dan perbedaan gaya Yogya dan Surakarta.
- **11 destinasi** di lima wilayah DIY, tampil di panggung dan di **Peta Lakon** (Leaflet).
- **Akun pengunjung**: daftar/masuk di `/daftar` dan `/masuk`. Hanya pengunjung yang login yang bisa menyimpan, melepas, dan melihat **Tiket Pertunjukan** (`/tiket`); tamu tetap bebas menjelajah.
- **Mode Dalang** (admin) di `/dalang` untuk mengelola wilayah, hidangan, tradisi, dan destinasi. Akun yang mendaftar lewat `/daftar` selalu pengunjung biasa (`is_dalang = 0`).
- **Tanpa scroll di panggung.** Isi tiap babak dipecah otomatis menjadi beberapa halaman sesuai ukuran layar (tombol *Lanjut*, titik babak, panah keyboard, atau geser di ponsel). Sudah diuji pada 1280x630, 1366x768, 1600x900, dan 390x800 untuk seluruh lakon.
- Semua ikon memakai **SVG garis minimalis** (`app/Support/Ikon.php`), tanpa emoji.
- Alamat per lakon lewat hash, mis. `/#tradisi/wayang-kulit-yogyakarta`.

## Menjalankan di VS Code
```bash
composer install
copy .env.example .env        # macOS/Linux: cp .env.example .env
php artisan key:generate
```
Buat database kosong `lakon_ngayogyakarta` (MySQL), atau pakai SQLite (lihat komentar di `.env`). Ubah `ADMIN_EMAIL` dan `ADMIN_PASSWORD`, lalu:
```bash
php artisan migrate --seed
php artisan serve
```
Buka http://localhost:8000. Admin: http://localhost:8000/dalang/login

## Video (penting)
Video disematkan dari YouTube (`youtube-nocookie.com`), bukan diunggah ke situs. Daftar video hasil riset **belum diverifikasi bisa disematkan**. Periksa dengan:
```bash
php artisan lakon:cek-video
```
Hasil `PENYEMATAN DINONAKTIFKAN` atau `TIDAK DITEMUKAN` berarti video harus diganti lewat **Mode Dalang → Tradisi → kolom Video** (format JSON dijelaskan di bawah kolomnya). Setiap video memiliki tautan cadangan "Tonton di YouTube" di bawah layar.

## Data dan sumber
- Konten awal ada di `database/data/*.json` (hasil riset tim, sudah dibersihkan dari penanda sitasi dan penanda "perlu verifikasi"). `php artisan db:seed` aman diulang (`updateOrCreate` per slug), tetapi akan menimpa isi item yang sama jika sudah diubah lewat admin.
- Tiap hidangan dan tradisi menampilkan babak **Sumber Naskah** berisi tautan rujukan.
- Wilayah dan destinasi ditulis tim berdasarkan pengetahuan umum karena riset Tugas 1 bagian itu terpotong. **Koordinat destinasi masih perkiraan** (ditandai di panggung). Verifikasi di Google Maps lalu hilangkan centang "koordinat perkiraan" di admin.
- Kolom "Aksara Jawa" dari riset tidak dipakai karena penulisan "LAKON" belum terverifikasi.
- Kuliner belum ada dari Gunungkidul dan Kulon Progo; kedua wilayah itu baru terwakili lewat destinasi.

## Hosting (mis. InfinityFree)
1. `composer install --no-dev`, lalu unggah seluruh isi proyek (termasuk `vendor/`) ke `htdocs`.
2. `.htaccess` di akar mengarahkan permintaan ke `public/`.
3. Buat `.env` dari `.env.example`: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL`, dan data MySQL hosting.
4. Jalankan `php artisan migrate --seed` dari lokal yang terhubung ke database hosting, atau impor lewat phpMyAdmin.

## Dokumentasi
- `docs/Lakon_Ngayogyakarta_Diagram.drawio`: 9 sheet (ERD Chen, ERD Crow's Foot, Use Case, Class, DFD 0 dan 1, Activity Admin dan User, Sequence Simpan Tiket). Buka di app.diagrams.net.
- `docs/database-mysql.sql`: skema dan data lengkap untuk impor lewat phpMyAdmin.

## Struktur
```
config/lakon.php                    judul dan subjudul (ubah di sini bila perlu)
config/dalang.php                   definisi formulir admin
database/data/*.json                konten hasil riset
database/seeders/KontenSeeder.php   memuat JSON ke database
app/Http/Controllers/PanggungController.php   menyusun babak untuk panggung
app/Http/Controllers/Auth/PengunjungController.php   daftar, masuk, keluar pengunjung
app/Http/Controllers/TiketController.php            simpan/lepas/lihat tiket (wajib login)
app/Support/Tiket.php               logika tiket per akun (tabel tikets)
routes/web.php                      rute publik, auth, dan /dalang
app/Console/Commands/CekVideo.php   php artisan lakon:cek-video
resources/views/pages/panggung.blade.php      layar utama
public/js/stage.js                  logika panggung, babak, layar video
public/img/kuliner/*.svg            ilustrasi hidangan
```
