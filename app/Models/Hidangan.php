<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Hidangan extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return ['ejaan_lain' => 'array', 'bahan' => 'array', 'alat' => 'array', 'cara' => 'array', 'variasi' => 'array', 'tempat' => 'array', 'visual' => 'array', 'sumber' => 'array'];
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
