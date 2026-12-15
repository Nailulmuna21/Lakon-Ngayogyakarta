<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $fillable = ['name', 'email', 'password'];

    protected $hidden = ['password', 'remember_token'];

    public function tikets()
    {
        return $this->hasMany(Tiket::class);
    }

    protected function casts(): array
    {
        return ['password' => 'hashed', 'is_dalang' => 'boolean'];
    }
}
