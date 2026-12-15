<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Wilayah extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return ['ciri_khas' => 'array'];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function hidangans(): HasMany
    {
        return $this->hasMany(Hidangan::class);
    }

    public function tradisis(): HasMany
    {
        return $this->hasMany(Tradisi::class);
    }

    public function destinasis(): HasMany
    {
        return $this->hasMany(Destinasi::class);
    }
}
