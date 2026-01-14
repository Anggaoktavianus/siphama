<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Commodity extends Model
{
    protected $fillable = [
        'code',
        'name',
        'category',
        'description',
        'is_active',
    ];
    
    protected $casts = [
        'is_active' => 'boolean',
    ];
    
    /**
     * Get the varieties for the commodity.
     */
    public function varieties(): HasMany
    {
        return $this->hasMany(Variety::class);
    }
    
    /**
     * Get the planting areas for the commodity.
     */
    public function plantingAreas(): HasMany
    {
        return $this->hasMany(PlantingArea::class);
    }
    
    /**
     * Get the seasonal patterns for the commodity.
     */
    public function seasonalPatterns(): HasMany
    {
        return $this->hasMany(SeasonalPattern::class);
    }
    
    /**
     * Get the pest types for the commodity.
     */
    public function pestTypes(): HasMany
    {
        return $this->hasMany(PestType::class);
    }
}
