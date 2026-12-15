<?php

namespace App\Support;

use App\Models\Hidangan;
use App\Models\Tradisi;
use App\Models\Tiket as TiketModel;
use Illuminate\Support\Facades\Auth;

/** Tiket Pertunjukan = daftar favorit milik akun yang sedang masuk (tersimpan di database). */
class Tiket
{
    public const TIPE = ['hidangan' => Hidangan::class, 'tradisi' => Tradisi::class];

    /** Cache per-permintaan: [user_id => ['hidangan:1', ...]]. */
    private static array $cache = [];

    /** Daftar kunci "tipe:id" milik pengguna yang masuk; kosong untuk tamu. */
    public static function semua(): array
    {
        $uid = Auth::id();
        if (! $uid) {
            return [];
        }

        return self::$cache[$uid] ??= TiketModel::where('user_id', $uid)
            ->orderBy('id')->get(['tipe', 'item_id'])
            ->map(fn ($t) => $t->tipe.':'.$t->item_id)->all();
    }

    public static function punya(string $tipe, int $id): bool
    {
        return in_array($tipe.':'.$id, self::semua(), true);
    }

    /** Pasang/lepas tiket. Mengembalikan true bila sekarang tersimpan. Wajib sudah masuk. */
    public static function toggle(string $tipe, int $id): bool
    {
        $uid = Auth::id();
        abort_unless($uid, 401);

        $q = TiketModel::where(['user_id' => $uid, 'tipe' => $tipe, 'item_id' => $id]);
        if ($q->exists()) {
            $q->delete();
            $ada = false;
        } else {
            TiketModel::create(['user_id' => $uid, 'tipe' => $tipe, 'item_id' => $id]);
            $ada = true;
        }

        unset(self::$cache[$uid]);

        return $ada;
    }

    public static function jumlah(): int
    {
        return count(self::semua());
    }
}
