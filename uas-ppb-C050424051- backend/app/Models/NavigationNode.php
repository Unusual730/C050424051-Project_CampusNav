<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class NavigationNode extends Model
{
    protected $fillable = ['floor_id', 'node_id', 'tipe', 'x', 'y', 'label', 'room_id'];

    protected function casts(): array
    {
        return [
            'x' => 'float',
            'y' => 'float',
        ];
    }

    public function floor(): BelongsTo
    {
        return $this->belongsTo(Floor::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function edgesFrom(): HasMany
    {
        return $this->hasMany(NavigationEdge::class, 'node_from', 'node_id');
    }

    public function edgesTo(): HasMany
    {
        return $this->hasMany(NavigationEdge::class, 'node_to', 'node_id');
    }
}
