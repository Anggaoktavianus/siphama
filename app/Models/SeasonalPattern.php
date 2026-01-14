<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SeasonalPattern extends Model
{
    protected $fillable = [
        'pest_type_id',
        'regency_id',
        'commodity_id',
        'season',
        'year',
        'avg_attack_area',
        'max_attack_area',
        'min_attack_area',
        'total_attack_count',
        'dominant_severity',
        'is_high_risk_season',
        'risk_level',
        'notes',
    ];
    
    protected $casts = [
        'year' => 'integer',
        'avg_attack_area' => 'decimal:2',
        'max_attack_area' => 'decimal:2',
        'min_attack_area' => 'decimal:2',
        'total_attack_count' => 'integer',
        'is_high_risk_season' => 'boolean',
    ];
    
    public function pestType(): BelongsTo
    {
        return $this->belongsTo(PestType::class);
    }
    
    public function regency(): BelongsTo
    {
        return $this->belongsTo(Regency::class);
    }
    
    public function commodity(): BelongsTo
    {
        return $this->belongsTo(Commodity::class);
    }
}
