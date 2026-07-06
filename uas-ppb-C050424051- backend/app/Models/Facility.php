<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Facility extends Model
{
    protected $fillable = ['room_id', 'nama_fasilitas'];

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }
}
