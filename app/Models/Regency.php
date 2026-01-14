<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Regency extends Model
{
    protected $keyType = 'string';
    public $incrementing = false;
    
    protected $fillable = [
        'id',
        'province_id',
        'name',
        'lat',
        'lng',
    ];
    
    /**
     * Get the province that owns the regency.
     */
    public function province(): BelongsTo
    {
        return $this->belongsTo(Province::class);
    }
    
    /**
     * Get the districts for the regency.
     */
    public function districts(): HasMany
    {
        return $this->hasMany(District::class);
    }
    
    /**
     * Get the planting areas for the regency.
     */
    public function plantingAreas(): HasMany
    {
        return $this->hasMany(PlantingArea::class);
    }
    
    /**
     * Get the reports for the regency.
     */
    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }
    
    /**
     * Get the seasonal patterns for the regency.
     */
    public function seasonalPatterns(): HasMany
    {
        return $this->hasMany(SeasonalPattern::class);
    }
}
