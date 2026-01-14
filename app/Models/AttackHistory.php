<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AttackHistory extends Model
{
    protected $table = 'attack_history';
    
    protected $fillable = [
        'pest_attack_id',
        'previous_period_id',
        'previous_light',
        'previous_moderate',
        'previous_severe',
        'previous_puso',
        'fluctuation',
        'fluctuation_percentage',
        'fluctuation_area',
        'previous_condition',
        'is_outbreak',
        'outbreak_threshold',
        'notes',
    ];
    
    protected $casts = [
        'previous_light' => 'decimal:2',
        'previous_moderate' => 'decimal:2',
        'previous_severe' => 'decimal:2',
        'previous_puso' => 'decimal:2',
        'fluctuation_percentage' => 'decimal:2',
        'fluctuation_area' => 'decimal:2',
        'is_outbreak' => 'boolean',
        'outbreak_threshold' => 'decimal:2',
    ];
    
    public function pestAttack(): BelongsTo
    {
        return $this->belongsTo(PestAttack::class);
    }
    
    public function previousPeriod(): BelongsTo
    {
        return $this->belongsTo(ObservationPeriod::class, 'previous_period_id');
    }
}
