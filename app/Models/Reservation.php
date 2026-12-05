<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reservation extends Model
{
    protected $primaryKey = 'wish_id';

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = ['wish_id', 'reserved_by'];

    public function wish(): BelongsTo
    {
        return $this->belongsTo(Wish::class);
    }

    public function reserver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reserved_by');
    }
}
