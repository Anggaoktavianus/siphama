<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PlantingArea extends Model
{
    protected $fillable = [
        'observation_period_id',
        'regency_id',
        'district_id',
        'village_id',
        'commodity_id',
        'variety_id',
        'variety_text',
        'total_area',
        'planting_age_min',
        'planting_age_max',
        'planting_age_text',
        'latitude',
        'longitude',
        'data_source',
        'source_sheet',
        'notes',
    ];
    
    protected $casts = [
        'total_area' => 'decimal:2',
        'planting_age_min' => 'integer',
        'planting_age_max' => 'integer',
        // 'latitude' => 'decimal:8',
        // 'longitude' => 'decimal:8',
    ];
    
    public function observationPeriod(): BelongsTo
    {
        return $this->belongsTo(ObservationPeriod::class);
    }
    
    public function regency(): BelongsTo
    {
        return $this->belongsTo(Regency::class);
    }
    
    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }
    
    public function village(): BelongsTo
    {
        return $this->belongsTo(Village::class);
    }
    
    public function commodity(): BelongsTo
    {
        return $this->belongsTo(Commodity::class);
    }
    
    public function variety(): BelongsTo
    {
        return $this->belongsTo(Variety::class);
    }
    
    public function pestAttacks(): HasMany
    {
        return $this->hasMany(PestAttack::class);
    }

    /**
     * Get the display name for the planting area.
     */
    public function getDisplayNameAttribute(): string
    {
        $village = $this->village->name ?? '-';
        $commodity = $this->commodity->name ?? '-';
        $variety = $this->variety_text ?? ($this->variety->name ?? '-');
        $area = $this->total_area . ' Ha';
        
        return "{$commodity} ({$variety}) - {$village} ({$area})";
    }

    protected $appends = ['display_name'];
}