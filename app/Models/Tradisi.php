<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Tradisi extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return ['unsur' => 'array', 'jalannya' => 'array', 'jadwal' => 'array', 'lokasi' => 'array', 'etika' => 'array', 'pengakuan' => 'array', 'video' => 'array', 'tambahan' => 'array', 'sumber' => 'array'];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function wilayah(): BelongsTo
    {
        return $this->belongsTo(Wilayah::class);
    }
}
