<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NavigationEdge extends Model
{
    protected $fillable = ['node_from', 'node_to', 'jarak', 'dua_arah'];

    protected function casts(): array
    {
        return [
            'jarak'    => 'float',
            'dua_arah' => 'boolean',
        ];
    }

    public function fromNode(): BelongsTo
    {
        return $this->belongsTo(NavigationNode::class, 'node_from', 'node_id');
    }

    public function toNode(): BelongsTo
    {
        return $this->belongsTo(NavigationNode::class, 'node_to', 'node_id');
    }
}
