<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Wish extends Model
{
    public const PRIORITIES = ['nice', 'want', 'love'];

    public const OCCASIONS = ['christmas', 'birthday', 'reyes', 'anytime'];

    protected $fillable = ['name', 'description', 'product_url', 'image_path', 'price_cents', 'priority', 'occasion'];

    protected $casts = ['price_cents' => 'integer'];

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function reservation(): HasOne
    {
        return $this->hasOne(Reservation::class);
    }

    public function card(): array
    {
        return $this->only(['id', 'name', 'description', 'product_url', 'price_cents', 'priority', 'occasion'])
            + ['image' => $this->image_path ? route('wishes.image', $this) : null];
    }
}
