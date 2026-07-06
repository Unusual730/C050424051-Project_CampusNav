<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Room extends Model
{
    protected $fillable = [
        'floor_id', 'kode_ruangan', 'nama', 'tipe', 'kapasitas',
        'status', 'alasan_status', 'posisi_x', 'posisi_y', 'foto',
    ];

    protected function casts(): array
    {
        return [
            'kapasitas' => 'integer',
            'posisi_x'  => 'float',
            'posisi_y'  => 'float',
        ];
    }

    public function floor(): BelongsTo
    {
        return $this->belongsTo(Floor::class);
    }

    public function facilities(): HasMany
    {
        return $this->hasMany(Facility::class);
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }

    public function navigationNode(): HasOne
    {
        return $this->hasOne(NavigationNode::class);
    }

    /** Shortcut: get the building via floor */
    public function getFloorWithBuildingAttribute()
    {
        return $this->floor()->with('building')->first();
    }
}
