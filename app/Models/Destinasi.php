<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Destinasi extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return ['koordinat_perkiraan' => 'boolean', 'tips' => 'array', 'kaitan' => 'array'];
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
