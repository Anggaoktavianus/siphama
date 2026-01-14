<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class District extends Model
{
    protected $keyType = 'string';
    public $incrementing = false;
    
    protected $fillable = [
        'id',
        'regency_id',
        'name',
        'lat',
        'lng',
    ];
    
    /**
     * Get the regency that owns the district.
     */
    public function regency(): BelongsTo
    {
        return $this->belongsTo(Regency::class);
    }
    
    /**
     * Get the villages for the district.
     */
    public function villages(): HasMany
    {
        return $this->hasMany(Village::class);
    }
    
    /**
     * Get the planting areas for the district.
     */
    public function plantingAreas(): HasMany
    {
        return $this->hasMany(PlantingArea::class);
    }
}
