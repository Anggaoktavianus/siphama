<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PestType extends Model
{
    protected $fillable = [
        'code',
        'name',
        'full_name',
        'scientific_name',
        'category',
        'description',
        'control_method',
        'threshold_level',
        'is_active',
    ];
    
    protected $casts = [
        'threshold_level' => 'decimal:2',
        'is_active' => 'boolean',
    ];
    
    /**
     * Get the pest attacks for the pest type.
     */
    public function pestAttacks(): HasMany
    {
        return $this->hasMany(PestAttack::class);
    }
    
    /**
     * Get the seasonal patterns for the pest type.
     */
    public function seasonalPatterns(): HasMany
    {
        return $this->hasMany(SeasonalPattern::class);
    }
}
