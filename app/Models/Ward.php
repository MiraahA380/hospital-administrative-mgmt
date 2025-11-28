<?php
// app/Models/Ward.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ward extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'capacity',
        'vacant_bed_count'
    ];

    protected $casts = [
        'capacity' => 'integer',
        'vacant_bed_count' => 'integer'
    ];

    public function patients()
    {
        return $this->hasMany(Patient::class);
    }

    public function getOccupiedBedsAttribute()
    {
        return $this->capacity - $this->vacant_bed_count;
    }

    public function getOccupancyRateAttribute()
    {
        return $this->capacity > 0 ? ($this->occupied_beds / $this->capacity) * 100 : 0;
    }
}
