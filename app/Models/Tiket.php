<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tiket extends Model
{
    protected $table = 'tikets';

    protected $fillable = ['user_id', 'tipe', 'item_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
