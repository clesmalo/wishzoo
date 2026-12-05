<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    public const COLORS = ['sage', 'rose', 'peach', 'ice', 'lilac', 'gold', 'mint', 'plum'];

    protected $fillable = ['username', 'name', 'avatar', 'color'];

    protected $hidden = ['password', 'remember_token', 'invite_hash', 'invite_expires_at'];

    protected function casts(): array
    {
        return ['password' => 'hashed', 'invite_expires_at' => 'datetime'];
    }

    public function wishes(): HasMany
    {
        return $this->hasMany(Wish::class);
    }

    public function card(): array
    {
        return $this->only(['id', 'name', 'avatar', 'color']);
    }
}
