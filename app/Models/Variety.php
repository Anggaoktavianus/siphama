<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Variety extends Model
{
    protected $fillable = [
        'commodity_id',
        'code',
        'name',
        'description',
        'planting_age_min',
        'planting_age_max',
        'is_active',
    ];
    
    protected $casts = [
        'planting_age_min' => 'integer',
        'planting_age_max' => 'integer',
        'is_active' => 'boolean',
    ];
    
    /**
     * Get the commodity that owns the variety.
     */
    public function commodity(): BelongsTo
    {
        return $this->belongsTo(Commodity::class);
    }
    
    /**
     * Get the planting areas for the variety.
     */
    public function plantingAreas(): HasMany
    {
        return $this->hasMany(PlantingArea::class);
    }
}
