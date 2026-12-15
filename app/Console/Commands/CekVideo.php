<?php

namespace App\Console\Commands;

use App\Models\Tradisi;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class CekVideo extends Command
{
    protected $signature = 'lakon:cek-video';

    protected $description = 'Periksa video YouTube pada tiap tradisi: apakah masih ada dan boleh disematkan (butuh internet).';

    public function handle(): int
    {
        $this->info('Memeriksa video lewat YouTube oEmbed. Hasil 401 biasanya berarti penyematan dinonaktifkan pemilik video.');
        $bermasalah = 0;

        foreach (Tradisi::orderBy('nama')->get() as $t) {
            foreach ($t->video ?? [] as $i => $v) {
                $id = $v['id'] ?? null;
                if (! $id) {
                    continue;
                }

                try {
                    $res = Http::timeout(10)->get('https://www.youtube.com/oembed', [
                        'url' => 'https://www.youtube.com/watch?v='.$id,
                        'format' => 'json',
                    ]);
                    $kode = $res->status();
                    $asli = $kode === 200 ? (string) $res->json('title') : '';
                } catch (\Throwable $e) {
                    $kode = 0;
                    $asli = '';
                }

                $ket = match (true) {
                    $kode === 200 => 'OK, bisa disematkan',
                    $kode === 401 => 'PENYEMATAN DINONAKTIFKAN',
                    $kode === 404 => 'TIDAK DITEMUKAN',
                    $kode === 0 => 'gagal terhubung (cek internet)',
                    default => 'status '.$kode,
                };

                if ($kode !== 200) {
                    $bermasalah++;
                }

                $this->line(sprintf('%-34s video %d  %s  %s', $t->nama, $i + 1, $id, $ket));
                if ($asli !== '') {
                    $this->line('    judul asli  : '.$asli);
                    $this->line('    judul riset : '.($v['judul'] ?? '-'));
                }
            }
        }

        $bermasalah
            ? $this->warn("$bermasalah video perlu diganti lewat Mode Dalang (kolom Video pada tradisi terkait).")
            : $this->info('Semua video lolos pemeriksaan.');

        return self::SUCCESS;
    }
}
